<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php include "title.html"?> </title>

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
<center><h1>Manage File</h1></center>
</div>
</div>
</div>
</section>

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card">
<div class="card-body">
<div class="row mb-3">
<div class="col-md-4">
<label for="departmentFilter">Filter by Department:</label>
<select id="departmentFilter" class="form-control" onchange="applyFilters()">
<option value="">All Departments</option>
<?php
include "db.php";
$query_dep = "SELECT * FROM department ORDER BY department ASC";
$result_dep = mysqli_query($conn, $query_dep);
while ($row_dep = mysqli_fetch_assoc($result_dep)) {
    echo "<option value='" . htmlspecialchars($row_dep['id']) . "'>" . htmlspecialchars($row_dep['department']) . "</option>";
}
?>
</select>
</div>
<div class="col-md-4">
<label for="categoryFilter">Filter by Category:</label>
<select id="categoryFilter" class="form-control" onchange="applyFilters()">
<option value="">All Categories</option>
<?php
$query_cat = "SELECT * FROM category ORDER BY catname ASC";
$result_cat = mysqli_query($conn, $query_cat);
while ($row_cat = mysqli_fetch_assoc($result_cat)) {
    echo "<option value='" . htmlspecialchars($row_cat['id']) . "'>" . htmlspecialchars($row_cat['catname']) . "</option>";
}
?>
</select>
</div>
<div class="col-md-4">
<label for="yearFilter">Filter by Year:</label>
<select id="yearFilter" class="form-control" onchange="applyFilters()">
<option value="">All Years</option>
<?php
$query_year = "SELECT DISTINCT year FROM officefile ORDER BY year DESC";
$result_year = mysqli_query($conn, $query_year);
while ($row_year = mysqli_fetch_assoc($result_year)) {
    echo "<option value='" . htmlspecialchars($row_year['year']) . "'>" . htmlspecialchars($row_year['year']) . "</option>";
}
?>
</select>
</div>
</div>

<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
<th>#</th>
<th>Office</th>
<th>Shelf Number</th>
<th>Row Number</th>
<th>Box-file Label</th>
<th>Department</th>
<th>Category</th>
<th>Year</th>
<th>File content</th>
<th>Remark</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
// Retrieve filter values from URL parameters
$departmentFilter = isset($_GET['department']) ? intval($_GET['department']) : '';
$categoryFilter = isset($_GET['category']) ? intval($_GET['category']) : '';
$yearFilter = isset($_GET['year']) ? intval($_GET['year']) : '';

// Build the SQL query with filters
$query = "SELECT * FROM officefile WHERE status = 1 AND disposed = 0";
$params = [];
$types = "";

if (!empty($departmentFilter)) {
    $query .= " AND departmentId = ?";
    $params[] = $departmentFilter;
    $types .= "i";
}
if (!empty($categoryFilter)) {
    $query .= " AND catId = ?";
    $params[] = $categoryFilter;
    $types .= "i";
}
if (!empty($yearFilter)) {
    $query .= " AND year = ?";
    $params[] = $yearFilter;
    $types .= "i";
}

$query .= " ORDER BY id DESC";

$i = 1;
$user = $_SESSION["user"];
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$data = $stmt->get_result();

if ($data) {
    while ($rec = mysqli_fetch_array($data)) {
        $officeID = $rec['officeId'];
        $catID = $rec['catId'];
        $depID = $rec['departmentId'];
        $userID = $rec['rp'];

        $office_stmt = $conn->prepare("SELECT * FROM office WHERE id=?");
        $office_stmt->bind_param("i", $officeID);
        $office_stmt->execute();
        $officeResult = $office_stmt->get_result();
        $officeRow = $officeResult->fetch_assoc();
        $office_stmt->close();
        
        $cat_stmt = $conn->prepare("SELECT * FROM category WHERE id=?");
        $cat_stmt->bind_param("i", $catID);
        $cat_stmt->execute();
        $catResult = $cat_stmt->get_result();
        $catRow = $catResult->fetch_assoc();
        $cat_stmt->close();

        $dep_stmt = $conn->prepare("SELECT * FROM department WHERE id=?");
        $dep_stmt->bind_param("i", $depID);
        $dep_stmt->execute();
        $depResult = $dep_stmt->get_result();
        $depRow = $depResult->fetch_assoc();
        $dep_stmt->close();
        
        $user_stmt = $conn->prepare("SELECT * FROM users WHERE un=?");
        $user_stmt->bind_param("s", $userID);
        $user_stmt->execute();
        $userResult = $user_stmt->get_result();
        $urr = $userResult->fetch_assoc();
        $user_stmt->close();

        $scan = $rec['file'];
        if ($scan == '0') {
            $scan = 'ስካን ያልተደረገ፣';
        } else {
            $scan = 'ስካን የተደረገ፣';
        }
?>
<tr title="ይህ ፋይል:- <?php echo htmlspecialchars($scan);?> ቢሮ: <?php echo htmlspecialchars($officeRow['officeName'])?>፣ ሸልፍ: <?php echo htmlspecialchars($rec['shelf'])?>፣ ረድፍ: <?php echo htmlspecialchars($rec['row'])?> ፣ ቦክስ ፋይል: <?php echo htmlspecialchars($rec['BoxFileLabel'])?> ውስጥ የሚገኝ ሲሆን፤ በ <?php echo htmlspecialchars($urr['fn']." ".$urr['sn'])?> መረጃው ተመዝግቧል::">
<td> <?php echo $i; ?> </td>
<td> <?php echo htmlspecialchars($officeRow['officeName'])?> </td>
<td> <?php echo htmlspecialchars($rec['shelf']); ?> </td>
<td> <?php echo htmlspecialchars($rec['row']); ?> </td>
<td> <?php echo htmlspecialchars($rec['BoxFileLabel']); ?> </td>
<td> <?php echo htmlspecialchars($depRow['department']); ?> </td>
<td> <?php echo htmlspecialchars($catRow['catname']); ?> </td>
<td> <?php echo htmlspecialchars($rec['year']); ?> </td>
<td> <?php echo htmlspecialchars($rec['fileContent']); ?> </td>
<td> <?php echo htmlspecialchars($rec['remark']); ?> </td>
<td>
<div class="btn-group">
<button type="button" class="btn btn-default">Action</button>
<button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
<span class="sr-only">Toggle Dropdown</span>
</button>
<?php
$user = $_SESSION["user"];
if ($user == $rec['rp'] || $user == 'admin') {
?>
<div class="dropdown-menu" role="menu">
<a class="dropdown-item" href="editOfficeFileData.php?id=<?php echo htmlspecialchars($rec['id']); ?>"> <span title="Edit this row"> <i class="fas fa-edit"></i> Edit</span></a>

<?php
$scan = $rec['file'];
if ($scan != '0') {
?>
<a class='dropdown-item' href="openOfficeFile.php?id=<?php echo htmlspecialchars($rec['id']); ?>" target="_blank"> <i class='fa fa-eye'></i> View PDF</a>
<?php
} else {
?>
<a class='dropdown-item' href="uploadFile.php?id=<?php echo htmlspecialchars($rec['id']); ?>" > <i class='fa fa-eye'></i> Upload File</a>
<?php
}
?>

<?php
if ($rec['docrelease'] == 1) {
?>
<a class="dropdown-item" href="return.php?id=<?php echo htmlspecialchars($rec['id']); ?>"> <span title="Edit this row"> <i class='far fa-folder-open' style='font-size:20px'></i> Return</span></a>
<?php
}

if ($rec['docrelease'] == 0) {
?>
<a class="dropdown-item" href="releaseForm.php?id=<?php echo htmlspecialchars($rec['id']); ?>"> <span title="Edit this row"> <i class='far fa-folder-open' style='font-size:20px'></i> Release</span></a>
<?php
}
?>

<a class="dropdown-item" href="detailOfficeFileData.php?id=<?php echo htmlspecialchars($rec['id']); ?>"> <span title="Edit this row"> <i class="fa fa-info-circle"></i> Detail</span></a>

<a class="dropdown-item" href="disposalForm.php?id=<?php echo htmlspecialchars($rec['id']); ?>"> <span title="Edit this row"> <i class="fa fa-shopping-cart" style="font-size:20px;color:red"></i> Dispose</span></a>

<a class="dropdown-item" onClick="return confirm('Sure to delete!')" href="deleteOfficeFileData.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><span title="Delete this row" style="color: red"><i style='font-size:15px' class='fas'>&#xf2ed;</i> Delete</span></a>
</div>
<?php
}
?>
</div>
</td>
</tr>
<?php
$i++;
    }
} else {
    echo "<tr><td colspan='11'>Error fetching data: " . $conn->error . "</td></tr>";
}
mysqli_close($conn);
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

// JavaScript to handle the filters
function applyFilters() {
    var department = document.getElementById('departmentFilter').value;
    var category = document.getElementById('categoryFilter').value;
    var year = document.getElementById('yearFilter').value;

    var url = "manageFile.php?";
    if (department) {
        url += "department=" + department + "&";
    }
    if (category) {
        url += "category=" + category + "&";
    }
    if (year) {
        url += "year=" + year;
    }

    // Redirect to the new URL with filters
    window.location.href = url;
}

// Set the dropdowns to the current filter values on page load
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const department = urlParams.get('department');
    const category = urlParams.get('category');
    const year = urlParams.get('year');
    
    if (department) {
        document.getElementById('departmentFilter').value = department;
    }
    if (category) {
        document.getElementById('categoryFilter').value = category;
    }
    if (year) {
        document.getElementById('yearFilter').value = year;
    }
}
</script>
</body>
</html>