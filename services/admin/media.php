<?php
// บันทึกรูปพื้นหลังและเพลงพื้นหลัง (เฉพาะแอดมิน)
require_once __DIR__ . '/_guard.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    out(['status' => 'error', 'message' => 'ต้องส่งแบบ POST']);
}

const MEDIA_REL_DIR = 'uploads/media';
const BG_MAX_BYTES  = 5 * 1024 * 1024;   // 5 MB

$rootDir  = dirname(__DIR__, 2);
$mediaDir = $rootDir . '/' . MEDIA_REL_DIR;

$ALLOWED_IMAGE = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'webp' => ['image/webp'],
    'gif'  => ['image/gif'],
];


function media_ensure_dir(string $dir): void
{
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) {
        file_put_contents($ht,
            "Options -Indexes\n" .
            "<FilesMatch \"\\.(php|phtml|phar|pl|py|cgi|sh)$\">\n    Require all denied\n</FilesMatch>\n"
        );
    }
}

/** ตัดข้อความตามจำนวนตัวอักษร (ใช้ mbstring ถ้ามี) */
function media_cut(string $s, int $len): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $len) : substr($s, 0, $len);
}

/** ไฟล์ที่อัปโหลดเข้ามาเองเท่านั้นที่จะถูกลบเมื่อเปลี่ยน/ลบ */
function media_is_ours(string $url): bool
{
    return strpos($url, MEDIA_REL_DIR . '/') === 0 && strpos($url, '..') === false;
}

function media_delete_ours(string $url, string $rootDir): void
{
    if (!media_is_ours($url)) return;
    $path = $rootDir . '/' . $url;
    if (is_file($path)) @unlink($path);
}

function media_valid_bg_url(string $u): bool
{
    return (bool)preg_match('#^https://[^\s"\'()\\\\<>]+$#', $u)
        || (bool)preg_match('#^uploads/media/[A-Za-z0-9_\-]+\.(jpg|jpeg|png|webp|gif)$#', $u);
}

function media_valid_music_url(string $u): bool
{
    return $u === '' || (bool)preg_match('#^https://(?:www\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)[A-Za-z0-9_-]{11}(?:[?&][^\s]*)?$#i', $u);
}
function media_save_settings(array $settings): bool
{
    try { return json_write('settings.json', $settings) === true; }
    catch (Throwable $e) { error_log('media settings write failed: ' . $e->getMessage()); return false; }
}
function media_save_error(): void
{
    http_response_code(500);
    out(['status' => 'error', 'message' => 'บันทึกการตั้งค่าไม่สำเร็จ กรุณาตรวจสอบสิทธิ์เขียนข้อมูล']);
}
/** ตรวจไฟล์อัปโหลด (นามสกุล + MIME จริง + ขนาด) แล้วบันทึกลง uploads/media */
function media_store_upload(array $allowed, int $maxBytes, string $prefix, string $mediaDir): array
{
    $f = $_FILES['file'] ?? null;
    if (!$f || !isset($f['error']) || $f['error'] !== UPLOAD_ERR_OK) {
        $code = $f['error'] ?? 'none';
        out(['status' => 'error', 'message' => "อัปโหลดไม่สำเร็จ (รหัส {$code}) – ไฟล์อาจใหญ่เกินที่เซิร์ฟเวอร์กำหนด"]);
    }
    if ($f['size'] > $maxBytes) {
        out(['status' => 'error', 'message' => 'ไฟล์ใหญ่เกินกำหนด (' . round($maxBytes / 1048576) . ' MB)']);
    }
    $ext = strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) {
        out(['status' => 'error', 'message' => 'นามสกุลไฟล์ไม่รองรับ (' . implode(', ', array_keys($allowed)) . ')']);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!in_array($mime, $allowed[$ext], true)) {
        out(['status' => 'error', 'message' => 'ชนิดไฟล์ไม่ตรงกับนามสกุล (' . $mime . ')']);
    }
    media_ensure_dir($mediaDir);
    $name = $prefix . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $mediaDir . '/' . $name)) {
        out(['status' => 'error', 'message' => 'บันทึกไฟล์ไม่สำเร็จ ตรวจสอบสิทธิ์โฟลเดอร์ uploads/']);
    }
    return ['path' => MEDIA_REL_DIR . '/' . $name, 'name' => pathinfo((string)$f['name'], PATHINFO_FILENAME)];
}

$action = $_POST['action'] ?? '';
$st     = json_read('settings.json');

switch ($action) {

    case 'save_bg': {
        $url = trim((string)($_POST['bg_url'] ?? ''));
        if ($url !== '' && !media_valid_bg_url($url)) {
            out(['status' => 'error', 'message' => 'ลิงก์รูปต้องเป็น https:// หรือไฟล์ที่อัปโหลดเท่านั้น']);
        }
        $oldBg = (string)($st['bg_url'] ?? '');
        $st['bg_url'] = $url;
        $st['bg_overlay'] = max(0.0, min(0.9, (float)($_POST['bg_overlay'] ?? 0.6)));
        if (!media_save_settings($st)) media_save_error();
        if ($oldBg !== $url) media_delete_ours($oldBg, $rootDir);
        out(['status' => 'success', 'message' => 'บันทึกพื้นหลังสำเร็จ']);
    }

    case 'upload_bg': {
        $oldBg = (string)($st['bg_url'] ?? '');
        $r = media_store_upload($ALLOWED_IMAGE, BG_MAX_BYTES, 'bg', $mediaDir);
        $st['bg_url'] = $r['path'];
        $st['bg_overlay'] = max(0.0, min(0.9, (float)($_POST['bg_overlay'] ?? ($st['bg_overlay'] ?? 0.6))));
        if (!media_save_settings($st)) { media_delete_ours($r['path'], $rootDir); media_save_error(); }
        if ($oldBg !== $r['path']) media_delete_ours($oldBg, $rootDir);
        out(['status' => 'success', 'message' => 'อัปโหลดและตั้งเป็นพื้นหลังแล้ว', 'url' => $r['path']]);
    }

    case 'remove_bg': {
        $oldBg = (string)($st['bg_url'] ?? '');
        $st['bg_url'] = '';
        if (!media_save_settings($st)) media_save_error();
        media_delete_ours($oldBg, $rootDir);
        out(['status' => 'success', 'message' => 'ลบพื้นหลังแล้ว (กลับเป็นสีเดิมของเว็บ)']);
    }

    case 'save_music': {
        $st['music_enabled'] = ($_POST['music_enabled'] ?? '0') === '1' ? 1 : 0;
        $title = trim((string)($_POST['music_title'] ?? ''));
        $st['music_title'] = media_cut($title !== '' ? $title : 'เพลงพื้นหลัง', 80);
        $url = trim((string)($_POST['music_url'] ?? ''));
        
        if (!media_valid_music_url($url)) {
            out(['status' => 'error', 'message' => 'กรุณาใช้ลิงก์วิดีโอ YouTube ที่ถูกต้อง']);
        }
        $oldMusic = (string)($st['music_url'] ?? '');
        $st['music_url'] = $url;
        $st['music_volume'] = max(0.0, min(1.0, (float)($_POST['music_volume'] ?? 0.5)));
        if (!media_save_settings($st)) media_save_error();
        if ($oldMusic !== $url) media_delete_ours($oldMusic, $rootDir);
        out(['status' => 'success', 'message' => 'บันทึกการตั้งค่าเพลงสำเร็จ']);
    }

    default:
        out(['status' => 'error', 'message' => 'ไม่รู้จักคำสั่ง']);
}
