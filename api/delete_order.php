<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAuth();

$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['id'] ?? 0;

if (!$order_id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID не указан']);
    exit;
}

// Проверяем, что заказ принадлежит текущему пользователю
$stmt = $pdo->prepare("SELECT user_id FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещён']);
    exit;
}

// Удаляем (каскадно удалятся и позиции)
$stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
$stmt->execute([$order_id]);

echo json_encode(['success' => true]);