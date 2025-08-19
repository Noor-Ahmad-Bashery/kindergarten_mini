<?php
// DB Connection
require_once("includes/db_connection.php"); 


?>

<!-- Insert Data Into Database -->
<?php




if(isset($_POST["update_teacher_info"])){
  $tid = $_POST["up_tid"];
  $queryTeacherInfo = mysqli_query($connection, "SELECT * FROM tbl_teacher_info WHERE user_id=$tid LIMIT 1"); 
  $teacherInfoResultSet = mysqli_fetch_assoc($queryTeacherInfo);

  $teacher_id = $_POST["up_tid"];
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $address = $_POST["address"];
  $province = $_POST["province"];
  $start_date=$_POST["start_date"];
  $photo_path = $teacherInfoResultSet["image"];
  
  if($_FILES["image"]["name"] != "") {
    $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
  $photo_path = "images/user-images/" . time() . $_FILES["image"]["name"];
  move_uploaded_file($user_image_tmp, $photo_path);
					unlink($teacherInfoResultSet["image"]);
  }
  else{
    $photo_path = $teacherInfoResultSet["image"];
  }
  $updateQuery = mysqli_query($connection, "UPDATE tbl_teacher_info SET name='$name', father_name='$fname', gender='$gender', phone_number='$phone_number' , address='$address', province='$province', start_date='$start_date', image='$photo_path' WHERE user_id=$teacher_id");
  if($updateQuery){
    redirect("index.php?teacher=t_r&up_t_done=1");
  }else{
    showAlertBox("danger","Failed","Teacher information have NOT been Updated.");
  }
}

// Take user information and display the record of it for updateing
if(isset($_GET["teacher"]) && isset($_GET["tid"])){
  $tid = $_GET["tid"];
  $queryTeacherInfo = mysqli_query($connection, "SELECT * FROM tbl_teacher_info WHERE user_id=$tid LIMIT 1"); 
  $teacherInfoResultSet = mysqli_fetch_assoc($queryTeacherInfo);

?>



<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update Teacher Informaion</h4>
                  <form action="index.php?teacher=up_t_info" method="POST" enctype="multipart/form-data" class="form-sample">
                    <!-- tid hidden -->
                    <input type="hidden" name="up_tid" value="<?php echo $teacherInfoResultSet["user_id"]; ?>">  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">First Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" required="required" value="<?php echo $teacherInfoResultSet["name"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" required="required" value="<?php echo $teacherInfoResultSet["father_name"]; ?>" />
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
                              <option <?php if($teacherInfoResultSet["gender"] == "Male"){echo "selected";} ?> value="Male">Male</option>
                              <option <?php if($teacherInfoResultSet["gender"] == "Female"){echo "selected";} ?> value="Female">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control"  value="<?php echo $teacherInfoResultSet["address"]; ?>"/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" required="required" value="<?php echo $teacherInfoResultSet["province"]; ?>" />
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" class="form-control"  value="0<?php echo $teacherInfoResultSet["phone_number"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $teacherInfoResultSet["start_date"]; ?>" name="start_date" class="form-control"/>
                          </div>
                        </div>
                      </div>
                 
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Photo<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="file" name="image" class="form-control" value="<?php $teacherInfoResultSet["image"]; ?>"/><br>
                            <div class="col-md-6 ">
                        <div class="form-group row ">
                          <div class="col-sm-9" >
                            <a  href="<?php echo $teacherInfoResultSet["image"] ?>" target="_blank">
					                  <img src="<?php echo $teacherInfoResultSet["image"] ?>" width="55" height="50" style="border-radius:50%;" >
				                    </a>
                          </div>
                        </div>
                      </div>
                          </div>
                         
                        </div>
                       
                      </div>
                      
                    </div>
                    <div class="form-group">
                      <input type="submit" name="update_teacher_info" class="form-control btn btn-primary" value="Update Information">
                    </div>
                  </form>
                </div>
              </div>
            </div>
<?php 
}// IF 
else{
  showAlertBox("warning","User not found: ","The user you want to update it's information is not found.");
}

?>