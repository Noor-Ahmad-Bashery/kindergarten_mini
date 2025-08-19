<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title hide-me-for-print">Pleas Select (<strong class="text-primary">Date</strong>) To Display Records</h4>
      <form action="index.php?attendance=f_att_r" method="POST" class="form-inline hide-me-for-print" enctype="multipart/form-data">
        <div class="input-group mb-2 mr-sm-2">
          <input type="date" name="date" class="form-control" required="required">
        </div>
        <button type="submit" name="search_class" class="btn btn-primary mb-2">Search Attendance</button>
      </form>  
      <!-- Timetable Records -->
      <h4 class="card-title text-center">Finance Attendance Records</h4>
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
            // Start Searching
            if (isset($_POST["search_class"])) {
              $date = $_POST["date"];
            ?>
              <?php
              // Show All Teacher Records
              $tbl_finance_info_Result = mysqli_query($connection, "SELECT * FROM tbl_finance_attendance WHERE date='$date'");
              if (mysqli_num_rows($tbl_finance_info_Result) <= 0) {
                showAlertBox("warning", "Records Not Found: ", "The attendance date you have selected is not found.");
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
                        $studentRecordResult = mysqli_query($connection,"SELECT * FROM tbl_finance_info WHERE user_id=".$tbl_finance_info_Result_Set["finance_id"].""); 
                        $studentRecordResultSet = mysqli_fetch_assoc($studentRecordResult);
                        echo $studentRecordResultSet["name"]; 
                      ?>
                      
                    </td>
                    <td>
                      <?php
                        $studentRecordResult = mysqli_query($connection,"SELECT * FROM tbl_finance_info WHERE user_id=".$tbl_finance_info_Result_Set["finance_id"].""); 
                        $studentRecordResultSet = mysqli_fetch_assoc($studentRecordResult);
                        echo $studentRecordResultSet["father_name"];
                      ?>
                    </td>
                    <td>
                      <?php 
                        // Show student Status
                        if($tbl_finance_info_Result_Set["finance_status"]==0){
                          echo "Absent";
                        }
                        else{
                          echo "Present";
                        }
                       
                      ?>
                    </td>
                    <td>
                      <?php 
                      // Show student Attendance Date
                        $studentDateResult = mysqli_query($connection,"SELECT date FROM tbl_finance_attendance WHERE finance_id=".$tbl_finance_info_Result_Set["finance_id"]."");
                        if(mysqli_num_rows($studentDateResult) > 0){
                          $studentDateResultSet = mysqli_fetch_assoc($studentDateResult);
                          echo $tbl_finance_info_Result_Set["date"];
                        }else{
                          echo "Not Specified";
                        }
                      ?>
                    </td>
                  </tr>
                <?php  
                } //while Loop Close
                ?>
            <?php 
            } // if close
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>