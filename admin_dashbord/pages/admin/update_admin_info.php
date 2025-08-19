<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["update_admin_info"])){
  $min_id = $_POST["up_min"];
  $queryAdminInfo = mysqli_query($connection, "SELECT * FROM tbl_admin_info WHERE user_id=$min_id LIMIT 1"); 
  $adminInfoResultSet = mysqli_fetch_assoc($queryAdminInfo);

  $admin_id = $_POST["up_min"];
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $address = $_POST["address"];
  $province = $_POST["province"];
  $dob = $_POST["dob"];
  $start_date = $_POST["start_date"];

  if($_FILES["image"]["name"] != "") {
    $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
    $photo_path = "images/user-images/" . time() . $_FILES["image"]["name"];
    move_uploaded_file($user_image_tmp, $photo_path);
					unlink($adminInfoResultSet ["image"]);
  }
  else{
    $photo_path = $adminInfoResultSet ["image"];
  }

  $updateQuery = mysqli_query($connection, "UPDATE tbl_admin_info SET name='$name',father_name='$fname',gender='$gender',phone_number=$phone_number,address='$address',province='$province',start_date='$start_date',date_of_birth='$dob',image='$photo_path' WHERE user_id=$admin_id");
  if($updateQuery){
    redirect("index.php?admin=min_r&up_min_done=1");
  }else{
    showAlertBox("danger","Failed","Admin information have NOT been Updated.".mysqli_error($connection));
  }
}


?>

<?php 
// Take user information and display the record of it for updateing
if(isset($_GET["admin"]) && isset($_GET["min_id"])){
  $min_id = $_GET["min_id"];
  $queryAdminInfo = mysqli_query($connection, "SELECT * FROM tbl_admin_info WHERE user_id=$min_id LIMIT 1"); 
  $adminInfoResultSet = mysqli_fetch_assoc($queryAdminInfo);
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update Admin Informaion</h4>
                  <form action="index.php?admin=up_min_info" method="POST" enctype="multipart/form-data" class="form-sample">
                    <!-- emp_id hidden -->
                    <input type="hidden" name="up_min" value="<?php echo $adminInfoResultSet["user_id"]; ?>">  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">First Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" required="required" value="<?php echo $adminInfoResultSet["name"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" required="required" value="<?php echo $adminInfoResultSet["father_name"]; ?>" />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Gender<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="gender" class="form-control" required="required">
                              <option <?php if($adminInfoResultSet["gender"] == "Male"){echo "selected";} ?> value="Male">Male</option>
                              <option <?php if($adminInfoResultSet["gender"] == "Female"){echo "selected";} ?> value="Female">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control" required="required" value="<?php echo $adminInfoResultSet["address"]; ?>"/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" required="required" value="<?php echo $adminInfoResultSet["province"]; ?>" />
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" class="form-control" required="required" value="0<?php echo $adminInfoResultSet["phone_number"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $adminInfoResultSet["start_date"]; ?>" name="start_date" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date of Birth<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $adminInfoResultSet["start_date"]; ?>" name="dob" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Photo<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="file" name="image" class="form-control" value="<?php $adminInfoResultSet["image"]; ?>"/><br>
                            <div class="col-md-6 ">
                        <div class="form-group row ">
                          <div class="col-sm-9" >
                            <a  href="<?php echo $adminInfoResultSet["image"] ?>" target="_blank">
					                  <img src="<?php echo $adminInfoResultSet["image"] ?>" width="55" height="50" style="border-radius:50%;" >
				                    </a>
                          </div>
                        </div>
                      </div>
                          </div>
                         
                        </div>
                       
                      </div>
                    </div>
                    <div class="form-group">
                      <input type="submit" name="update_admin_info" class="form-control btn btn-primary" value="Update Information">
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