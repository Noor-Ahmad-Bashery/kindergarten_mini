<!-- All Header Informaion -->
<?php require_once("includes/header.php"); ?>
<!-- Body Start -->
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html (Top Navbar + Side Navbar) -->
    <?php require_once("includes/navs.php"); ?>

    <!-- Show Admin User Data Limit 1 -->
    <?php 
    
    $query = "SELECT * FROM  tbl_finance_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
    $result = mysqli_query($connection,$query);
    $resultSet = mysqli_fetch_assoc($result);

    // Counting Teachers
    $resultTeacher = mysqli_query($connection,"SELECT * FROM tbl_teacher_info");
    $resultSetTeacher = mysqli_num_rows($resultTeacher);
    // Counting Student
    $resultStudent = mysqli_query($connection,"SELECT * FROM tbl_student_info");
    $resultSetStudent = mysqli_num_rows($resultStudent);
    // Counting Employee
    $resultEmployee = mysqli_query($connection,"SELECT * FROM tbl_employee_info");
    $resultSetEmployee = mysqli_num_rows($resultEmployee);
    // Counting Admin
    $resultAdmin = mysqli_query($connection,"SELECT * FROM tbl_admin_info");
    $resultSetAdmin = mysqli_num_rows($resultAdmin);
    ?>
    
    <?php 
    $system_condition = NULL;
    // Insert Into Expair Date Table is today_date == admission_expaire_date
    $today_Date = date("Y-m-d");
    $expireAdmissionResult = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE admission_end_date='$today_Date'");
    // check weather we have student that need to renew there admission
    if(mysqli_num_rows($expireAdmissionResult) > 0){
      while($expireAdmissionResultSet = mysqli_fetch_assoc($expireAdmissionResult)){
        $expire_sid = $expireAdmissionResultSet["sid"];
        $expire_month = $expireAdmissionResultSet["month"];
        $expire_year = $expireAdmissionResultSet["year"];
        // Check if the data for same users exists or not in tbl_expaire_admission
        $checkExpiteAdmissionTblResult = mysqli_query($connection,"SELECT * FROM tbl_expire_admission WHERE sid=$expire_sid AND month=$expire_month AND year='$expire_year'");
        if(mysqli_num_rows($checkExpiteAdmissionTblResult) <= 0){
          // User not Found
          // Insert Query
          $insert_into_tbl_expire_date = mysqli_query($connection,"INSERT INTO tbl_expire_admission VALUES (NULL,$expire_sid,$expire_month,'$expire_year')");
          $system_condition = 0;
        }else{
          // User found
          // Do Nothing
        } 
      }      
    }
    else{
      $system_condition = 1;
    }
    ?>

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Welcommme <?php $_SESSION["name"] = $resultSet["name"]; echo $resultSet["name"]; ?></h3>
                  <h6 class="font-weight-normal mb-0"><?php if($system_condition == 1){echo "<p class='text-white bg-success p-1'><i class='fas fa-info-circle mx-2'></i> All sudent admissions are up to date.</p>"; } else{showAlertBox("warning","Renew Admission: ","Some student needs to renew there Admission.<a href='index.php?admission=py_ex_ion'>See Expaired Admissions.</a>"); } ?></h6>
                  <!-- Display All Fauiler And Success Messages -->
                  <?php 
                  // If user info is inserted 100%
                  // ============================================ Teachers Messages =================================
                  if(isset($_GET["add_n_t"])){
                    showAlertBox("success","Saved: ","Teacher information have been saved.<a href='index.php?teacher=create_t_pro'>Create Username For Teacher</a>");
                  }
                  if(isset($_GET["up_f_pro_done"])){
                    showAlertBox("success","Updated: ","Finance Informaion Has been updated.");
                  }
               

                  // ============================================ Admission =================================
                  // If Admission Paid Complete 100%
                  elseif (isset($_GET["n_ion"])) {
                    showAlertBox("success", "Success: ", "Admission Paid Successfully.");
                  }
                  // Updateing Half Admission 100% Complete
                  elseif (isset($_GET["u_ion_id_done"])) {
                    showAlertBox("success", "Amount Updated: ", "Student Paid <strong class='text-primary'>Full</strong> Amount Of Fee       Successfully.");
                  }
                  // Updateing Half Admission 100% Complete
                  elseif (isset($_GET["u_ion_id_h_done"])) {
                    showAlertBox("success", "Amount Updated: ", "Student Paid <strong class='text-primary'>Half</strong> Amount Of Fee Successfully.");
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
            
            if (isset($_GET["finance"])) {

              $value = $_GET["finance"];
              switch ($value) {
                case "f_r":
                  require_once("pages/finance/finance_records.php");
                  break;
                case "f_pro":
                  require_once("pages/finance/finance_profile.php");
                  break;   
              }
            }
            // ====================================== STUDENT SECTION =================================================
          
            
            // ====================================== STUDENT ADMISSION SECTION =================================================
          elseif (isset($_GET["admission"])) {

            $value = $_GET["admission"];
            switch ($value) {
              case "n_ion":
                require_once("pages/student_admission/new_admission.php");
                break;
              case "py_f_ion":
                require_once("pages/student_admission/paid_full_admission.php");
                break;
              case "py_h_ion":
                require_once("pages/student_admission/paid_half_admission.php");
                break;
              case "py_ex_ion":
                require_once("pages/student_admission/expire_admission.php");
                break;
              case "n_roll_ion":
                require_once("pages/student_admission/enroll_new_student.php");
                break;
              default:
                redirect("error-404.php");
                break;
            }
          }
          // Update Half Admission Parameter
          elseif (isset($_GET["update_h_ion"])) {

            $value = $_GET["update_h_ion"];
            switch ($value) {
              case "u_h_ion":
                require_once("pages/student_admission/update_half_admission.php");
                break;
              default:
                redirect("error-404.php");
                break;
            }
          }
     

          // ========================================================== Attendace Section ==================================
          elseif (isset($_GET["attendance"])) {
            $value = $_GET["attendance"];
            switch ($value) {
             
              case "f_att_r":
                require_once("pages/finance/finance_attendance_record.php");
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