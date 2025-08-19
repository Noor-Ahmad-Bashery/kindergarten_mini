<?php 
require_once("db_connection.php");

//  Show User Data
$query = NULL;
$result = NULL;
if($_SESSION["account_type"] == 1){
  // admin
  $query = "SELECT * FROM tbl_admin_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
  $result = mysqli_query($connection,$query);
}
elseif($_SESSION["account_type"] == 2){
  // teacher
  $query = "SELECT * FROM tbl_teacher_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
  $result = mysqli_query($connection,$query);
}
elseif($_SESSION["account_type"] == 3){
  // student
  $query = "SELECT * FROM tbl_student_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
  $result = mysqli_query($connection,$query);
}

elseif($_SESSION["account_type"] == 4){
  // doctor
  $query = "SELECT * FROM tbl_doctor_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
  $result = mysqli_query($connection,$query);
}
elseif($_SESSION["account_type"] == 5){
  // finance
  $query = "SELECT * FROM tbl_username_finance WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
  $result = mysqli_query($connection,$query);
}

$resultSet = mysqli_fetch_assoc($result);

?>

<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo mr-5" href="index.php"><img src="images/myLogo.svg" class="mr-2" alt="logo"/></a>
        <a class="navbar-brand brand-logo-mini" href="index.php"><img src="images/myLogo.svg" alt="logo"/></a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span class="icon-menu"></span>
        </button>
        <ul class="navbar-nav mr-lg-2">
          <!-- 
          <li class="nav-item nav-search d-none d-lg-block">
            <div class="input-group">
              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">
                <span class="input-group-text" id="search">
                  <i class="icon-search"></i>
                </span>
              </div>
			  
				<form action="#" method="GET" enctype="multipart/form-data">
                <input type="search" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">
              </form>
			 
            </div>
          </li>
		   -->
        </ul>
        <ul class="navbar-nav navbar-nav-right">
          <li class="nav-item nav-profile dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
              <img src="../admin_dashbord/<?php echo $resultSet["image"]; ?>" alt="User Profile"/>
            </a>
            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
              <a href="index.php?teacher=t_pro&pro_t_id=<?php echo $_SESSION["user_id"]; ?>" class="dropdown-item">
                <i class="fas fa-user-alt mr-3 text-primary"></i>
                Profile
              </a>
              <a href="logout.php" class="dropdown-item">
                <i class="fas fa-sign-out-alt mr-3 text-primary"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="icon-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      <?php require_once("setting_gif.php"); ?>
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->
        <!-- Sidebar Nav -->
          <?php require_once("sidebar_nav.php"); ?>