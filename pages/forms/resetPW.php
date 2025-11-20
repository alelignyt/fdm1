<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EPSA Hawassa Hub</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
    <script type="text/javascript" src="js/sweetalert.min.js"></script>
    <script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>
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
                                        <?php
                                        // Include the database connection file
                                        include "db.php";

                                        // Get the 'id' from the request, default to 0 if not set
                                        $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

                                        // Fetch the user's data
                                        $rec = null;
                                        if ($conn->connect_error) {
                                            die("Connection failed: " . $conn->connect_error);
                                        }

                                        // Prepared statement to get user details
                                        $stmt = $conn->prepare("SELECT fn, sn FROM users WHERE id = ?");
                                        $stmt->bind_param("i", $id);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        if ($result->num_rows > 0) {
                                            $rec = $result->fetch_assoc();
                                        }
                                        $stmt->close();
                                        $conn->close();
                                        ?>
            <h2>Reset password for <i> (<?php echo htmlspecialchars($rec['fn'] ?? '') . " " . htmlspecialchars($rec['sn'] ?? ''); ?>)</i></h2>
            </center>
              </div>
              <form method="POST" action="">
                <div class="card-body">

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
                  <button type="submit" name="sub" class="btn btn-primary">Reset</button>
                  
                  <button class="btn btn-warning"><a style="color: white" href="adminPage.php">Cancel</a></button>
                </div>
                </center>
              </form>
            </div>
            <?php
      if (isset($_POST['sub'])) {
          include "db.php";

          $newpw = $_POST['newpw'];
          $renewpw = $_POST['renewpw'];
          $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";

          // Check if passwords match
          if ($newpw === $renewpw) {
              // Hash the new password securely
              $hashed_password = password_hash($newpw, PASSWORD_DEFAULT);

              // Use a prepared statement to update the password
              $stmt_update = $conn->prepare("UPDATE users SET pw = ? WHERE id = ?");
              $stmt_update->bind_param("si", $hashed_password, $id);
              
              if ($stmt_update->execute()) {
                  // Success
                  echo "<script>
                          swal({
                            title: 'Password Reset Successful!',
                            text: '',
                            icon: 'success',
                            buttons: true,
                          }).then(() => {
                            window.location.replace('adminPage.php');
                          });
                        </script>";
              } else {
                  // Failure
                  echo "<script>
                          swal({
                            title: 'Error!',
                            text: 'Failed to reset password. Please try again.',
                            icon: 'error',
                            buttons: true,
                          });
                        </script>";
                  // Log the error for debugging
                  // echo "Error: " . $stmt_update->error;
              }

              $stmt_update->close();
          } else {
              // Passwords don't match
              echo "<script>
                      swal({
                        title: 'Password Mismatch!',
                        text: 'The new passwords do not match. Please try again.',
                        icon: 'warning',
                        buttons: true,
                      }).then(() => {
                        window.location.reload();
                      });
                    </script>";
          }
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