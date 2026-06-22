<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['name']) || empty($data['phone']) || empty($data['date']) || empty($data['time']) || empty($data['guests'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Заполните все поля']);
    exit;
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

try {
    $stmt = $pdo->prepare("INSERT INTO bookings (guest_name, guest_phone, booking_date, booking_time, guests_count, comment, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['phone'], $data['date'], $data['time'], $data['guests'], $data['comment'] ?? '', $user_id]);
    echo json_encode(['success' => true, 'message' => 'Столик забронирован!']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка БД: ' . $e->getMessage()]);
}
?>