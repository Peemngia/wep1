<?php
require_once __DIR__ . '/../db.php';

/**
 * เติมเงินให้ผู้ใช้แบบ atomic:
 * บันทึก reference + เพิ่มยอดเงิน + บันทึกประวัติ ในทรานแซกชันเดียว
 * ถ้า reference ถูกใช้แล้ว (UNIQUE) จะคืนค่า false ทันที ไม่เติมซ้ำ
 */
function credit_topup(int $uid, string $username, string $provider, string $ref, float $amount, string $note): bool
{
    try {
        db_transaction(function ($pdo) use ($uid, $username, $provider, $ref, $amount, $note) {
            if ($pdo instanceof PDO) {
                $pdo->prepare('INSERT INTO topup_transactions (provider, ref, user_id, amount) VALUES (?, ?, ?, ?)')
                    ->execute([$provider, $ref, $uid, $amount]);
            } else {
                // โหมดไฟล์: กันเติมซ้ำด้วย provider+ref
                $tx = json_read('topup_transactions.json');
                foreach ($tx as $t) {
                    if (($t['provider'] ?? '') === $provider && ($t['ref'] ?? '') === $ref) {
                        throw new RuntimeException('DUPLICATE_REF');
                    }
                }
                $tx[] = ['provider' => $provider, 'ref' => $ref, 'user_id' => $uid, 'amount' => $amount, 'created_at' => date('Y-m-d H:i:s')];
                json_write('topup_transactions.json', $tx);
            }

            $users = json_read('users.json');
            $found = false;
            foreach ($users as $i => $u) {
                if ((int)$u['id'] === $uid) {
                    $users[$i]['balance'] = round(((float)($u['balance'] ?? 0)) + $amount, 2);
                    $found = true;
                    break;
                }
            }
            if (!$found) throw new RuntimeException('USER_NOT_FOUND');
            json_write('users.json', $users);

            $history   = json_read('topup_history.json');
            $history[] = [
                'id'         => json_next_id($history),
                'user_id'    => $uid,
                'username'   => $username,
                'type'       => $provider,
                'amount'     => $amount,
                'note'       => $note,
                'ref'        => $ref,
                'status'     => 'success',
                'created_at' => date('Y-m-d H:i:s'),
            ];
            json_write('topup_history.json', $history);
        });
        return true;
    } catch (PDOException $e) {
        // SQLSTATE 23000 = UNIQUE constraint ถูกละเมิด → ใช้ซ้ำ
        if ($e->getCode() === '23000') return false;
        throw $e;
    } catch (RuntimeException $e) {
        if ($e->getMessage() === 'DUPLICATE_REF') return false;
        throw $e;
    }
}

/** ดึงยอดเงินปัจจุบันของผู้ใช้ */
function user_balance(int $uid): float
{
    foreach (json_read('users.json') as $u) {
        if ((int)$u['id'] === $uid) return (float)($u['balance'] ?? 0);
    }
    return 0.0;
}

/** ตรวจว่า reference เคยถูกใช้เติมเงินแล้วหรือยัง */
function topup_ref_used(string $provider, string $ref): bool
{
    if (!db_enabled()) {
        foreach (json_read('topup_transactions.json') as $t) {
            if (($t['provider'] ?? '') === $provider && ($t['ref'] ?? '') === $ref) return true;
        }
        return false;
    }
    $stmt = db()->prepare('SELECT 1 FROM topup_transactions WHERE provider = ? AND ref = ?');
    $stmt->execute([$provider, $ref]);
    return (bool)$stmt->fetchColumn();
}
