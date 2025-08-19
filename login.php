<?php require_once("admin_dashbord/includes/db_connection.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Jahan Kindergarden</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="admin_dashbord/vendors/feather/feather.css">
    <link rel="stylesheet" href="admin_dashbord/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="admin_dashbord/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="admin_dashbord/vendors/datatables.net-bs4/dataTables.bootstrap4.css">
    <link rel="stylesheet" href="admin_dashbord/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" type="text/css" href="admin_dashbord/js/select.dataTables.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="admin_dashbord/css/vertical-layout-light/style.css">
    <!-- endinject -->
    <link rel="shortcut icon" href="admin_dashbord/images/myLogo.svg" />
    <!-- Fontaewsome -->
    <link rel="stylesheet" href="admin_dashbord/css/fontawesome-free-5.15.2-web/css/all.css">
</head>
<!-- =============================================================== -->
<!-- Get User data -->
<?php 

if(isset($_POST["login"])){
    // Remove Tags
    $username = strip_tags($_POST["username"]);
    $password = strip_tags($_POST["password"]);
    $account_name = strip_tags($_POST["account_type"]);
    $query = NULL;
    $result = NULL;
    // Start From Here

    // which table to load
    if($account_name == 1){
      // Admin
      $query = "SELECT * FROM tbl_username_admin WHERE username = '$username' AND password = '$password' LIMIT 1";
      $result = mysqli_query($connection, $query);
    }
    elseif($account_name == 2){
      // teacher
      $query = "SELECT * FROM tbl_username_teacher WHERE username = '$username' AND password = '$password' LIMIT 1";
      $result = mysqli_query($connection, $query);
    }
    elseif($account_name == 3){
      // student
      $query = "SELECT * FROM tbl_username_student WHERE username = '$username' AND password = '$password' LIMIT 1";
      $result = mysqli_query($connection, $query);
    }
  
    elseif($account_name == 4){
      // doctor
      $query = "SELECT * FROM tbl_username_doctor WHERE username = '$username' AND password = '$password' LIMIT 1";
      $result = mysqli_query($connection, $query);
    }
    elseif($account_name == 5){
      // doctor
      $query = "SELECT * FROM tbl_username_finance WHERE username = '$username' AND password = '$password' LIMIT 1";
      $result = mysqli_query($connection, $query);
    }
    else{

    }

    // check if username was fonund or not
    if(mysqli_num_rows($result) > 0){
        $resultSet = mysqli_fetch_assoc($result);
        $_SESSION["account_type"] = $account_name;
        $_SESSION["user_id"] = $resultSet["user_id"];
        $_SESSION["username"] = $resultSet["username"];
        // redirecting to diffrent account
        switch($account_name){
          case 1:
            $_SESSION["admin"] = $account_name;
            redirect("admin_dashbord/index.php");
            break;
          case 2:
            $_SESSION["teacher"] = $account_name;
            redirect("teacher_dashbord/index.php");
            break;
          case 3:
            $_SESSION["student"] = $account_name;
            redirect("student_dashbord/index.php");
            break;
          case 4:
            $_SESSION["doctor"] = $account_name;
            redirect("doctor_dashbord/index.php");
            break;
          case 5:
            $_SESSION["finance"] = $account_name;
            redirect("finance_dashbord/index.php");
            break;
          default:
            break;
        }
    }else{
        redirect("login.php?false=1");
    }
    
}

?>
<!-- Body Start -->
<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div style="background-color:rgba(30, 32, 40, 3)" class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5">

              <div class="brand-logo">
                <img src="admin_dashbord/images/myLogo.svg" alt="logo" class="text-center" height="60px">
              </div>
             
              <h4>Hello! let's get started</h4>
                     
              <h6 class="font-weight-light">Login to continue.</h6>
              <?php 
            //   if username was incorrect show this
              if(isset($_GET["false"])){
                  showAlertBox("danger","Failure:","Username, Password or Account Type is incorrect try agin.");
              }

            //   If user logout show this login
              if(isset($_GET["logout"])){
                showAlertBox("success","Success:","You have logout.");
            }

            //   If user try to Login without Authintication show this
            if(isset($_GET["login"])){
              showAlertBox("danger","Failure:","You must login first.");
          }
              ?>
              
              <form action="login.php" method="POST" enctype="multipart/form-data" class="pt-3">
              <!-- Username -->
                <div class="form-group">
                  <input type="text" class="form-control form-control-lg" id="exampleInputEmail1" placeholder="Username" required ="required" name="username">
                </div>
                <!-- Password -->
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Password" required ="required" name="password">
                </div>
                <!-- Show Password -->
                <div class="d-block text-right">
                    <button type="button" class="text-primary border-0 bg-white " id="show-password">Show Password <i class="fas fa-eye ml-3"></i></button>
                </div>
                <!-- Account Name(type) -->
                <div class="form-group">
                    <select name="account_type" class="form-control form-control-lg text-primary" required ="required">
                        <option value="" selected disabled>-- Select Your Account Type --</option>
                        <option value="1">Admin</option>
                        <option value="2">Teacher</option>
                        <option value="3">Student</option>
                        <option value="4">Doctor</option>
                        <option value="5">Finance</option>
                    </select>
                </div>
                <div class="mt-3">
                    <input type="submit" name="login" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn" value="SIGN IN">
                    
            

                </div>
           
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="admin_dashbord/vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="admin_dashbord/vendors/chart.js/Chart.min.js"></script>
  <script src="admin_dashbord/vendors/datatables.net/jquery.dataTables.js"></script>
  <script src="admin_dashbord/vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="admin_dashbord/js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="admin_dashbord/js/off-canvas.js"></script>
  <script src="admin_dashbord/js/hoverable-collapse.js"></script>
  <script src="admin_dashbord/js/template.js"></script>
  <script src="admin_dashbord/js/settings.js"></script>
  <script src="admin_dashbord/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="admin_dashbord/js/dashboard.js"></script>
  <script src="admin_dashbord/js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
  
  <!-- Fontaewome JS -->
  <script src="admin_dashbord/css/fontawesome-free-5.15.2-web/js/all.js"></script>
  <!-- My Code -->
  <script src="admin_dashbord/js/myCode.js"></script>
</body>

</html>