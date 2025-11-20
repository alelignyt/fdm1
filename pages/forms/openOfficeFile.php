<!DOCTYPE html>
<html>
<head>

     <title><?php include "title.html"?> </title>
    <meta charset="utf-8">


</head>
<body>


<?php 

include "db.php";
// Get the ID and sanitize it
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Use a prepared statement to prevent SQL injection
$query = "select file from officefile where id=?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
$rec = mysqli_fetch_assoc($data);

// Check if a file was found
if ($rec) {
    $file = $rec['file'];
    $filepath = "ScannedFile/" . basename($file);

    // Check if the file exists on the server
    if (file_exists($filepath)) {
        // Clear any previous output buffering
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        // Header content type
        header("Content-type: application/pdf");
        header('Content-Disposition: inline; filename="' . basename($filepath) . '"');

        // Send the file to the browser
        readfile($filepath);
        
    } else {
        echo "Error: File not found on server.";
    }
} else {
    echo "Error: Record not found in database.";
}

// Close the statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

</body>
</html>