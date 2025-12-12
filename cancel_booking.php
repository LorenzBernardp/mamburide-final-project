<?php
require_once __DIR__ . '/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking_history.php');
    exit;
}
if (!check_csrf($_POST['csrf_token'] ?? '')) {
    die('Invalid CSRF');
}
$booking_id = (int) ($_POST['booking_id'] ?? 0);
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? FOR UPDATE');
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$b = $stmt->fetch();
if (!$b) {
    header('Location: booking_history.php');
    exit;
}
if ($b['status'] !== 'confirmed') {
    header('Location: booking_history.php');
    exit;
}
$pdo->beginTransaction();
$upd = $pdo->prepare('UPDATE bookings SET status = ? WHERE id = ?');
$upd->execute(['cancelled', $booking_id]);
$pdo->commit();
header('Location: booking_history.php');
