<?php 
include("connection.php"); 

session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// If logged in, continue with the page

?>


<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>ADD ST LIGHT</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="AdminLTE 4 | General Form Elements">
    <meta name="author" content="ColorlibHQ">
    <meta name="description" content="">
    <meta name="keywords" content=""><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css"><!--end::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head> <!--end::Head--> <!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary"> <!--begin::App Wrapper-->

      <!-- Loader container -->
      <div class="loader-container">
        <div class="loader"></div>
    </div>
    

<?php


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO street_lights (pole_number, unique_id, latitude, longitude, model, status) VALUES (?, ?, ?, ?, ?, default)");
    $stmt->bind_param("ssdds", $pole_number, $unique_id, $latitude, $longitude, $model);

    // Set parameters
    $pole_number = $_POST['pole_number'];
     // to be used in future by dynamically
    // $unique_id = $_POST['unique_id'];
    $unique_id = 'SL12';
    $latitude = $_POST['lattitude'];
    $longitude = $_POST['longitude'];
    $model = $_POST['model'];
    
        // inserting the new street light in  the table of contorl

        $query= mysqli_query($conn,"INSERT INTO `control` (`unique_id`, `current_intensity`, `new_intensity`, `start_time`, `end_time`, `switch`) VALUES ('$unique_id', default, default, default, default, default);");

        if($query){
        //  echo "the light control  is inserted succesfully";
        } 
        else{
         echo "failed! the light control is not inserted succesfully";
        } 
    // Execute query
    if ($stmt->execute()) {
        echo "<script>window.onload = function(){ iziToast.success({ title: 'Success', message: 'Data inserted successfully!' }); }</script>";
    } else {
        echo "<script>window.onload = function(){ iziToast.error({ title: 'Error', message: 'Error inserting data!' }); }</script>";
    }

    $stmt->close();
    $conn->close();
}
?>




    <div class="app-wrapper" id="app-wrapper"> <!--begin::Header-->
      <?php include("nav.php")  ?>
        <main class="app-main"> <!--begin::App Content Header-->
            <div class="app-content-header"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Add New Street Light</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                New Street Light
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->
                <div class="container-fluid"> <!--begin::Row-->
                    <div class="row g-4"> <!--begin::Col-->
                      <!--end::Col--> <!--begin::Col-->
                 
                        <div class="col-md-12"> <!--begin::Different Height-->
                             <!--begin::Form Validation-->
                            <div class="card card-primary card-outline mb-4"> <!--begin::Header-->
                                <div class="card-header">
                                    <div class="card-title">New Street Light</div>
                                </div> <!--end::Header--> <!--begin::Form-->
                                <form method="post" action="" class="needs-validation" novalidate> <!--begin::Body-->
                                    <div class="card-body"> <!--begin::Row-->
                                        <div class="row g-3"> <!--begin::Col-->
                                            <div class="col-md-6"> <label for="validationCustom01" class="form-label">Pole Number</label> <input type="text" name="pole_number" class="form-control" id="validationCustom01" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <!-- <div class="col-md-6"> 
                                                <label for="validationCustom02" class="form-label">Unique Id</label> <input type="text"  name="unique_id" class="form-control" id="validationCustom02" value="" required>
                                                <div class="valid-feedback">Looks good!</div>
                                            </div>  -->
                                            <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-6"> <label for="validationCustom05" class="form-label">Model</label> <input name="model" type="text" class="form-control" id="validationCustom05" required>
                                                <div class="invalid-feedback">
                                                    Please provide a valid zip.
                                                </div>
                                            </div> 

                                            <div class="col-md-6"> <label for="validationCustomUsername" class="form-label">Lattitude</label>
                                                <div class="input-group has-validation"> <input type="float" name="lattitude" class="form-control" id="validationCustomUsername" aria-describedby="inputGroupPrepend" required>
                                                    <div class="invalid-feedback">
                                                        Please choose a username.
                                                    </div>
                                                </div>
                
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <div class="col-md-6"> <label for="validationCustom03" class="form-label">longitude</label> <input type="float" name="longitude" class="form-control" id="validationCustom03" required>
                                                <div class="invalid-feedback">
                                                    Please provide a valid city.
                                                </div>
                                            </div> <!--end::Col--> <!--begin::Col-->
                                            <!-- <div class="col-md-6"> <label for="validationCustom04" class="form-label"></label> <select class="form-select" id="validationCustom04" required>
                                                    <option selected disabled value="">Choose...</option>
                                                    <option>...</option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a valid state.
                                                </div>
                                            </div> -->
                                             <!--end::Col--> <!--begin::Col-->
                                        
                                            <!--end::Col--> <!--begin::Col-->
                                            <!-- <div class="col-12">
                                                <div class="form-check"> <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required> <label class="form-check-label" for="invalidCheck">
                                                        Agree to terms and conditions
                                                    </label>
                                                    <div class="invalid-feedback">
                                                        You must agree before submitting.
                                                    </div>
                                                </div>
                                            </div>  -->
                                            <!--end::Col-->
                                        </div> <!--end::Row-->
                                    </div> <!--end::Body--> <!--begin::Footer-->
                                    <div class="card-footer"> <button class="btn text-white" style="background-color:#0d6efd" type="submit">Submit form</button> </div> <!--end::Footer-->
                                </form>
                                
                                <!--end::Form--> <!--begin::JavaScript-->
                                <script>
                                    // Example starter JavaScript for disabling form submissions if there are invalid fields
                                    (() => {
                                        "use strict";

                                        // Fetch all the forms we want to apply custom Bootstrap validation styles to
                                        const forms =
                                            document.querySelectorAll(".needs-validation");

                                        // Loop over them and prevent submission
                                        Array.from(forms).forEach((form) => {
                                            form.addEventListener(
                                                "submit",
                                                (event) => {
                                                    if (!form.checkValidity()) {
                                                        event.preventDefault();
                                                        event.stopPropagation();
                                                    }

                                                    form.classList.add("was-validated");
                                                },
                                                false
                                            );
                                        });
                                    })();
                                    
                                </script> <!--end::JavaScript-->
                            </div> <!--end::Form Validation-->
                        </div> <!--end::Col-->
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->

        <?php include("footer.php") ?>
</body><!--end::Body-->




<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>





</html>