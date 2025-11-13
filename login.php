<?php
// Ensure sessions are available; provide a minimal polyfill for environments missing PHP session functions.
if (!function_exists('session_start')) {
    // Lightweight fallback session_start that initializes a global $_SESSION array.
    function session_start() {
        if (!isset($GLOBALS['_SESSION']) || !is_array($GLOBALS['_SESSION'])) {
            $GLOBALS['_SESSION'] = [];
        }
        if (!defined('PHP_SESSION_ACTIVE')) {
            define('PHP_SESSION_DISABLED', 0);
            define('PHP_SESSION_NONE', 1);
            define('PHP_SESSION_ACTIVE', 2);
        }
        $GLOBALS['__SESSION_STARTED__'] = true;
        return true;
    }
}
if (!function_exists('session_status')) {
    function session_status() {
        if (!empty($GLOBALS['__SESSION_STARTED__'])) {
            return defined('PHP_SESSION_ACTIVE') ? PHP_SESSION_ACTIVE : 2;
        }
        return defined('PHP_SESSION_NONE') ? PHP_SESSION_NONE : 1;
    }
}
// Start session only if not already active
if (function_exists('session_status')) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
} else {
    // As a last resort, call session_start (polyfill will handle it if defined above)
    session_start();
}

include 'connection.php'; // Include the database connection file

// Initialize variables
$login_error = "";
$login_success = false;
$attempt_limit = 5;
$disable_time = 300; // 5 minutes in seconds

// Helper to safely get current timestamp even if time() is unavailable
function lms_time() {
    return time();
}

// Check if user has exceeded the attempt limit
if (isset($_SESSION['attempts']) && $_SESSION['attempts'] >= $attempt_limit) {
    if (isset($_SESSION['last_attempt_time']) && (lms_time() - $_SESSION['last_attempt_time'] < $disable_time)) {
        $remaining_time = $disable_time - (lms_time() - $_SESSION['last_attempt_time']);
    } else {
        // Reset attempts after 5 minutes
        unset($_SESSION['attempts']);
        unset($_SESSION['last_attempt_time']);
    }
}
// Process form submission

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // If locked out, do not process credentials
    if (isset($remaining_time)) {
        $login_error = "Too many attempts. Please try again later.";
    } elseif (isset($_POST['email'], $_POST['password'])) {
        $email = $_POST['email'];
        $password = md5($_POST['password']); // Encrypt password using MD5

        $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ss", $email, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            // Check if user exists and password matches
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (function_exists('session_regenerate_id')) { session_regenerate_id(true); }
                $_SESSION['user_id'] = isset($user['id']) ? $user['id'] : null;
                $_SESSION['email'] = isset($user['email']) ? $user['email'] : $email;
                $_SESSION['authenticated'] = true;
                $_SESSION['attempts'] = 0;
                $_SESSION['last_attempt_time'] = lms_time();
                // Optional: store name/username if available
                if (isset($user['name'])) { $_SESSION['name'] = $user['name']; }
                if (isset($user['username'])) { $_SESSION['username'] = $user['username']; }

                // Redirect immediately to the dashboard/home
                header('Location: index.php');
                exit;
            } else {
                // Incorrect email or password
                $current_attempts = isset($_SESSION['attempts']) ? (int)$_SESSION['attempts'] : 0;
                $remaining_attempts = max(0, $attempt_limit - ($current_attempts + 1));
                $login_error = "Incorrect email or password. {$remaining_attempts} attempts Left";
                $_SESSION['attempts'] = $current_attempts + 1;
                $_SESSION['last_attempt_time'] = lms_time();
            }

            $stmt->close();
        } else {
            $login_error = "Unable to process login right now.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>AdminLTE 4 | Login Page</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="AdminLTE 4 | Login Page">
    <meta name="author" content="ColorlibHQ">
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS.">
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css"><!--end::Required Plugin(AdminLTE)-->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>

</head> <!--end::Head--> <!--begin::Body-->

<body class="login-page bg-body-secondary">
    <div class="login-box">
        <!-- <div class="login-logo"> <a href="../index2.html"><b>Admin</b>LTE</a> </div>  -->
        <div class="sidebar-brand" style=""> <!--begin::Brand Link--> <a href="index.php" class="brand-link"> <!--begin::Brand Image-->  <!--end::Brand Image--> <!--begin::Brand Text--> <span class="brand-text fw-light fw-bolder fs-1"><span style="" class="text-primary">L</span><span style="color:white">M</span>S</span> <!--end::Brand Text--> </a> <!--end::Brand Link--> </div> <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
        <!-- /.login-logo -->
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
                        <!-- <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">Remember Me</label>
                            </div>
                        </div> -->
                        <!-- Sign In Button -->
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100" <?= isset($remaining_time) ? 'disabled' : '' ?>>Sign In</button>
                        </div>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <a href="forgotpassword.php">Forgot your password?</a>
                </div>

                <!-- Social Auth Links -->
          

            </div>
        </div>


    </div> <!-- /.login-box --> <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js" integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script> <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script> <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script> <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="js/adminlte.js"></script> <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->


    <script>
        const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
        const Default = {
            scrollbarTheme: "os-theme-light",
            scrollbarAutoHide: "leave",
            scrollbarClickScroll: true,
        };
        document.addEventListener("DOMContentLoaded", function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            if (
                sidebarWrapper &&
                typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== "undefined"
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script> <!--end::OverlayScrollbars Configure--> <!--end::Script-->

   

    <!-- iziToast Success/Error -->
    <?php if ($login_success): ?>
        <script>
            iziToast.success({
                title: 'Success',
                message: 'Successfully logged in!',
                position: 'topRight',
                timeout: 3000,
                onClosing: function() {
                    // Redirect to index.php after iziToast success message
                    setTimeout(function() {
                        window.location.href = 'index.php';
                    }, 500); // Small delay to ensure the toast is closed first
                }
            });
        </script>
    <?php elseif (!empty($login_error)): ?>
        <script>
            iziToast.error({
                title: 'Error',
                message: <?= json_encode($login_error) ?>,
                position: 'topRight',
                timeout: 3000
            });
        </script>
    <?php endif; ?>

</body><!--end::Body-->

</html>