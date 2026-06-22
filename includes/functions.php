<?php
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function validatePhone($phone) {
    // Простая проверка: содержит только цифры, пробелы, +, -, скобки
    return preg_match('/^[0-9+\- \(\)]{10,20}$/', $phone);
}
?>