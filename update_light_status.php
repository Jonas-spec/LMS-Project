<?php
include("connection.php");

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure the path is correct for your setup

// Get data from ESP32
// $unique_id = $_POST['unique_id']; // to be made dynamic in future. in case you have more than one street light
$unique_id = 'SL12';
$intensity = $_POST['intensity'];

// Define thresholds
include("threshold.php"); // Example threshold for low intensity

if($intensity<=98){
    $status = "off";
}
else if($intensity<=$low_intensity_threshold){
    $status = "low_intensity";
}
else{
    $status = "working";
}


// retrievin the last previous status of the street_lights
//WHEN encoutered the different light status.
$result = mysqli_query($conn,"SELECT * from street_lights where (status = '$status' and unique_id = '$unique_id')  ");
// if no existing street light with the same status (this means that this is a new change of status according to the above checked if I donot want to continously update the same street light with in the range of value in that status) 
if(mysqli_num_rows($result) == 0){


// Update street light status in the database
$sql = "UPDATE street_lights 
SET intensity = '$intensity', status = '$status', last_update = NOW() 
WHERE unique_id = '$unique_id'";






if ($conn->query($sql) === TRUE) {
echo "Light status updated successfully";

// mysqli_query($conn,"UPDATE control set current_intensity = '$intensity' where unique_id = '$unique_id'");

// checking if the the street_light already existed

$query = mysqli_query($conn,"SELECT * from street_lights where unique_id='$unique_id'");
if(mysqli_num_rows($query)>0){
// Insert status and intensity into logs
    $sql = "INSERT INTO street_light_logs (unique_id, status, intensity) 
    VALUES ('$unique_id', '$status', '$intensity')";
    
    if ($conn->query($sql) !== TRUE) {
    echo "Error: " . $sql . "<br>" . $conn->error;
    }


     // Prepare notification message
 $notification_message = "Street light with ID $unique_id is now $status with intensity $intensity.";
        
 // Insert a new notification
 $notification_sql = "INSERT INTO notifications (unique_id, status, intensity, message,st_status)
                      VALUES ('$unique_id', default, '$intensity', '$notification_message','$status')";
 if ($conn->query($notification_sql) !== TRUE) {
     echo "Error inserting notification: " . $conn->error;
 }





}









} else {
echo "Error updating record: " . $conn->error;
}



// codes for sending the email 


      // Fetch location details for the Google Maps link
      $location_query = mysqli_query($conn, "SELECT latitude, longitude FROM street_lights WHERE unique_id = '$unique_id'");
      $location = mysqli_fetch_assoc($location_query);
      $latitude = $location['latitude'];
      $longitude = $location['longitude'];
 // Create the Google Maps link
 $google_maps_link = "https://www.google.com/maps?q=$latitude,$longitude";

   // Prepare email content
   $email_body = '
   <div style="width: 100%; padding: 20px; font-family: Arial, sans-serif; background-color: #f4f4f4;">
       <div style="max-width: 600px; margin: auto; background-color: #fff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); border-radius: 8px;">
           <div style="background-color: #007bff; color: #fff; padding: 20px; text-align: center;">
               <h2>Street Light Monitoring System</h2>
           </div>
           <div style="padding: 20px;">
               <h3>Light Status Update</h3>
               <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                   <tr>
                       <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Unique ID</th>
                       <td style="padding: 10px; border-bottom: 1px solid #ddd;">' . $unique_id . '</td>
                   </tr>
                   <tr>
                       <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Status</th>
                       <td style="padding: 10px; border-bottom: 1px solid #ddd;">' . ucfirst($status) . '</td>
                   </tr>
                   <tr>
                       <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Intensity</th>
                       <td style="padding: 10px; border-bottom: 1px solid #ddd;">' . $intensity . '</td>
                   </tr>
                   <tr>
                       <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Location</th>
                       <td style="padding: 10px; border-bottom: 1px solid #ddd;"><a href="' . $google_maps_link . '" target="_blank">View on Google Maps</a></td>
                   </tr>
               </table>
           </div>
           <div style="background-color: #f4f4f4; padding: 20px; text-align: center; border-top: 1px solid #ddd;">
               <p>&copy; ' . date('Y') . ' Street Light Monitoring System. All rights reserved.</p>
           </div>
       </div>
   </div>';


        // Initialize PHPMailer
        $mail = new PHPMailer(true);

        try {
            //Server settings
            $mail->isSMTP();
            $mail->SMTPDebug = 0;  // Disable SMTP debug output
            $mail->Host       = 'smtp.gmail.com';                    // Specify Gmail SMTP server
            $mail->SMTPAuth   = true;                                // Enable SMTP authentication
            $mail->Username   = 'mbonimpatheogene15@gmail.com';       // Your Gmail address
            $mail->Password   = 'etqmhcqgulntjadp';                   // App password from Gmail
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;       // Enable TLS encryption
            $mail->CharSet    = 'UTF-8';                             // Ensure the email is sent using UTF-8 encoding
            $mail->Port       = 587;                                 // TCP port for TLS

            // Recipients
            $mail->setFrom($mail->Username, 'LMS');
            $mail->addAddress('habinshutievode001@gmail.com');         // Add a recipient
            $mail->addAddress('munyacedric@gmail.com');               // Add a recipient

            // Content
            $mail->isHTML(true);
                                                 // Set email format to HTML
if($status == "working"){

    $mail->Subject = 'Street Light '.$unique_id." Worked Successfully ✅";
    $mail->Body    = $email_body;

    $query = mysqli_query($conn,"SELECT * from street_lights where unique_id='$unique_id'");
if(mysqli_num_rows($query)>0){

    // Send the email
    $mail->send();
    // Send the percentage as a response
    echo json_encode(["status" => "success", "message" => "Email sent successfully", "percentage" => $intensity]);

}

}
else{

    $mail->Subject = 'Street Light Failure Notification 💔';
    $mail->Body    = $email_body;

    // Send the email

    $query = mysqli_query($conn,"SELECT * from street_lights where unique_id='$unique_id'");
    if(mysqli_num_rows($query)>0){
    $mail->send();
    // Send the percentage as a response
    echo json_encode(["status" => "success", "message" => "Email sent successfully", "percentage" => $intensity]);

    }

}

          

            
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"]);
        }



// codes for email ends here
    



}
else{
    echo "Still in range of 0 - ".$low_intensity_threshold." of status $status\nNow intensity : ".$intensity." No status to change";
}

// if the street is new (after doing its registration)

$result = mysqli_query($conn,"SELECT * from street_lights where  status = 'new' and unique_id = '$unique_id' ");

if(mysqli_num_rows($result) ==1){


     // Update street light status in the database
     $sql = "UPDATE street_lights 
     SET intensity = '$intensity', status = '$status', last_update = NOW() 
     WHERE unique_id = '$unique_id'";
     mysqli_query($conn,"UPDATE control set current_intensity = '$intensity' where unique_id = '$unique_id'");

     
     if ($conn->query($sql) === TRUE) {
     echo "Light status updated successfully";
     
     // Insert status and intensity into logs
     $sql = "INSERT INTO street_light_logs (unique_id, status, intensity) 
     VALUES ('$unique_id', '$status', '$intensity')";
     
     if ($conn->query($sql) !== TRUE) {
     echo "Error: " . $sql . "<br>" . $conn->error;
     }

        // Insert a new notification for the new street light
        $notification_sql = "INSERT INTO notifications (unique_id, status, intensity, message,st_status)
                             VALUES ('$unique_id', default, '$intensity', 'New street light registered with status $status','$status')";
        if ($conn->query($notification_sql) !== TRUE) {
            echo "Error inserting notification: " . $conn->error;
        }


     
     } else {
     echo "Error updating record: " . $conn->error;
     }


}



$conn->close();
?>
