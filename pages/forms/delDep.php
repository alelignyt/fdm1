<?php
// Include the database connection file
require_once "db.php";

// Get the 'id' from the request, default to 0 if not set
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

// Check for a valid database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the DELETE statement to prevent SQL injection
$stmt = $conn->prepare("DELETE FROM department WHERE id = ?");

// Bind the parameter and execute the statement
$stmt->bind_param("i", $id);
$res = $stmt->execute();

// Check if the deletion was successful
if ($res) {
    // Redirect to the departments page on success
    header("location: departments.php");
    exit(); // Always call exit() after a header redirect
} else {
    // Display an alert if the deletion failed
    echo "<script type='text/javascript'>
            alert('Unable to delete!');
          </script>";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>