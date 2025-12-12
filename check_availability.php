<?php
require_once __DIR__ . '/functions.php';
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$from = $input['from'] ?? '';
$to = $input['to'] ?? '';
$date = $input['date'] ?? '';
$num_passengers = max(1, (int) ($input['num_passengers'] ?? 1));
if (!$from || !$to || !$date) {
    echo json_encode(['success' => false, 'message' => 'Missing fields']);
    exit;
}
global $pdo;
$stmt = $pdo->prepare('SELECT * FROM drivers');
$stmt->execute();
$drivers = $stmt->fetchAll();
$result = [];
foreach ($drivers as $d) {
    $route = $d['route'];
    $has_route = false;
    if (stripos($route, explode(',', $from)[0]) !== false && stripos($route, explode(',', $to)[0]) !== false)
        $has_route = true;
    $stmt2 = $pdo->prepare('SELECT COALESCE(SUM(num_passengers),0) as used FROM bookings WHERE driver_id = ? AND date = ? AND status = "confirmed"');
    $stmt2->execute([$d['id'], $date]);
    $used = $stmt2->fetchColumn();
    $seats_left = max(0, $d['seats'] - (int) $used);
    $available = $has_route && $seats_left >= $num_passengers;
    $result[] = [
        'id' => $d['id'],
        'name' => $d['name'],
        'plate_no' => $d['plate_no'],
        'van_brand' => $d['van_brand'],
        'contact' => $d['contact'],
        'route' => $d['route'],
        'start_time' => $d['start_time'],
        'end_time' => $d['end_time'],
        'seats_left' => $seats_left,
        'available' => $available
    ];
}
echo json_encode(['success' => true, 'drivers' => $result]);
