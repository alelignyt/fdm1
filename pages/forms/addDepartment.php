<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php include "title.html"?> </title>

    <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
  <script type="text/javascript" src="js/sweetalert.min.js"></script>
    <script src="./EthDate/dist/zemen.min.js"></script>
    <script type="text/javascript" src="js/today.js"></script>

    <script src="./EthDate/dist/zemen.min.js"></script>
    <script type="text/javascript" src="js/today.js"></script>

<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>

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
            <a href="employeeDepartmentInfo.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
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
            <div class="card card-primary">
              <div class="card-header">

            <h3>Register New Department <center><a style="font-size: 16pt;float: right;margin-top: -2%" href="departments.php">Departments</a></center></h3>
                
              </div>

          
              <form method="post" action="">
                <div class="card-body">
                  <div class="form-group">
                  <div class="form-group">
                  <label>Department</label>
                  <input type="text" class="form-control" required name="department" >
                  </div>
                </div>
                <br>
                
                    <div class="card-footer" >
                      <div style="margin-left: 20%">

                  <button type="submit" name="sub" class="btn btn-primary">Register</button>
                  &nbsp;&nbsp;&nbsp;
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                </div>
                </div>
                <br><br>
                &nbsp;&nbsp;&nbsp;
              </form>
            </div>


  <?php
      if (isset($_POST['sub'])) {
        // Start the session if it hasn't been started yet
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $department = $_POST['department'];
        $addby = $_SESSION["user"];
        
        include 'db.php';

        // Check for a valid database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Use a prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO department(department, addby) VALUES (?, ?)");

        if ($stmt === false) {
            die("Error preparing statement: " . $conn->error);
        }

        $stmt->bind_param("ss", $department, $addby);
        $res = $stmt->execute();

        if ($res) {
          echo "<script>
                  swal({
                    title: 'Success',
                    text: 'Department registered successfully!',
                    icon: 'success',
                  }).then(function() {
                    window.location.href = 'departments.php';
                  });
                </script>";
        } else {
          echo "<script>
                  swal({
                    title: 'Error',
                    text: 'Error registering department. Please try again.',
                    icon: 'error',
                  });
                </script>";
        }
        
        $stmt->close();
        $conn->close();
      }
  ?>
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

      $('.select2').select2()
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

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