<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Student Records</h4>
      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_student_info WHERE user_id=$did");
        $deleteQuery2 = mysqli_query($connection, "DELETE FROM tbl_username_student WHERE user_id=$did");
        if ($deleteQuery && $deleteQuery2) {
          mysqli_query($connection, "DELETE FROM tbl_student_attendance WHERE student_id=$did");
          mysqli_query($connection, "DELETE FROM tbl_student_health_records WHERE user_id=$did");
          showAlertBox("success", "Success: ", "Student Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", "Student Record Have Not Been Deleted.");
        }
      }
      ?>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>
                Image
              </th>
              <th>
                Student ID
              </th>
              <th>
                Name
              </th>
              <th>
                Father Name
              </th>
              <th>
                Gender
              </th>
              <th>
                Phone Number
              </th>
              <th>
                Address
              </th>
              <th>
                Class ID
              </th>
              <th>
                Province
              </th>
              <th>
                Start Date
              </th>
              <th>
                DOB
              </th>
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Teachers Records
            $teacherResult = selectData("tbl_student_info", $connection);
            // Note: Use if{ show if no student exist Message upto now}else{show students Records}
            while ($teacherResultSet = mysqli_fetch_assoc($teacherResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="<?php echo $teacherResultSet["image"]; ?>" alt="User Image" class="">
                </td>
                <td>
                  <?php echo $teacherResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["father_name"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["gender"]; ?>
                </td>
                <td>
                  <?php echo "0" . $teacherResultSet["phone_number"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["address"]; ?>
                </td>
                <td>
                  <?php
                  echo $teacherResultSet["class_id"];
                  ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["province"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["start_date"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["date_of_birth"]; ?>
                </td>
                <!-- Update -->
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Upate -->
                      <a href="index.php?student=up_s_info&sid=<?php echo $teacherResultSet["user_id"]; ?>" class="dropdown-item">Update</a>
                      <!-- Delete -->
                      <a href="index.php?student=s_r&did=<?php echo $teacherResultSet["user_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Record? All the Information related to this Student will be deleted.');">Delete</a>
                                            <!-- Track -->
                      <a href="index.php?student=track&sid=<?php echo $teacherResultSet["user_id"]; ?>" class="dropdown-item">Track</a>

                    </div>
                  </div>
                </td>
              </tr>
            <?php } ?>
            <!-- while Loop Close -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>