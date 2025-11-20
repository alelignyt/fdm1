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
           <h1 class="card-title" style="margin-left: 15%">Release Document</h1>
             
           </div>

         <?php
          include "db.php";
          $id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;
          $query = "select * from officefile where id=?";
          $stmt = mysqli_prepare($conn, $query);
          mysqli_stmt_bind_param($stmt, "i", $id);
          mysqli_stmt_execute($stmt);
          $data = mysqli_stmt_get_result($stmt);
          $rec = mysqli_fetch_array($data);
          mysqli_stmt_close($stmt);

          ?>
   
             <form method="post" action="###" enctype="multipart/form-data" >
               <div class="card-body">
                 

                 <div class="form-group">
                   <label>Date of Release (E.C)</label>
                   <input type="text" class="form-control" name="date"    id="date"  pattern="(0[1-9]|1[0-9]|2[0-9]|3[01])-(0[1-9]|1[012])-[0-9]{4}" required="" placeholder="DD-MM-YYYY" >
                 </div>


                 <script type="text/javascript">
                   var zare = new Zemen();   
          document.getElementById('date').value = zare.format('DD-MM-YYYY');   

                 </script>


                 <div class="form-group">
                   <label>Requester</label>
                   <input type="text"  name="requester" class="form-control"  required >
                 </div>
   

                 <div class="form-group">
                   <label>Remark</label>
                   <input type="text"  name="remark" class="form-control"  >
                 </div>
   






               
               </div>
               <br>
               <div  class="card-footer" >
               <div style="margin-left: 20%"> 
                 
           
                 <button type="submit" name="sub" class="btn btn-primary">Confirm Release</button>
                 
                 <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                 
                 <button  class="btn btn-danger"><a href="manageFile.php" style="color: white">Cancel</a></button>
                </div>
               </div>
               <br><br>
             </form>
 <?php 
      if (isset($_POST['sub'])) {
        $requester = $_POST['requester'];
        $date = $_POST['date'];
        $remark = $_POST['remark'];
      
        $rp = $_SESSION["user"];
 
        // Use prepared statements for insertion
        $qry = "insert into docrelease(id, docID, requester, date, rp) values(null, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($conn, $qry);
        mysqli_stmt_bind_param($stmt_insert, "isss", $id, $requester, $date, $rp);
        $res = mysqli_stmt_execute($stmt_insert);
        mysqli_stmt_close($stmt_insert);


        // Use prepared statements for update
        $upf = "update officefile set docrelease='1' where id = ?";
        $stmt_update = mysqli_prepare($conn, $upf);
        mysqli_stmt_bind_param($stmt_update, "i", $id);
        $upq = mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);

        mysqli_close($conn);

      if ($res && $upq) {
      ?>
<script type="text/javascript">
    swal({
        title: 'File Updated Successfully!',
        text: '',
        icon: 'success',
        timer: 40000,
        buttons: true,
    })
    .then(() => {
        window.location.replace('manageFile.php');
    });
</script>
      <?php
      }
      
      else
      {
      include "tryAgain.html";
      }
    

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