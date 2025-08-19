<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<!-- Insert Data Into Database -->
<?php

if (isset($_POST["update_doctor_profile"])) {
  $doctor_profile_id = $_POST["up_d_pro"];
  $username = $_POST["username"];
  $password = $_POST["password"];
  
  $updateQuery = mysqli_query($connection, "UPDATE tbl_username_doctor SET username='$username',password='$password' WHERE user_id=$doctor_profile_id");
  if ($updateQuery) {
    redirect("index.php?doctor=d_pro&up_d_pro_done=1&pro_d_id=$doctor_profile_id");
  } else {
    showAlertBox("danger", "Failed", "Doctor Profile have NOT been Updated." . mysqli_error($connection));
  }
}


?>

<?php
// Take user information and display the record of it for updateing
if (isset($_GET["doctor"]) && isset($_GET["pro_d_id"])) {
  $pro_d_id = $_GET["pro_d_id"];
  $queryDoctorProfile = mysqli_query($connection, "SELECT * FROM tbl_username_doctor WHERE user_id=$pro_d_id LIMIT 1");
  $doctorProfileResultSet = mysqli_fetch_assoc($queryDoctorProfile);
?>

  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary">Update <?php echo $_SESSION["name"]; ?> Profile</h4>
        <form action="index.php?doctor=d_pro" method="POST" enctype="multipart/form-data" class="form-sample">
          <!-- emp_id hidden -->
          <input type="hidden" name="up_d_pro" value="<?php echo $doctorProfileResultSet["user_id"]; ?>">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Email<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="email" id="email" onkeyup="validateEmail()" name="username" class="form-control" required="required" value="<?php echo $doctorProfileResultSet["username"]; ?>" />
                  <span id="email_error"></span>

                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="text" id="password" onkeyup="validatepassword()" name="password" class="form-control" required="required" value="<?php echo $doctorProfileResultSet["password"]; ?>" />
                  <span id="password_error"></span>

                </div>
              </div>
            </div>
          </div>
         
          <div class="form-group">
            <input type="submit" onclick="return validateProfile()" name="update_doctor_profile" class="form-control btn btn-primary" value="Update Profile">
            <span id="submit_error_p"></span>

          </div>
        </form>
      </div>
    </div>
  </div>
<?php
} // IF 
else {
  showAlertBox("warning", "Doctor not found: ", "The Doctor you want to update it's information is not found.");
}

?>