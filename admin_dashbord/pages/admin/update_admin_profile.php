<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["update_admin_profile"])){
  $admin_profile_id = $_POST["up_min_pro"];
  $username = $_POST["username"];
  $password = $_POST["password"];

  $updateQuery = mysqli_query($connection, "UPDATE tbl_username_admin SET username='$username',password='$password' WHERE user_id=$admin_profile_id");
  if($updateQuery){
    redirect("index.php?admin=up_min_pro&up_min_pro_done=1&pro_min_id=$admin_profile_id");
  }else{
    showAlertBox("danger","Failed","Admin Profile have NOT been Updated.".mysqli_error($connection));
  }
}


?>

<?php
// Take user information and display the record of it for updateing
if(isset($_GET["admin"]) && isset($_GET["pro_min_id"])){
  $pro_min_id = $_GET["pro_min_id"];
  $queryAdminProfile = mysqli_query($connection, "SELECT * FROM tbl_username_admin WHERE user_id=$pro_min_id LIMIT 1"); 
  $adminProfileResultSet = mysqli_fetch_assoc($queryAdminProfile);
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update <?php echo $_SESSION["name"]; ?> Profile</h4>
                  <form action="index.php?admin=up_min_pro" method="POST" enctype="multipart/form-data" class="form-sample">
                    <!-- emp_id hidden -->
                    <input type="hidden" name="up_min_pro" value="<?php echo $adminProfileResultSet["user_id"]; ?>">  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Email<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="email" name="username" class="form-control" required="required" id="email" onkeyup="validateEmail()"  value="<?php echo $adminProfileResultSet["username"]; ?>"/>
                            <span id="email_error"></span>

                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="password" class="form-control" required="required" id="password" onkeyup="validatepassword()" value="<?php echo $adminProfileResultSet["password"]; ?>" />
                            <span id="password_error"></span>

                          </div>
                        </div>
                      </div>
                    </div>
                 
                    <div class="form-group">
                      <input type="submit" onclick="return validateProfile()" name="update_admin_profile" class="form-control btn btn-primary" value="Update Profile">
                      <span id="submit_error_p"></span>
                      

                    </div>
                  </form>
                </div>
              </div>
            </div>
<?php 
}// IF 
else{
  showAlertBox("warning","Admin not found: ","The Admin you want to update it's information is not found.");
}

?>