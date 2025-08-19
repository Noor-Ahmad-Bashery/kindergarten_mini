<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php
// Start here Add new Student everthing is remaing remeber.

if(isset($_POST["create_account"])){
  $name = $_POST["name"];
  $fname = $_POST["fName"];
  $gender = $_POST["gender"];
  $phone_number = $_POST["phone_number"];
  $image = $_POST["image"];
  // Uploading File in db Code Start 
 
  $user_image_tmp = $_FILES["image"] ["tmp_name"]; //file name in server 
  $photo_path = "images/student_images/" . time() . $_FILES["image"]["name"];
  move_uploaded_file($user_image_tmp, $photo_path);

  $address = $_POST["address"];
  $province = $_POST["province"];
  $class_id = $_POST["class_id"];
  $dob = $_POST["dob"];
  $start_date = $_POST["start_date"];

  $query = "INSERT INTO tbl_student_info VALUES (NULL, '$name','$fname','$gender',$phone_number,'$address',$class_id,'$province','$photo_path','$start_date','$dob','no',3)";
  if(mysqli_query($connection,$query)){
    redirect("index.php?student=a_n_s&add_n_s=1");
  }else{
    echo die("Student Information Was not Saved" .mysqli_error($connection));
    showAlertBox("danger","Failed","Student information have NOT been saved.");
  }
}


?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Student Registration Form</h4>
                  <form action="index.php?student=a_n_s" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Full Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="name" id="name" class="form-control" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)" />
                            <span id="name_error"></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="fName" class="form-control" id="fname" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)" />
                            <span id="fname_error"></span>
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
                            <input type="date" name="dob" class="form-control" id="dob_date" required />
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control" id="address" required />
                            <span id="addname_error"></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Province<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="province" class="form-control" id="province" required pattern="[A-Za-z\s]+" title="Please enter a valid province name" />
                            <span id="pname_error"></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="tel" name="phone_number" id="phone" class="form-control" required pattern="[0-9]+" minlength="10" maxlength="15" title="Please enter a valid phone number" />
                            <span id="phname_error"></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Class ID<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="class_id" class="form-control" required>
                              <!-- Select Qualification Table -->
                              <?php 
                                $resultQualificationTb = selectData("tbl_class",$connection);
                                while($resultSetQualificationTb = mysqli_fetch_assoc($resultQualificationTb)){
                                  ?>
                                  <option value="<?php echo $resultSetQualificationTb["class_id"]; ?>"><?php echo $resultSetQualificationTb["class_id"]; ?></option>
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
                            <input type="file" name="image" id="image" class="form-control" required accept="image/*" />
                            <span id="img-error"></span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Starting Date<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="date" name="start_date" class="form-control" id="s_date" required />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <button type="submit" name="create_account" class="form-control btn btn-primary">Register Student</button>
                      <span id="submit-error"></span>
                    </div>
                  </form>
                </div>
              </div>
            </div>
