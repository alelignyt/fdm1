<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FDM EPSS Hawassa Hub</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <script type="text/javascript" src="pages/forms/js/sweetalert.min.js"></script>
  <style type="text/css">
    body {
      background-image: url("images/boxfile.jpg");
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  
  <div class="card" style="width: 130%;height: 110%;">
    <div class="card-body login-card-body">

      <form method="POST" action="">
        <center><h1>FDM <span style="font-size: 12pt;">EPSS Hawassa Hub</span></h1></center>
        <label>Username</label>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="un" required placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>

        <label>Password</label>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="pw" required placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        
        <div class="card-footer text-center">
          <button type="submit" name="sub" class="btn btn-primary">Login</button>
          &nbsp; &nbsp; &nbsp; &nbsp;
          <a class="btn btn-warning" style="color: white" href="index.php">Cancel</a>
        </div>
      </form>
      
      <?php
      if (isset($_POST['sub'])) {
          // Include your database connection file
          include "pages/forms/db.php";

          // Get and sanitize user input
          $un = $_POST['un'];
          $pw = $_POST['pw'];
          $pw = md5($pw); // Note: MD5 is not secure for passwords. Consider using password_hash().
          
          // Use prepared statements to prevent SQL injection
          $stmt = $conn->prepare("SELECT un, pw, status, role FROM users WHERE un = ? AND pw = ? AND status = 'active'");
          $stmt->bind_param("ss", $un, $pw);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
              $row = $result->fetch_assoc();
              
              // Start a new session
              session_start();
              $_SESSION["user"] = $row['un'];
              $_SESSION["role"] = $row['role'];

              // Check if a session is already active
              if (!isset($_SESSION['user'])) {
                  header("location:login.php");
                  exit();
              } else {
                  // Redirect based on user role
                  if ($row["role"] == "Employee" || $row["role"] == "Admin") {
                      header("location:pages/forms/dashboard.php");
                      exit();
                  }
              }
          } else {
              // Incorrect credentials or inactive account
              echo '<script type="text/javascript">
                      swal("Incorrect Username, Password, or Inactive Account!", "", "warning");
                    </script>';
          }
          $stmt->close();
          $conn->close();
      }
      ?>

    </div>
    </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>