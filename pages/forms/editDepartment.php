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
                <?php
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                require_once "db.php";

                $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

                // Fetch current department name for display
                $rec1 = null;
                $stmt1 = $conn->prepare("SELECT * FROM department WHERE id = ?");
                if ($stmt1) {
                    $stmt1->bind_param("i", $id);
                    $stmt1->execute();
                    $result1 = $stmt1->get_result();
                    $rec1 = $result1->fetch_assoc();
                    $stmt1->close();
                }

                if(isset($_POST['sub'])) {
                    $department = $_POST['department'];
                    $user = $_SESSION["user"];

                    // Update the department
                    $stmt2 = $conn->prepare("UPDATE department SET department = ?, addby = ? WHERE id = ?");
                    if ($stmt2) {
                        $stmt2->bind_param("ssi", $department, $user, $id);
                        if($stmt2->execute()){
                        ?>
                        <script type="text/javascript">
                            window.location.replace("departments.php");
                        </script>
                        <?php
                        } else {
                            $msg = "Error has occurred during update: " . $stmt2->error;
                        }
                        $stmt2->close();
                    } else {
                        $msg = "Error preparing statement: " . $conn->error;
                    }
                }
                ?>
    
           <h3 style="margin-left: 5%">Edit: "<?php echo htmlspecialchars($rec1['department'] ?? ''); ?>" <center><a style="font-size: 16pt;float: right;margin-top: -2%" href="departments.php">Back</a></center></h3>
                
              </div>

          
              <form method="post" action="">
                <div class="card-body">
                  <div class="form-group">

                  <div class="form-group">
                  <label>Department</label>
                  <input type="text" class="form-control" required value="<?php echo htmlspecialchars($rec1['department'] ?? ''); ?>" name="department" >
                  </div>

          
                </div>
                <br>
                <div class="card-footer" >
                <div style="margin-left: 20%">

                  <button type="submit" name="sub" class="btn btn-primary">Update</button>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <button class="btn btn-danger"><a href="departments.php" style="color: white">Cancel</a></button>
</div>
                </div>
                <br><br><br>
                &nbsp;
              </form>
            </div>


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