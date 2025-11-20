<?php
session_start();
include "db.php"; // Include the centralized database connection file

// Check if the user is logged in, if not, redirect to login page
if (!isset($_SESSION["user"])) {
    header("location: ../../login.php");
    exit();
}

// Get the ID from the URL, defaulting to 0 if not set
$id = isset($_GET['id']) ? $_GET['id'] : "0";

// Prepared statement to fetch file data
$stmt = mysqli_prepare($conn, "SELECT * FROM officefile WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
$rec = mysqli_fetch_array($data, MYSQLI_ASSOC);

if (!$rec) {
    die("File not found.");
}

$officeID = $rec['officeId'];
$depID = $rec['departmentId'];
$catID = $rec['catId'];

// Fetch related office, department, and category names using prepared statements
$officeStmt = mysqli_prepare($conn, "SELECT officeName FROM office WHERE id = ?");
mysqli_stmt_bind_param($officeStmt, "i", $officeID);
mysqli_stmt_execute($officeStmt);
$officeResult = mysqli_stmt_get_result($officeStmt);
$officeRow = mysqli_fetch_array($officeResult, MYSQLI_ASSOC);

$depStmt = mysqli_prepare($conn, "SELECT department FROM department WHERE id = ?");
mysqli_stmt_bind_param($depStmt, "i", $depID);
mysqli_stmt_execute($depStmt);
$depResult = mysqli_stmt_get_result($depStmt);
$depRow = mysqli_fetch_array($depResult, MYSQLI_ASSOC);

$catStmt = mysqli_prepare($conn, "SELECT catname FROM category WHERE id = ?");
mysqli_stmt_bind_param($catStmt, "i", $catID);
mysqli_stmt_execute($catStmt);
$catResult = mysqli_stmt_get_result($catStmt);
$catRow = mysqli_fetch_array($catResult, MYSQLI_ASSOC);

$officeName = $officeRow ? $officeRow['officeName'] : '';
$depName = $depRow ? $depRow['department'] : '';
$catName = $catRow ? $catRow['catname'] : '';

// Handle form submission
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
    $user = $_SESSION["user"];

    // Fetch IDs based on names
    $offID_query = "SELECT id FROM office WHERE officeName = '$office'";
    $offDepResult = mysqli_query($conn, $offID_query);
    $OffID = mysqli_fetch_array($offDepResult)['id'];

    $depID_query = "SELECT id FROM department WHERE department = '$department'";
    $depResult = mysqli_query($conn, $depID_query);
    $depID = mysqli_fetch_array($depResult)['id'];

    $catID_query = "SELECT id FROM category WHERE catname = '$category'";
    $catResult = mysqli_query($conn, $catID_query);
    $catID = mysqli_fetch_array($catResult)['id'];
    
    // Validate Box File Label
    if ($label == "BF-00") {
        echo "<script>
            swal({
                title: 'Please change sample box-file label!',
                icon: 'warning',
                buttons: true,
            }).then(() => {
                document.getElementById('label').focus();
            });
        </script>";
    } else {
        $file_name = $_FILES['scanned']['name'];
        $file_tmp = $_FILES['scanned']['tmp_name'];
        $file_size = $_FILES['scanned']['size'];
        $file_error = $_FILES['scanned']['error'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = array("pdf");

        // Check file validity
        if (!in_array($file_ext, $allowed_exts)) {
            echo "<script>
                swal({
                    title: 'Please Upload PDF Scanned File!',
                    icon: 'warning',
                    buttons: true,
                }).then(() => {
                    document.getElementById('scannedFile').focus();
                });
            </script>";
        } else if ($file_error !== 0) {
            echo "<script>
                swal({
                    title: 'Error uploading file!',
                    icon: 'error',
                    buttons: true,
                });
            </script>";
        } else if ($file_size > 2097152) { // 2MB
            echo "<script>
                swal({
                    title: 'File size too large (Max 2MB)!',
                    icon: 'warning',
                    buttons: true,
                });
            </script>";
        } else {
            // New unique file name
            $new_file_name = uniqid('', true) . '.' . $file_ext;
            $file_destination = 'ScannedFile/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $file_destination)) {
                // Update query using a prepared statement
                $update_qry = "UPDATE officefile SET officeId = ?, shelf = ?, row = ?, BoxFileLabel = ?, fileContent = ?, date = ?, remark = ?, file = ?, departmentId = ?, rp = ?, catId = ?, year = ? WHERE id = ?";
                $update_stmt = mysqli_prepare($conn, $update_qry);
                mysqli_stmt_bind_param($update_stmt, "isssssssisisi", $OffID, $shelf, $row, $label, $conntent, $date, $remark, $new_file_name, $depID, $user, $catID, $year, $id);
                $res = mysqli_stmt_execute($update_stmt);

                if ($res) {
                    $history = "BF Label: " . $label . ", Row: " . $row . ", Content: " . $conntent . ", Remark: " . $remark;
                    $log_qry = "INSERT INTO officeFileLog (label, officeId, editingDetail, dateofUpdate, updater, catId, year) VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $log_stmt = mysqli_prepare($conn, $log_qry);
                    mysqli_stmt_bind_param($log_stmt, "sissssi", $label, $OffID, $history, $date, $user, $catID, $year);
                    mysqli_stmt_execute($log_stmt);
                    
                    echo "<script>
                        swal({
                            title: 'File Updated Successfully!',
                            icon: 'success',
                            buttons: true,
                        }).then(() => {
                            window.location.reload();
                        });
                    </script>";
                } else {
                    echo "<script>
                        swal({
                            title: 'Error Occurred!',
                            text: 'Please contact the system admin.',
                            icon: 'error',
                            buttons: true,
                        });
                    </script>";
                }
                mysqli_stmt_close($update_stmt);
            } else {
                echo "<script>
                    swal({
                        title: 'Failed to upload file!',
                        icon: 'error',
                        buttons: true,
                    });
                </script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php include "title.html" ?></title>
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
        @media print {
            @page {
                margin: 0;
            }
            body {
                margin: 1.6cm;
            }
        }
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
                                <p>Home</p>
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
                                    <h1 class="card-title" style="margin-left: 15%">Upload Scanned PDF File</h1>
                                    <center>
                                        <a href="manageFile.php"><button type="submit" name="sub" class="btn btn-primary" style="width: 200px;">All Files</button></a>
                                    </center>
                                </div>
                                <form method="post" action="" id="m2" enctype="multipart/form-data">
                                    <div class="card-body">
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
                                            <div class="col-md-6"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Select Office</label>
                                                    <select id="sel_office" class="form-control select2" name="office" required>
                                                        <option><?php echo htmlspecialchars($officeName); ?></option>
                                                        <?php
                                                        $res = mysqli_query($conn, "SELECT * FROM office");
                                                        while ($row = mysqli_fetch_array($res, MYSQLI_ASSOC)) {
                                                            ?>
                                                            <option value="<?php echo htmlspecialchars($row['officeName']); ?>"><?php echo htmlspecialchars($row['officeName']); ?></option>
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
                                                        <option><?php echo htmlspecialchars($rec['shelf']); ?></option>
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
                                                    <select id="sel_dep" class="form-control select2" name="department" required>
                                                        <option><?php echo htmlspecialchars($depName); ?></option>
                                                        <?php
                                                        $res2 = mysqli_query($conn, "SELECT * FROM department");
                                                        while ($row2 = mysqli_fetch_array($res2, MYSQLI_ASSOC)) {
                                                            ?>
                                                            <option value="<?php echo htmlspecialchars($row2['department']); ?>"><?php echo htmlspecialchars($row2['department']); ?></option>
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
                                                        <option><?php echo htmlspecialchars($catName); ?></option>
                                                        <?php
                                                        $res3 = mysqli_query($conn, "SELECT * FROM category");
                                                        while ($row3 = mysqli_fetch_array($res3, MYSQLI_ASSOC)) {
                                                            ?>
                                                            <option value="<?php echo htmlspecialchars($row3['catname']); ?>"><?php echo htmlspecialchars($row3['catname']); ?></option>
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
                                                        <option><?php echo htmlspecialchars($rec['year']); ?></option>
                                                        <?php
                                                        for ($i = 1996; $i < 2026; $i++) {
                                                            ?>
                                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                                            <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Row Number</label>
                                                    <input type="text" min="0" step="1" class="form-control" name="row" value="<?php echo htmlspecialchars($rec['row']); ?>" id="quantity" pattern="RW-(0[1-7])" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Box File Label</label>
                                                    <input type="text" required name="label" id="label" value="<?php echo htmlspecialchars($rec['BoxFileLabel']); ?>" class="form-control" pattern="BF-(0[1-9]|1[0-9]|2[0-7])">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>File Content</label>
                                                    <input type="text" required name="content" value="<?php echo htmlspecialchars($rec['fileContent']); ?>" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Date Created</label>
                                                    <input type="text" class="form-control" name="date" value="<?php echo htmlspecialchars($rec['date']); ?>" id="date" pattern="(0[1-9]|1[0-9]|2[0-9]|3[01])-(0[1-9]|1[012])-[0-9]{4}" required="" placeholder="DD-MM-YYYY">
                                                </div>
                                                <script type="text/javascript">
                                                    var zare = new Zemen();
                                                    document.getElementById('date').value = zare.format('DD-MM-YYYY');
                                                </script>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Remark</label>
                                                    <input type="text" name="remark" value="<?php echo htmlspecialchars($rec['remark']); ?>" class="form-control">
                                                </div>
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
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="content">
                <div class="container-fluid">
                    <div class="row"></div>
                </div>
            </section>
        </div>
        <footer class="main-footer">
            <?php include "../../footer.html"; ?>
        </footer>
        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>
    <script src="../../plugins/jquery/jquery.min.js"></script>
    <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="../../dist/js/adminlte.min.js"></script>
    <script src="../../dist/js/demo.js"></script>
    <script src="../../plugins/select2/js/select2.full.min.js"></script>
    <script>
        $(function() {
            bsCustomFileInput.init();
            $('.select2').select2()
            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        });

        function validateFileTypePDF() {
            var fileName = document.getElementById("scannedFile").value;
            var idxDot = fileName.lastIndexOf(".") + 1;
            var extFile = fileName.substr(idxDot, fileName.length).toLowerCase();
            if (extFile != "pdf") {
                swal({
                    title: 'Invalid file type (Only PDF allowed)!',
                    icon: 'warning',
                    buttons: true,
                });
                document.getElementById("scannedFile").value = "";
            }
        }
    </script>
</body>
</html>
<?php
// Close the database connection at the end of the script
if (isset($conn)) {
    mysqli_close($conn);
}
?>