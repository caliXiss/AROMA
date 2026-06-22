<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
header('Content-Type: application/json');
require_once '../includes/db.php';

$sessionId = session_id();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $stmt = $pdo->prepare("
            SELECT c.menu_item_id, c.quantity, m.name, m.price, m.image_url
            FROM cart c
            JOIN menu_items m ON c.menu_item_id = m.id
            WHERE c.session_id = ?
        ");
        $stmt->execute([$sessionId]);
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $itemId = $data['itemId'];
        $quantity = $data['quantity'] ?? 1;

        $stmt = $pdo->prepare("INSERT INTO cart (session_id, menu_item_id, quantity) VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE quantity = quantity + ?");
        $stmt->execute([$sessionId, $itemId, $quantity, $quantity]);
        echo json_encode(['success' => true]);
        break;

    case 'PUT':
        parse_str(file_get_contents('php://input'), $_PUT);
        $itemId = $_PUT['itemId'] ?? null;
        $quantity = $_PUT['quantity'] ?? null;
        if ($itemId && $quantity !== null) {
            if ($quantity <= 0) {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ? AND menu_item_id = ?");
                $stmt->execute([$sessionId, $itemId]);
            } else {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE session_id = ? AND menu_item_id = ?");
                $stmt->execute([$quantity, $sessionId, $itemId]);
            }
            echo json_encode(['success' => true]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
        }
        break;

    case 'DELETE':
        if (isset($_GET['itemId'])) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ? AND menu_item_id = ?");
            $stmt->execute([$sessionId, $_GET['itemId']]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE session_id = ?");
            $stmt->execute([$sessionId]);
        }
        echo json_encode(['success' => true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Метод не разрешён']);
}
?>