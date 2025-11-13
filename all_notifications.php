<?php
// Connect to the database
include("connection.php");


session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}










?>

<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title> | All Notifications</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="AdminLTE v4 | Dashboard">
    <meta name="author" content="ColorlibHQ">
    <meta name="description" content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS.">
    <meta name="keywords" content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"><!--end::Primary Meta Tags-->
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="css/adminlte.css">
    
    <!-- ApexCharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css">
    
    <!-- jsvectormap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css">

    <!-- SweetAlert CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<!-- IziToast CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>

</head> <!--end::Head-->

<!--begin::Body-->
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
    <div class="app-wrapper"> 
        <!--begin::Header-->
        <?php include("nav.php") ?>

        <main class="app-main">
            <!--begin::App Content Header-->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">All Notifications</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">All Notifications</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div> 
            <!--end::App Content Header-->
            
            <!--begin::App Content-->
            <div class="app-content">
                <div class="container-fluid">
                    <!-- Card for Notifications Table -->
                    <div class="card shadow-sm border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title">All Notifications</h5>
                        </div>
                        <div class="card-body">
                            <?php 
                        // If logged in, continue with the page


// Fetch all notifications
$query = "SELECT * FROM notifications ORDER BY created_at DESC";
$result = $conn->query($query);

// Close the database connection

?>
                            <!-- Notifications Table -->
                            <table id="notificationsTable" class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Message</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0): ?>
                                        <?php $count = 1; ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <th scope="row"><?= $count++; ?></th>
                                                <td><?= htmlspecialchars($row['message']); ?></td>
                                                <td>
                                                    <?php
                                                    // Define badge class based on status
                                                    $statusClass = '';
                                                    switch ($row['st_status']) {
                                                        case 'off':
                                                            $statusClass = 'bg-danger'; // Light grey for "off"
                                                            break;
                                                        case 'low_intensity':
                                                            $statusClass = 'bg-warning'; // Yellow for "low intensity"
                                                            break;
                                                        case 'working':
                                                            $statusClass = 'bg-success'; // Green for "working"
                                                            break;
                                                        default:
                                                            $statusClass = 'bg-danger'; // Red for unknown status
                                                    }
                                                    ?>
                                                    <span class="badge <?= $statusClass ?>">
                                                        <?= htmlspecialchars($row['st_status']); ?>
                                                    </span>
                                                </td>
                                                <td><?= date('F j, Y, g:i a', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <a href="notification_details.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-eye"></i> View
                                                    </a>
                                                    <button class="btn btn-danger btn-sm delete-btn" data-id="<?= $row['id']; ?>">
        <i class="bi bi-trash"></i> Delete
    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No notifications available.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Back Button -->
                    <a href="index.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
                </div>
            </div>
            <!--end::App Content-->
        </main>

        <!--begin::Footer-->
        <style>
            .link-bg{
                background: blue;
                color: white;
            }
        </style>
        <?php include("footer.php") ?>
    </div>
    
    <!--begin::Required Scripts-->

    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- <script src="chart/chart_process.js"></script> -->
    
    <!-- Recent logs and notifications -->
    <script src="get_recent_logs.js"></script>
    <script src="notification.js"></script>
    <script src="delete_notification.js"></script>
    
    <script>
        // Initialize DataTable on the notifications table
        $(document).ready(function () {
            $('#notificationsTable').DataTable();
        });
    </script>
    <!--end::Required Scripts-->
</body> <!--end::Body-->

</html>
