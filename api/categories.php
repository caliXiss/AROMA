<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT slug, name FROM menu_categories ORDER BY sort_order");
echo json_encode($stmt->fetchAll());
?>