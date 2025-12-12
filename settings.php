<?php
require_once __DIR__ . '/functions.php';
require_login();
$user = current_user();
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token'] ?? ''))
        $errors[] = 'Invalid CSRF';
    else {
        if (isset($_POST['update_profile'])) {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $contact = trim($_POST['contact'] ?? '');
            if (!$name || !$email)
                $errors[] = 'Name and email required';
            if (empty($errors)) {
                $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, contact_number = ? WHERE id = ?');
                try {
                    $stmt->execute([$name, $email, $contact, $user['id']]);
                    $success = 'Profile updated';
                    $_SESSION['user_id'] = $user['id'];
                } catch (Exception $e) {
                    $errors[] = 'Email might be taken';
                }
            }
        } elseif (isset($_POST['change_pass'])) {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $new2 = $_POST['new_password2'] ?? '';
            if (!$current || !$new || $new !== $new2)
                $errors[] = 'Password error';
            if (empty($errors)) {
                $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ?');
                $stmt->execute([$user['id']]);
                $row = $stmt->fetch();
                if (!password_verify($current, $row['password_hash']))
                    $errors[] = 'Current password incorrect';
                else {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $u = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                    $u->execute([$hash, $user['id']]);
                    $success = 'Password changed';
                }
            }
        }
    }
    $user = current_user();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Settings — MambuRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui;
            background: #f4fef4;
            color: #0f172a;
        }

        .hero {
            background: linear-gradient(135deg, #2e7d32, #66bb6a);
            color: white;
            padding: 40px 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
        }

        .card-soft {
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
            padding: 20px;
            margin-bottom: 20px;
        }

        .btn-green {
            background: #2e7d32;
            color: white;
            border: none;
        }

        .btn-green:hover {
            background: #256428;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            border: none;
        }

        .btn-warning:hover {
            background: #b45309;
        }

        .required {
            color: #dc2626;
        }

        label {
            font-weight: 600;
        }

        .alert {
            border-radius: 12px;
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
    </style>
</head>

<body>

    <a href="landing.php" class="btn btn-green mt-3 d-inline-flex align-items-center">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>

    <div class="container py-5">


        <div class="hero">
            <h3 class="fw-bold">Hello, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</h3>
            <p>Manage your profile and account settings below.</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger"><?= htmlspecialchars(implode("\n", $errors)) ?></div>
        <?php endif; ?>

        <div class="card card-soft">
            <h5 class="mb-3">Update Profile</h5>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="update_profile" value="1">

                <div class="mb-3">
                    <label>Name <span class="required">*</span></label>
                    <input name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>">
                </div>

                <div class="mb-3">
                    <label>Email <span class="required">*</span></label>
                    <input name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
                </div>

                <div class="mb-3">
                    <label>Contact</label>
                    <input name="contact" class="form-control" value="<?= htmlspecialchars($user['contact_number']) ?>">
                </div>

                <button class="btn btn-green">Save Profile</button>
            </form>
        </div>

        <div class="card card-soft">
            <h5 class="mb-3">Change Password</h5>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                <input type="hidden" name="change_pass" value="1">

                <div class="mb-3">
                    <label>Current Password <span class="required">*</span></label>
                    <input name="current_password" type="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label>New Password <span class="required">*</span></label>
                    <input name="new_password" type="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Confirm New Password <span class="required">*</span></label>
                    <input name="new_password2" type="password" class="form-control">
                </div>

                <button class="btn btn-warning">Change Password</button>
            </form>
        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>