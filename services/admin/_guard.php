<?php
// ตรวจสิทธิ์แอดมินสำหรับ endpoint JSON ทั้งหมดในโฟลเดอร์นี้
session_start();
require_once __DIR__ . '/../../db.php';
header('Content-Type: application/json; charset=utf-8');

function adminCheck(): void
{
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่ได้เข้าสู่ระบบ'], JSON_UNESCAPED_UNICODE); exit;
    }
    foreach (json_read('users.json') as $u) {
        if ((int)$u['id'] === (int)$_SESSION['user_id'] && (int)($u['role'] ?? 0) === 1) return;
    }
    echo json_encode(['status' => 'error', 'message' => 'ไม่มีสิทธิ์'], JSON_UNESCAPED_UNICODE); exit;
}

function out(array $payload): void
{
    echo json_encode($payload, JSON_UNESCAPED_UNICODE); exit;
}
adminCheck();
