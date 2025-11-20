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
            <center><h1>Disposed Documents Detail</h1></center>
          </div>
        </div>
      </div></section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Date</th>
                      <th>Reason</th>
                      <th>Disposer</th>
                      <th>Office Name/Number</th>
                      <th>Department</th>
                      <th>Category</th>
                      <th>Year</th>
                      <th>Shelf Label</th>
                      <th>Row</th>
                      <th>Box-file Label</th>
                      <th>File content</th>
                      <th>Remark</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    // Assuming db.php now uses mysqli
                    include "db.php";

                    // Check for a valid mysqli connection
                    if (!isset($conn) || !$conn) {
                        die("Database connection failed. Please ensure 'db.php' is correctly configured with mysqli.");
                    }

                    $i = 1;
                    $user = $_SESSION["user"];
                    $id = isset($_REQUEST['id']) ? mysqli_real_escape_string($conn, $_REQUEST['id']) : "0";

                    // First query for disposed document details
                    $query2 = "SELECT * FROM disposeddocs WHERE docID='$id'";
                    $data2 = mysqli_query($conn, $query2);

                    if ($data2) {
                        while ($rec2 = mysqli_fetch_array($data2, MYSQLI_ASSOC)) {
                            $docID = $rec2['docID'];
                            $rp = $rec2['rp'];

                            // Query for disposer details
                            $qr = mysqli_query($conn, "SELECT * FROM users WHERE un ='$rp'");
                            $rrp = mysqli_fetch_array($qr, MYSQLI_ASSOC);

                            // Query for file details
                            $query = "SELECT * FROM officefile WHERE status = '1' AND id = '$docID' ORDER BY id DESC";
                            $data = mysqli_query($conn, $query);
                            $rec = mysqli_fetch_array($data, MYSQLI_ASSOC);

                            // Check if a record was found for the file
                            if ($rec) {
                                $bfl = $rec['BoxFileLabel'];
                                $bf = explode('/', $bfl, 3);

                                $officeID = $rec['officeId'];
                                $office = mysqli_query($conn, "SELECT * FROM office WHERE id='$officeID'");
                                $officeRow = mysqli_fetch_array($office, MYSQLI_ASSOC);
                                
                                $catID = $rec['catId'];
                                $Category = mysqli_query($conn, "SELECT * FROM category WHERE id='$catID'");
                                $catRow = mysqli_fetch_array($Category, MYSQLI_ASSOC);

                                $depID = $rec['departmentId'];
                                $department = mysqli_query($conn, "SELECT * FROM department WHERE id='$depID'");
                                $depRow = mysqli_fetch_array($department, MYSQLI_ASSOC);
                    ?>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $rec2['reason']; ?></td>
                      <td><?php echo $rec2['date']; ?></td>
                      <td><?php echo $rrp['fn'] . " " . $rrp['sn']; ?></td>
                      <td><?php echo $officeRow['officeName'] . "/" . $officeRow['officeNumber']; ?></td>
                      <td><?php echo $depRow['department']; ?></td>
                      <td><?php echo $catRow['catname']; ?></td>
                      <td><?php echo $rec['year']; ?></td>
                      <td><?php echo $bf[0]; ?></td>
                      <?php
                        if ($rec['row'] == 1) {
                            $sup = "st";
                        } else if ($rec['row'] == 2) {
                            $sup = "nd";
                        } else if ($rec['row'] == 3) {
                            $sup = "rd";
                        } else {
                            $sup = "th";
                        }
                        if ($rec['row'] == 0) {
                      ?>
                      <td>Ground</td>
                      <?php
                        } else {
                      ?>
                      <td>
                        <?php echo $rec['row']; ?>
                        <sup><?php echo $sup; ?></sup>
                      </td>
                      <?php } ?>
                      <td><?php echo $rec['BoxFileLabel']; ?></td>
                      <td><?php echo $rec['fileContent']; ?></td>
                      <td><?php echo $rec['remark']; ?></td>
                    </tr>
                    <?php
                                $i++;
                            }
                        }
                        mysqli_free_result($data2); // Free the result set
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