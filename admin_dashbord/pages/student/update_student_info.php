<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["update_student_info"])){
  $sid = $_POST["up_sid"];
  $queryStudentInfo = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE user_id=$sid LIMIT 1"); 
  $studentInfoResultSet = mysqli_fetch_assoc($queryStudentInfo);

  $student_id = $_POST["up_sid"];
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $address = $_POST["address"];
  $province = $_POST["province"];
  $class_id = $_POST["class_id"];
  $start_date=$_POST["start_date"];
  $dob=$_POST["dob"];


  if($_FILES["image"]["name"] != "") {
    $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
  $photo_path = "images/student_images/" . time() . $_FILES["image"]["name"];
  move_uploaded_file($user_image_tmp, $photo_path);
					unlink($studentInfoResultSet ["image"]);
  }
  else{
    $photo_path = $studentInfoResultSet ["image"];
  }

  $updateQuery = mysqli_query($connection, "UPDATE tbl_student_info SET name='$name',father_name='$fname',gender='$gender',phone_number=$phone_number,address='$address',class_id=$class_id,province='$province',start_date='$start_date',date_of_birth='$dob',image='$photo_path' WHERE user_id=$student_id");
  if($updateQuery){
    redirect("index.php?student=s_r&up_s_done=1");
  }else{
    showAlertBox("danger","Failed","Student information have NOT been Updated.".mysqli_error($connection));
  }
}


?>

<?php 
// Take user information and display the record of it for updateing
if(isset($_GET["student"]) && isset($_GET["sid"])){
  $sid = $_GET["sid"];
  $queryStudentInfo = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE user_id=$sid LIMIT 1"); 
  $studentInfoResultSet = mysqli_fetch_assoc($queryStudentInfo);
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update Student Informaion</h4>
                  <form action="index.php?student=up_s_info" method="POST" enctype="multipart/form-data" class="form-sample">
                    <!-- sid hidden -->
                    <input type="hidden" name="up_sid" value="<?php echo $studentInfoResultSet["user_id"]; ?>">  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">First Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" required="required" value="<?php echo $studentInfoResultSet["name"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" required="required" value="<?php echo $studentInfoResultSet["father_name"]; ?>" />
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
                              <option <?php if($studentInfoResultSet["gender"] == "Male"){echo "selected";} ?> value="Male">Male</option>
                              <option <?php if($studentInfoResultSet["gender"] == "Female"){echo "selected";} ?> value="Female">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control" required="required" value="<?php echo $studentInfoResultSet["address"]; ?>"/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" required="required" value="<?php echo $studentInfoResultSet["province"]; ?>" />
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" class="form-control" required="required" value="0<?php echo $studentInfoResultSet["phone_number"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $studentInfoResultSet["start_date"]; ?>" name="start_date" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date of Birth<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $studentInfoResultSet["date_of_birth"]; ?>" name="dob" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Class ID<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="class_id" class="form-control">
                              <!-- Select Class Table -->
                              <?php 
                                $resultClassTb = selectData("tbl_class",$connection);
                                while($resultSetClassTb = mysqli_fetch_assoc($resultClassTb)){
                                  ?>
                                  <option value="<?php echo $resultSetClassTb["class_id"] ?>" <?php if($resultSetClassTb["class_id"] == $studentInfoResultSet["class_id"]){echo "selected";} ?>><?php echo $resultSetClassTb["class_id"]; ?></option>
                              <?php
                              }
                              ?>
                            </select>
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
                            <a  href="<?php echo $studentInfoResultSet["image"] ?>" target="_blank">
					                  <img src="<?php echo $studentInfoResultSet["image"] ?>" width="55" height="50" style="border-radius:50%;" >
				                    </a>
                          </div>
                        </div>
                      </div>
                          </div>
                         
                        </div>
                       
                      </div>
                      
                    </div>
                    <div class="form-group">
                      <input type="submit" name="update_student_info" class="form-control btn btn-primary" value="Update Information">
                    </div>
                  </form>
                </div>
              </div>
            </div>
<?php 
}// IF 
else{
  showAlertBox("warning","Student not found: ","The Student you want to update it's information is not found.".$_SESSION["haider"]);
}

?>