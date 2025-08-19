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
                Finance ID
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
            // Show All Finance Records
            $tbl_finance_info_Result = mysqli_query($connection, "SELECT * FROM tbl_finance_attendance WHERE finance_id=" . $_SESSION['user_id'] . "");
            if (mysqli_num_rows($tbl_finance_info_Result) <= 0) {
              showAlertBox("warning", "Records Not Found: ", "This finance do not have any attendance record.");
            }
            ?>
            <?php
            while ($tbl_finance_info_Result_Set = mysqli_fetch_assoc($tbl_finance_info_Result)) { ?>
              <!-- while loop Start -->
              <tr>
                <td>
                  <?php echo $tbl_finance_info_Result_Set["id"]; ?>
                </td>
                <td>
                  <?php
                  echo $tbl_finance_info_Result_Set["finance_id"];
                  ?>
                </td>
                <td>
                  <?php
                  $financeRecordResult = mysqli_query($connection, "SELECT * FROM tbl_finance_info WHERE user_id=" . $tbl_finance_info_Result_Set["finance_id"] . "");
                  $financeRecordResultSet = mysqli_fetch_assoc($financeRecordResult);
                  echo $financeRecordResultSet["name"];
                  ?>

                </td>
                <td>
                  <?php
                  $financeRecordResult = mysqli_query($connection, "SELECT * FROM tbl_finance_info WHERE user_id=" . $tbl_finance_info_Result_Set["finance_id"] . "");
                  $financeRecordResultSet = mysqli_fetch_assoc($financeRecordResult);
                  echo $financeRecordResultSet["father_name"];
                  ?>
                </td>
                <td>
                  <?php
                  // Show student Status
                  if($tbl_finance_info_Result_Set["finance_status"]==0){
                    echo "Absenet";
                  }else{
                    echo "Present";
                  }
                  ?>
                </td>
                <td>
                  <?php
                  // Show finance Attendance Date
                  $financeDateResult = mysqli_query($connection, "SELECT date FROM tbl_finance_attendance WHERE finance_id=" . $tbl_finance_info_Result_Set["finance_id"] . "");
                  if (mysqli_num_rows($financeDateResult) > 0) {
                    $financeDateResultSet = mysqli_fetch_assoc($financeDateResult );
                    echo $tbl_finance_info_Result_Set["date"];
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