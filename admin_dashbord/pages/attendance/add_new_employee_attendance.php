<?php
// DB Connection
require_once("includes/db_connection.php");

// sid -> Doctor
?>
<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <?php
      // ===========================Start===================================
      // Used to Inseart attendance Sheet into Database

      if (isset($_POST["save_attendance"])) {
        $sid_Array = $_POST["sid_Array"];
        $date = date("Y-m-d");
       
        // Check if other attendance sheet is taken in same day or no BASE on (class_id,shift_id,date)
        $attendanceTakenResult = mysqli_query($connection, "SELECT * FROM tbl_employee_attendance WHERE date='$date'");
        if (mysqli_num_rows($attendanceTakenResult) > 0) {
          showAlertBox("danger", "Attendance Allready Taken: ", "Your have taken Attendance Employee for today.");
        } else {
          $attendance_insertion_result = true;
          for ($i = 0; $i < count($sid_Array); $i++) {
            $attendance_insertion_result = mysqli_query($connection, "INSERT INTO tbl_employee_attendance VALUES (NULL," . $sid_Array[$i] . ",'$date'," . $_POST["stu_status" . $sid_Array[$i]] . ")");
          }
          // Check weather Insertion Has been Done or not
          if ($attendance_insertion_result) {
            showAlertBox("success", "Success: ", "Today's Employee Attendance Save.<a href='index.php?attendance=emp_att_r'>See Employee Attendance record.</a>");
          } else {
            showAlertBox("danger", "Failure: ", "Today's Employee Attendance Not Save. Try agin!!!");
          }
        }
      }
      // =======================End=======================================
      ?>

      <!-- Timetable Records -->
      <h4 class="card-title">Take Employee Attendance</h4>
      <div class="table-responsive">
        <table class="table table-primary table-striped table-hover">
          <thead class="text-center">
            <tr>
              <th>
                Employee ID
              </th>
              <th>
                Employee Name
              </th>
              <th>
                Attendance Status
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
              <?php
              // Start Searching
              // Show All Employee Records
              $tbl_employee_info_Result = mysqli_query($connection, "SELECT * FROM tbl_employee_info");
              if (mysqli_num_rows($tbl_employee_info_Result) > 0) {
              ?>
              <!-- Form For Attendance -->
              <form action="index.php?attendance=a_n_emp_att" method="POST" class="form-inline" enctype="multipart/form-data">
                <?php while ($tbl_employee_info_Result_Set = mysqli_fetch_assoc($tbl_employee_info_Result)) { ?>
                  <!-- while loop Start -->
                  <tr>
                    <!-- SID -->
                    <td>
                      <input type="hidden" name="sid_Array[]" value="<?php echo $tbl_employee_info_Result_Set["user_id"]; ?>">
                      <?php echo $tbl_employee_info_Result_Set["user_id"]; ?>
                    </td>
                    <!-- stu Name -->
                    <td>
                      <?php echo $tbl_employee_info_Result_Set["name"]; ?>
                    </td>
                    <!-- Student Status -->
                    <td>
                      Precent
                      <input type="radio" name="stu_status<?php echo $tbl_employee_info_Result_Set["user_id"]; ?>" value="1" checked>
                      <input type="radio" name="stu_status<?php echo $tbl_employee_info_Result_Set["user_id"]; ?>" value="0">
                      Absent
                    </td>
                  </tr>
                <?php  }
                ?>
                <!-- while Loop Close -->
                <?php
                  if (mysqli_num_rows($tbl_employee_info_Result) > 0) {
                    echo "<div class='form-group'>
                            <input type='submit' name='save_attendance' class='form-control btn btn-primary' value='Save Today Attendance'>
                          </div>";
                  }

                ?>
              </form>
            <?php } // if close
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>