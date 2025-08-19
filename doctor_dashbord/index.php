<!-- All Header Informaion -->
<?php require_once("includes/header.php"); ?>
<!-- Body Start -->
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html (Top Navbar + Side Navbar) -->
    <?php require_once("includes/navs.php"); ?>

    <!-- Show (Login )teacher User Data Limit 1 -->
    <?php
    $query = "SELECT * FROM tbl_doctor_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
    $result = mysqli_query($connection,$query);
    $resultSet = mysqli_fetch_assoc($result);
    // resultSetDoctorCount Counting total student report that doctor have taken
    $resultDoctorCount = mysqli_query($connection, "SELECT * FROM tbl_student_health_records");
    $resultSetDoctorCount = mysqli_num_rows($resultDoctorCount);
    // Counting Prest days (tbl_attendance)
    $resultCountPresentsDays = mysqli_query($connection,"SELECT doctor_id FROM tbl_doctor_attendance WHERE doctor_status = 1 AND doctor_id=".$_SESSION["user_id"]."");
    $resultSetCountPresentsDays = mysqli_num_rows($resultCountPresentsDays);
    // Counting Absetns days  (tbl_attendance)
    $resultCountAbsentDays = mysqli_query($connection,"SELECT doctor_id FROM tbl_doctor_attendance WHERE doctor_status = 0 AND doctor_id=".$_SESSION["user_id"]."");
    $resultSetCountAbsentDays = mysqli_num_rows($resultCountAbsentDays);
    ?>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcome <?php $_SESSION["name"] = $resultSet["name"]; echo $resultSet["name"]; ?></h3>
                  <!-- Display All Fauiler And Success Messages -->
                  <?php 
                  // If user info is inserted 100%
                  // ============================================ Doctor Messages =================================
                  // =============== Update ==============================
                  // If Doctor information update 100%
                  if(isset($_GET["up_d_pro_done"])){
                    showAlertBox("success","Updated: ","Doctor Informaion Has been updated.");
                  }
                  elseif(isset($_GET["add_n_lth_port"])){
                    showAlertBox("success","Save: ","Student Health Report Saved.<a href='index.php?doctor=s_lth_r'>See Student Health Records.</a>");
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
          <!-- All Content Will be Showing Here inside this div -->
          <!-- Card + Content -->
          <div class="row">
            <?php
            // ====================================== Docotr SECTION =================================================
            // if (Doctor) have value show these else show card.php
            if(isset($_GET["doctor"])){
              
              $value = $_GET["doctor"];
              switch($value){
                // Student Health Record Menu
                case "s_lth_r":
                  require_once("pages/student_health_report/student_health_report.php");
                  break;
                // Doctor attendance record Menu
                case "d_att_r":
                  require_once("pages/student_health_report/doctor_attendance_record.php");
                  break;
                // Add new student Health Report Menu
                case "a_n_lth_port":
                  require_once("pages/student_health_report/add_new_health_report.php");
                  break;
                // Doctor Update its user name
                case "d_pro":
                  require_once("pages/student_health_report/update_doctor_profile.php");
                  break;
                default:
                  redirect("error-404.php");
                  break;
              }
            } 

            else{
                require_once("includes/card.php");
            }
            
            ?> 
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2022. </span>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller + Footer information -->
<?php require_once("includes/footer.php"); ?>
<!-- Start from user profile  -->