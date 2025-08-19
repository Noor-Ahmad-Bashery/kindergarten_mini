<!-- All Header Informaion -->
<?php require_once("includes/header.php"); ?>
<!-- Body Start -->
<body>

<!-- <script>
            navigator.geolocation.watchPosition(success, errorr);
            console.log("after nav called");
            
            function success(pos) {
              const lat = pos.coords.latitude;
              const lng = pos.coords.longitude;
              const accuracy = pos.coords.accuracy;
              console.log(lat, lng, accuracy);
              window.location.href = 'student_dashbord/getGeo.php';
            }

            function errorr(err) {
                if (err.code === 1) {
                    alert('Please allow geolocation access for us!');
                } else {
                    alert('Cannot get current location');
                }
            }
  </script>     -->
      
      
  
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html (Top Navbar + Side Navbar) -->
    <?php require_once("includes/navs.php");?>
    <!-- Show (Login )teacher User Data Limit 1 -->
    <?php
    $query = "SELECT * FROM tbl_student_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
    $result = mysqli_query($connection,$query);
    $resultSet = mysqli_fetch_assoc($result);
    // Counting Prest days (tbl_attendance)
    $resultCountPresentsDays = mysqli_query($connection,"SELECT student_id FROM tbl_student_attendance WHERE student_status = 1 AND student_id=".$_SESSION["user_id"]."");
    $resultSetCountPresentsDays = mysqli_num_rows($resultCountPresentsDays);
    // Counting Absetns days  (tbl_attendance)
    $resultCountAbsentDays = mysqli_query($connection,"SELECT student_id FROM tbl_student_attendance WHERE student_status = 0 AND student_id=".$_SESSION["user_id"]."");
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
                  // ============================================ Student Messages =================================
                  // =============== Update ==============================
                  // If student information update 100%
                  if(isset($_GET["up_s_pro_done"])){
                    showAlertBox("success","Updated: ","Student Informaion Has been updated.");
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
            // ====================================== Student SECTION =================================================
            // if (teacher) have value show these else show card.php
            if(isset($_GET["student"])){
              
              $value = $_GET["student"];
              switch($value){
                // Student Record Menu/
                case "s_r":
                  require_once("pages/student/student_records.php");
                  break;
             
                // student attendance record Menu
                case "s_att_r":
                  require_once("pages/student/student_attendance_record.php");
                  break;
                // Student Fee Menu
                case "p_fee":
                  require_once("pages/student/student_fee_information.php");
                  break;
                // Student Timetable Menu
                case "c_table":
                  require_once("pages/student/class_time_table.php");
                  break;
                // student Health Report Menu
                case "s_lth_port":
                  require_once("pages/student/student_health_report.php");
                  break;
                // Student Update its user name
                case "s_pro":
                  require_once("pages/student/update_student_profile.php");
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