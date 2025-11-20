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
            <center><span style="font-size: 22pt;"> Registered Departments </span><span><a href="addDepartment.php"></a></center>
            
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
<th>Department</th>
  <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>

<?php
include "db.php";

$i=1;

// Check for valid database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the query to get all departments
$query = "SELECT * FROM department ORDER BY department ASC";
$stmt = $conn->prepare($query);

// Check if statement preparation was successful
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->execute();
$data = $stmt->get_result();

// Loop through the results and display them in the table
if ($data->num_rows > 0) {
    while ($rec = $data->fetch_assoc()) {
?>
<tr>
  <td><?php echo $i; ?></td>
    <td> <?php echo htmlspecialchars($rec['department']); ?> </td>
  <td>
          <div class="btn-group">
          <button type="button" class="btn btn-default">Action</button>
          <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
            <span class="sr-only">Toggle Dropdown</span>
          </button>
          
          <div class="dropdown-menu" role="menu">
            <a class="dropdown-item" href="editDepartment.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><i class="fas fa-edit"></i> Edit</a>
            
            <a class="dropdown-item" onClick="return confirm('Sure to delete!')" href="delDep.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><span title="Delete this row" style="color: red"><i style='font-size:15px' class='fas'>&#xf2ed;</i> Delete</span></a>
          </div>

          </div>
</td>

</tr>
<?php
        $i++;
    }
} else {
    echo "<tr><td colspan='3'>No departments found.</td></tr>";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
                    </tbody>
                </table>
                <center>
                <a href="addDepartment.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;"> Add Department</button></a>
                </center>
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
      "buttons": []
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