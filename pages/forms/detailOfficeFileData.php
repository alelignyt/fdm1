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
<a href="index.html" class="brand-link">
<span class="brand-text font-weight-light">EPSA Hawassa</span>
</a>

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
<h1 class="card-title" style="margin-left: 15%">Detail of Shelf File Data (Meta data)</h1>

</div>

<?php
require_once "db.php";

$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

$stmt_file = mysqli_prepare($conn, "select * from officefile where id=?");
mysqli_stmt_bind_param($stmt_file, "i", $id);
mysqli_stmt_execute($stmt_file);
$data = mysqli_stmt_get_result($stmt_file);
$rec = mysqli_fetch_array($data);
mysqli_stmt_close($stmt_file);

$officeID = $rec['officeId'];
$stmt_office = mysqli_prepare($conn, "select * from office where id=?");
mysqli_stmt_bind_param($stmt_office, "i", $officeID);
mysqli_stmt_execute($stmt_office);
$office = mysqli_stmt_get_result($stmt_office);
$officeRow = mysqli_fetch_array($office);
mysqli_stmt_close($stmt_office);

$label = $rec['BoxFileLabel'];
$stmt_detail = mysqli_prepare($conn, "select * from officefilelog where id=?");
mysqli_stmt_bind_param($stmt_detail, "i", $id);
mysqli_stmt_execute($stmt_detail);
$detail = mysqli_stmt_get_result($stmt_detail);
mysqli_stmt_close($stmt_detail);

$rp = $rec['rp'];
$stmt_user = mysqli_prepare($conn, "select * from users where un=?");
mysqli_stmt_bind_param($stmt_user, "s", $rp);
mysqli_stmt_execute($stmt_user);
$qr = mysqli_stmt_get_result($stmt_user);
$rrp = mysqli_fetch_array($qr);
mysqli_stmt_close($stmt_user);
?>


<table id="example1" class="table table-bordered table-striped">

<tbody>
<tr>
<td>Parameter</td>
<td>Detail</td>
</tr>

<tr>
<td>Office</td>
<td><?php echo htmlspecialchars($officeRow['officeName']);?></td>
</tr>

<tr>
<td>Box-File Label</td>
<td><?php echo htmlspecialchars($rec['BoxFileLabel']) ;?></td>
</tr>

<tr>
<td>Created By</td>
<td> <?php echo htmlspecialchars($rrp['fn']). " ".htmlspecialchars($rrp['sn']); ?> </td>

</tr>

<tr>
<td>Number of Pages</td>
<?php
$scan = $rec['file'];
if ($scan=='0') {
?>
<td>0</td>
<?php
}
else
{
?>
<td>
<?php 
$path = "ScannedFile/".htmlspecialchars($rec['file']);

if (file_exists($path)) {
$pdftext = file_get_contents($path);
$num = preg_match_all("/\/Page\W/", $pdftext, $dummy);
echo $num;
} else {
echo "File not found";
}

?>
</td>
<?php
}
?>


</tr>

<tr>
<td>Date Created</td>
<td><?php echo htmlspecialchars($rec['date']) ;?></td>
</tr>

<tr>

<tr>
<td>Remark</td>
<td><?php echo htmlspecialchars($rec['remark']) ;?></td>
</tr>

<tr>

<td colspan="2" style="text-align: center;">Editing History (From Orginal to Recent)</td>

</tr>
<?php
if ($detail) { // Check if the result set is valid
while($det = mysqli_fetch_array($detail)) {
$rp2 = $det['updater'];

$stmt_updater = mysqli_prepare($conn, "select * from users where un=?");
mysqli_stmt_bind_param($stmt_updater, "s", $rp2);
mysqli_stmt_execute($stmt_updater);
$qr2 = mysqli_stmt_get_result($stmt_updater);
$rrp2 = mysqli_fetch_array($qr2);
mysqli_stmt_close($stmt_updater);

$officeID2 = $rec['officeId']; 
$stmt_office2 = mysqli_prepare($conn, "select * from office where id=?");
mysqli_stmt_bind_param($stmt_office2, "i", $officeID2);
mysqli_stmt_execute($stmt_office2);
$office2 = mysqli_stmt_get_result($stmt_office2);
$officeRow2 = mysqli_fetch_array($office2);
mysqli_stmt_close($stmt_office2);
?>
<tr>
<td>Office</td>
<td><?php echo htmlspecialchars($officeRow2['officeName'])."/".htmlspecialchars($officeRow2['officeNumber']) ;?></td>
</tr>
<tr>
<td>Editing History</td>
<td><?php echo htmlspecialchars($det['editingDetail']) ;?></td>
</tr>

<tr>
<td>Date of Update</td>
<td><?php echo htmlspecialchars($det['dateofUpdate']) ;?></td>
</tr>
<tr>
<td>Updater</td>
<td> <?php echo htmlspecialchars($rrp2['fn']). " ".htmlspecialchars($rrp2['sn']); ?> </td>
</tr>
<?php
}
}
?>
</tbody>

</table>
<a href="manageFile.php" ><button type="submit" name="sub" class="btn btn-primary">Back</button></a>


</div>
</div>



<div class="col-md-6">

</div>
</div>
</div></section>

<section class="content">
<div class="container-fluid">
<div class="row">
</div>
</div></section>
</div>
<footer class="main-footer">
<?php include "../../footer.html"; ?>
</footer>

<aside class="control-sidebar control-sidebar-dark">
</aside>
</div>
<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
<script src="../../dist/js/demo.js"></script>
<script src="../../plugins/select2/js/select2.full.min.js"></script>

<script>
$(function () {
bsCustomFileInput.init();
$('.select2').select2()
//Initialize Select2 Elements
$('.select2bs4').select2({
theme: 'bootstrap4'
})
});
</script>
</body>
</html>