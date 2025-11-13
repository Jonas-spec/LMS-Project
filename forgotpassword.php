<?php
require_once 'connection.php';
session_start();

function ensure_password_resets_table($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS password_resets (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(191) NOT NULL,
        token VARCHAR(255) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at DATETIME NOT NULL,
        INDEX idx_email (email),
        INDEX idx_token (token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    $conn->query($sql);
}

ensure_password_resets_table($conn);

$info = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    if ($email === '') {
        $error = 'Email is required';
    } else {
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows === 1) {
                $token = bin2hex(random_bytes(32));
                $expires = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
                $created = (new DateTime('now'))->format('Y-m-d H:i:s');
                $del = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
                if ($del) { $del->bind_param('s', $email); $del->execute(); $del->close(); }
                $ins = $conn->prepare('INSERT INTO password_resets (email, token, expires_at, created_at) VALUES (?, ?, ?, ?)');
                if ($ins) {
                    $ins->bind_param('ssss', $email, $token, $expires, $created);
                    $ins->execute();
                    $ins->close();
                    $link = sprintf('%sresetpassword.php?email=%s&token=%s', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/', urlencode($email), urlencode($token));
                    $base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
                    $info = 'Password reset link: ' . $base . $link;
                } else {
                    $error = 'Could not create reset token';
                }
            } else {
                $info = 'If that email exists, a reset link has been generated.';
            }
            $stmt->close();
        } else {
            $error = 'Server error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
</head>
<body class="login-page bg-body-secondary">
    <div class="login-box">
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Reset your password</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <?php if ($info): ?>
                    <div class="alert alert-info" role="alert"><?php echo htmlspecialchars($info, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <form action="forgotpassword.php" method="post">
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <a href="login.php" class="btn btn-outline-secondary w-100">Back to Login</a>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <script src="js/adminlte.js"></script>
</body>
</html>
