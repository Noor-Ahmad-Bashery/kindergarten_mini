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
                Teacher ID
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
              $tbl_teacher_info_Result = mysqli_query($connection, "SELECT * FROM tbl_teacher_attendance WHERE teacher_id=".$_SESSION['user_id']."");
              if (mysqli_num_rows($tbl_teacher_info_Result) <= 0) {
                showAlertBox("warning", "Records Not Found: ", "This teacher do not have any attendance record.");
              }
              ?>
              <?php
              while ($tbl_teacher_info_Result_Set = mysqli_fetch_assoc($tbl_teacher_info_Result)) { ?>
                <!-- while loop Start -->
                <tr>
                  <td>
                    <?php echo $tbl_teacher_info_Result_Set["id"]; ?>
                  </td>
                  <td>
                    <?php
                    echo $tbl_teacher_info_Result_Set["teacher_id"];
                    ?>
                  </td>
                  <td>
                    <?php
                    $studentRecordResult = mysqli_query($connection, "SELECT * FROM tbl_teacher_info WHERE user_id=" . $tbl_teacher_info_Result_Set["teacher_id"] . "");
                    $studentRecordResultSet = mysqli_fetch_assoc($studentRecordResult);
                    echo $studentRecordResultSet["name"];
                    ?>

                  </td>
                  <td>
                    <?php
                    $studentRecordResult = mysqli_query($connection, "SELECT * FROM tbl_teacher_info WHERE user_id=" . $tbl_teacher_info_Result_Set["teacher_id"] . "");
                    $studentRecordResultSet = mysqli_fetch_assoc($studentRecordResult);
                    echo $studentRecordResultSet["father_name"];
                    ?>
                  </td>
                  <td>
                    <?php
                    // Show student Status
                    if($tbl_teacher_info_Result_Set["teacher_status"]==0){
                      echo "Absent";
                    }else{
                      echo "Present";
                    }
                    ?>
                  </td>
                  <td>
                    <?php
                    // Show student Attendance Date
                    $studentDateResult = mysqli_query($connection, "SELECT date FROM tbl_teacher_attendance WHERE teacher_id=" . $tbl_teacher_info_Result_Set["teacher_id"] . "");
                    if (mysqli_num_rows($studentDateResult) > 0) {
                      $studentDateResultSet = mysqli_fetch_assoc($studentDateResult);
                      echo $tbl_teacher_info_Result_Set["date"];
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