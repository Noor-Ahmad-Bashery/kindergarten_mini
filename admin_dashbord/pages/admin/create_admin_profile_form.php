<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["create_account"])){
  $u_id = $_POST["user_id"];
  $account_id = $_POST["account_id"];
  $username = $_POST["username"];
  $password = $_POST["password"];
 
  $query = "INSERT INTO tbl_username_admin VALUES (NULL,$u_id,'$username','$password')";
  if(mysqli_query($connection,$query)){
    $noResult = mysqli_query($connection,"UPDATE tbl_admin_info SET user_status='yes' WHERE user_id=$u_id");
    if($noResult){
    redirect("index.php?admin=create_min_pro&min_pro_add=1");
    }
  }else{
    showAlertBox("danger","Failed","Profile Not Created".mysqli_error($connection));
  }
}


?>
<!-- User ID -->
<?php  
$user_id = NULL;
if(isset($_GET["u_id"])){
  $user_id = $_GET["u_id"];
}

?>
<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Creating Profile</h4>
                  <?php 
                      $newResult = mysqli_query($connection, "SELECT * FROM tbl_admin_info WHERE user_id=$user_id LIMIT 1");
                              $newResultSet = mysqli_fetch_assoc($newResult);;?>
                      <div class="text-center" > 
                      <img src="<?php echo $newResultSet['image']; ?>" alt="User Image" style="height:150px; width: 180px; border-radius:50%;"><?php  ?>                     
                      </div>
                      <br><br>
                  <form action="index.php?admin=create_min_pro_f" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Username<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <!-- User id -->
                            <input type="hidden" name="user_id" value="<?php echo $user_id ;?>">
                            <!-- Account ID -->
                            <?php 
                              $newResult = mysqli_query($connection, "SELECT * FROM tbl_admin_info WHERE user_id=$user_id LIMIT 1");
                              $newResultSet = mysqli_fetch_assoc($newResult);
                            ?>
                            <input type="hidden" name="account_id" value="2">
                            <!-- Username -->
                            <input type="email" name="username" class="form-control" required="required" id="email" onkeyup="validateEmail()" />
                            <span id="email_error"></span>

                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Password<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="password" name="password" class="form-control" required="required" id="password" onkeyup="validatepassword()" />
                            <span id="password_error"></span>

                          </div>
                        </div>
                      </div>
                    </div>
                     
                    <div class="form-group">
                      <input type="submit" onclick="return validateProfile()" name="create_account" class="form-control btn btn-primary" value="Create Account">
                      <span id="submit_error_p"></span>

                    </div>
                  </form>
                </div>
              </div>
            </div>