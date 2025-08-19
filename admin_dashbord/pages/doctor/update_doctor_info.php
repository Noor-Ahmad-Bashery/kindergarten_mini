<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["update_doctor_info"])){
  $doc_id = $_POST["up_doc"];
  $queryDoctorInfo = mysqli_query($connection, "SELECT * FROM tbl_doctor_info WHERE user_id=$doc_id LIMIT 1"); 
  $doctorInfoResultSet = mysqli_fetch_assoc($queryDoctorInfo);
  
  $doctor_id = $_POST["up_doc"];
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $address = $_POST["address"];
  $province = $_POST["province"];
  $start_date=$_POST["start_date"];
  $dob=$_POST["dob"];

  if($_FILES["image"]["name"] != "") {
    $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
    $photo_path = "images/doctor-images/" . time() . $_FILES["image"]["name"];
    move_uploaded_file($user_image_tmp, $photo_path);
					unlink($doctorInfoResultSet["image"]);
  }
  else{
    $photo_path = $doctorInfoResultSet ["image"];
  }
  $updateQuery = mysqli_query($connection, "UPDATE tbl_doctor_info SET name='$name',father_name='$fname',gender='$gender',phone_number=$phone_number,address='$address',province='$province',start_date='$start_date',date_of_birth='$dob',image='$photo_path' WHERE user_id=$doctor_id");
  if($updateQuery){
    redirect("index.php?doctor=doc_r&up_doc_done=1");
  }else{
    showAlertBox("danger","Failed","Employee information have NOT been Updated.".mysqli_error($connection));
  }
}


?>

<?php 
// Take user information and display the record of it for updateing
if(isset($_GET["doctor"]) && isset($_GET["doc_id"])){
  $doc_id = $_GET["doc_id"];
  $queryDoctorInfo = mysqli_query($connection, "SELECT * FROM tbl_doctor_info WHERE user_id=$doc_id LIMIT 1"); 
  $doctorInfoResultSet = mysqli_fetch_assoc($queryDoctorInfo);
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update Student Informaion</h4>
                  <form action="index.php?doctor=up_doc_info" method="POST" enctype="multipart/form-data" class="form-sample">
                    <!-- emp_id hidden -->
                    <input type="hidden" name="up_doc" value="<?php echo $doctorInfoResultSet["user_id"]; ?>">  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">First Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" required="required" value="<?php echo $doctorInfoResultSet["name"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" required="required" value="<?php echo $doctorInfoResultSet["father_name"]; ?>" />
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
                              <option <?php if($doctorInfoResultSet["gender"] == "Male"){echo "selected";} ?> value="Male">Male</option>
                              <option <?php if($doctorInfoResultSet["gender"] == "Female"){echo "selected";} ?> value="Female">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control" required="required" value="<?php echo $doctorInfoResultSet["address"]; ?>"/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" required="required" value="<?php echo $doctorInfoResultSet["province"]; ?>" />
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" class="form-control" required="required" value="0<?php echo $doctorInfoResultSet["phone_number"]; ?>"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date of Birth<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $doctorInfoResultSet["start_date"]; ?>" name="dob" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" value="0<?php echo $doctorInfoResultSet["start_date"]; ?>" name="start_date" class="form-control"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Photo<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="file" name="image" class="form-control" value="<?php $doctorInfoResultSet["image"]; ?>"/><br>
                            <div class="col-md-6 ">
                        <div class="form-group row ">
                          <div class="col-sm-9" >
                            <a  href="<?php echo $doctorInfoResultSet["image"] ?>" target="_blank">
					                  <img src="<?php echo $doctorInfoResultSet["image"] ?>" width="55" height="50" style="border-radius:50%;" >
				                    </a>
                          </div>
                        </div>
                      </div>
                          </div>
                         
                        </div>
                       
                      </div>
                    </div>
                    <div class="form-group">
                      <input type="submit" name="update_doctor_info" class="form-control btn btn-primary" value="Update Information">
                    </div>
                  </form>
                </div>
              </div>
            </div>
<?php 
}// IF 
else{
  showAlertBox("warning","Doctor not found: ","The Doctor you want to update it's information is not found.");
}

?>