<?php
// Start session or include your database connection here
session_start();
include("connection.php");
// include 'db_connection.php'; // Uncomment and set up your DB connection

// Assuming you've retrieved the street light unique_id from the URL
$unique_id = isset($_GET['unique_id']) ? $_GET['unique_id'] : 0;
// echo $unique_id;

// Fetch the details of the street light based on the ID
// This is just an example; replace it with your actual data fetching logic
// $query = "SELECT * FROM street_lights WHERE id = $streetLightId";
// $result = mysqli_query($connection, $query);
// $streetLight = mysqli_fetch_assoc($result);


$result = mysqli_query($conn,"SELECT * from control where unique_id = '$unique_id'");
$streetLight = mysqli_fetch_assoc($result);
// echo print_r($streetLight);


// Extract start and end times and split them into hours and minutes
if ($streetLight) {
  $start_time = $streetLight['start_time'];
  $end_time = $streetLight['end_time'];

  // Split start time
  list($startHour, $startMinute) = explode(':', $start_time);

  // Split end time
  list($endHour, $endMinute) = explode(':', $end_time);
} else {
  // Set default values if no data is retrieved
  $startHour = '18';
  $startMinute = '00';
  $endHour = '06';
  $endMinute = '00';
}
?>



<!DOCTYPE html>
<html lang="en"> <!--begin::Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Control</title><!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="AdminLTE v4 | Dashboard">
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="keywords" content=""><!--end::Primary Meta Tags--><!--begin::Fonts-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css"><!--end::Required Plugin(AdminLTE)--><!-- apexcharts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous"><!-- jsvectormap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous">
    <!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
    <style>


.switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 120px; /* Increased width to accommodate full text */
            height: 34px;
            text-align: center; /* Center text inside the switch */
            color: white; /* Text color */
            font-weight: bold; /* Bold text */
            line-height: 34px; /* Center text vertically */
            border-radius: 20px; /* Rounded switch */
            background-color: #ccc; /* Default background */
            transition: background-color .4s;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: transparent; /* Make the slider background transparent */
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 34px; /* Full height of the switch */
            width: 34px; /* Adjusted width of the slider */
            left: 2px;
            bottom: 0; /* Aligns the slider at the bottom */
            background-color: white;
            border-radius: 50%; /* Round slider */
            transition: .4s;
        }

        input:checked + .slider {
            background-color: #2196F3; /* Blue background when checked */
        }

        input:checked + .slider:before {
            transform: translateX(86px); /* Move slider to the right */
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
    </style>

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
                        <div class="col-sm-6">
                            <h3 class="mb-0">Control</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    control
                                </li>
                            </ol>
                        </div>
                    </div> <!--end::Row-->
                </div> <!--end::Container-->
            </div> <!--end::App Content Header--> <!--begin::App Content-->
            <div class="app-content"> <!--begin::Container-->

            <div class="container">
    <div class="col-md-6 mx-auto">
        <div class="card p-4 shadow-sm" style="border-radius: 15px; background: linear-gradient(145deg, #e6e6e6, #ffffff); box-shadow: 10px 10px 20px #bebebe, -10px -10px 20px #ffffff;">
            <h1 class="mb-4 text-center" style="font-weight: bold;">Control Street Light</h1>
            <h3 class="mb-3 text-center">Street Light ID: <span><?php echo $streetLight['unique_id'] ?></span></h3>
            <input type="hidden" name="unique_id" id="unique_id" value="<?php echo $streetLight['unique_id'] ?>">
            

            <!-- Custom Toggle Switch -->
            <div class="toggle">
  <input type="checkbox" id="btn" class="switch">
  <label for="btn">
    <span class="track">
      <span class="txt"></span>
    </span>
    <span class="thumb">|||</span>
  </label>
</div>

            <!-- Light Intensity Range -->
            <div class="form-group" style="marign-top:20px">
    <!-- <label for="lightIntensity" class="form-label" style="font-weight: bold;">Light Intensity</label> -->
    <!-- <input type="range" value="" class="form-range" id="lightIntensity" min="0" max="100" step="1" oninput="document.getElementById('intensityValue').innerHTML = this.value + '%'" style="width: 100%; height: 30px;"> -->
    <!-- <p class="text-center mt-2">Intensity: <span id="intensityValue">50%</span></p> -->
</div>


            <!-- Start Time (Hour and Minute) -->
            <div class="row mb-4">
                <div class="col-6">
                    <label for="startHour" class="form-label" style="font-weight: bold;">Start Hour</label>
                    <input type="number" class="form-control" id="startHour" min="0" max="23" value="<?php echo $startHour; ?>" placeholder="HH">
                </div>
                <div class="col-6">
                    <label for="startMinute" class="form-label" style="font-weight: bold;">Start Minute</label>
                    <input type="number" class="form-control" id="startMinute" min="0" max="59" value="<?php echo $startMinute; ?>" placeholder="MM">
                </div>
            </div>

            <!-- End Time (Hour and Minute) -->
            <div class="row mb-4">
                <div class="col-6">
                    <label for="endHour" class="form-label" style="font-weight: bold;">End Hour</label>
                    <input type="number" class="form-control" id="endHour" min="0" max="23" value="<?php echo $endHour; ?>" placeholder="HH">
                </div>
                <div class="col-6">
                    <label for="endMinute" class="form-label" style="font-weight: bold;">End Minute</label>
                    <input type="number" class="form-control" id="endMinute" min="0" max="59" value="<?php echo $endMinute; ?>" placeholder="MM">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button id="saveSettings" type="submit" class="btn btn-primary btn-lg" style="border-radius: 30px; padding: 10px 30px;">Save Settings</button>
            </div>
        </div>
    </div>
</div>

       
            </div> <!--end::App Content-->
        </main> <!--end::App Main--> <!--begin::Footer-->
       
        <style>
            .link-bg{
            background:blue;
            color:white;
            }

            @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap');

:root {
  --sz: 4vmin;  /* size */
  --on: #2eddf3; /* color on */
  --of: #68838d; /* color off */
  --tr: all 0.25s ease 0s;
}	

* {
  box-sizing: border-box;
  transition: var(--tr);
}

.toggle {
  position: relative;
  width: calc(var(--sz) * 4);
  height: calc(var(--sz) * 2);
  display: flex;
  align-items: center;
  justify-content: center;
}

input.switch {
  display: none;
}

label[for=btn] {
  position: absolute;
  width: calc(var(--sz) * 4);
  height: calc(var(--sz) * 2);
  background: linear-gradient(180deg, #888, #fff);
  border-radius: var(--sz);
  padding: calc(var(--sz) / 5);
  box-shadow: 0 0 calc(var(--sz) / 50) calc(var(--sz) / 50) #0002;
}	

#btn:checked + label[for=btn] {
  box-shadow: 
    0 calc(var(--sz) / 50) calc(var(--sz) / 5) #fff9, 
    0 0 calc(var(--sz) / 50) calc(var(--sz) / 50) #0002;
}

label[for=btn]:after {
  content: "";
  position: absolute;
  width: calc(100% - calc(calc(var(--sz) / 5) * 12));
  height: calc(100% - calc(calc(var(--sz) / 5) * 2));
  box-shadow: 0 0 calc(var(--sz) / 2) calc(var(--sz) / 10) var(--on), 0 0 calc(var(--sz) / 2) calc(var(--sz) / 10) #fff;
  border-radius: var(--sz);
  z-index: 0;
  opacity: 0;
  transition: var(--tr);
}

#btn:checked + label[for=btn]:after {
  opacity: 1;
  width: calc(100% - calc(calc(var(--sz) / 5) * 4));
}

.track {
  position: absolute;
  width: calc(calc(var(--sz) * 4) - calc(var(--sz) / 2.5));
  height: calc(calc(var(--sz) * 2) - calc(var(--sz) / 2.5));
  border-radius: var(--sz);
  overflow: hidden;
}

.track:before {
  content: "";
  position: absolute;
  width: calc(200% - calc(calc(var(--sz) * 2) - calc(var(--sz) / 3)));
  height: 100%;
  left: -50%;
  transition: var(--tr);
  background: linear-gradient(90deg, var(--on) 50%, var(--of) 50%);
}

.track:after {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  border-radius: var(--sz);
  box-shadow: 0 calc(var(--sz) / -10) calc(var(--sz) / 10) 0 #0005 inset, 0 calc(var(--sz) / 10) calc(var(--sz) / 10) 0 #0005 inset;
}

#btn:checked + label .track:before {
  left: 0%;
}

.thumb {
  position: absolute;
  width: calc(calc(var(--sz) * 2) - calc(var(--sz) / 3));
  height: calc(calc(var(--sz) * 2) - calc(var(--sz) / 3));
  top: calc(calc( var(--sz) / 10) + calc(var(--sz) / 15));
  left: calc(calc( var(--sz) / 10) + calc(var(--sz) / 15));
  background: linear-gradient(180deg, #fff, #afafaf);
  border-radius: var(--sz);
  box-shadow: 0 0 0 calc(var(--sz) / 50) #0002, 0 calc(var(--sz) / 10) calc(var(--sz) / 10) 0 #0008;
  cursor: pointer;
  font-size: calc(var(--sz) / 2);
  display: flex;
  align-items: center;
  justify-content: center;
  text-indent: calc(var(--sz) * -0.025);
  text-shadow: 
    calc(var(--sz) / -8000) calc(var(--sz) / -150) calc(var(--sz) / 50) #0008, 
    calc(var(--sz) / 150) calc(var(--sz) / 100) calc(var(--sz) / 50) #fff;
  color: #7d7c7c;
  z-index: 1;
}

#btn:checked + label .thumb {
  left: calc(calc(100% - calc(calc(var(--sz) * 2) - calc(var(--sz) / 3))) - calc(calc( var(--sz) / 10) + calc(var(--sz) / 15)));
  color: var(--on);
  background: 
    radial-gradient(circle at 7% 50%, #fff calc(var(--sz) / 50), #fff0 calc(var(--sz) / 2)),
    radial-gradient(circle at 0 50%, var(--on) 10%, #fff0 60%), 
    linear-gradient(180deg, #fff, #afafaf);
  text-shadow: 
    0 0 calc(var(--sz) / 10) var(--on), 0 0 calc(var(--sz) / 5) #fff, 
    calc(var(--sz) / -8000) calc(var(--sz) / -150) calc(var(--sz) / 50) #0008, 
    calc(var(--sz) / 150) calc(var(--sz) / 100) calc(var(--sz) / 50) #fff;
}

.thumb:before {
  content: "";
  display: block;
  width: 70%;
  height: 70%;
  background: linear-gradient(180deg, #0008, #ccc, #fff);
  position: absolute;
  z-index: -1;
  border-radius: var(--sz);
  border: calc(var(--sz) / 50) solid #ddd;
}

.txt:before, 
.txt:after {
  content: "";
  position: absolute;
  left: calc(var(--sz) / 2);
  top: 25%;
  content: "ON";
  transition: var(--tr);
  font-size: calc(var(--sz) / 1.5);
  color: #000;
  opacity: 0.4;
  text-shadow: 0px -1px 1px #000, 0px 1px 2px #fff;
}

.txt:after {
  content: "OFF";
  left: calc(100% - calc(var(--sz) / 0.625));
}

        </style>
        <!-- <script>
       function changeStatus(unique_id) {
            const isChecked = document.getElementById('toggleSwitch').checked;
            const newStatus = isChecked ? 'on' : 'off';
            const switchText = document.getElementById('switchText');

            // Update the text inside the switch based on the new status
            switchText.innerText = isChecked ? 'ON' : 'OFF';

            // AJAX request to update the status in the database
            fetch('update_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ unique_id: unique_id, status: newStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Status updated successfully!');
                } else {
                    alert('Failed to update status. Please try again.');
                }
            })
            .catch(error => console.error('Error:', error));
        }
        </script> -->

      <?php include("footer.php") ?>
      <script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script src="chart/chart_process.js"></script>
     <script src="get_recent_logs.js"></script>
     <script src="notification.js"></script>
     <script src="control.js"></script>
     

</body><!--end::Body-->

</html>