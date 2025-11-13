<?php
session_start();
include 'db_connection.php'; // Include the database connection file

// Initialize variables
$login_error = "";
$login_success = false;
$attempt_limit = 3;
$disable_time = 300; // 5 minutes in seconds

// Check if user has exceeded the attempt limit
if (isset($_SESSION['attempts']) && $_SESSION['attempts'] >= $attempt_limit) {
    if (time() - $_SESSION['last_attempt_time'] < $disable_time) {
        $remaining_time = $disable_time - (time() - $_SESSION['last_attempt_time']);
    } else {
        // Reset attempts after 5 minutes
        unset($_SESSION['attempts']);
        unset($_SESSION['last_attempt_time']);
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email'], $_POST['password'])) {
        $email = $_POST['email'];
        $password = md5($_POST['password']); // Encrypt password using MD5

        // Only proceed if the user hasn't reached the max attempts
        if (!isset($_SESSION['attempts']) || $_SESSION['attempts'] < $attempt_limit) {
            // Query the database to check if the email exists
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if user exists and password matches
            if ($result->num_rows > 0) {
                $login_success = true;
                unset($_SESSION['attempts']); // Clear attempts on success
            } else {
                // Incorrect email or password
                $login_error = "Incorrect email or password.";
                $_SESSION['attempts'] = isset($_SESSION['attempts']) ? $_SESSION['attempts'] + 1 : 1;
                $_SESSION['last_attempt_time'] = time();
            }

            $stmt->close();
        } else {
            $login_error = "Maximum attempts reached. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body login-card-body">
                <p class="login-box-msg">Sign in to start your session</p>

                <!-- Check if login is disabled -->
                <?php if (isset($remaining_time)): ?>
                    <p class="text-danger">Login disabled! Try again in <span id="countdown"><?= ceil($remaining_time / 60) ?> minutes</span>.</p>
                    <script>
                        let timeLeft = <?= $remaining_time ?>;
                        const countdown = document.getElementById('countdown');

                        const interval = setInterval(() => {
                            timeLeft--;
                            countdown.innerText = Math.ceil(timeLeft / 60) + " minutes";
                            if (timeLeft <= 0) {
                                clearInterval(interval);
                                location.reload();
                            }
                        }, 1000);
                    </script>
                <?php endif; ?>

                <!-- Login Form -->
                <form action="login.php" method="post" <?= isset($remaining_time) ? 'style="pointer-events:none;"' : '' ?>>
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                        <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    </div>

                    <!-- Remember Me -->
                    <div class="row">
                        <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">Remember Me</label>
                            </div>
                        </div>
                        <!-- Sign In Button -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100" <?= isset($remaining_time) ? 'disabled' : '' ?>>Sign In</button>
                        </div>
                    </div>
                </form>

                <!-- Social Auth Links -->
                <div class="social-auth-links text-center mb-3 mt-3">
                    <p>- OR -</p>
                    <a href="#" class="btn btn-primary"><i class="bi bi-facebook me-2"></i> Sign in using Facebook</a>
                    <a href="#" class="btn btn-danger"><i class="bi bi-google me-2"></i> Sign in using Google</a>
                </div>

                <p class="mb-1"><a href="#">I forgot my password</a></p>
                <p class="mb-0"><a href="#">Register a new membership</a></p>
            </div>
        </div>
    </div>

    <!-- SweetAlert Success/Error -->
    <?php if ($login_success): ?>
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Successfully logged in!',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    <?php elseif (!empty($login_error)): ?>
        <script>
            Swal.fire({
                position: 'top-end',
                icon: 'error',
                title: '<?= $login_error ?>',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    <?php endif; ?>
</body>
</html>
