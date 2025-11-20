<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php include "title.html"?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <script type="text/javascript" src="js/identifyFileType.js"></script>

    <link rel="stylesheet" href="../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
    <script src="./EthDate/dist/zemen.min.js"></script>
    <script type="text/javascript" src="js/today.js"></script>
    <script src="js/printDiv.js"></script>
    <script type="text/javascript" src="js/sweetalert.min.js"></script>

    <script src="js/ajax.js"></script>


    <style>
        @media print { @page { margin: 0; }
            body { margin: 1.6cm; } }
    </style>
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
                        <a href="../../index.php" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Home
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
                                <h1 class="card-title" style="margin-left: 15%">Edit</h1>
                                <center>
                                    <a href="manageFile.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;">All Files</button></a>
                                </center>
                            </div>

                            <?php
                            $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

                            include "db.php";

                            // Check connection
                            if (mysqli_connect_errno()) {
                                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                                exit();
                            }

                            // Sanitize the input to prevent SQL injection
                            $id = mysqli_real_escape_string($conn, $id);

                            $query = "select * from officefile where id='$id'";
                            $data = mysqli_query($conn, $query);
                            $rec = mysqli_fetch_assoc($data);

                            $officeID = $rec['officeId'];
                            $office = mysqli_query($conn, "select * from office where id='$officeID'");
                            $officeRow = mysqli_fetch_assoc($office);

                            $depID = $rec['departmentId'];
                            $department = mysqli_query($conn, "select * from department where id='$depID'");
                            $depRow = mysqli_fetch_assoc($department);

                            $catID = $rec['catId'];
                            $category = mysqli_query($conn, "select * from category where id='$catID'");
                            $catRow = mysqli_fetch_assoc($category);
                            ?>
                            <form method="post" action="" id="m2" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Select Office</label>
                                                <select id="sel_office" class="form-control select2" name="office" required>
                                                    <option> <?php echo $officeRow['officeName']?></option>
                                                    <?php
                                                    $res = mysqli_query($conn, "SELECT * FROM office");
                                                    while ($row = mysqli_fetch_assoc($res)) {
                                                        ?>
                                                        <option value="<?php echo $row['officeName']?>"> <?php echo $row['officeName']?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Select Shelf</label>
                                                <select id="sel_shelf" class="form-control select2" name="shelf" required>
                                                    <option> <?php echo $rec['shelf'];?></option>
                                                    <option value="SH-01">SH-01</option>
                                                    <option value="SH-02">SH-02</option>
                                                    <option value="SH-03">SH-03</option>
                                                    <option value="SH-04">SH-04</option>
                                                    <option value="SH-05">SH-05</option>
                                                    <option value="SH-06">SH-06</option>
                                                    <option value="SH-07">SH-07</option>
                                                    <option value="SH-08">SH-08</option>
                                                    <option value="SH-09">SH-09</option>
                                                    <option value="SH-10">SH-10</option>
                                                    <option value="SH-11">SH-11</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Belongs to (Department)</label>
                                                <select id="sel_office" class="form-control select2" name="department" required>
                                                    <option> <?php echo $depRow['department'];?></option>
                                                    <?php
                                                    $res2 = mysqli_query($conn, "SELECT * FROM department");
                                                    while ($row2 = mysqli_fetch_assoc($res2)) {
                                                        ?>
                                                        <option value="<?php echo $row2['department']?>"> <?php echo $row2['department']?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Document Category</label>
                                                <select id="sel_cat" class="form-control select2" name="category" required>
                                                    <option> <?php echo $catRow['catname'];?></option>
                                                    <?php
                                                    $res3 = mysqli_query($conn, "SELECT * FROM category");
                                                    while ($row3 = mysqli_fetch_assoc($res3)) {
                                                        ?>
                                                        <option value="<?php echo $row3['catname']?>"> <?php echo $row3['catname']?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Year</label>
                                                <select id="year" class="form-control select2" name="year" required>
                                                    <option> <?php echo $rec['year'];?></option>
                                                    <?php
                                                    for ($i=1996; $i < 2026; $i++) {
                                                        ?>
                                                        <option value="<?php echo $i?>"> <?php echo $i?></option>
                                                        <?php
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Row Number</label>
                                                <input type="text" min="0" step="1" class="form-control" name="row" value="<?php echo $rec['row'];?>" id="quantity" pattern="RW-(0[1-7])" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Box File Label</label>
                                                <input type="text" required name="label" id="label" value="<?php echo $rec['BoxFileLabel'];?>" class="form-control" pattern="BF-(0[1-9]|1[0-9]|2[0-7])">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>File Content</label>
                                                <input type="text" required name="content" value="<?php echo $rec['fileContent'];?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Date Created</label>
                                                <input type="text" class="form-control" name="date" value="<?php echo $rec['date'];?>" id="date" pattern="(0[1-9]|1[0-9]|2[0-9]|3[01])-(0[1-9]|1[012])-[0-9]{4}" required="" placeholder="DD-MM-YYYY">
                                            </div>
                                            <script type="text/javascript">
                                                var zare = new Zemen();
                                                document.getElementById('date').value = zare.format('DD-MM-YYYY');
                                            </script>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Remark</label>
                                                <input type="text" name="remark" value="<?php echo $rec['remark'];?>" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Scanned File</label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input type="file" name="scanned" class="custom-file-input" id="scannedFile" onchange="validateFileTypePDF()" onfocus="this.value=''">
                                                        <label class="custom-file-label" for="scannedFile">Choose file</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="card-footer">
                                    <div style="margin-left: 20%">
                                        <button type="submit" name="sub" class="btn btn-primary">Confirm</button>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <button type="reset" name="reset" class="btn btn-warning">Reset</button>
                                    </div>
                                </div>
                                <br><br>
                            </form>

                            <?php
                            if (isset($_POST['sub'])) {
                                $office = $_POST['office'];
                                $shelf = $_POST['shelf'];
                                $department = $_POST['department'];
                                $row = $_POST['row'];
                                $date = $_POST['date'];
                                $label = $_POST['label'];
                                $conntent = $_POST['content'];
                                $remark = $_POST['remark'];
                                $category = $_POST['category'];
                                $year = $_POST['year'];

                                $history = "BF Label: " . $label . ", Row: " . $row . ", Content: " . $conntent . ", Remark: " . $remark;

                                // Sanitize inputs
                                $office = mysqli_real_escape_string($conn, $office);
                                $shelf = mysqli_real_escape_string($conn, $shelf);
                                $department = mysqli_real_escape_string($conn, $department);
                                $row = mysqli_real_escape_string($conn, $row);
                                $date = mysqli_real_escape_string($conn, $date);
                                $label = mysqli_real_escape_string($conn, $label);
                                $conntent = mysqli_real_escape_string($conn, $conntent);
                                $remark = mysqli_real_escape_string($conn, $remark);
                                $category = mysqli_real_escape_string($conn, $category);
                                $year = mysqli_real_escape_string($conn, $year);

                                $depIDq = mysqli_query($conn, "SELECT id FROM office WHERE officeName ='$office'");
                                $offDep = mysqli_fetch_assoc($depIDq);
                                $OffID = $offDep['id'];

                                $depIDq2 = mysqli_query($conn, "SELECT id FROM department WHERE department ='$department'");
                                $offDep2 = mysqli_fetch_assoc($depIDq2);
                                $depID = $offDep2['id'];

                                $catIDq = mysqli_query($conn, "SELECT id FROM category WHERE catname ='$category'");
                                $catIDr = mysqli_fetch_assoc($catIDq);
                                $catID = $catIDr['id'];

                                $user = $_SESSION["user"];

                                if ($label == "BF-00") {
                                    ?>
                                    <script type="text/javascript">
                                        swal({
                                            title: 'Please change sample box-file label!',
                                            text: '',
                                            icon: 'warning',
                                            timer: 40000,
                                            buttons: true,
                                        })
                                            .then(() => {
                                                document.getElementById('label').focus();
                                            })
                                    </script>
                                    <?php
                                } else {
                                    $file_name = $_FILES['scanned']['name'];
                                    $file_tmp = $_FILES['scanned']['tmp_name'];
                                    $file_size = $_FILES['scanned']['size'];
                                    $file_error = $_FILES['scanned']['error'];

                                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                                    $allowed_exts = array("pdf");

                                    $updated_file_path = null;
                                    if (!empty($file_name)) {
                                        if (in_array($file_ext, $allowed_exts)) {
                                            if ($file_error === 0) {
                                                if ($file_size <= 2097152) { // 2MB
                                                    $new_file_name = uniqid('', true) . '.' . $file_ext;
                                                    $file_destination = 'ScannedFile/' . $new_file_name;

                                                    if (move_uploaded_file($file_tmp, $file_destination)) {
                                                        $updated_file_path = $new_file_name;
                                                    } else {
                                                        ?>
                                                        <script type="text/javascript">
                                                            swal({
                                                                title: 'Failed to upload file!',
                                                                text: '',
                                                                icon: 'error',
                                                                timer: 40000,
                                                                buttons: true
                                                            });
                                                        </script>
                                                        <?php
                                                        exit();
                                                    }
                                                } else {
                                                    ?>
                                                    <script type="text/javascript">
                                                        swal({
                                                            title: 'File size too large (Max 2MB)!',
                                                            text: '',
                                                            icon: 'warning',
                                                            timer: 40000,
                                                            buttons: true
                                                        });
                                                    </script>
                                                    <?php
                                                    exit();
                                                }
                                            } else {
                                                ?>
                                                <script type="text/javascript">
                                                    swal({
                                                        title: 'Error uploading file!',
                                                        text: '',
                                                        icon: 'error',
                                                        timer: 40000,
                                                        buttons: true
                                                    });
                                                </script>
                                                <?php
                                                exit();
                                            }
                                        } else {
                                            ?>
                                            <script type="text/javascript">
                                                swal({
                                                    title: 'Invalid file type (Only PDF allowed)!',
                                                    text: '',
                                                    icon: 'warning',
                                                    timer: 40000,
                                                    buttons: true
                                                });
                                            </script>
                                            <?php
                                            exit();
                                        }
                                    }

                                    if ($updated_file_path !== null) {
                                        $qry = "UPDATE officefile SET officeId = '$OffID', shelf = '$shelf', row = '$row', BoxFileLabel = '$label', fileContent = '$conntent', date = '$date', remark = '$remark', file = '$updated_file_path', departmentId = '$depID', rp = '$user', catId = '$catID', year = '$year' WHERE id = '$id'";
                                    } else {
                                        $qry = "UPDATE officefile SET officeId = '$OffID', shelf = '$shelf', row = '$row', BoxFileLabel = '$label', fileContent = '$conntent', date = '$date', remark = '$remark', departmentId = '$depID', rp = '$user', catId = '$catID', year = '$year' WHERE id = '$id'";
                                    }
                                    
                                    $res = mysqli_query($conn, $qry);

                                    if ($res) {
                                        // log the update
                                        $qry2 = "INSERT INTO officeFileLog (label, officeId, editingDetail, dateofUpdate, updater, catId, year) VALUES ('$label', '$OffID', '$history', '$date', '$user', '$catID', '$year')";
                                        $res2 = mysqli_query($conn, $qry2);
                                        if ($res2) {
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
                                        } else {
                                            ?>
                                            <script type="text/javascript">
                                                swal({
                                                    title: 'Error Occurred while logging update. Please contact system admin!',
                                                    text: '<?php echo mysqli_error($conn); ?>',
                                                    icon: 'error',
                                                    timer: 40000,
                                                    buttons: true
                                                })
                                            </script>
                                            <?php
                                            echo mysqli_error($conn);
                                        }
                                    } else {
                                        ?>
                                        <script type="text/javascript">
                                            swal({
                                                title: 'Error Occurred during file update. Please contact system admin!',
                                                text: '<?php echo mysqli_error($conn); ?>',
                                                icon: 'warning',
                                                timer: 40000,
                                                buttons: true
                                            })
                                                .then(() => {
                                                    window.location.reload();
                                                })
                                        </script>
                                        <?php
                                    }
                                }
                            }
                            
                            // Close the database connection
                            if (isset($conn)) {
                                mysqli_close($conn);
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                </div>
            </div>
        </section>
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

    function validateFileTypePDF(){
        var fileName = document.getElementById("scannedFile").value;
        var idxDot = fileName.lastIndexOf(".") + 1;
        var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
        if (extFile!="pdf"){
            swal({
                title: 'Invalid file type (Only PDF allowed)!',
                text: '',
                icon: 'warning',
                timer: 40000,
                buttons: true,
            });
            document.getElementById("scannedFile").value = ""; // Clear the invalid file
        }
    }
</script>
</body>
</html>