<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php include "title.html"?> </title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="../../dist/css/adminlte.min.css">
<script src="./EthDate/dist/zemen.min.js"></script>
<script type="text/javascript" src="js/today.js"></script>
<script src="js/printDiv.js"></script>
<script type="text/javascript" src="js/sweetalert.min.js"></script>
<style>
@media print { @page { margin: 0; }
body { margin: 1.6cm; } }
</style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
<?php include "navbar/navigationBarForAdmin.php" ?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
<?php include "brand.html" ?>
<div class="sidebar">
<div class="form-inline">
<div class="input-group" data-widget="sidebar-search">
<input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
<div class="input-group-append">
<button class="btn btn-sidebar">
<i class="fas fa-search fa-fw"></i>
</button>
</div>
</div>
</div>
<nav class="mt-2">
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
<li class="nav-item menu-open">
<a href="../../index.php" class="nav-link active">
<i class="nav-icon fas fa-tachometer-alt"></i>
<p>
Home
</p>
</a>
</li>
<?php include "LSMenu/lsmenu1.html" ?>
</ul>
</nav>
</div>
</aside>
<div class="content-wrapper">
<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-12">
<div class="card card-primary" >
<div class="card-header">
<h1 class="card-title" style="margin-left: 15%">Filter by Document Category</h1>
<div class="float-right d-none d-sm-inline-block">
</div>
</div>
<form method="post" action="###" id="m2">
<div class="card-body">
<div class="form-group">
<label style="float: left;">Select Category&nbsp;&nbsp;&nbsp;</label>
<select id="category" class="form-control select2" name="category" style="width:40%;float: left;" required>
<?php
require_once "db.php";
$res7 = mysqli_query($conn, "SELECT * FROM category");
while ($row7 = mysqli_fetch_assoc($res7)) {
?>
<option><?php echo htmlspecialchars($row7['catname']); ?></option>
<?php
}
?>
</select>
<button type="submit" name="sub" style="float: left;" class="btn btn-primary">Filter</button>
</div>
</div>
</form>
<?php
if (isset($_POST['sub'])) {
$cat_name = mysqli_real_escape_string($conn, $_POST['category']);
$query_cat_id = "SELECT id FROM category WHERE catname = ?";
$stmt_cat_id = mysqli_prepare($conn, $query_cat_id);
mysqli_stmt_bind_param($stmt_cat_id, "s", $cat_name);
mysqli_stmt_execute($stmt_cat_id);
$result_cat_id = mysqli_stmt_get_result($stmt_cat_id);
$cat_row = mysqli_fetch_assoc($result_cat_id);
$cat_id = $cat_row['id'] ?? 0;
mysqli_stmt_close($stmt_cat_id);
?>
<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Office Name/Number</th>
<th>Category</th>
<th>Year</th>
<th>Shelf Label</th>
<th>Row</th>
<th>Rack/Locker Label</th>
<th>Box-file Label</th>
<th>File content</th>
<th>Remark</th>
</tr>
</thead>
<tbody>
<?php
$i = 1;
$query = "SELECT * FROM officefile WHERE status = '1' AND catId = ? ORDER BY id DESC";
$stmt_officefile = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt_officefile, "i", $cat_id);
mysqli_stmt_execute($stmt_officefile);
$data = mysqli_stmt_get_result($stmt_officefile);
while ($rec = mysqli_fetch_assoc($data)) {
$bfl = htmlspecialchars($rec['BoxFileLabel']);
$bf = explode('/', $bfl, 3);
$shelfLabel = isset($bf[0]) ? $bf[0] : '';
$rackLabel = isset($bf[1]) ? $bf[1] : '';
$officeID = $rec['officeId'];
$office_query = "SELECT officeName, officeNumber FROM office WHERE id = ?";
$stmt_office = mysqli_prepare($conn, $office_query);
mysqli_stmt_bind_param($stmt_office, "i", $officeID);
mysqli_stmt_execute($stmt_office);
$office_result = mysqli_stmt_get_result($stmt_office);
$officeRow = mysqli_fetch_assoc($office_result);
mysqli_stmt_close($stmt_office);
$catID = $rec['catId'];
$category_query = "SELECT catname FROM category WHERE id = ?";
$stmt_category = mysqli_prepare($conn, $category_query);
mysqli_stmt_bind_param($stmt_category, "i", $catID);
mysqli_stmt_execute($stmt_category);
$cat_result = mysqli_stmt_get_result($stmt_category);
$catRow = mysqli_fetch_assoc($cat_result);
mysqli_stmt_close($stmt_category);
$row_num = $rec['row'];
$sup = '';
if ($row_num == 1) {
$sup = "st";
} else if ($row_num == 2) {
$sup = "nd";
} else if ($row_num == 3) {
$sup = "rd";
} else {
$sup = "th";
}
?>
<tr>
<td> <?php echo $i; ?> </td>
<td> <?php echo htmlspecialchars($officeRow['officeName']) . "/" . htmlspecialchars($officeRow['officeNumber']); ?> </td>
<td> <?php echo htmlspecialchars($catRow['catname']); ?> </td>
<td> <?php echo htmlspecialchars($rec['year']); ?> </td>
<td> <?php echo $shelfLabel; ?> </td>
<td>
<?php
if ($row_num == 0) {
echo "Ground";
} else {
echo htmlspecialchars($row_num);
if ($sup) {
echo "<sup>" . $sup . "</sup>";
}
}
?>
</td>
<td> <?php echo $rackLabel; ?> </td>
<td> <?php echo htmlspecialchars($rec['BoxFileLabel']); ?> </td>
<td> <?php echo htmlspecialchars($rec['fileContent']); ?> </td>
<td> <?php echo htmlspecialchars($rec['remark']); ?> </td>
</tr>
<?php
$i++;
}
mysqli_stmt_close($stmt_officefile);
}
?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</section>
</div>
<footer class="main-footer">
<?php include "../../footer.html"; ?>
</footer>
<aside class="control-sidebar control-sidebar-dark">
</aside>
</div>
<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
<script src="../../dist/js/demo.js"></script>
<script>
$(function () {
$("#example1").DataTable({
"responsive": true, "lengthChange": false, "autoWidth": false,
"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
}).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
$('#example2').DataTable({
"paging": true,
"lengthChange": false,
"searching": false,
"ordering": true,
"info": true,
"autoWidth": false,
"responsive": true,
});
});
</script>
</body>
</html>