
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php include "title.html"?> </title>

          <!-- Select 2-->
    <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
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
  <!-- Navbar -->
   <?php  include "navbar/navigationBarForAdmin.php" ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
 <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
     <?php  include "brand.html" ?>
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
     

      <!-- SidebarSearch Form -->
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

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item menu-open">
            <a href="employeeDepartmentInfo.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
       
          </li>
        <?php  include "LSMenu/lsMenuManagement.html" ?>
    
        
 
          

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
     <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                  <?php
require_once "db.php";

$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";
  $query1 = "select * from office where id='$id'";
  $data1 = mysql_query($query1);
  $rec1 = mysql_fetch_array($data1);

  $depID = $rec1['departmentId'];

  $query2 = "select * from department where id='$depID'";
  $data2 = mysql_query($query2);
  $rec2 = mysql_fetch_array($data2);
  


if(isset($_POST['sub'])) {
$office = $_POST['office'];
$officeNumber = $_POST['officeNumber'];
$department = $_POST['department'];

  $query3 = "select * from department where department='$department'";
  $data3 = mysql_query($query3);
  $rec3 = mysql_fetch_array($data3);
  $departmentID=$rec3['id'];



$query1 = "update office set officeName='$office', officeNumber='$officeNumber',departmentId ='$departmentID' where id = '$id'";
if(mysql_query($query1)){
?>

<script type="text/javascript">
  
  window.location.replace("updateOffice.php");
</script>
<?php
} else {
$msg = "Error has occured!";
}
}
  
?>
    

           <h3>Edit: <?php echo $rec1['officeName']; ?> </h3>
               
              </div>

          
              <!-- /.card-header -->
              <!-- form start -->

              <form method="post" action="###">
                <div class="card-body">
                  <div class="form-group">



                 <div class="form-group">
                  <label>Office Name</label>
                  <input type="text" class="form-control" required value="<?php echo $rec1['officeName']; ?>" name="office" >
                  </div>




                  <div class="form-group">
                    <label>Office Number</label>
                    <input type="number" min="0" step="1" class="form-control"value="<?php echo $rec1['officeNumber']; ?>" name="officeNumber" value="0" onkeypress="quntity()"  id="quantity"  required>
                  </div>


                  <div class="form-group">
                    <label>Department</label>
 <select name="department" class="form-control select2"  required >
              <option><?php echo $rec2['department']; ?></option>
<?php

    $res=mysql_query("SELECT * from department");
    if ($res) {
    while($row = mysql_fetch_array($res)){ 
?>
<option><?php echo $row['department'];?></option>

<?php 
        }
      }
?>
        
             </select> 
                   </div>

                          <script type="text/javascript">
                    
                    function quntity()
{
  $('#quantity').keypress(function(event) {
    if(event.which == 8 || event.which == 0){
        return true;
    }
    if(event.which < 46 || event.which > 59) {
        return false;

    } 
    
    if(event.which == 46 && $(this).val().indexOf('.') != -1) {
        return false;

    }
});
}
                  </script>

                                  

  
  
                </div>
                <!-- /.card-body -->
                <br>
                         <div class="card-footer" >
                <div style="margin-left: 20%"> 

                  <button type="submit" name="sub" class="btn btn-primary">Update</button>
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                  <button  class="btn btn-danger"><a href="updateOffice.php" style="color: white">Cancel</a></button>
                </div>
                </div>
                <br><br><br>
                &nbsp;
              </form>
            </div>


            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->

          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          
          <!--/.col (left) -->
          <!-- right column -->
          
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
   <?php  include "../../footer.html"; ?>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- bs-custom-file-input -->
<script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- AdminLTE App -->
<script src="../../dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="../../dist/js/demo.js"></script>
<!-- Page specific script -->
<!--select 2-->
<script src="../../plugins/select2/js/select2.full.min.js"></script>

<!-- Page specific script -->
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
