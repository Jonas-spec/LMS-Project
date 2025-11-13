<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truncate Tables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Truncate Tables in Database</h1>
        <p class="text-center">Click the button below to truncate the specified tables in the database.</p>
        <form action="" method="post" class="text-center">
            <button type="submit" class="btn btn-danger">Truncate Tables</button>
        </form>
    </div>

    <?php
// Database connection details
$host = "localhost";
$username = "root"; // Replace with your database username
$password = "";     // Replace with your database password
$database = "lms";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Connect to the database
    $conn = new mysqli($host, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Tables to truncate
    $tables = ['control', 'notifications', 'street_light_logs', 'street_lights'];

    // Start transaction
    $conn->begin_transaction();

    try {
        // Truncate each table
        foreach ($tables as $table) {
            $sql = "TRUNCATE TABLE `$table`";
            if (!$conn->query($sql)) {
                throw new Exception("Error truncating table $table: " . $conn->error);
            }
        }

        // Commit transaction
        $conn->commit();
        $message = "All specified tables have been truncated successfully.";
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        $message = "An error occurred: " . $e->getMessage();
    }

    // Close the connection
    $conn->close();

    // Display a message
    echo "<script>alert('$message'); window.location.href='truncate.php';</script>";
}
?>

</body>
</html>
