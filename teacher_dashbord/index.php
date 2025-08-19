<!-- All Header Informaion -->
<?php require_once("includes/header.php"); ?>
<!-- Body Start -->
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html (Top Navbar + Side Navbar) -->
    <?php require_once("includes/navs.php"); ?>

    <!-- Show (Login )teacher User Data Limit 1 -->
    <?php
    $query = "SELECT * FROM tbl_teacher_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
    $result = mysqli_query($connection,$query);
    $resultSet = mysqli_fetch_assoc($result);

    // Counting Teachers
    $resultTeacher = mysqli_query($connection,"SELECT * FROM tbl_teacher_info");
    $resultSetTeacher = mysqli_num_rows($resultTeacher);
    // Counting Student In the class (tbl_Class)
    $resultClassCount = mysqli_query($connection,"SELECT class_id FROM tbl_class WHERE user_id_first =".$_SESSION["user_id"]." OR user_id_second=".$_SESSION["user_id"]."");
    $resultSetClassCount = mysqli_fetch_assoc($resultClassCount); // use tbl_student_info
    
    $resultStudent = mysqli_query($connection,"SELECT * FROM tbl_student_info  WHERE class_id = ".$resultSetClassCount["class_id"]."");
    
    $resultSetStudent = mysqli_num_rows($resultStudent);
    // Counting Prest days (tbl_attendance)
    $resultCountPresentsDays = mysqli_query($connection,"SELECT teacher_id FROM tbl_teacher_attendance WHERE teacher_status = 1 AND teacher_id=".$_SESSION["user_id"]."");
    $resultSetCountPresentsDays = mysqli_num_rows($resultCountPresentsDays);
    // Counting Absetns days  (tbl_attendance)
    $resultCountAbsentDays = mysqli_query($connection,"SELECT teacher_id FROM tbl_teacher_attendance WHERE teacher_status = 0 AND teacher_id=".$_SESSION["user_id"]."");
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
                  // ============================================ Teachers Messages =================================
                  // =============== Update ==============================
                  // If teacher information update 100%
                  if(isset($_GET["up_t_pro_done"])){
                    showAlertBox("success","Updated: ","Teacher Informaion Has been updated.");
                  }
                  if(isset($_GET["up_p_done"])){
                    showAlertBox("success","Updated: ","Plnae Informaion Has been updated.");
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
            // ====================================== TEACHER SECTION =================================================
            // if (teacher) have value show these else show card.php
            if(isset($_GET["teacher"])){
              
              $value = $_GET["teacher"];
              switch($value){
                // Student Record Menu
                case "s_r":
                  require_once("pages/student/student_records.php");
                  break;
                // Take new student attendance Menu
                case "s_att":
                  require_once("pages/student/student_attendance.php");
                  break;
                // student attendance record Menu
                case "s_att_r":
                  require_once("pages/student/student_attendance_record.php");
                  break;
                // student Health Report Menu
                case "s_lth_port":
                  require_once("pages/student/student_health_report.php");
                  break;
                // Teacher attendance Record Menu
                case "t_att_r":
                  require_once("pages/student/teacher_attendance_record.php");
                  break;
                // Teacher Update its user name
                case "t_pro":
                  require_once("pages/student/update_teacher_profile.php");
                  break;
                // Plane Book Report Menu
                case "p_b":
                  require_once("pages/student/add_new_plane_book.php");
                  break;
                  case "d_p_b":
                    require_once("pages/student/plan_book_record.php");
                    break;
                case "up_t_p_b":
                  require_once("pages/student/update_plane_book.php");
                  break;
                  case "p_b_r":
                    require_once("pages/student/plan_book_record.php");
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