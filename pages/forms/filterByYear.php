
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
              <h1 class="card-title" style="margin-left: 15%">Filter by Year</h1>
                  <div class="float-right d-none d-sm-inline-block">
      
    </div>
              </div>


   
              <!-- /.card-header -->
              <!-- form start -->
              <form method="post" action="###" id="m2">
                <div class="card-body">
                  
               <div class="form-group">
               
                    <label style="float: left;">Select Year&nbsp;&nbsp;&nbsp;</label>
                   
       
        
      
            <select id="year" class="form-control select2" name="year" style="width:40%;float: left;" required>
        
            <option>2017</option>
            <?php
          
           for ($i=2016; $i > 1990; $i--) { 
            
             ?>
             <option> <?php echo $i?></option>
             <?php
           }
            ?>
           
        </select>
        <button type="submit" name="sub" style="float: left;" class="btn btn-primary">Filter</button>
        
</div>


                
                </div>
                <!-- /.card-body -->
                          
                
              </form>
 <?php 
      if (isset($_POST['sub'])) {
        $year  = $_POST['year'];
        
       ?>
    
 <table id="example1" class="table table-bordered table-striped">
                    <thead>
                    <tr>
 <th>#</th>                     
 <th>Office Name/Number</th>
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
include "db.php";


$i=1;

 $user =$_SESSION["user"]; 
 $query = "select * from officefile where status = '1' && year='$year' order by id desc"; 

$data = mysql_query($query);

 while($rec = mysql_fetch_array($data))
 {

  $catID=$rec['catId'];
  $Category  = mysql_query("select * from category where id='$catID'");
  $catRow=mysql_fetch_array($Category);

  $bfl = $rec['BoxFileLabel'];
  $bf = explode('/',$bfl, 3);

  $officeID=$rec['officeId'];
  $office  = mysql_query("select * from office where id='$officeID'");
  $officeRow=mysql_fetch_array($office);
 
   $catID=$rec['catId'];
  $Category  = mysql_query("select * from category where id='$catID'");
  $catRow=mysql_fetch_array($Category);
  ?>
<tr>
  <td> <?php echo $i; ?> </td>
<td> <?php echo $officeRow['officeName']."/".$officeRow['officeNumber']; ?> </td>
<td> <?php echo $catRow['catname']; ?> </td>
<td> <?php echo $rec['year']; ?> </td>
<td> <?php echo $bf[0]; ?> </td>
 <?php
if ($rec['row']==1) {
 $sup = "st";
}
else if ($rec['row']==2) {
 $sup = "nd";
}

else if ($rec['row']==3) {
 $sup = "rd";
}

else
{
  $sup = "th";
}
if ($rec['row']==0) {
?>
<td>Ground</td>

<?php
}
else
{
?>

 <td>
<?php
 echo $rec['row'];
  ?>
 
<sup><?php echo $sup;}?> </sup>
   </td>
<td> <?php echo $bf[1]; ?> </td>
<td> <?php echo $rec['BoxFileLabel']; ?> </td>
<td> <?php echo $rec['fileContent']; ?> </td>

<td> <?php echo $rec['remark']; ?> </td>
  
</tr>
<?php 
$i++;
 }
}
 ?>


                  </tbody>
                 
                </table>


    </div>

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
<!-- DataTables  & Plugins -->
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
