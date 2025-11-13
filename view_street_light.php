<?php 
session_start();
if(!isset($_SESSION['email'])){
echo "<script>window.location.href='login.php'</script>";
}

 ?>
<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>VIEW</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="">
    <meta name="author" content="ColorlibHQ">
    <meta name="description" content="">
    <meta name="keywords" content=""><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css"><!--end::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet" />

    

</head> <!--end::Head--> <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->
        <!-- Loader container -->
        <div class="loader-container">
        <div class="loader"></div>
    </div>
    <div class="app-wrapper" id="app-wrapper"> <!--begin::Header-->
 <?php include("nav.php") ?>

        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-12">
                            <h3 class="mb-0"> Street Lights</h3>
                        </div>
                        <div class="col-12">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Street Lights
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-12">
                          

                        <div class="card mb-4">
    <div class="card-header">
        <div class="row mb-3 align-items-center">
            <!-- Status Filter Dropdown with Icon -->
            <div class="col-md-6">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle w-100" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-filter"></i> Filter Options
                    </button>
                    <div class="dropdown-menu w-100 p-3" aria-labelledby="filterDropdown">
                        <!-- Status Filter -->
                        <div class="mb-3">
                            <label for="statusFilter" class="form-label"><i class="fas fa-list"></i> Status</label>
                            <select id="statusFilter" class="form-control select2-container">
                                <option value="">All</option>
                                <option value="new">New</option>
                                <option value="off">Off</option>
                                <option value="low_intensity">Low Intensity</option>
                            </select>
                            <style>
                                .select2-container {
    width: 300px !important;
    border:1px solid black;
}

                            </style>
                        </div>
                        
                        <!-- Intensity Range Filter -->
                        <div>
                            <label for="intensityRange" class="form-label"><i class="fas fa-tachometer-alt"></i> Intensity Range</label>
                            <input type="range" id="intensityRange" class="form-range" min="0" max="100" step="1" value="100" oninput="document.getElementById('rangeValue').innerText = this.value;">
                            <span>Current Intensity: <span id="rangeValue">100</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- /.card-header -->

    <div class="card-body">
        <table id="example" class="display table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pole Number</th>
                    <th>Unique ID</th>
                    <th>Status</th>
                    <th>Intensity</th>
                    <th>Model</th>
                    <th>Location</th> <!-- New column for the location -->
                    <th>Control</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be dynamically populated -->
            </tbody>
        </table>
    </div> <!-- /.card-body -->

    <div class="card-footer clearfix">
        <!-- Footer content (if needed) -->
    </div>
</div> <!-- /.card -->




                           
                        </div> <!-- /.col -->
                 
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->
        <?php include("footer.php") ?>
        <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
        <script src="filtering.js"> </script>

  
</div>
</body><!--end::Body-->

</html>