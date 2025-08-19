<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title text-center"><?php echo $_SESSION["name"]; ?> Class Timetable</h4>
      <!-- Add New Timetable Form -->
      <!-- Timetable Records -->
      <h4 class="card-title">All Timetable Records</h4>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>
                Class ID
              </th>
              <th>
                Saturday
              </th>
              <th>
                Sunday
              </th>
              <th>
                Monday
              </th>
              <th>
                Tuesday
              </th>
              <th>
                Wednesday
              </th>
              <th>
                Thursday
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Find the student class_id
            $stuClassIDResult = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE user_id=" . $_SESSION["user_id"] . " LIMIT 1");
            $stuClassIDResultSet = mysqli_fetch_assoc($stuClassIDResult);
            // Show the timetable Record
            $timeTableResult = mysqli_query($connection, "SELECT * FROM tbl_timetable WHERE class_id=" . $stuClassIDResultSet["class_id"] . "");
            while ($timeTableResultSet = mysqli_fetch_assoc($timeTableResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <th>
                  <?php echo $timeTableResultSet["class_id"]; ?>
                </th>
                <td>
                  <?php echo $timeTableResultSet["saturday"]; ?>
                </td>
                <td>
                  <?php echo $timeTableResultSet["sunday"]; ?>
                </td>
                <td>
                  <?php echo $timeTableResultSet["monday"]; ?>
                </td>
                <td>
                  <?php echo $timeTableResultSet["tuesday"]; ?>
                </td>
                <td>
                  <?php echo $timeTableResultSet["wednesday"]; ?>
                </td>
                <td>
                  <?php echo $timeTableResultSet["thursday"]; ?>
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