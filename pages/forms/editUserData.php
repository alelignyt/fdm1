<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EPSA Hawassa Hub</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

  <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
  <script type="text/javascript" src="js/sweetalert.min.js"></script>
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
    <a href="index.html" class="brand-link">
      <img src="images/epsalogo.jpg"
            alt="EPSA Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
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
            <a href="adminPage.php" class="nav-link active">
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
            <?php
              // Include the database connection file
              include "db.php";

              $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

              // Fetch the user's data
              $rec = null;
              $depRow = null;

              if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
              }

              // Prepared statement for user data
              $stmt_user = $conn->prepare("SELECT * FROM users WHERE id = ?");
              $stmt_user->bind_param("i", $id);
              $stmt_user->execute();
              $result_user = $stmt_user->get_result();
              if ($result_user->num_rows > 0) {
                  $rec = $result_user->fetch_assoc();
                  $depID = $rec['depID'];

                  // Prepared statement for department name
                  $stmt_dep = $conn->prepare("SELECT department FROM department WHERE id = ?");
                  $stmt_dep->bind_param("i", $depID);
                  $stmt_dep->execute();
                  $result_dep = $stmt_dep->get_result();
                  $depRow = $result_dep->fetch_assoc();
                  $stmt_dep->close();
              }
              $stmt_user->close();
              ?>

            <div class="card card-primary">
              <div class="card-header">
              <h1 class="card-title" style="margin-left: 15%">Update User Profile</span></h1>
                
              </div>
              <form method="post" action="">
                <div class="card-body">
                  <div class="form-group">

              

                    <div class="form-group">
                    <label>First Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($rec['fn'] ?? ''); ?>" name="fn" required>
                    </div>

                    <div class="form-group">
                    <label>Second Name</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($rec['sn'] ?? ''); ?>" name="sn" required>
                    </div>

                    <div class="form-group">
                    <label>Select Department</label>
                    <select name="department" class="form-control select2" required >
                    <option><?php echo htmlspecialchars($depRow['department'] ?? ''); ?></option>
                  <?php
                  // Re-include db.php if it's not globally available
                  include "db.php";
                  
                  // Fetch all departments using MySQLi
                  $stmt_all_dep = $conn->prepare("SELECT department FROM department");
                  $stmt_all_dep->execute();
                  $res_all_dep = $stmt_all_dep->get_result();
                  while ($row = $res_all_dep->fetch_assoc()) {
                      echo "<option>" . htmlspecialchars($row['department']) . "</option>";
                  }
                  $stmt_all_dep->close();
                  $conn->close();
                  ?>
                    </select>
                    </div>

          
              <div class="form-group">
              <label>Role</label>
              <select name="role" class="form-control" required>
              <option><?php echo htmlspecialchars($rec['role'] ?? ''); ?></option>
              <option>Employee</option>
              <option>Admin</option>
              <option>Management</option>
               </select>
                    </div>


                    <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($rec['un'] ?? ''); ?>" name="un" required>
                    </div>

              <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control" required>
              <option ><?php echo htmlspecialchars($rec['status'] ?? ''); ?></option>
              <option>active</option>
              <option>inactive</option>
              </select>
                    </div>

                
                </div>
                <br>
                <div class="card-footer" >
                  <div style="margin-left: 20%">

                  <button type="submit" name="sub" class="btn btn-primary">Update</button>
                  &nbsp;&nbsp;&nbsp;
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                  &nbsp;&nbsp;&nbsp;
                  <button type="reset" name="cancel" class="btn btn-danger"><a href="adminPage.php" style="color: white">Cancel</a></button>
                  </div>
                </div>
                <br>
                &nbsp;
              </form>
            </div>



  <?php
  if(isset($_POST['sub'])) {
      // Start the session if it hasn't been started yet
      if (session_status() == PHP_SESSION_NONE) {
          session_start();
      }

      include "db.php";

      $fn = $_POST['fn'];
      $sn = $_POST['sn'];
      $department = $_POST['department'];
      $status = $_POST['status'];
      $role = $_POST['role'];
      $un = $_POST['un'];

      // Check for a valid database connection
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      // Find the depID from the department name
      $stmt_dep_id = $conn->prepare("SELECT id FROM department WHERE department = ?");
      $stmt_dep_id->bind_param("s", $department);
      $stmt_dep_id->execute();
      $result_dep_id = $stmt_dep_id->get_result();
      $row_dep_id = $result_dep_id->fetch_assoc();
      $depId = $row_dep_id['id'] ?? null;
      $stmt_dep_id->close();

      if ($depId !== null) {
          // Update the user's information
          $stmt_update = $conn->prepare("UPDATE users SET fn = ?, sn = ?, depID = ?, status = ?, un = ?, role = ? WHERE id = ?");
          $stmt_update->bind_param("ssisssi", $fn, $sn, $depId, $status, $un, $role, $id);
          $res = $stmt_update->execute();

          if ($res) {
              echo "<script>
                      swal({
                        title: 'User Profile Updated Successfully!',
                        text: '',
                        icon: 'success',
                        buttons: true,
                      }).then(() => {
                        window.location.replace('adminPage.php');
                      });
                    </script>";
          } else {
              echo "Error has occurred. Please contact the system admin!";
          }

          $stmt_update->close();
      } else {
          echo "Error: Department not found.";
      }
      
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