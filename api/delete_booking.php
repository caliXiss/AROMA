<?php
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAuth();

$data = json_decode(file_get_contents('php://input'), true);
$booking_id = $data['id'] ?? 0;

if (!$booking_id) {
    http_response_code(400);
    echo json_encode(['error' => 'ID не указан']);
    exit;
}

// Проверяем, что бронирование принадлежит текущему пользователю
$stmt = $pdo->prepare("SELECT user_id FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking || $booking['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещён']);
    exit;
}

// Удаляем
$stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
$stmt->execute([$booking_id]);

echo json_encode(['success' => true]);