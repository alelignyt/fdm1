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
                    <?php include "LSMenu/lsMenuManagement.html" ?>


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
                                require_once "db.php";

                                $id = isset($_REQUEST['id']) ? mysqli_real_escape_string($conn, $_REQUEST['id']) : "0";

                                // Fetch category name for the header
                                $query_fetch = "SELECT catname FROM category WHERE id = ?";
                                $stmt_fetch = mysqli_prepare($conn, $query_fetch);
                                mysqli_stmt_bind_param($stmt_fetch, "i", $id);
                                mysqli_stmt_execute($stmt_fetch);
                                $result_fetch = mysqli_stmt_get_result($stmt_fetch);
                                $rec1 = mysqli_fetch_assoc($result_fetch);
                                $catname_for_header = $rec1 ? htmlspecialchars($rec1['catname']) : "Category Not Found";
                                mysqli_stmt_close($stmt_fetch);


                                // Handle form submission
                                if (isset($_POST['sub'])) {
                                    $catname = mysqli_real_escape_string($conn, $_POST['catname']);

                                    $query_update = "UPDATE category SET catname = ? WHERE id = ?";
                                    $stmt_update = mysqli_prepare($conn, $query_update);
                                    mysqli_stmt_bind_param($stmt_update, "si", $catname, $id);

                                    if (mysqli_stmt_execute($stmt_update)) {
                                        echo '<script type="text/javascript">
                                                window.location.replace("manageCategory.php");
                                              </script>';
                                    } else {
                                        $msg = "Error has occurred!";
                                    }
                                    mysqli_stmt_close($stmt_update);
                                }
                                ?>

                                <h3>Edit: <?php echo $catname_for_header; ?> </h3>

                            </div>


                            <form method="post" action="###">
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="form-group">
                                            <label>Category</label>
                                            <input type="text" class="form-control" required value="<?php echo $catname_for_header; ?>" name="catname" >
                                        </div>
                                    </div>
                                    <br>
                                    <div class="card-footer" >
                                        <div style="margin-left: 20%">

                                            <button type="submit" name="sub" class="btn btn-primary">Update</button>
                                            <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                                            <button class="btn btn-danger"><a href="manageCategory.php" style="color: white">Cancel</a></button>
                                        </div>
                                    </div>
                                    <br><br><br>
                                    &nbsp;
                                </div>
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