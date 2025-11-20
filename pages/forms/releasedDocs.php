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
              <p>Home</p>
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
            <center><h1>Released Documents</h1></center>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <?php
// Check if a session has already been started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include the new database connection file
require_once "db.php";

// Check if the user is logged in
if (!isset($_SESSION["user"])) {
    // Redirect or display an error if the user is not logged in
    die("User not logged in.");
}

$i = 1;
$user = $_SESSION["user"];

// Check if the database connection is valid
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use a prepared statement to get the main data, which is more secure
try {
    $query = "SELECT * FROM officefile WHERE status = 1 AND docrelease = 1  ORDER BY id DESC";
    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    // The line causing the error is removed below
    // $stmt->bind_param("s", $user); 
    
    $stmt->execute();
    $result = $stmt->get_result();
    
} catch (Exception $e) {
    die("Database query failed: " . $e->getMessage());
}
?>

                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Office Name/Number</th>
                      <th>Shelf Label</th>
                      <th>Row</th>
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
                    // Check if there are results to display
                    if ($result && $result->num_rows > 0) {
                        while ($rec = $result->fetch_assoc()) {
                            $officeID = $rec['officeId'];
                            $catID = $rec['catId'];
                            $depID = $rec['departmentId'];

                            // Use prepared statements for the inner queries as well
                            // Get office name
                            $officeStmt = $conn->prepare("SELECT officeName, officeNumber FROM office WHERE id = ?");
                            $officeStmt->bind_param("i", $officeID);
                            $officeStmt->execute();
                            $officeResult = $officeStmt->get_result();
                            $officeRow = $officeResult->fetch_assoc();
                            $officeStmt->close();

                            // Get category name
                            $catStmt = $conn->prepare("SELECT catname FROM category WHERE id = ?");
                            $catStmt->bind_param("i", $catID);
                            $catStmt->execute();
                            $catResult = $catStmt->get_result();
                            $catRow = $catResult->fetch_assoc();
                            $catStmt->close();

                            // Get department name
                            $depStmt = $conn->prepare("SELECT department FROM department WHERE id = ?");
                            $depStmt->bind_param("i", $depID);
                            $depStmt->execute();
                            $depResult = $depStmt->get_result();
                            $depRow = $depResult->fetch_assoc();
                            $depStmt->close();
                    ?>
                    <tr style="background-color: yellow;">
                      <td><?php echo $i; ?></td>
                      <td><?php echo htmlspecialchars($officeRow['officeName'] . "/" . $officeRow['officeNumber']); ?></td>
                      <td><?php echo htmlspecialchars($rec['shelf']); ?></td>
                      <td><?php echo htmlspecialchars($rec['row']); ?></td>
                      <td><?php echo htmlspecialchars($rec['BoxFileLabel']); ?></td>
                      <td><?php echo htmlspecialchars($depRow['department']); ?></td>
                      <td><?php echo htmlspecialchars($catRow['catname']); ?></td>
                      <td><?php echo htmlspecialchars($rec['year']); ?></td>
                      <td><?php echo htmlspecialchars($rec['fileContent']); ?></td>
                      <td><?php echo htmlspecialchars($rec['remark']); ?></td>
                      <td>
                        <div class="btn-group">
                          <button type="button" class="btn btn-default">Action</button>
                          <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                            <span class="sr-only">Toggle Dropdown</span>
                          </button>
                          <div class="dropdown-menu" role="menu">
                            <a class='dropdown-item' href="openOfficeFile.php?id=<?php echo htmlspecialchars($rec['id']); ?>" target="_blank">
                              <i class='fa fa-eye'></i> View PDF
                            </a>
                            <a class="dropdown-item" href="detailOfRelease.php?id=<?php echo htmlspecialchars($rec['id']); ?>">
                              <span title="Edit this row"> <i class="fa fa-info-circle"></i> Detail</span>
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <?php
                            $i++;
                        }
                    } else {
                        // Display message when no documents are found
                        echo "<tr><td colspan='11'>No released documents found.</td></tr>";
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
  <aside class="control-sidebar control-sidebar-dark"></aside>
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

<?php
// Close the main statement and connection AFTER all data has been fetched and displayed
if (isset($stmt)) {
    $stmt->close();
}
if (isset($conn)) {
    $conn->close();
}
?>