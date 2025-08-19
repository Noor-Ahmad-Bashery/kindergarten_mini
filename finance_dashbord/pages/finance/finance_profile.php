<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<!-- Insert Data Into Database -->
<?php

if (isset($_POST["update_finance_profile"])) {
  $finance_profile_id = $_POST["up_f_pro"];
  $username = $_POST["username"];
  $password = $_POST["password"];
  
  $updateQuery = mysqli_query($connection, "UPDATE tbl_username_finance SET username='$username',password='$password' WHERE user_id=$finance_profile_id");
  if ($updateQuery) {
    redirect("index.php?finance=f_pro&up_f_pro_done=1&pro_f_id=$finance_profile_id");
  } else {
    showAlertBox("danger", "Failed", "Finance Profile have NOT been Updated." . mysqli_error($connection));
  }
}


?>

<?php
// Take user information and display the record of it for updateing
if (isset($_GET["finance"]) && isset($_GET["pro_f_id"])) {
  $pro_f_id = $_GET["pro_f_id"];
  $queryfinanceProfile = mysqli_query($connection, "SELECT * FROM tbl_username_finance WHERE user_id=$pro_f_id LIMIT 1");
  $financeProfileResultSet = mysqli_fetch_assoc($queryfinanceProfile);
?>

  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary">Update <?php echo $_SESSION["name"]; ?> Profile</h4>
        <form action="index.php?finance=f_pro" method="POST" enctype="multipart/form-data" class="form-sample">
          <!-- emp_id hidden -->
          <input type="hidden" name="up_f_pro" value="<?php echo $financeProfileResultSet["user_id"]; ?>">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Email<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="email" id="email" onkeyup="validateEmail()" name="username" class="form-control" required="required" value="<?php echo $financeProfileResultSet["username"]; ?>" />
                  <span id="email_error"></span>

                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                <div class="col-sm-9">
                  <input type="text" id="password" onkeyup="validatepassword()" name="password" class="form-control" required="required" value="<?php echo $financeProfileResultSet["password"]; ?>" />
                  <span id="password_error"></span>

                </div>
              </div>
            </div>
          </div>
         
          <div class="form-group">
            <input type="submit" onclick="return validateProfile()" name="update_finance_profile" class="form-control btn btn-primary" value="Update Profile">
            <span id="submit_error_p"></span>

          </div>
        </form>
      </div>
    </div>
  </div>
<?php
} // IF 
else {
  showAlertBox("warning", "finance not found: ", "The Finance you want to update it's information is not found.");
}

?>