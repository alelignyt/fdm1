<?php
// Include the database connection file.
// Assumes that db.php establishes a mysqli connection and stores it in the variable $conn.
require_once "db.php";

// Sanitize the ID from the request to prevent SQL injection.
// intval() is used to ensure the ID is an integer.
$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

// Use a prepared statement to securely update the database.
$qry = "UPDATE officefile SET status='0' WHERE id=?";

// Prepare the statement.
$stmt = mysqli_prepare($conn, $qry);

if ($stmt) {
    // Bind the ID parameter to the statement.
    // 'i' specifies that the parameter is an integer.
    mysqli_stmt_bind_param($stmt, "i", $id);

    // Execute the prepared statement.
    $res = mysqli_stmt_execute($stmt);

    // Check if the query was successful.
    if ($res) {
        // Redirect to manageFile.php on success.
        header("location:manageFile.php");
        // It's a good practice to exit() after a header redirect.
        exit(); 
    } else {
        // Display a more specific error message if the query failed.
        ?>
        <script type="text/javascript">
            alert("Unable to update! Error: <?php echo mysqli_error($conn); ?>");
        </script>
        <?php
    }
    // Close the prepared statement.
    mysqli_stmt_close($stmt);
} else {
    // Handle the case where the statement could not be prepared.
    ?>
    <script type="text/javascript">
        alert("Error preparing the query: <?php echo mysqli_error($conn); ?>");
    </script>
    <?php
}

// Close the database connection if it is open.
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>