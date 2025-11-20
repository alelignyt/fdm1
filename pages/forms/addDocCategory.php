<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php include "title.html"?> </title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

        <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
    <script src="./EthDate/dist/zemen.min.js"></script>
   <script type="text/javascript" src="js/today.js"></script>
   <script src="js/printDiv.js"></script> 
   <script type="text/javascript" src="js/sweetalert.min.js"></script>
    <style>
  @media print { @page { margin: 0; } 
   body { margin: 1.6cm; } }
</style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <?php  include "navbar/navigationBarForAdmin.php" ?>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <?php  include "brand.html" ?>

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
        <?php  include "LSMenu/lsmenu1.html" ?>
    
        
 
          

        </ul>
      </nav>
      </div>
    </aside>

  <div class="content-wrapper">
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            
            <div class="card card-primary" >
              <div class="card-header">
              <h1 class="card-title" style="margin-left: 15%">Add File Category</h1>
                  <div class="float-right d-none d-sm-inline-block">
      <a href="manageCategory.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;"> Manage Document Category Data</button></a>
    </div>
              </div>


   
              <form method="post" action="###" id="m2">
                <div class="card-body">
                  
                 <div class="form-group">
                    <label>Category</label>
                    <input type="text" required name="cat" class="form-control" >
                  </div>


                
                </div>
                <div class="card-footer" >
                <div style="margin-left: 20%">

                  <button type="submit" name="sub" class="btn btn-primary">Confirm</button>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                 </div>
                </div>
                <br><br>
              </form>
 <?php 
if (isset($_POST['sub'])) {
    $cat  = $_POST['cat'];
    $user = $_SESSION["user"];

    include "db.php"; // This file should contain the mysqli connection, e.g., $conn = new mysqli(...)

    // Using a prepared statement for security and to prevent SQL injection
    // NOTE: You must replace 'catname' and 'rp'
    // with your actual column names in the 'category' table.
    $qry = "INSERT INTO category (catname, rp) VALUES (?, ?)"; 
    $stmt = mysqli_prepare($conn, $qry);
    mysqli_stmt_bind_param($stmt, "ss", $cat, $user);
    $res = mysqli_stmt_execute($stmt);

    if ($res) {
?>
<script type="text/javascript">
swal({
    title: 'Document Category Registered Successfully!',
    text: '',
    icon: 'success',
    timer: 40000,
    buttons: true,
})
.then(() => {
    window.location.reload();
})
</script>
<?php
    } else {
?>
<script type="text/javascript">
swal({
    title: 'Error!',
    text: 'Failed to register document category.',
    icon: 'error',
    timer: 40000,
    buttons: true,
})
.then(() => {
    window.location.reload();
})
</script>
<?php
    }
    mysqli_stmt_close($stmt);
}
?>

            </div>
            </div>



          <div class="col-md-6">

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
   <?php  include "../../footer.html"; ?>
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