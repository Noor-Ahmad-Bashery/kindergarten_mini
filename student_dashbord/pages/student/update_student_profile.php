<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<!-- Insert Data Into Database -->
<?php

if (isset($_POST["update_student_profile"])) {
  $student_profile_id = $_POST["up_t_pro"];
  $username = $_POST["username"];
  $password = $_POST["password"];
  
  $updateQuery = mysqli_query($connection, "UPDATE tbl_username_student SET username='$username',password='$password' WHERE user_id=$student_profile_id");
  if ($updateQuery) {
    redirect("index.php?student=s_pro&up_s_pro_done=1&pro_s_id=$student_profile_id");
  } else {
    showAlertBox("danger", "Failed", "Student Profile have NOT been Updated." . mysqli_error($connection));
  }
}


?>

<?php
// Take user information and display the record of it for updateing
if (isset($_GET["student"]) && isset($_GET["pro_s_id"])) {
  $pro_s_id = $_GET["pro_s_id"];
  $queryStudentProfile = mysqli_query($connection, "SELECT * FROM tbl_username_student WHERE user_id=$pro_s_id LIMIT 1");
  $studentProfileResultSet = mysqli_fetch_assoc($queryStudentProfile);
?>

  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary">Update <?php echo $_SESSION["name"]; ?> Profile</h4>
        <form action="index.php?student=s_pro" method="POST" enctype="multipart/form-data" class="form-sample">
          <!-- emp_id hidden -->
          <input type="hidden" name="up_t_pro" value="<?php echo $studentProfileResultSet["user_id"]; ?>">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Email<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input id="email" onkeyup="validateEmail()" type="email" name="username" class="form-control" required="required" value="<?php echo $studentProfileResultSet["username"]; ?>" />
                  <span id="email_error"></span>

                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input id="password" onkeyup="validatepassword()" type="text" name="password" class="form-control" required="required" value="<?php echo $studentProfileResultSet["password"]; ?>" />
                  <span id="password_error"></span>

                </div>
              </div>
            </div>
          </div>
         
          <div class="form-group">
            <input type="submit" onclick="return validateProfile()" name="update_student_profile" class="form-control btn btn-primary" value="Update Profile">
            <span id="submit_error_p"></span>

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