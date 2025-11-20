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
            <center><h1>Released Documents Detail</h1></center>
             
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
                        <th>Requester</th>
                        <th>Date</th>  
                        <th>Releaser</th>
                        <th>Office Name/Number</th>
                        <th>Department</th>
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
                      // Start session if not already started
                      if (session_status() == PHP_SESSION_NONE) {
                          session_start();
                      }

                      include "db.php";
                      $i = 1;

                      // Check if a user is logged in
                      if (!isset($_SESSION["user"])) {
                          die("User not logged in.");
                      }
                      
                      // Check for a valid database connection
                      if ($conn->connect_error) {
                          die("Connection failed: " . $conn->connect_error);
                      }

                      $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

                      // Prepare and execute the main query
                      $stmt2 = $conn->prepare("SELECT * FROM docrelease WHERE docID = ?");
                      $stmt2->bind_param("s", $id);
                      $stmt2->execute();
                      $data2 = $stmt2->get_result();

                      if ($data2->num_rows > 0) {
                          while ($rec2 = $data2->fetch_assoc()) {
                              $docID = $rec2['docID'];
                              $rp = $rec2['rp'];

                              // Get releaser's name
                              $qr = $conn->prepare("SELECT fn, sn FROM users WHERE un = ?");
                              $qr->bind_param("s", $rp);
                              $qr->execute();
                              $rrp_result = $qr->get_result();
                              $rrp = $rrp_result->fetch_assoc();
                              $qr->close();

                              // Get document details
                              $query = $conn->prepare("SELECT * FROM officefile WHERE status = '1' AND id = ? ORDER BY id DESC");
                              $query->bind_param("s", $docID);
                              $query->execute();
                              $data = $query->get_result();
                              $rec = $data->fetch_assoc();
                              $query->close();

                              // Check if a document record was found
                              if ($rec) {
                                  $bfl = $rec['BoxFileLabel'];
                                  $bf = explode('/', $bfl, 3);
                                  $officeID = $rec['officeId'];
                                  $catID = $rec['catId'];
                                  $depID = $rec['departmentId'];

                                  // Get office details
                                  $office = $conn->prepare("SELECT officeName, officeNumber FROM office WHERE id = ?");
                                  $office->bind_param("i", $officeID);
                                  $office->execute();
                                  $officeRow = $office->get_result()->fetch_assoc();
                                  $office->close();

                                  // Get category name
                                  $Category = $conn->prepare("SELECT catname FROM category WHERE id = ?");
                                  $Category->bind_param("i", $catID);
                                  $Category->execute();
                                  $catRow = $Category->get_result()->fetch_assoc();
                                  $Category->close();

                                  // Get department name
                                  $department = $conn->prepare("SELECT department FROM department WHERE id = ?");
                                  $department->bind_param("i", $depID);
                                  $department->execute();
                                  $depRow = $department->get_result()->fetch_assoc();
                                  $department->close();
                      ?>
                      <tr>
                        <td> <?php echo $i; ?> </td>
                        <td> <?php echo htmlspecialchars($rec2['requester']); ?> </td>
                        <td> <?php echo htmlspecialchars($rec2['date']); ?> </td>
                        <td> <?php echo htmlspecialchars($rrp['fn'] . " " . $rrp['sn']); ?> </td>
                        <td> <?php echo htmlspecialchars($officeRow['officeName'] . "/" . $officeRow['officeNumber']); ?> </td>
                        <td> <?php echo htmlspecialchars($depRow['department']); ?> </td>
                        <td> <?php echo htmlspecialchars($catRow['catname']); ?> </td>
                        <td> <?php echo htmlspecialchars($rec['year']); ?> </td>
                        <td> <?php echo htmlspecialchars($bf[0]); ?> </td>
                        <td>
                          <?php
                          if ($rec['row'] == 0) {
                              echo "Ground";
                          } else {
                              $sup = "th";
                              if ($rec['row'] == 1) {
                                  $sup = "st";
                              } elseif ($rec['row'] == 2) {
                                  $sup = "nd";
                              } elseif ($rec['row'] == 3) {
                                  $sup = "rd";
                              }
                              echo htmlspecialchars($rec['row']) . "<sup>" . $sup . "</sup>";
                          }
                          ?>
                        </td>
                        <td> <?php echo htmlspecialchars($bf[1]); ?> </td>
                        <td> <?php echo htmlspecialchars($rec['BoxFileLabel']); ?> </td>
                        <td> <?php echo htmlspecialchars($rec['fileContent']); ?> </td>
                        <td> <?php echo htmlspecialchars($rec['remark']); ?> </td>
                      </tr>
                      <?php
                                  $i++;
                              }
                          }
                      } else {
                          echo "<tr><td colspan='14'>No release details found for this document.</td></tr>";
                      }

                      // Close the main statement and connection
                      $stmt2->close();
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