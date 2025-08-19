<?php
// DB Connection
require_once("includes/db_connection.php");
?>
<?php
// Inserting New Timetable
if (isset($_POST["add_timetable"])) {
  $class_id = $_POST["class_id"];
  $saturday = $_POST["saturday"];
  $sunday = $_POST["sunday"];
  $monday = $_POST["monday"];
  $tuesday = $_POST["tuesday"];
  $wednesday = $_POST["wednesday"];
  $thursday = $_POST["thursday"];
  $insertQuery = "INSERT INTO tbl_timetable VALUES (NULL,$class_id,'$saturday','$sunday','$monday','$tuesday','$wednesday','$thursday')";
  if (mysqli_query($connection, $insertQuery)) {
    mysqli_query($connection, "UPDATE tbl_class SET class_timetable_status='yes'");
    redirect("index.php?class=a_n_time&a_n_time_done=1");
  } else {
    showAlertBox("danger", "Failed: ", "Timetable has been created. Try agin!!!");
  }
}


?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Add New Timetable To Remaning Classes</h4>
      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_timetable WHERE class_id=$did");
        if ($deleteQuery) {
          mysqli_query($connection, "UPDATE tbl_class SET class_timetable_status='no' WHERE class_id=$did");
          showAlertBox("success", "Success: ", " Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", " Record Have Not Been Deleted.");
        }
      }
      ?>
      <!-- Add New Timetable Form -->
      <?php
      // Use for finding the numbers of return row to assign values to variables.
      $classResult = mysqli_query($connection, "SELECT * FROM tbl_class WHERE class_timetable_status = 'no'");
      // if we have class show the create new time table form {else} dont show the from insted show the warning message
      if (mysqli_num_rows($classResult) < 1) {
        $hide_form = "hide-form";
        $show_create_class = "<h6 class='font-weight-normal mb-5 text-warning'><i class='fas fa-exclamation-circle text-warning mr-2'></i><strong>NOTE: </strong>All Classes Have Timetable. If you want to create a new timetable pleas first create a new <strong>CLASS</strong>. <a href='index.php?class=a_n_c_show_r'>Create New Class.</a></h6>";
      }

      ?>
      <?php if (isset($show_create_class)) {
        echo $show_create_class;
      } ?>
      <form action="index.php?class=a_n_time" method="POST" class="form-inline <?php if (isset($hide_form)) {
                                                                                  echo $hide_form;
                                                                                } ?>" enctype="multipart/form-data">
        <div class="input-group mb-2 mr-sm-2">
          <select name="class_id" id="" class="form-control" id="inlineFormInputGroupUsername2" required="required">
            <!-- Select Dose btl_Class that dont have any Timetable -->
            <?php

            $classResult = mysqli_query($connection, "SELECT * FROM tbl_class WHERE class_timetable_status = 'no'");
            if (mysqli_num_rows($classResult) > 0) {
              while ($classResultSet = mysqli_fetch_assoc($classResult)) {
                echo "<option value='" . $classResultSet["class_id"] . "'>" . $classResultSet["class_id"] . "</option>";
              }
            }
            ?>
          </select>
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="saturday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Saturday">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="sunday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Sunday">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="monday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Monday">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="tuesday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Tuesday">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="wednesday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Wednesday">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="thursday" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Thursday">
        </div>
        <button type="submit" name="add_timetable" class="btn btn-primary mb-2">Add Timetable</button>
      </form>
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
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Teachers Records
            $teacherResult = selectData("tbl_timetable", $connection);
            while ($teacherResultSet = mysqli_fetch_assoc($teacherResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <th>
                  <?php echo $teacherResultSet["class_id"]; ?>
                </th>
                <td>
                  <?php echo $teacherResultSet["saturday"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["sunday"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["monday"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["tuesday"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["wednesday"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["thursday"]; ?>
                </td>
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Upate -->
                      <a href="index.php?class=up_time&user_id=<?php echo $teacherResultSet["class_id"]; ?>" class="dropdown-item">Update</a>
                      <!-- Delete -->
                      <a href="index.php?class=a_n_time&did=<?php echo $teacherResultSet["class_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Record? All the Information related to this Class will be deleted.');">Delete</a>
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