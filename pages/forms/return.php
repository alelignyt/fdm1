<?php
// Include the database connection file
require_once "db.php";

// Get the ID from the request and sanitize it
// Use intval() to ensure the ID is an integer to prevent SQL injection
$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

// Update the database using a prepared statement for security
$qry = "UPDATE officefile SET docrelease='0' WHERE id=?";
$stmt = mysqli_prepare($conn, $qry);

// Check if the statement was prepared successfully
if ($stmt) {
    // Bind the ID parameter to the statement
    mysqli_stmt_bind_param($stmt, "i", $id);

    // Execute the statement
    $res = mysqli_stmt_execute($stmt);

    // Check if the query was successful
    if ($res) {
        header("location:manageFile.php");
        exit(); // It's a good practice to exit after a header redirect
    } else {
        // Display an error message if the query failed
        ?>
        <script type="text/javascript">
            alert("Unable to delete! Error: <?php echo mysqli_error($conn); ?>");
            window.location.href = "manageFile.php";
        </script>
        <?php
    }

    // Close the statement
    mysqli_stmt_close($stmt);
} else {
    // Display an error if the statement could not be prepared
    ?>
    <script type="text/javascript">
        alert("Error in preparing query: <?php echo mysqli_error($conn); ?>");
        window.location.href = "manageFile.php";
    </script>
    <?php
}

// Close the database connection (assuming it's not needed elsewhere)
// if (isset($conn) && $conn) {
//     mysqli_close($conn);
// }
?>