
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <title><?php include "title.html"?> </title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">

   

    <script src="./EthDate/dist/zemen.min.js"></script>
   <script type="text/javascript" src="js/today.js"></script>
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
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <center><h1>Not Scanned Files Only</h1></center>
            
          </div>

        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">



            <div class="card">
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                    <tr>
 <th>#</th>                     
 <th>Office Name/Number</th>
 <th>Department</th>
  <th>Shelf Label</th>
 <th>Row</th>
 <th>Box-file Label</th>
 <th>File content</th>
 <th>Category</th>
 <th>Year</th> 
 <th>Remark</th> 
 <th>Action</th>                </tr>
                  </thead>
                  <tbody>

<?php
include "db.php";
$i=1;

 $user =$_SESSION["user"]; 
 $query = "select * from officefile where status = '1' && disposed='0' && file='0' order by id desc"; 

$data = mysql_query($query);

 while($rec = mysql_fetch_array($data))
 {

  $bfl = $rec['BoxFileLabel'];
  $bf = explode('/',$bfl, 3);

  $officeID=$rec['officeId'];
  $office  = mysql_query("select * from office where id='$officeID'");
  $officeRow=mysql_fetch_array($office);
 
  $catID=$rec['catId'];
  $Category  = mysql_query("select * from category where id='$catID'");
  $catRow=mysql_fetch_array($Category);

  $depID=$rec['departmentId'];
  $department  = mysql_query("select * from department where id='$depID'");
  $depRow=mysql_fetch_array($department);


  ?>
<tr>
  <td> <?php echo $i; ?> </td>
<td> <?php echo $officeRow['officeName']."/".$officeRow['officeNumber']; ?> </td>
<td> <?php echo $depRow['department']; ?> </td>
<td> <?php echo $rec['shelf']; ?> </td>
<td> <?php echo $rec['row']; ?> </td>
<td> <?php echo $rec['BoxFileLabel']; ?> </td>
<td> <?php echo $rec['fileContent']; ?> </td>
<td> <?php echo $catRow['catname']; ?> </td>
<td> <?php echo $rec['year']; ?> </td>


<td> <?php echo $rec['remark']; ?> </td>
  <td> 
                    <div class="btn-group">
                    <button type="button" class="btn btn-default">Action</button>
                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                  
                      <?php
                      $user =$_SESSION["user"]; 
                    
                        if ($user==$rec['rp']) {?>
                        
                           
                    <div class="dropdown-menu" role="menu">
                      <a class="dropdown-item" href="editOfficeFileData.php?id=<?php echo $rec['id']; ?>"> <span title="Edit this row"> <i class="fas fa-edit"></i>  Edit</span></a>
                    
        <?php 
      $scan = $rec['file'];
      if ($scan!='0') {
       ?>
<a class='dropdown-item' href="openOfficeFile.php?id=<?php echo $rec['id']; ?>" target="_blank"> <i class='fa fa-eye'></i> View PDF</a>
       <?php
      }
        ?>              
      

    <a class="dropdown-item" href="releaseForm.php?id=<?php echo $rec['id']; ?>"> <span title="Edit this row"> <i class='far fa-folder-open' style='font-size:20px'></i>  Release</span></a>
                  
                     

                       <a class="dropdown-item" href="detailOfficeFileData.php?id=<?php echo $rec['id']; ?>"> <span title="Edit this row"> <i class="fa fa-info-circle"></i>  Detail</span></a>

                       <a class="dropdown-item" href="disposalForm.php?id=<?php echo $rec['id']; ?>"> <span title="Edit this row"> <i class="fa fa-shopping-cart" style="font-size:20px;color:red"></i>  Dispose</span></a>
            
                      <a class="dropdown-item" onClick="return confirm('Sure to delete!')" href="deleteOfficeFileData.php?id=<?php echo $rec['id']; ?>"><span title="Delete this row" style="color: red"><i style='font-size:15px' class='fas'>&#xf2ed;</i> Delete</span></a>
                    </div>


                  </div>
</td>

</tr>
<?php 
 }
 $i++;
}
 ?>


                  </tbody>
                 
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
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




