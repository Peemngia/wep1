<?php
// =====================================================================
// Razex – ฐานข้อมูล MySQL (PDO)
// ฟังก์ชัน json_read / json_write / json_next_id ยังคงชื่อและการใช้งานเดิม
// ข้อมูลถูกเก็บในตาราง MySQL จริง (ค่าการเชื่อมต่ออยู่ใน config/secrets.php)
// =====================================================================

require_once __DIR__ . '/lib/config.php';

define('DATA_DIR', __DIR__ . '/data/');   // ใช้สำหรับนำเข้าไฟล์ JSON เดิมครั้งแรก

/** true เมื่อตั้งค่า MySQL ครบใน config/secrets.php; ถ้าไม่ครบ ระบบจะเก็บข้อมูลเป็นไฟล์ JSON ในโฟลเดอร์ data/ อัตโนมัติ */
function db_enabled(): bool
{
    return trim((string)cfg('DB_NAME', '')) !== '' && trim((string)cfg('DB_USER', '')) !== '';
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $host = cfg('DB_HOST', 'localhost');
    $name = cfg('DB_NAME', '');
    $user = cfg('DB_USER', '');
    $pass = cfg('DB_PASS', '');
    if (!db_enabled()) {
        throw new RuntimeException('ยังไม่ได้ตั้งค่าฐานข้อมูลใน config/secrets.php');
    }

    $pdo = new PDO(
        "mysql:host={$host};dbname={$name};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    razex_migrate($pdo);
    return $pdo;
}

/**
 * สร้างตารางและนำเข้าไฟล์ JSON เดิม (ทำครั้งเดียว ตามเวอร์ชันใน razex_meta)
 */
function razex_migrate(PDO $pdo): void
{
    // DDL ทำให้ MySQL commit เองอัตโนมัติ จึงทำนอก transaction
    $pdo->exec('CREATE TABLE IF NOT EXISTS razex_meta (
        k VARCHAR(64) PRIMARY KEY,
        v VARCHAR(64) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $current = $pdo->query("SELECT v FROM razex_meta WHERE k = 'schema_version'")->fetchColumn();
    if ((int)$current >= 1) return;

    $pdo->exec('CREATE TABLE IF NOT EXISTS kv_store (
        name       VARCHAR(190) PRIMARY KEY,
        data       LONGTEXT NOT NULL,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->exec('CREATE TABLE IF NOT EXISTS topup_transactions (
        id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        provider   VARCHAR(20)  NOT NULL,           -- slip | angpao
        ref        VARCHAR(190) NOT NULL,           -- trans_id ของสลิป / voucherCode ของซอง
        user_id    INT NOT NULL,
        amount     DECIMAL(12,2) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_provider_ref (provider, ref)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $pdo->beginTransaction();
    try {
        if (is_dir(DATA_DIR)) {
            $stmt = $pdo->prepare('INSERT IGNORE INTO kv_store (name, data) VALUES (?, ?)');
            foreach (glob(DATA_DIR . '*.json') ?: [] as $path) {
                $json = file_get_contents($path);
                if ($json === false || json_decode($json, true) === null) continue;
                $stmt->execute([basename($path), $json]);
            }
        }
        $pdo->prepare("REPLACE INTO razex_meta (k, v) VALUES ('schema_version', '1')")->execute();
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

/**
 * รันหลายคำสั่งเป็น transaction เดียว
 * ใช้ GET_LOCK ให้งานเติมเงินทุกงานทำทีละงาน ป้องกันยอดคลาดเคลื่อนเมื่อมีการกดพร้อมกัน
 */
function db_transaction(callable $fn)
{
    if (!db_enabled()) {
        // โหมดไฟล์: ล็อกด้วย flock ให้ทำทีละงาน
        if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0755, true);
        $lock = fopen(DATA_DIR . '.razex_tx.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) {
            throw new RuntimeException('ระบบกำลังประมวลผลอยู่ กรุณาลองใหม่อีกครั้ง');
        }
        try {
            return $fn(null);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
    $pdo = db();
    $got = $pdo->query("SELECT GET_LOCK('razex_tx', 10)")->fetchColumn();
    if ((int)$got !== 1) {
        throw new RuntimeException('ระบบกำลังประมวลผลอยู่ กรุณาลองใหม่อีกครั้ง');
    }
    try {
        $pdo->beginTransaction();
        $result = $fn($pdo);
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    } finally {
        $pdo->query("SELECT RELEASE_LOCK('razex_tx')");
    }
}

function json_read($file)
{
    if (!db_enabled()) {
        $path = DATA_DIR . basename($file);
        if (!is_file($path)) return [];
        return json_decode((string)file_get_contents($path), true) ?? [];
    }
    $stmt = db()->prepare('SELECT data FROM kv_store WHERE name = ?');
    $stmt->execute([$file]);
    $data = $stmt->fetchColumn();
    if ($data === false) return [];
    return json_decode($data, true) ?? [];
}

function json_write($file, $data)
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    if ($json === false) die('Error: ไม่สามารถบันทึกข้อมูล ' . $file . ' ได้');
    if (!db_enabled()) {
        if (!is_dir(DATA_DIR) && !@mkdir(DATA_DIR, 0755, true) && !is_dir(DATA_DIR)) return false;
        $pretty = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($pretty === false) return false;
        $path = DATA_DIR . basename($file);
        $written = @file_put_contents($path, $pretty, LOCK_EX);
        return $written !== false && $written === strlen($pretty);
    }
    db()->prepare(
        'INSERT INTO kv_store (name, data) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE data = VALUES(data)'
    )->execute([$file, $json]);
    return true;
}

function json_next_id($data)
{
    if (empty($data)) return 1;
    $ids = array_column($data, 'id');
    return (!empty($ids)) ? max($ids) + 1 : 1;
}
