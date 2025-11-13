<?php
// Manually set the timezone to Africa/Kigali
date_default_timezone_set('Africa/Kigali');
echo "PHP Timezone: " . date_default_timezone_get() . "<br>";
echo "Current time: " . date("Y-m-d H:i:s") . "<br>";
?>
