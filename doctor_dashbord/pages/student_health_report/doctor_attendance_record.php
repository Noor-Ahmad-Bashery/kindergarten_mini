<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
  <div class="card">
    <div class="card-body">
      <!-- Timetable Records -->
      <h4 class="card-title text-center"><?php echo $_SESSION["name"]; ?> Attendance Records</h4>
      <div class="table-responsive">
        <table class="table table-primary table-striped table-hover">
          <thead class="text-center">
            <tr>
              <th>
                NO#
              </th>
              <th>
                Doctor ID
              </th>
              <th>
                Name
              </th>
              <th>
                Father Name
              </th>
              <th>
                Attendance Status
              </th>
              <th>
                Date
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Teacher Records
            $tbl_doctor_info_Result = mysqli_query($connection, "SELECT * FROM tbl_doctor_attendance WHERE doctor_id=" . $_SESSION['user_id'] . "");
            if (mysqli_num_rows($tbl_doctor_info_Result) <= 0) {
              showAlertBox("warning", "Records Not Found: ", "This doctor do not have any attendance record.");
            }
            ?>
            <?php
            while ($tbl_doctor_info_Result_Set = mysqli_fetch_assoc($tbl_doctor_info_Result)) { ?>
              <!-- while loop Start -->
              <tr>
                <td>
                  <?php echo $tbl_doctor_info_Result_Set["id"]; ?>
                </td>
                <td>
                  <?php
                  echo $tbl_doctor_info_Result_Set["doctor_id"];
                  ?>
                </td>
                <td>
                  <?php
                  $DoctorRecordResult = mysqli_query($connection, "SELECT * FROM tbl_doctor_info WHERE user_id=" . $tbl_doctor_info_Result_Set["doctor_id"] . "");
                  $DoctorRecordResultSet = mysqli_fetch_assoc($DoctorRecordResult);
                  echo $DoctorRecordResultSet["name"];
                  ?>

                </td>
                <td>
                  <?php
                  $DoctorRecordResult = mysqli_query($connection, "SELECT * FROM tbl_doctor_info WHERE user_id=" . $tbl_doctor_info_Result_Set["doctor_id"] . "");
                  $DoctorRecordResultSet = mysqli_fetch_assoc($DoctorRecordResult);
                  echo $DoctorRecordResultSet["father_name"];
                  ?>
                </td>
                <td>
                  <?php
                  // Show student Status
                  if($tbl_doctor_info_Result_Set["doctor_status"]==0){
                    echo "Absenet";
                  }else{
                    echo "Present";
                  }
                  ?>
                </td>
                <td>
                  <?php
                  // Show student Attendance Date
                  $studentDateResult = mysqli_query($connection, "SELECT date FROM tbl_doctor_attendance WHERE doctor_id=" . $tbl_doctor_info_Result_Set["doctor_id"] . "");
                  if (mysqli_num_rows($studentDateResult) > 0) {
                    $studentDateResultSet = mysqli_fetch_assoc($studentDateResult);
                    echo $tbl_doctor_info_Result_Set["date"];
                  } else {
                    echo "Not Specified";
                  }
                  ?>
                </td>
              </tr>
            <?php
            } //while Loop Close
            ?>
            <?php
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>