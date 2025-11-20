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
                        <a href="dashboard.php" class="nav-link active">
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
                                <h1 class="card-title" style="margin-left: 15%">Filter by File Arranger</h1>
                                <div class="float-right d-none d-sm-inline-block">

                                </div>
                            </div>


                            <form method="post" action="###" id="m2">
                                <div class="card-body">

                                    <div class="form-group">

                                        <label style="float: left;">Select Officer&nbsp;&nbsp;&nbsp;</label>

                                        <select id="officer" class="form-control select2" name="officer" style="width:40%;float: left;" required>

                                            <option></option>
                                            <?php
                                            include "db.php";
                                            $res7 = mysql_query("select * from users");
                                            while ($row7 = mysql_fetch_array($res7)) {
                                                ?>
                                                <option> <?php echo $row7['fn']." ".$row7['sn']?></option>
                                                <?php
                                            }
                                            ?>

                                        </select>
                                        <button type="submit" name="sub" style="float: left; margin-left: 10px;" class="btn btn-primary">Filter</button>

                                    </div>


                                </div>
                                </form>
                            <?php
                            if (isset($_POST['sub'])) {
                                $officer  = $_POST['officer'];
                                $offi = explode(" ", $officer,2);
                                $fn = $offi[0];
                                $sn = $offi[1];
                                ?>

                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Office Name/Number</th>
                                        <th>Category</th>
                                        <th>Department</th>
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
                                    include "db.php";

                                    $userIDq  = mysql_query("select * from users where fn ='$fn' && sn ='$sn' ");
                                    $userIDr = mysql_fetch_array($userIDq);
                                    $un = $userIDr['un'];


                                    $i=1;

                                    $user =$_SESSION["user"];
                                    $query = "select * from officefile where status = '1' && rp='$un' order by id desc";

                                    $data = mysql_query($query);

                                    while($rec = mysql_fetch_array($data))
                                    {

                                        $bfl = $rec['BoxFileLabel'];
                                        $bf = explode('/',$bfl, 3);

                                        $officeID=$rec['officeId'];
                                        $office   = mysql_query("select * from office where id='$officeID'");
                                        $officeRow=mysql_fetch_array($office);

                                        $depID=$rec['departmentId'];
                                        $dep   = mysql_query("select * from department where id='$depID'");
                                        $depRow=mysql_fetch_array($dep);

                                        $catID=$rec['catId'];
                                        $Category   = mysql_query("select * from category where id='$catID'");
                                        $catRow=mysql_fetch_array($Category);
                                        ?>
                                        <tr>
                                            <td> <?php echo $i; ?> </td>
                                            <td> <?php echo $officeRow['officeName']."/".$officeRow['officeNumber']; ?> </td>
                                            <td> <?php echo $catRow['catname']; ?> </td>
                                            <td> <?php echo $depRow['department']; ?> </td>
                                            <td> <?php echo $rec['year']; ?> </td>
                                            <td> <?php echo $rec['shelf']; ?> </td>
                                            <td> <?php echo $rec['row']; ?> </td>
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
<script src="../../plugins/datatables-buttons/js/buttons.colVisdist/js/adminlte.min.js"></script>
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

<script src="../../plugins/select2/js/select2.full.min.js"></script>
<script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<script>
    $(function () {
        bsCustomFileInput.init();
        $('.select2').select2()
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    });
</script>
</body>

</html>