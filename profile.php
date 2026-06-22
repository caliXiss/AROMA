<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'];

// Бронирования
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date DESC, booking_time DESC");
$stmt->execute([$user_id]);
$myBookings = $stmt->fetchAll();

// Заказы
$stmtOrders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmtOrders->execute([$user_id]);
$myOrders = $stmtOrders->fetchAll();

// Для каждого заказа получаем позиции
foreach ($myOrders as &$order) {
    $stmtItems = $pdo->prepare("
        SELECT oi.*, m.name 
        FROM order_items oi
        JOIN menu_items m ON oi.menu_item_id = m.id
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order['id']]);
    $order['items'] = $stmtItems->fetchAll();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Мой профиль</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7f4ef; padding: 2rem; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 2rem; border-radius: 8px; }
        h1 { font-family: 'Playfair Display', serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.75rem; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f3ece4; }
        .status { padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; }
        .status-pending { background: #fdf0d5; color: #b8860b; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .status-completed { background: #cce5ff; color: #004085; }
        .logout { float: right; color: #8c7b6a; }
        .btn-danger {
            background: #b94a4a;
            color: #fff;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s;
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }
        .btn-danger:hover {
            background: #a33a3a;
        }
        .btn-home {
            display: inline-block;
            background: var(--accent);
            color: #fff;
            padding: 0.5rem 1.2rem;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 1rem;
        }
        .btn-home:hover {
            background: #5a3428;
        }
        /* ===== Адаптив профиля ===== */

        /* Планшеты и мобильные */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            /* Шапка профиля */
            h1 {
                font-size: 1.6rem;
            }
            .logout {
                font-size: 0.8rem;
            }

            /* Кнопка "На главную" */
            .btn-home {
                font-size: 0.85rem;
                padding: 0.4rem 0.8rem;
            }

            /* Таблицы – делаем прокручиваемыми */
            .table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-bottom: 1.5rem;
            }
            table {
                min-width: 600px;
                font-size: 0.85rem;
            }
            th, td {
                padding: 0.5rem 0.6rem;
                white-space: nowrap;
            }

            /* Блоки заказов */
            .order-block {
                padding: 0.8rem;
                margin-bottom: 0.8rem;
            }
            .order-header {
                flex-wrap: wrap;
                gap: 0.3rem;
                font-size: 0.9rem;
            }
            .order-header strong {
                font-size: 0.95rem;
            }
            .order-header span {
                font-size: 0.8rem;
            }

            /* Таблица внутри заказа (позиции) */
            .order-items-table {
                font-size: 0.8rem;
                min-width: 300px;
            }
            .order-items-table th,
            .order-items-table td {
                padding: 0.3rem 0.5rem;
            }

            /* Кнопки удаления */
            .btn-danger {
                font-size: 0.7rem;
                padding: 0.2rem 0.6rem;
            }
        }

        /* Мобильные телефоны (очень маленькие) */
        @media (max-width: 480px) {
            .container {
                padding: 0.8rem;
            }

            h1 {
                font-size: 1.3rem;
            }

            /* Блоки заказов – компактнее */
            .order-block {
                padding: 0.6rem;
            }
            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.2rem;
            }
            .order-header strong {
                font-size: 0.9rem;
            }
            .order-header span {
                font-size: 0.75rem;
            }

            /* Кнопка "На главную" */
            .btn-home {
                font-size: 0.8rem;
                padding: 0.3rem 0.7rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Привет, <?= htmlspecialchars($_SESSION['login']) ?>!</h1>
    <a href="/AROMA_Coffe-masterthree/index.php" style="display:inline-block; background:#13100d; color:#fff; padding:0.5rem 1rem; border-radius:4px; text-decoration:none; margin-top:1rem;">← На главную</a>
    <a href="/AROMA_Coffe-masterthree/logout.php" class="logout">Выйти</a>

    <h2>Мои бронирования</h2>
    <?php if (count($myBookings) === 0): ?>
        <p>У вас пока нет бронирований.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table style="width:100%; margin-top:0.5rem;">
                <tr><th>Дата</th><th>Время</th><th>Гостей</th><th>Статус</th><th>Действие</th></tr>
                <?php foreach ($myBookings as $b): ?>
                <tr>
                    <td><?= $b['booking_date'] ?></td>
                    <td><?= substr($b['booking_time'], 0, 5) ?></td>
                    <td><?= $b['guests_count'] ?></td>
                    <td><span class="status status-<?= $b['status'] ?>"><?= $b['status'] ?></span></td>
                    <td>
                        <button class="btn-danger delete-booking" data-id="<?= $b['id'] ?>">Удалить</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
    
    <h2>Мои заказы</h2>
    <?php if (count($myOrders) === 0): ?>
        <p>У вас пока нет заказов.</p>
    <?php else: ?>
        <?php foreach ($myOrders as $order): ?>
            <div class="order-block" style="border:1px solid #ddd; padding:1rem; margin-bottom:1rem; border-radius:4px;">
                <div style="display:flex; justify-content:space-between;">
                    <strong>Заказ #<?= $order['id'] ?></strong>
                    <span>Сумма: <?= number_format($order['total'], 2) ?> ₽</span>
                    <span>Статус: <?= $order['status'] ?></span>
                    <span><?= $order['created_at'] ?></span>
                    <button class="btn-danger delete-order" data-id="<?= $order['id'] ?>">Отменить</button>
                </div>
                <div class="table-wrap">
                    <table style="width:100%; margin-top:0.5rem;">
                        <tr><th>Товар</th><th>Кол-во</th><th>Цена</th></tr>
                        <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['price'], 2) ?> ₽</td>
                        </tr>
                        <?php endforeach; ?>
                    </table>    
                </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Удаление бронирования
    document.querySelectorAll('.delete-booking').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Удалить бронирование?')) return;
            const id = this.dataset.id;
            fetch('/AROMA_Coffe-masterthree/api/delete_booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.error);
                }
            })
            .catch(() => alert('Ошибка соединения'));
        });
    });

    // Удаление заказа
    document.querySelectorAll('.delete-order').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Отменить заказ?')) return;
            const id = this.dataset.id;
            fetch('/AROMA_Coffe-masterthree/api/delete_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Ошибка: ' + data.error);
                }
            })
            .catch(() => alert('Ошибка соединения'));
        });
    });
});
</script>
</body>
</html>