<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<!-- Insert Data Into Database -->
<?php

if (isset($_POST["update_teacher_profile"])) {
  $teacher_profile_id = $_POST["up_t_pro"];
  $username = $_POST["username"];
  $password = $_POST["password"];
  $recovery_email = $_POST["recovery_email"];
  $updateQuery = mysqli_query($connection, "UPDATE tbl_username_teacher SET username='$username',password='$password',recovery_email='$recovery_email' WHERE user_id=$teacher_profile_id");
  if ($updateQuery) {
    redirect("index.php?teacher=t_pro&up_t_pro_done=1&pro_t_id=$teacher_profile_id");
  } else {
    showAlertBox("danger", "Failed", "Teacher Profile have NOT been Updated." . mysqli_error($connection));
  }
}


?>

<?php
// Take user information and display the record of it for updateing
if (isset($_GET["teacher"]) && isset($_GET["pro_t_id"])) {
  $pro_t_id = $_GET["pro_t_id"];
  $queryTeacherProfile = mysqli_query($connection, "SELECT * FROM tbl_username_teacher WHERE user_id=$pro_t_id LIMIT 1");
  $teacherProfileResultSet = mysqli_fetch_assoc($queryTeacherProfile);
?>

  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary">Update <?php echo $_SESSION["name"]; ?> Profile</h4>
        <form action="index.php?teacher=t_pro" method="POST" enctype="multipart/form-data" class="form-sample">
          <!-- emp_id hidden -->
          <input type="hidden" name="up_t_pro" value="<?php echo $teacherProfileResultSet["user_id"]; ?>">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Username<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="email" name="username" class="form-control" required="required" value="<?php echo $teacherProfileResultSet["username"]; ?>" />
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="text" name="password" class="form-control" required="required" value="<?php echo $teacherProfileResultSet["password"]; ?>" />
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Recovery Email<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="email" name="recovery_email" class="form-control" required="required" value="<?php echo $teacherProfileResultSet["recovery_email"]; ?>" />
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="submit" name="update_teacher_profile" class="form-control btn btn-primary" value="Update Profile">
          </div>
        </form>
      </div>
    </div>
  </div>
<?php
} // IF 
else {
  showAlertBox("warning", "Teacher not found: ", "The Teacher you want to update it's information is not found.");
}

?>