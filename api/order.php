<?php
ob_start(); // буферизация для отлова случайного вывода
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    ob_end_clean();
    http_response_code(401);
    echo json_encode(['error' => 'Необходима авторизация']);
    exit;
}

$user_id = $_SESSION['user_id'];
$sessionId = session_id();

// Получаем корзину
$stmt = $pdo->prepare("SELECT c.menu_item_id, c.quantity, m.price FROM cart c JOIN menu_items m ON c.menu_item_id = m.id WHERE c.session_id = ?");
$stmt->execute([$sessionId]);
$cartItems = $stmt->fetchAll();

if (empty($cartItems)) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['error' => 'Корзина пуста']);
    exit;
}

$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'new')");
    $stmt->execute([$user_id, $total]);
    $orderId = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cartItems as $item) {
        $stmt->execute([$orderId, $item['menu_item_id'], $item['quantity'], $item['price']]);
    }

    $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
    $stmt->execute([$sessionId]);

    $pdo->commit();

    // Очищаем буфер и выводим JSON
    ob_end_clean();
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Exception $e) {
    $pdo->rollBack();
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['error' => 'Ошибка оформления заказа: ' . $e->getMessage()]);
}
?>