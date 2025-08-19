<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["create_account"])){
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $image = $_POST["image"];
  // Uploading File in db Code Start 

  $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
  $photo_path = "images/doctor-images/" . time() . $_FILES["image"]["name"];
  move_uploaded_file($user_image_tmp, $photo_path);
  // Uploading File in db Code End
  $address = $_POST["address"];
  $province = $_POST["province"];
  $qualification_id = $_POST["qualification_id"];
  $dob = $_POST["dob"];
  $start_date = $_POST["start_date"];

  $query = "INSERT INTO tbl_doctor_info VALUES (NULL, '$name','$fname','$gender',$phone_number,'$address',$qualification_id,'$province','$photo_path','$start_date','$dob','no')";
  if(mysqli_query($connection,$query)){
    redirect("index.php?doctor=a_n_doc&add_n_doc=1");
  }else{
    echo die("User Information Was not Saved" .mysqli_error($connection));
    showAlertBox("danger","Failed","User information have NOT been saved.");
  }
}


?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Doctor Registration Form</h4>
                  <form name="myform" action="index.php?doctor=a_n_doc" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Full Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" id="name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" id="fname" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)"/>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Gender<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="gender" class="form-control" required>
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Date of Birth<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" name="dob" id="dob_date" class="form-control" required/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" id="address" name="address" class="form-control" required/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" id="province" required pattern="[A-Za-z\s]+" title="Please enter a valid province name"/>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" class="form-control" id="phone" required pattern="[0-9]+" minlength="10" maxlength="15" title="Please enter a valid phone number"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Qualification<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="qualification_id" class="form-control" required>
                              <!-- Select Qualification Table -->
                              <?php 
                                $resultQualificationTb = selectData("tb_qualification",$connection);
                                while($resultSetQualificationTb = mysqli_fetch_assoc($resultQualificationTb)){
                                  ?>
                                  <option value="<?php echo $resultSetQualificationTb["qualification_id"]; ?>"><?php echo $resultSetQualificationTb["qualification_name"]; ?></option>
                              <?php
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Image<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="file" name="image" id="image" class="form-control" required accept="image/*"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" name="start_date" class="form-control" id="s_date" required/>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <button type="submit" name="create_account" class="form-control btn btn-primary">Register</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
