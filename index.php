<?php
require_once __DIR__ . '/functions.php';
if (is_logged_in())
  header('Location: landing.php');

$err = '';
$registered = isset($_GET['users']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'signin') {
  if (!check_csrf($_POST['csrf_token'] ?? '')) {
    $err = 'Invalid request.';
  } else {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT id,password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password_hash'])) {
      $_SESSION['user_id'] = $u['id'];
      header('Location: landing.php');
      exit;
    } else {
      $err = 'Invalid credentials. Please verify your email and password.';
    }
  }
}

// PROCESS SIGN UP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'signup') {
  if (!check_csrf($_POST['csrf_token'] ?? '')) {
    $err = 'Invalid request.';
  } else {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password !== $password2) {
      $err = "Passwords do not match.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      try {
        $stmt = $pdo->prepare("INSERT INTO users (name,email,contact_number,password_hash) VALUES (?,?,?,?)");
        $stmt->execute([$name, $email, $contact, $hash]);

        header("Location: landing.php?registered=1");
        exit;
      } catch (PDOException $e) {
        $err = "Email already exists.";
      }
    }
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>MambuRide — Your Trusted Van Reservation Platform</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: Inter, system-ui;
      background: #f4fef4;
      color: #0f172a;
    }

    .hero {
      background: linear-gradient(135deg, #2e7d32, #66bb6a);
      color: white;
      padding: 80px 20px;
      text-align: center;
    }

    .feature-card {
      background: white;
      border-radius: 15px;
      padding: 25px;
      text-align: center;
      border: 1px solid #e0e0e0;
      transition: .3s;
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
    }

    .modal-content {
      border-radius: 20px;
      padding: 10px;
    }

    .btn-green {
      background: #2e7d32;
      color: white;
      border: none;
    }

    .btn-green:hover {
      background: #256428;
    }
  </style>
</head>

<body>

  <div class="hero">
    <h1 class="fw-bold mb-2">MambuRide</h1>
    <h4>Your trusted van reservation platform for Occidental Mindoro</h4>

    <div class="mt-4">
      <button class="btn btn-light px-4 py-2 me-2" data-bs-toggle="modal" data-bs-target="#signinModal">Sign In</button>
      <button class="btn btn-outline-light px-4 py-2" data-bs-toggle="modal" data-bs-target="#signupModal">Sign
        Up</button>
    </div>
  </div>

  <div class="container mt-4" style="max-width: 600px;">
    <?php if ($registered): ?>
      <div class="alert alert-success">Registration successful. Please sign in.</div>
    <?php endif; ?>

    <?php if (!empty($err)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>
  </div>

  <div class="container my-5">
    <div class="row g-4 justify-content-center">

      <div class="col-md-4">
        <div class="feature-card">
          <i class="bi bi-mouse" style="font-size:45px; color:#2e7d32;"></i>
          <h5 class="fw-bold mt-3">Easy Booking</h5>
          <p class="text-muted small">Simple reservation process in just a few clicks.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card">
          <i class="bi bi-shield-check" style="font-size:45px; color:#2e7d32;"></i>
          <h5 class="fw-bold mt-3">Trusted Drivers</h5>
          <p class="text-muted small">Verified drivers with high safety standards.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card">
          <i class="bi bi-geo-alt" style="font-size:45px; color:#2e7d32;"></i>
          <h5 class="fw-bold mt-3">Wide Coverage</h5>
          <p class="text-muted small">Serving major routes across Occidental Mindoro.</p>
        </div>
      </div>

    </div>
  </div>

  <div class="modal fade" id="signinModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h4 class="fw-bold">Sign In</h4>

        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="signin">

          <div class="mt-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mt-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mt-4 d-flex justify-content-end">
            <button class="btn btn-green px-4">Sign In</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="signupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-4">
        <h4 class="fw-bold">Create Account</h4>

        <form method="post">
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <input type="hidden" name="action" value="signup">

          <div class="mt-2">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mt-2">
            <label>Contact Number</label>
            <input type="text" name="contact" class="form-control" maxlength="11" pattern="[0-9]{11}" required>
          </div>

          <div class="mt-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mt-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mt-2">
            <label>Confirm Password</label>
            <input type="password" name="password2" class="form-control" required>
          </div>

          <div class="mt-4 d-flex justify-content-end">
            <button class="btn btn-green px-4">Create Account</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php if ($registered): ?>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        let modal = new bootstrap.Modal(document.getElementById('signinModal'));
        modal.show();
      });
    </script>
  <?php endif; ?>

</body>

</html>