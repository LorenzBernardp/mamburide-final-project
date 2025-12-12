<?php
require_once __DIR__ . '/functions.php';
header('Content-Type: application/json');
if (!is_logged_in()) { echo json_encode(['success'=>false,'message'=>'Not authenticated']); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'message'=>'Invalid method']); exit; }
if (!check_csrf($_POST['csrf_token'] ?? '')) { echo json_encode(['success'=>false,'message'=>'Invalid CSRF']); exit; }

$user = current_user();
$driver_id = (int)($_POST['driver_id'] ?? 0);
$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$date = $_POST['date'] ?? '';
$num_passengers = max(1, (int)($_POST['num_passengers'] ?? 1));

if (!$driver_id || !$from || !$to || !$date) {
    echo json_encode(['success'=>false,'message'=>'Missing fields']);
    exit;
}

global $pdo;

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT * FROM drivers WHERE id = ? FOR UPDATE');
    $stmt->execute([$driver_id]);
    $driver = $stmt->fetch();
    if (!$driver) throw new Exception('Driver not found');

    $stmt2 = $pdo->prepare('SELECT COALESCE(SUM(num_passengers),0) as used FROM bookings WHERE driver_id = ? AND date = ? AND status = "confirmed" FOR UPDATE');
    $stmt2->execute([$driver_id, $date]);
    $used = (int)$stmt2->fetchColumn();
    $seats_left = $driver['seats'] - $used;
    if ($seats_left < $num_passengers) throw new Exception('Not enough seats left');

    $booking_ref = generate_ref();
    $stmt3 = $pdo->prepare('INSERT INTO bookings (user_id, driver_id, from_location, to_location, trip_type, date, num_passengers, status, payment_method, booking_ref) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt3->execute([$_SESSION['user_id'], $driver_id, $from, $to, $_POST['trip_type'] ?? 'one_way', $date, $num_passengers, 'confirmed', 'cash', $booking_ref]);

    $pdo->commit();
    echo json_encode(['success'=>true,'booking_ref'=>$booking_ref]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
