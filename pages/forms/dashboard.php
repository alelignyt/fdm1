<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?php include "title.html" ?>
</title>
<?php
// Include the new mysqli database connection file
include 'db.php';
// Fetch data using mysqli
$res = $conn->query("SELECT * FROM officefile WHERE file != '0'");
$scannedCount = $res->num_rows;
$res2 = $conn->query("SELECT * FROM officefile WHERE file = '0'");
$notScannedCount = $res2->num_rows;
// Total row count from officefile table
$totalRowsQuery = $conn->query("SELECT COUNT(*) as total_rows FROM officefile");
$totalRowsResult = $totalRowsQuery->fetch_assoc();
$totalRows = $totalRowsResult['total_rows'];
$totalBoxFiles = 1820; // Your provided total
$encodingProgressPercentage = ($totalRows / $totalBoxFiles) * 100;
$encodingProgressValue = round($encodingProgressPercentage);
// Ensure $totalRows is not zero to prevent division by zero error
$scanProgressPercentage = ($totalRows > 0) ? ($scannedCount / $totalRows) * 100 : 0;
$scanProgressValue = round($scanProgressPercentage);
// Fetch distinct rp and their counts
$rpQuery = $conn->query("SELECT rp, COUNT(*) as count FROM officefile GROUP BY rp");
$rpLabels = [];
$rpCounts = [];
while ($row = $rpQuery->fetch_assoc()) {
$rpLabels[] = $row['rp'];
$rpCounts[] = $row['count'];
}
$totalRpFiles = array_sum($rpCounts);
// Fetch category names and their counts by joining tables
$categoryQuery = $conn->query("
SELECT c.catname, COUNT(of.catId) as count
FROM officefile of
JOIN category c ON of.catId = c.id
GROUP BY c.catname
");
$categoryLabels = [];
$categoryCounts = [];
while ($row = $categoryQuery->fetch_assoc()) {
$categoryLabels[] = $row['catname'];
$categoryCounts[] = $row['count'];
}
$totalCategoryFiles = array_sum($categoryCounts);
// Fetch unique years and their counts
$yearQuery = $conn->query("SELECT year, COUNT(*) as count FROM officefile GROUP BY year ORDER BY year");
$yearLabels = [];
$yearCounts = [];
while ($row = $yearQuery->fetch_assoc()) {
$yearLabels[] = $row['year'];
$yearCounts[] = $row['count'];
}
$totalYearFiles = array_sum($yearCounts);
// Close the database connection
$conn->close();
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="../../dist/css/adminlte.min.css">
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
<a href="##this" class="nav-link active">
<i class="nav-icon fas fa-tachometer-alt"></i>
<p>Dashboard</p>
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
<div></div>
</div>
</div>
</section>
<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-md-6">
<div class="card">
<div class="card-header">
<h3 class="card-title">Data Encoding Progress</h3>
</div>
<div class="card-body">
<div class="progress">
<div class="progress-bar bg-primary progress-bar-striped" id="encodingProgress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="1820" style="width: <?php echo $encodingProgressValue; ?>%">
<span id="progressPercentage"><?php echo $encodingProgressValue; ?>%</span>
</div>
</div>
<p class="mt-2">Total Box Files: 1820</p>
</div>
</div>
</div>
<div class="col-md-6">
<div class="card">
<div class="card-header">
<h3 class="card-title">Scan Status Progress</h3>
</div>
<div class="card-body">
<div class="progress">
<div class="progress-bar bg-success progress-bar-striped" id="scanProgress" role="progressbar" aria-valuenow="<?php echo $scannedCount; ?>" aria-valuemin="0" aria-valuemax="<?php echo $totalRows; ?>" style="width: <?php echo $scanProgressPercentage; ?>%">
<span id="scanPercentage"><?php echo round($scanProgressPercentage); ?>%</span>
</div>
</div>
<p class="mt-2">Total Encoded Files: <?php echo $totalRows; ?></p>
</div>
</div>
</div>
<div class="col-md-6" style="float: left;">
<div class="card card-warning">
<div class="card-header">
<h3 class="card-title">Scanned vs. Not Scanned Box Files</h3>
<div class="card-tools">
<select class="form-control" id="scannedNotScannedToggle">
<option value="value">N</option>
<option value="percentage">%</option>
</select>
</div>
</div>
<div class="card-body">
<div class="chart">
<canvas id="scannedNotScannedChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>
</div>
</div>
</div>
<div class="col-md-6" style="float: right;">
<div class="card card-success">
<div class="card-header">
<h3 class="card-title">File Arranger Distribution</h3>
<div class="card-tools">
<select class="form-control" id="fileArrangerToggle">
<option value="value">N</option>
<option value="percentage">%</option>
</select>
</div>
</div>
<div class="card-body">
<div class="chart">
<canvas id="fileArrangerChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>
</div>
</div>
</div>
<div class="col-md-6" style="float: left;">
<div class="card card-info">
<div class="card-header">
<h3 class="card-title">Number of Box Files Per File Category</h3>
<div class="card-tools">
<select class="form-control" id="fileCategoryToggle">
<option value="value">N</option>
<option value="percentage">%</option>
</select>
</div>
</div>
<div class="card-body">
<div class="chart">
<canvas id="fileCategoryChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>
</div>
</div>
</div>
<div class="col-md-6" style="float: right;">
<div class="card card-primary">
<div class="card-header">
<h3 class="card-title">Number of Box Files Per Year</h3>
<div class="card-tools">
<select class="form-control" id="fileYearToggle">
<option value="value">N</option>
<option value="percentage">%</option>
</select>
</div>
</div>
<div class="card-body">
<div class="chart">
<canvas id="fileYearChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
</div>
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
</div>
<script src="../../plugins/jquery/jquery.min.js"></script>
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.1.0/dist/chart.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script src="../../dist/js/adminlte.min.js"></script>
<script>
$(function () {
//-------------
//- ENCODING PROGRESS BAR -
//-------------
var encodingProgressBar = document.getElementById('encodingProgress');
var encodingProgressPercentageSpan = document.getElementById('progressPercentage');
var encodingProgressValue = <?php echo $encodingProgressValue; ?>;
encodingProgressBar.style.width = encodingProgressValue + '%';
encodingProgressBar.setAttribute('aria-valuenow', encodingProgressValue);
encodingProgressBar.setAttribute('aria-valuemax', 100); // Assuming percentage, so max is 100
encodingProgressPercentageSpan.innerText = encodingProgressValue + '%';
//-------------
//- SCAN PROGRESS BAR -
//-------------
var scanProgressBar = document.getElementById('scanProgress');
var scanPercentageSpan = document.getElementById('scanPercentage');
var scanProgressValue = <?php echo $scanProgressValue; ?>;
var totalRows = <?php echo $totalRows; ?>;
var scannedCount = <?php echo $scannedCount; ?>;
scanProgressBar.style.width = scanProgressValue + '%';
scanProgressBar.setAttribute('aria-valuenow', scannedCount);
scanProgressBar.setAttribute('aria-valuemax', totalRows);
scanPercentageSpan.innerText = scanProgressValue + '%';
// Function to update chart data labels
function updateChartDataLabels(chart, displayPercentage, total) {
chart.options.plugins.datalabels.formatter = function (value, context) {
if (displayPercentage && total > 0) {
return Math.round((value / total) * 100) + '%';
}
return value;
};
chart.update();
}
//-------------
//- BAR CHART - Scanned vs. Not Scanned Box Files
//-------------
var scannedNotScannedChartCanvas = $('#scannedNotScannedChart').get(0).getContext('2d');
var scannedNotScannedChart = new Chart(scannedNotScannedChartCanvas, {
type: 'bar',
data: {
labels: ['Scanned', 'Not Scanned'],
datasets: [
{
label: 'Number of Box Files',
backgroundColor: ['#3CB371', '#FF8C00'],
borderColor: ['#28a745', '#dc3545'],
data: [<?php echo $scannedCount; ?>, <?php echo $notScannedCount; ?>]
}
]
},
options: {
responsive: true,
maintainAspectRatio: false,
plugins: {
datalabels: {
anchor: 'end',
align: 'top',
formatter: Math.round,
font: {
weight: 'bold',
size: 12
}
}
},
scales: {
y: {
beginAtZero: true
}
}
},
plugins: [ChartDataLabels]
});
$('#scannedNotScannedToggle').on('change', function () {
const displayPercentage = $(this).val() === 'percentage';
const total = <?php echo $scannedCount + $notScannedCount; ?>;
updateChartDataLabels(scannedNotScannedChart, displayPercentage, total);
});
//-------------
//- BAR CHART - File Arranger Distribution
//-------------
var barChartCanvas = $('#fileArrangerChart').get(0).getContext('2d');
var fileArrangerChart = new Chart(barChartCanvas, {
type: 'bar',
data: {
labels: <?php echo json_encode(array_map('ucfirst', $rpLabels)); ?>,
datasets: [
{
label: 'Number of Box Files',
backgroundColor: 'rgba(60,141,188,0.9)',
borderColor: 'rgba(60,141,188,0.8)',
data: <?php echo json_encode($rpCounts); ?>
},
]
},
options: {
responsive: true,
maintainAspectRatio: false,
plugins: {
datalabels: {
anchor: 'end',
align: 'top',
formatter: Math.round,
font: {
weight: 'bold',
size: 12
}
}
}
},
plugins: [ChartDataLabels]
});
$('#fileArrangerToggle').on('change', function () {
const displayPercentage = $(this).val() === 'percentage';
const total = <?php echo $totalRpFiles; ?>;
updateChartDataLabels(fileArrangerChart, displayPercentage, total);
});
//-------------
//- BAR CHART - File Category Distribution
//-------------
var categoryChartCanvas = $('#fileCategoryChart').get(0).getContext('2d');
var fileCategoryChart = new Chart(categoryChartCanvas, {
type: 'bar',
data: {
labels: <?php echo json_encode(array_map('ucfirst', $categoryLabels)); ?>,
datasets: [
{
label: 'Number of Box Files',
backgroundColor: 'rgba(0,123,255,0.9)', // Corrected background color (primary blue)
borderColor: 'rgba(0,123,255,0.8)',
data: <?php echo json_encode($categoryCounts); ?>
},
]
},
options: {
responsive: true,
maintainAspectRatio: false,
plugins: {
datalabels: {
anchor: 'end',
align: 'top',
formatter: Math.round,
font: {
weight: 'bold',
size: 12
}
}
}
},
plugins: [ChartDataLabels]
});
$('#fileCategoryToggle').on('change', function () {
const displayPercentage = $(this).val() === 'percentage';
const total = <?php echo $totalCategoryFiles; ?>;
updateChartDataLabels(fileCategoryChart, displayPercentage, total);
});
//-------------
//- BAR CHART - File Year Distribution
//-------------
var fileYearChartCanvas = $('#fileYearChart').get(0).getContext('2d');
var fileYearChart = new Chart(fileYearChartCanvas, {
type: 'bar',
data: {
labels: <?php echo json_encode($yearLabels); ?>,
datasets: [
{
label: 'Number of Box Files',
backgroundColor: 'rgba(0, 128, 0, 0.9)', // Example color: red
borderColor: 'rgba(220,53,69,0.8)',
data: <?php echo json_encode($yearCounts); ?>
},
]
},
options: {
responsive: true,
maintainAspectRatio: false,
plugins: {
datalabels: {
anchor: 'end',
align: 'top',
formatter: Math.round,
font: {
weight: 'bold',
size: 12
}
}
}
},
plugins: [ChartDataLabels]
});
$('#fileYearToggle').on('change', function () {
const displayPercentage = $(this).val() === 'percentage';
const total = <?php echo $totalYearFiles; ?>;
updateChartDataLabels(fileYearChart, displayPercentage, total);
});
});
</script>
</body>
</html>