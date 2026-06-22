<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT author_name, rating, text, created_at FROM reviews WHERE is_published = 1 ORDER BY created_at DESC");
echo json_encode($stmt->fetchAll());
?>