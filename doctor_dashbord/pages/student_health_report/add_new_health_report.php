<?php
// DB Connection
require_once("includes/db_connection.php");
?>
<?php
$queryStudentInfo = mysqli_query($connection, "SELECT * FROM tbl_student_info"); 
$studentInfoResultSet = mysqli_fetch_assoc($queryStudentInfo);
?>
<!-- Insert Data Into Database -->
<?php
// Start here Add new Student everthing is remaing remeber.

if (isset($_POST["create_report"])) {
  $user_id = $_POST["user_id"];
  $month = $_POST["month"];
  $year = $_POST["year"];
  $weight = $_POST["weight"];
  $height = $_POST["height"];
  $health_result = $_POST["health_result"];
  // Check if the student id exists or not
  $checkStuExist = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE user_id = $user_id");
  if (mysqli_num_rows($checkStuExist) > 0) {
    // check if the student exmain in this date or not
    $checkStuReport = mysqli_query($connection, "SELECT * FROM tbl_student_health_records WHERE user_id = $user_id AND month = $month AND year='$year'");
    if (mysqli_num_rows($checkStuReport) < 1) {
      $insertReportResult = mysqli_query($connection, "INSERT INTO tbl_student_health_records VALUES (NULL, $user_id, $month, '$year', $weight, $height,'$health_result')");
      if ($insertReportResult) {
        redirect("index.php?doctor=a_n_lth_port&add_n_lth_port=1");
      } else {
        echo die("Student Health Report Was not Saved" . mysqli_error($connection));
        showAlertBox("danger", "Failed", "Student Health Report Was not Saved.");
      }
    } else {
      showAlertBox("danger", "Student Report Exist", "You have already taken health report of this student in this month.");
    }
  } else {
    showAlertBox("danger", "Student Not Found", "The Student you want insert health report of her/his is not found. Try agin");
  }
}
?>

<div class="col-12 grid-margin">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title text-primary">Add new Student Health Report</h4>
      <form action="index.php?doctor=a_n_lth_port" method="POST" enctype="multipart/form-data" class="form-sample">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">User ID<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
              <select name="user_id" class="form-control">
				<?php do { ?> 
					<option value="<?php echo $studentInfoResultSet["user_id"]; ?>"><?php echo $studentInfoResultSet["name"]; ?></option>
				<?php } while($studentInfoResultSet = mysqli_fetch_assoc($queryStudentInfo)); ?>
			</select>              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Month<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
                <select name="month" class="form-control" required="required">
                  <option value="1" selected>January</option>
                  <option value="2">February</option>
                  <option value="3">March</option>
                  <option value="4">April</option>
                  <option value="5">May</option>
                  <option value="6">June</option>
                  <option value="7">July</option>
                  <option value="8">August</option>
                  <option value="9">September</option>
                  <option value="10">October</option>
                  <option value="11">November</option>
                  <option value="12">December</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Year<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
                <input type="number" name="year" min="2022" max="3000" class="form-control" required="required" />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Weight<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
                <input type="number" name="weight" min="1" max="100" step="0.01" class="form-control" required="required" />
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">height<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
                <input type="number" name="height" min="0" max="3"  class="form-control" required="required" />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Health Result<sup class="text-danger">*</sup></label>
              <div class="col-sm-9">
                <textarea name="health_result" id="" cols="30" rows="10" class="form-control" required="required"></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="form-group">
          <input type="submit" name="create_report" class="form-control btn btn-primary" value="Add Health Report">
        </div>
      </form>
    </div>
  </div>
</div>