

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?php include "title.html"?> </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

        <!-- Select 2-->
    <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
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
<?php
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";
?>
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
            <a href="adminPage.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
       
          </li>
        <?php  include "LSMenu/lsmenu1.html" ?>
    
        
 
          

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
            
            <div class="card card-primary" >
              <div class="card-header">
              <h1 class="card-title" style="margin-left: 15%">User Registration</h1>
                  <div class="float-right d-none d-sm-inline-block">
      <a href="adminPage.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;"> Manage User Data</button></a><a href="departments.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;"> Departments</button></a>
    </div>
              </div>


   
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post" action="###" id="m2">
                <div class="card-body">
                
                   <div class="form-group">
                    <label>First Name</label>
                    <input type="text" required name="fn" class="form-control"  placeholder="Enter First Name">
                  </div>


                      <div class="form-group">
                    <label>Second Name</label>
                    <input type="text" required name="sn" class="form-control"  placeholder="Enter Second Name">
                  </div>

                    
                    <div class="form-group">
                    <label>Select Department</label>
                    <select name="department" class="form-control select2" required >
                    <option></option>
                 <?php
     include "db.php";
     $res = mysql_query("select *  from department");
     while ($row = mysql_fetch_array($res)) {
       ?>
       <option><?php echo $row['department']; ?></option>
       <?php
     }

                 ?>
            
             </select> 
                   </div>



                  <div class="form-group">
                    <label>Date Created (E.C)</label>
                    <input type="text" class="form-control" name="date"  id="date"  onclick="fillDate()" pattern="(0[1-9]|1[0-9]|2[0-9]|3[01])-(0[1-9]|1[012])-[0-9]{4}" required="" placeholder="DD-MM-YYYY">
                  </div>

                    <script type="text/javascript">
                    var zare = new Zemen();    
                    document.getElementById('date').value = zare.format('DD-MM-YYYY');   
                    </script>
    

              <div class="form-group">
              <label>Role</label>
             <select name="role" class="form-control" required>
             <option></option>
             <option>Employee</option>
             <option>Admin</option>
             <option>Management</option>
              </select>
                  </div>




                 <div class="form-group">
                    <label>Username</label>
                    <input type="text" required name="un" class="form-control"  placeholder="Enter Username">
                  </div>

                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" required name="pw" class="form-control" placeholder="Password">
                  </div>
                 
                  <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" required name="repw" class="form-control" placeholder="Password">
                  </div>


                
                </div>
                <!-- /.card-body -->
                <div class="card-footer" > 
                  <div style="margin-left: 20%">

                  <button type="submit" name="sub" class="btn btn-primary">Create</button>
                  &nbsp;  &nbsp;  &nbsp;  &nbsp;
                  <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                   &nbsp;  &nbsp;  &nbsp;  &nbsp;
                  <button type="reset" name="cancel" class="btn btn-danger"><a href="adminPage.php" style="color: white">Cancel</a></button>
                  </div>
                </div>
                <br>
                &nbsp;
              </form>
 <?php 
      if (isset($_POST['sub'])) {
        include "db.php";
        $fn  = $_POST['fn'];
        $sn  = $_POST['sn'];
        $department  = $_POST['department'];
        $dep = mysql_query("select * from department where department='$department' ");
        $row2 = mysql_fetch_array($dep);
        $depId = $row2['id'];    
        $role=$_POST['role'];
        $date=$_POST['date'];
        $un=$_POST['un'];
        $pw=$_POST['pw'];
        $repw=$_POST['repw'];
        $user =$_SESSION["user"];


     
if ($pw==$repw) {
        $pw=md5($pw);


     $qry = "insert into users() values('','$fn','$sn','$depId','$date','$role','$un','$pw','active','$user')";
     $res = mysql_query($qry);
     if ($res) {
  ?>

 <script type="text/javascript">
swal({
    title: 'Account Created Successfully!',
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
   }
   else
   {
    echo mysql_error();
   }
      }

      else
      {
         ?>

 <script type="text/javascript">
swal({
    title: 'Password not Match!',
    text: '',
    icon: 'warning',
    timer: 40000,
    buttons: true,
})
.then(() => {
    window.location.reload();
})
</script>
                    <?php
      }
}


       ?>

            </div>
            <!-- /.card -->
            </div>



          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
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

