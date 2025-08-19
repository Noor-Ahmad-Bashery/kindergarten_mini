<!-- All Header Informaion -->
<?php require_once("includes/header.php"); ?>
<!-- Body Start -->
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html (Top Navbar + Side Navbar) -->
    <?php require_once("includes/navs.php"); ?>

    <!-- Show Admin User Data Limit 1 -->
    <?php 
    
    $query = "SELECT * FROM tbl_admin_info WHERE user_id = ".$_SESSION["user_id"]. " LIMIT 1";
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
                  if(isset($_GET["add_n_t"])){
                    showAlertBox("success","Saved: ","Teacher information have been saved.<a href='index.php?teacher=create_t_pro'>Create Username For Teacher</a>");
                  }
                  // If user Profile is created 100%
                  elseif(isset($_GET["t_pro_add"])){
                    showAlertBox("success","Created: ","Teacher Profile Has been created.");
                  }
                  // =============== Update ==============================
                  // If teacher information update 100%
                  elseif(isset($_GET["up_t_done"])){
                    showAlertBox("success","Updated: ","Teacher Informaion Has been updated.");
                  }
                  // ============================================ Students =================================
                  // If Student Registerd Successfully 100%
                  elseif(isset($_GET["add_n_s"])){
                    showAlertBox("success","Saved: ","Student information have been saved.<a href='index.php?student=create_s_pro'>Create Username For Student</a>");
                  }
                  elseif(isset($_GET["add_n_s"])){
                    showAlertBox("success","Saved: ","Student information have been saved.<a href='index.php?student=create_s_pro'>Create Username For Student</a>");
                  }
                  // If user Profile is created 100%
                  elseif(isset($_GET["s_pro_add"])){
                    showAlertBox("success","Created: ","Student Profile Has been created.");
                  }
                  elseif(isset($_GET["f_pro_add"])){
                    showAlertBox("success","Created: ","Finance Profile Has been created.");
                  }
                   // ============================================ Students =================================
                  // If Student Registerd Successfully 100%
                  elseif(isset($_GET["add_n_f"])){
                    showAlertBox("success","Saved: ","finance information have been saved.<a href='index.php?finance=create_f_pro'>Create Username For Finance</a>");
                  }
                  
                  // If user Profile is created 100%
                  elseif(isset($_GET["f_pro_add"])){
                    showAlertBox("success","Created: ","finance Profile Has been created.");
                  }
                  // =============== Update ==============================
                  // If teacher information update 100%
                  elseif(isset($_GET["up_s_done"])){
                    showAlertBox("success","Updated: ","Student Informaion Has been updated.");
                  }
                  elseif(isset($_GET["up_f_done"])){
                    showAlertBox("success","Updated: ","Finance Informaion Has been updated.");
                  }
                   // =============== Update ==============================
                  // If finance information update 100%
                  elseif(isset($_GET["up_f_done"])){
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
                  // ============================================ Employee =================================
                  // If Employee Registerd Successfully 100%
                  elseif(isset($_GET["add_n_emp"])){
                    showAlertBox("success","Saved: ","Employee information have been saved.<a href='index.php?employee=emp_r'>See Employees Records.</a>");
                  }
                  // =============== Update ==============================
                  // If Employee information update 100%
                  elseif(isset($_GET["up_emp_done"])){
                    showAlertBox("success","Updated: ","Employee Informaion Has been updated.");
                  }
                  // ============================================ Doctor =================================
                  // If Doctor Registerd Successfully 100%
                  elseif(isset($_GET["add_n_doc"])){
                    showAlertBox("success","Saved: ","Doctor information have been saved.<a href='index.php?doctor=create_doc_pro'>Create Username For Doctor</a>");
                  }
                  // If Doctor Profile is created 100%
                  elseif(isset($_GET["doc_pro_add"])){
                    showAlertBox("success","Created: ","Doctor Profile Has been created.");
                  }
                  // =============== Update ==============================
                  // If Employee information update 100%
                  elseif(isset($_GET["up_doc_done"])){
                    showAlertBox("success","Updated: ","Doctor Informaion Has been updated.");
                  }
                  // ============================================ Class =================================
                  // If Timetable is created 100%
                  elseif(isset($_GET["a_n_time_done"])){
                    showAlertBox("success","Success: ","Timetable Has Been Created.");
                  }
                  // If Class is created 100%
                  elseif(isset($_GET["c_r_add"])){
                    showAlertBox("success","Success: ","Class Has Been Created.");
                  }
                  elseif(isset($_GET["c_r"])){
                    showAlertBox("success","Success: ","Class successfully Updated.");
                  }
                  elseif(isset($_GET["u_t"])){
                    showAlertBox("success","Success: ","timetable successfully Updated.");
                  }
                  // ============================================ Admin =================================
                  // If Student Registerd Successfully 100%
                  elseif(isset($_GET["add_n_min"])){
                    showAlertBox("success","Saved: ","Admin information have been saved.<a href='index.php?admin=create_min_pro'>Create Username For Admin</a>");
                  }
                  // If user Profile is created 100%
                  elseif(isset($_GET["min_pro_add"])){
                    showAlertBox("success","Created: ","Admin Profile Has been created.");
                  }
                  // =============== Update ==============================
                  // If Admin information update 100%
                  elseif(isset($_GET["up_min_done"])){
                    showAlertBox("success","Updated: ","Admin Informaion Has been updated.");
                  }
                  // If Admin Profile update 100%
                  elseif(isset($_GET["up_min_pro_done"])){
                    showAlertBox("success","Updated: ","Admin Profile Has been updated.");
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
                case "a_n_t":
                  require_once("pages/add_new_teacher.php");
                  break;
                case "t_r":
                  require_once("pages/teacher_records.php");
                  break;
                case "create_t_pro":
                  require_once("pages/create_profile.php");
                  break;
                case "create_t_pro_f":
                  require_once("pages/create_profile_form.php");
                  break;
                case "t_pro":
                  require_once("pages/teacher_porfiles.php");
                  break;
                // Remaing
                case "m_to_t":
                  require_once("pages/message_to_teacher.php");
                  break;
                // Update And Delete Section of teacher
                case "up_t_info":
                  require_once("pages/update_teacher_info.php");
                  break;
                default:
                  redirect("error-404.php");
                  break;
              }
            } 
            // ====================================== STUDENT SECTION =================================================
            elseif(isset($_GET["student"])){
              
              $value = $_GET["student"];
              switch($value){
                case "a_n_s":
                  require_once("pages/student/add_new_student.php");
                  break;
                case "s_r":
                  require_once("pages/student/student_records.php");
                  break;
                case "create_s_pro":
                  require_once("pages/student/create_student_profile.php");
                  break;
                case "create_s_pro_f":
                  require_once("pages/student/create_student_profile_form.php");
                  break;
                case "s_pro":
                  require_once("pages/student/student_porfiles.php");
                  break;
                // This remaing and student health report section
                case "m_to_t":
                  require_once("pages/student/message_to_student.php");
                  break;
                case "track":
                require_once("pages/student/live.html");
                break; 
                  // Update And Delete Section of teacher
                case "up_s_info":
                  require_once("pages/student/update_student_info.php");
                  break;
                default:
                  redirect("error-404.php");
                  break;
              }
            }

                // ====================================== Finance SECTION =================================================
                elseif(isset($_GET["finance"])){
              
                  $value = $_GET["finance"];
                  switch($value){
                    case "a_n_f":
                      require_once("pages/finance/add_new_finance.php");
                      break;
                    case "f_r":
                      require_once("pages/finance/finance_records.php");
                      break;
                    case "create_f_pro":
                      require_once("pages/finance/create_finance_profile.php");
                      break;
                    case "create_f_pro_f":
                      require_once("pages/finance/create_finance_profile_form.php");
                      break;
                    case "f_pro":
                      require_once("pages/finance/finance_porfiles.php");
                      break;
                   
                    case "up_f_info":
                      require_once("pages/finance/update_finance_info.php");
                      break;
                    default:
                      redirect("error-404.php");
                      break;
                  }
                }
            
           
          // ========================================================== Employee Section ==================================
          elseif (isset($_GET["employee"])) {

            $value = $_GET["employee"];
            switch ($value) {
              case "emp_r":
                require_once("pages/employee/employee_records.php");
                break;
              case "a_n_emp":
                require_once("pages/employee/add_new_employee.php");
                break;
                case "em_cl":
                  require_once("pages/class/add_new_class_and_see_record.php");
                  break;
              // Update And Delete Section of teacher
              case "up_emp_info":
                require_once("pages/employee/update_employee_info.php");
                break;
              default:
                redirect("error-404.php");
                break;
            }
          }

          // ========================================================== Doctor Section ==================================
          elseif (isset($_GET["doctor"])) {
            $value = $_GET["doctor"];
            switch ($value) {
              case "a_n_doc":
                require_once("pages/doctor/add_new_doctor.php");
                break;
              case "doc_r":
                require_once("pages/doctor/doctor_records.php");
                break;
              case "doc_pro":
                require_once("pages/doctor/doctor_profiles.php");
                break;
              case "create_doc_pro":
                require_once("pages/doctor/create_doctor_profile.php");
                break;
              case "create_doc_pro_f":
                require_once("pages/doctor/create_doctor_profile_form.php");
                break;
              case "lth_port_r":
                require_once("pages/doctor/health_report_records.php");
                break;
              case "m_t_doc": // remaing this part alsow
                require_once("pages/doctor/message_to_doctor.php");
                break;
              case "up_doc_info":
                require_once("pages/doctor/update_doctor_info.php");
                break;
              default:
                redirect("error-404.php");
                break;
            }
          }

          // ========================================================== Report Section ==================================
          elseif (isset($_GET["report"])) {
            $value = $_GET["report"];
            switch ($value) {
              case "t_port":
                require_once("pages/report/teacher_report.php");
                break;
              case "s_port":
                require_once("pages/report/student_report.php");
                break;
              case "emp_port":
                require_once("pages/report/employee_report.php");
                break;
              case "s_lth_port":
                require_once("pages/report/student_health_report.php");
                break;
              case "c_port":
                require_once("pages/report/class_report.php");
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
              case "a_n_t_att":
                require_once("pages/attendance/add_new_teacher_attendance.php");
                break;
              case "a_n_f_att":
                require_once("pages/attendance/add_new_finance_attendance.php");
                break;
              case "t_att_r":
                require_once("pages/attendance/teacher_attendance_record.php");
                break;
              case "f_att_r":
                require_once("pages/attendance/finance_attendance_record.php");
                break;
              case "a_n_doc_att":
                require_once("pages/attendance/add_new_doctor_attendance.php");
                break;
              case "doc_att_r":
                require_once("pages/attendance/doctor_attendance_record.php");
                break;
              case "a_n_emp_att": // Start From Here
                require_once("pages/attendance/add_new_employee_attendance.php");
                break;
              case "emp_att_r":
                require_once("pages/attendance/employee_attendance_record.php");
                break;
              default:
                redirect("error-404.php");
                break;
            }
          }

          // ========================================================== Class Section ==================================
          elseif (isset($_GET["class"])) {
            $value = $_GET["class"];
            switch ($value) {
              case "a_n_c_show_r":
                require_once("pages/class/add_new_class_and_see_record.php");
                break;
              case "del_teacher":
                require_once("pages/class/add_new_class_and_see_record.php");
                break;
            
                case "up_time":
                  require_once("pages/class/update_timetable.php");
                  break;
              case "a_n_time":
                require_once("pages/class/add_new_timetable.php");
                break;
              default:
                
            }
          }

          // ====================================== Admin SECTION =================================================
            elseif(isset($_GET["admin"])){
              
              $value = $_GET["admin"];
              switch($value){
                case "a_n_min":
                  require_once("pages/admin/add_new_admin.php");
                  break;
                case "min_r":
                  require_once("pages/admin/admin_records.php");
                  break;
                case "create_min_pro":
                  require_once("pages/admin/create_admin_profile.php");
                  break;
                case "create_min_pro_f":
                  require_once("pages/admin/create_admin_profile_form.php");
                  break;
                case "min_pro":
                  require_once("pages/admin/admin_porfiles.php");
                  break;
                  // Updated Section
                case "up_min_info":
                  require_once("pages/admin/update_admin_info.php");
                  break;
                  
                 
                case "up_min_pro":
                  require_once("pages/admin/update_admin_profile.php");
                  break;
                default:
                  redirect("error-404.php");
                  break;
              } // Start To creat admin part PHP 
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
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2025. </span>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller + Footer information -->
<?php require_once("includes/footer.php"); ?>