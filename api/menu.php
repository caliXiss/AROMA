<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
require_once '../includes/db.php';

$category = $_GET['category'] ?? null;

$sql = "SELECT m.*, c.slug as category_slug 
        FROM menu_items m
        JOIN menu_categories c ON m.category_id = c.id
        WHERE m.is_active = 1";
$params = [];

if ($category && $category !== 'all') {
    $sql .= " AND c.slug = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
?>