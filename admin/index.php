<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db.php';

// Получаем все брони
$stmt = $pdo->query("SELECT b.*, u.login as user_email FROM bookings b LEFT JOIN users u ON b.user_id = u.id ORDER BY b.booking_date DESC, b.booking_time DESC");
$bookings = $stmt->fetchAll();

$total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Админ-панель AROMA</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7f4ef; padding: 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .stats { display: flex; gap: 2rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .stat-card { background: #fff; padding: 1.5rem; border-radius: 8px; flex: 1; min-width: 150px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .stat-card h3 { margin: 0; font-size: 0.9rem; color: #8c7b6a; }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; font-family: 'Playfair Display', serif; }
        table { width: 100%; background: #fff; border-collapse: collapse; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f3ece4; }
        .status-badge { padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-pending { background: #fdf0d5; color: #b8860b; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .status-completed { background: #cce5ff; color: #004085; }
        .btn { padding: 0.3rem 0.8rem; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem; }
        .btn-primary { background: #704030; color: #fff; }
        .logout { color: #8c7b6a; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Добро пожаловать, <?= htmlspecialchars($_SESSION['login']) ?>!</h1>
        <a href="/AROMA_Coffe-masterthree/logout.php" class="logout">Выйти</a>
    </div>

    <div class="stats">
        <div class="stat-card"><h3>Всего бронирований</h3><div class="number"><?= $total ?></div></div>
        <div class="stat-card"><h3>Ожидают подтверждения</h3><div class="number"><?= $pending ?></div></div>
        <div class="stat-card"><h3>Ваша роль</h3><div class="number" style="font-size:1.2rem;"><?= $_SESSION['role'] ?></div></div>
    </div>

    <h2>Список заявок</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Дата</th><th>Время</th><th>Гостей</th><th>Пользователь</th><th>Статус</th><th>Действие</th></tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['guest_name']) ?></td>
                <td><?= htmlspecialchars($b['guest_phone']) ?></td>
                <td><?= $b['booking_date'] ?></td>
                <td><?= substr($b['booking_time'], 0, 5) ?></td>
                <td><?= $b['guests_count'] ?></td>
                <td><?= $b['user_email'] ?? 'Гость' ?></td>
                <td><span class="status-badge status-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                <td>
                    <form method="POST" action="update_booking.php">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <select name="status">
                            <option value="pending" <?= $b['status']=='pending'?'selected':'' ?>>Ожидает</option>
                            <option value="confirmed" <?= $b['status']=='confirmed'?'selected':'' ?>>Подтверждено</option>
                            <option value="cancelled" <?= $b['status']=='cancelled'?'selected':'' ?>>Отменено</option>
                            <option value="completed" <?= $b['status']=='completed'?'selected':'' ?>>Завершено</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Обновить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>