<?php
require_once 'connection.php';
session_start();

function clean($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$email = isset($_GET['email']) ? $_GET['email'] : (isset($_POST['email']) ? $_POST['email'] : '');
$token = isset($_GET['token']) ? $_GET['token'] : (isset($_POST['token']) ? $_POST['token'] : '');

$error = '';
$info = '';
$valid = false;

if ($email && $token) {
    $stmt = $conn->prepare('SELECT id, expires_at FROM password_resets WHERE email = ? AND token = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('ss', $email, $token);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            if (strtotime($row['expires_at']) >= time()) {
                $valid = true;
            } else {
                $error = 'Reset link has expired. Please request a new one.';
            }
        } else {
            $error = 'Invalid reset link.';
        }
        $stmt->close();
    } else {
        $error = 'Server error.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'], $_POST['password_confirmation']) && $email && $token) {
    if ($_POST['password'] !== $_POST['password_confirmation']) {
        $error = 'Passwords do not match.';
        $valid = true; // keep form visible
    } elseif (strlen($_POST['password']) < 4) {
        $error = 'Password must be at least 4 characters.';
        $valid = true;
    } else {
        // Re-validate token
        $stmt = $conn->prepare('SELECT id, expires_at FROM password_resets WHERE email = ? AND token = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('ss', $email, $token);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && ($row = $res->fetch_assoc())) {
                if (strtotime($row['expires_at']) >= time()) {
                    // Update user password (keeping MD5 to match current schema)
                    $newHash = md5($_POST['password']);
                    $up = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
                    if ($up) {
                        $up->bind_param('ss', $newHash, $email);
                        $up->execute();
                        $up->close();
                        // Delete used tokens
                        $del = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
                        if ($del) { $del->bind_param('s', $email); $del->execute(); $del->close(); }
                        $info = 'Password has been reset successfully. You can now sign in.';
                        $valid = false; // hide form
                    } else {
                        $error = 'Could not update password.';
                        $valid = true;
                    }
                } else {
                    $error = 'Invalid or expired reset link.';
                    $valid = false;
                }
            } else {
                $error = 'Invalid or expired reset link.';
                $valid = false;
            }
            $stmt->close();
        } else {
            $error = 'Server error.';
            $valid = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
</head>
<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Choose a new password</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo clean($error); ?></div>
                <?php endif; ?>
                <?php if ($info): ?>
                    <div class="alert alert-success" role="alert"><?php echo clean($info); ?></div>
                <?php endif; ?>

                <?php if ($valid): ?>
                <form action="resetpassword.php" method="post">
                    <input type="hidden" name="email" value="<?php echo clean($email); ?>">
                    <input type="hidden" name="token" value="<?php echo clean($token); ?>">
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="New Password" required>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        <div class="input-group-text"><span class="bi bi-lock"></span></div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <a href="login.php" class="btn btn-outline-secondary w-100">Back to Login</a>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                        </div>
                    </div>
                </form>
                <?php else: ?>
                    <div class="text-center">
                        <a href="forgotpassword.php" class="btn btn-primary">Request New Link</a>
                        <a href="login.php" class="btn btn-outline-secondary">Back to Login</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="js/adminlte.js"></script>
</body>
</html>
