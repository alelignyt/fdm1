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
            <h1 style="margin-left: 15%">User Management</h1>

          </div>

          <div class="float-right d-none d-sm-inline-block">
      <a href="userRegistration.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;"> <i style="color: white" class="fa fa-plus-circle"></i> Add New User</button></a>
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
<th>#</th>
<th>Name</th>
<th>Department</th>
<th>Date Created</th>
<th>Role</th>
<th>Username</th>
  <th>Status</th>
  <th>Action</th>  

                    </thead>
                    <tbody>

<?php
// Include the database connection file
include "db.php";

$i = 1;

// Check for a valid database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare the main query to get all users
$stmt_users = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
$stmt_users->execute();
$data_users = $stmt_users->get_result();

if ($data_users->num_rows > 0) {
    while ($rec = $data_users->fetch_assoc()) {
        $depID = $rec['depID'];

        // Prepare and execute a nested query to get department name
        $stmt_dep = $conn->prepare("SELECT department FROM department WHERE id = ?");
        $stmt_dep->bind_param("i", $depID);
        $stmt_dep->execute();
        $dep_result = $stmt_dep->get_result();
        $depRow = $dep_result->fetch_assoc();
        $stmt_dep->close();
?>
<tr>
  <td> <?php echo $i; ?> </td>
  <td> <?php echo htmlspecialchars($rec['fn'] . " " . $rec['sn']); ?> </td>
  <td> <?php echo htmlspecialchars($depRow['department']); ?> </td>
  <td> <?php echo htmlspecialchars($rec['datecreated']); ?> E.C </td>
  <td> <?php echo htmlspecialchars($rec['role']); ?> </td>
  <td> <?php echo htmlspecialchars($rec['un']); ?> </td>
  <td>
    <?php
    if ($rec['status'] == "active") {
    ?>
       <span style="font-size: 16pt" class="status text-success">•</span>
    <?php
       echo htmlspecialchars($rec['status']);
    } else {
    ?>
      <span style="font-size: 16pt" class="status text-warning">•</span>
    <?php
       echo htmlspecialchars($rec['status']);
    }
    ?>
  </td>

    <td>
          <div class="btn-group">
          <button type="button" class="btn btn-default">Action</button>
          <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
            <span class="sr-only">Toggle Dropdown</span>
          </button>
          
          <div class="dropdown-menu" role="menu">

            <a class="dropdown-item" href="editUserData.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><i class="fas fa-edit"></i> Edit</a>
            
            <a class="dropdown-item" href="resetPW.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><i style="font-size:24px" class="fa">&#xf021;</i> Reset Password</a>

            <a class="dropdown-item" onClick="return confirm('Sure to delete? ')" href="deleteUser.php?id=<?php echo htmlspecialchars($rec['id']); ?>"><span title="Delete User" style="color: red"><i style='font-size:15px' class='fas'>&#xf2ed;</i> Delete</span></a>
            

          </div>

          </div>
</td>

</tr>


<?php
$i++;
    }
} else {
    echo "<tr><td colspan='8'>No users found.</td></tr>";
}

// Close the main statement and connection
$stmt_users->close();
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