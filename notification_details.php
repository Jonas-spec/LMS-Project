<?php
// Connect to the database
include("connection.php");
session_start();

// Fetch notification details based on the ID
if (isset($_GET['id'])) {
    $notification_id = $_GET['id'];

    // Fetch the notification from the database
    $query = "SELECT * FROM notifications WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $notification_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notification = $result->fetch_assoc();

    // Close the statement

} else {
    // Redirect if no ID is provided
    header("Location: all_notifications.php");
    exit;
}

// Close the database connection

?>

<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Notification Details</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Notification Details">
    <meta name="author" content="Your Name">
    <meta name="description" content="Details of the notification.">
    <meta name="keywords" content="notification, details, admin dashboard"><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css"><!--end::Required Plugin(AdminLTE)-->
</head> <!--end::Head--> <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
    <div class="app-wrapper"> <!--begin::Header-->
        
     <?php include("nav.php") ?>

        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Notification Details</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="all_notifications.php">Notifications</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Details
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid">
                <div class="card shadow-sm border-primary">
    <div class="card-header bg-primary text-white">
        <h5 class="card-title">Notification Information</h5>
    </div>
    <?php 
$notification_id = $notification['id'];
$result = mysqli_query($conn,"SELECT * from notifications inner join street_lights on notifications.unique_id=street_lights.unique_id where notifications.id = '$notification_id' ");
if(mysqli_num_rows($result)>0){
    $street_light_info = mysqli_fetch_array($result);
}


?>
       
    <div class="card-body">
        <?php if (!empty($notification)): ?>
            <div class="mb-3 border-bottom pb-2">
                <h5 class="message">
                    <i class="bi bi-bell-fill"></i> 
                    <?= htmlspecialchars($notification['message'] ?? 'Message not available') ?>
                </h5>

                <p class="mb-2 border-bottom">
                    <strong>Unique Id:</strong> 
                    <span class="text-muted">
                        <?= isset($notification['unique_id']) ? $notification['unique_id'] : 'Date not available' ?>
                    </span>
                </p>
                <p class="mb-2 border-bottom">
                    <strong>Model:</strong> 
                    <span class="text-muted">
                        <?= isset($street_light_info['model']) ? $street_light_info['model'] : 'Date not available' ?>
                    </span>
                </p>
                <p class="mb-2 border-bottom">
                    <strong>intensity:</strong> 
                    <span class="text-muted">
                        <?= isset($notification['intensity']) ? $notification['intensity'] : 'Data not available' ?>
                    </span>
                </p>
                <p class="mb-2 border-bottom">
                    <strong>Status:</strong> 
                    <?php
                    // Determine the badge class based on the status
                    $statusClass = '';
                    switch ($notification['st_status']) {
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
                        <?= htmlspecialchars($notification['st_status'] ?? 'Status not available') ?>
                    </span>
                </p>

         <p class="mb-2 border-bottom">
                    <strong>Location</strong> 
                    <span class="text-muted">
                        <?php
                        if( isset( $street_light_info['longitude'])){
                            $latitude= $street_light_info['latitude'];
                            $longitude= $street_light_info['longitude'];
                           echo  "<a href=https://www.google.com/maps?q=$latitude,$longitude  target=_blank>View Location</a>";
                           
                        }
                     
                        
                        ?>

                    </span>
                </p>
                <p class="mb-2">
                    <strong>Date:</strong> 
                    <span class="text-muted">
                        <?= isset($notification['created_at']) ? date('F j, Y, g:i a', strtotime($notification['created_at'])) : 'Date not available' ?>
                    </span>
                </p>
            </div>
        <?php else: ?>
            <p class="text-muted">No notifications available.</p>
        <?php endif; ?>
    </div>
</div>



                    <a href="all_notifications.php" class="btn btn-secondary mt-3">Back to Notifications</a>
                </div> <!--end::Container-->
            </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->
       
      <?php include("footer.php") ?>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script src="chart/chart_process.js"></script>
      <script src="get_recent_logs.js"></script>
      <script src="notification.js"></script>
</body><!--end::Body-->

</html>
