<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php include "title.html"?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
<link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
<link rel="stylesheet" href="../../dist/css/adminlte.min.css">
<script src="./EthDate/dist/zemen.min.js"></script>
<script type="text/javascript" src="js/today.js"></script>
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
<section class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<center><h1>Export to Different File Formats</h1></center>
</div>
</div>
</div></section>
<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card">
<div class="card-body">
<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Office</th>
<th>Department</th>
<th>Category</th>
<th>Year</th>
<th>Shelf</th>
<th>Row</th>
<th>Box-file Label</th>
<th>File content</th>
<th>Remark</th>
</tr>
</thead>
<tbody>
<?php
include "db.php";
$i = 1;
// Fetch data from officefile table
$query = "select * from officefile where status = '1' && disposed='0' order by id desc";
$result = $conn->query($query);
if ($result->num_rows > 0) {
while($rec = $result->fetch_assoc()) {
$officeID = $rec['officeId'];
$catID = $rec['catId'];
$depID = $rec['departmentId'];
// Prepare and execute a query to get office name
$stmt_office = $conn->prepare("select officeName from office where id = ?");
$stmt_office->bind_param("i", $officeID);
$stmt_office->execute();
$result_office = $stmt_office->get_result();
$officeRow = $result_office->fetch_assoc();
// Prepare and execute a query to get category name
$stmt_cat = $conn->prepare("select catname from category where id = ?");
$stmt_cat->bind_param("i", $catID);
$stmt_cat->execute();
$result_cat = $stmt_cat->get_result();
$catRow = $result_cat->fetch_assoc();
// Prepare and execute a query to get department name
$stmt_dep = $conn->prepare("select department from department where id = ?");
$stmt_dep->bind_param("i", $depID);
$stmt_dep->execute();
$result_dep = $stmt_dep->get_result();
$depRow = $result_dep->fetch_assoc();
?>
<tr>
<td><?php echo $i; ?></td>
<td><?php echo htmlspecialchars($officeRow['officeName']); ?></td>
<td><?php echo htmlspecialchars($depRow['department']); ?></td>
<td><?php echo htmlspecialchars($catRow['catname']); ?></td>
<td><?php echo htmlspecialchars($rec['year']); ?></td>
<td><?php echo htmlspecialchars($rec['shelf']); ?></td>
<td><?php echo htmlspecialchars($rec['row']); ?></td>
<td><?php echo htmlspecialchars($rec['BoxFileLabel']); ?></td>
<td><?php echo htmlspecialchars($rec['fileContent']); ?></td>
<td><?php echo htmlspecialchars($rec['remark']); ?></td>
</tr>
<?php
$i++;
}
}
$conn->close();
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