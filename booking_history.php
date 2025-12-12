<?php
require_once __DIR__ . '/functions.php';
require_login();
$user = current_user();
$stmt = $pdo->prepare('SELECT b.*, d.name as driver_name, d.plate_no FROM bookings b JOIN drivers d ON b.driver_id = d.id WHERE b.user_id = ? ORDER BY b.date DESC, b.created_at DESC');
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Your Bookings — MambuRide</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: Inter, system-ui;
      background: #f4fef4;
      color: #0f172a;
    }

    h3 {
      font-weight: 700;
    }

    .btn-green {
      background: linear-gradient(135deg, #2e7d32, #66bb6a);
      color: white;
      border: none;
      box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
      transition: all 0.3s ease;
    }

    .btn-green:hover {
      background: linear-gradient(135deg, #256428, #4caf50);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(46, 125, 50, 0.5);
    }

    .feature-card {
      background: white;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      border: 1px solid #e0e0e0;
      transition: .3s;
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
    }

    .table thead th {
      background: #2e7d32;
      color: white;
    }

    .table td,
    .table th {
      vertical-align: middle;
    }

    .btn-cancel {
      background: #dc3545;
      color: white;
      border: none;
    }

    .btn-cancel:hover {
      background: #c82333;
    }
  </style>
</head>

<body>
  <div class="container py-5">
    <h3 class="mb-4">Your Bookings</h3>
    <a href="landing.php" class="btn btn-green mb-3"> <i class="bi bi-arrow-left me-2"></i> Back to Search</a>

    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Route</th>
            <th>Date</th>
            <th>Driver</th>
            <th>Passengers</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td><?= htmlspecialchars($b['booking_ref']) ?></td>
              <td><?= htmlspecialchars($b['from_location'] . ' → ' . $b['to_location']) ?></td>
              <td><?= htmlspecialchars($b['date']) ?></td>
              <td><?= htmlspecialchars($b['driver_name'] . ' (' . $b['plate_no'] . ')') ?></td>
              <td><?= htmlspecialchars($b['num_passengers']) ?></td>
              <td><?= htmlspecialchars($b['status']) ?></td>
              <td>
                <?php if ($b['status'] === 'confirmed'): ?>
                  <button class="btn btn-sm btn-cancel" data-bs-toggle="modal" data-bs-target="#cancelModal"
                    data-id="<?= $b['id'] ?>">Cancel</button>
                <?php else: ?>
                  <span class="text-muted">Cancelled</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h5 class="fw-bold">Cancel Booking</h5>
        <p>Are you sure you want to cancel this booking?</p>
        <form method="post" action="cancel_booking.php" id="cancelForm">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="booking_id" id="bookingId">
          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-cancel">Yes, Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    
    var cancelModal = document.getElementById('cancelModal');
    cancelModal.addEventListener('show.bs.modal', function (event) {
      var button = event.relatedTarget;
      var bookingId = button.getAttribute('data-id');
      document.getElementById('bookingId').value = bookingId;
    });
  </script>
</body>

</html>