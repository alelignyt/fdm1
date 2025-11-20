<?php
require_once "db.php";

$id = isset($_REQUEST['id']) ? mysqli_real_escape_string($conn, $_REQUEST['id']) : "0";

// Use a prepared statement to securely delete the record
$query = "DELETE FROM category WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);

// 'i' specifies the variable type as integer
mysqli_stmt_bind_param($stmt, "i", $id);

// Execute the statement
$res = mysqli_stmt_execute($stmt);

if ($res) {
    header("location: manageCategory.php");
    exit(); // Always exit after a header redirect
} else {
?>
<script type="text/javascript">
    alert("Unable to delete!");
    window.location.replace("manageCategory.php"); // Redirect back
</script>
<?php
}

// Close the statement
mysqli_stmt_close($stmt);

// Close the database connection
mysqli_close($conn);
?>