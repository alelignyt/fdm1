<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php include "title.html"?></title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper" style="margin-right: 20%">
    <section class="content-header">
      <div class="container-fluid">
      </div></section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <center>
                  <h2>Change password</h2>
                </center>
              </div>
              <form method="POST" action="">
                <div class="card-body">

                  <div class="form-group">
                    <label>Current password</label>
                    <input type="password" name="cpw" required class="form-control" >
                  </div>

                  <div class="form-group">
                    <label>New password</label>
                    <input type="password" name="newpw" required class="form-control" >
                  </div>

                  <div class="form-group">
                    <label>Confirm password</label>
                    <input type="password" name="renewpw" required class="form-control" >
                  </div>
                </div>
                <center>
                  <div class="card-footer">
                    <button type="submit" name="sub" class="btn btn-primary">Change</button>
                    <button class="btn btn-warning"><a style="color: white" href="../../index.php">Cancel</a></button>
                  </div>
                </center>
              </form>
            </div>
            <?php
            // Check if the form was submitted
            if (isset($_POST['sub'])) {
                // Check if a session is already started, if not, start it
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }

                // Include the database connection file
                include "db.php";

                // Sanitize and get user input
                $cpw = $_POST['cpw'];
                $newpw = $_POST['newpw'];
                $renewpw = $_POST['renewpw'];
                $un = $_SESSION["user"];

                // Check for a valid database connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Check if the user is logged in
                if (isset($_SESSION["user"])) {
                    // Prepare and execute a SELECT statement to get the current user's password
                    $stmt = $conn->prepare("SELECT pw, role FROM users WHERE un = ?");
                    $stmt->bind_param("s", $un);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $row = $res->fetch_assoc();
                    $stmt->close();

                    // Check if the provided current password is correct
                    if (md5($cpw) == $row["pw"]) {
                        // Check if the new password and confirm password match
                        if ($newpw == $renewpw) {
                            // Hash the new password and update the database
                            $newpw_md5 = md5($newpw);
                            $stmt2 = $conn->prepare("UPDATE users SET pw = ? WHERE un = ?");
                            $stmt2->bind_param("ss", $newpw_md5, $un);
                            $re = $stmt2->execute();
                            $stmt2->close();

                            if ($re) {
                                // Redirect based on user role
                                if ($row["role"] == "Employee") {
                                    header("location: manageFile.php");
                                } else if ($row["role"] == "Admin") {
                                    header("location: adminPage.php");
                                }
                                exit();
                            } else {
                                echo "<h3 style='color:red'>Password update failed. Please try again.</h3>";
                            }
                        } else {
                            echo "<h3 style='color:red'>New passwords do not match.</h3>";
                        }
                    } else {
                        echo "<h3 style='color:red'>Please enter the current password correctly.</h3>";
                    }
                } else {
                    header("location: relogin.php");
                    exit();
                }

                // Close the database connection
                $conn->close();
            }
            ?>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>

</body>
</html>