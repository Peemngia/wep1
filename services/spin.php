<?php
session_start();
require_once __DIR__ . '/../lib/wheel.php';
header('Content-Type: application/json; charset=UTF-8');

$action = $_REQUEST['action'] ?? 'config';

try {
    if ($action === 'config') {
        // ข้อมูลสำหรับวาดวงล้อ (ไม่ส่งน้ำหนักความน่าจะเป็นออกไปหน้าเว็บ)
        $prizes = array_map(fn($p) => [
            'id'    => (int)$p['id'],
            'name'  => $p['name'],
            'color' => $p['color'],
            'type'  => $p['type'],
            'image' => $p['image'],
        ], wheel_prizes());
        $settings = wheel_settings();
        echo json_encode([
            'status'   => 'success',
            'prizes'   => array_values($prizes),
            'settings' => [
                'spin_cost'   => (float)$settings['spin_cost'],
                'daily_limit' => (int)$settings['daily_limit'],
            ],
            'logged_in' => isset($_SESSION['user_id']),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'spin') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'ต้องใช้วิธี POST']);
            exit;
        }
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'salt' => 'nologin', 'message' => 'กรุณาเข้าสู่ระบบก่อนหมุนวงล้อ']);
            exit;
        }
        $result = wheel_spin((int)$_SESSION['user_id'], (string)($_SESSION['username'] ?? ''));
        if ($result['status'] !== 'success') http_response_code(400);
        echo json_encode($result, JSON_UNESCAPED_UNICODE);
        exit;
    }

    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'action ไม่ถูกต้อง']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'ระบบขัดข้องชั่วคราว กรุณาลองใหม่อีกครั้ง']);
}
