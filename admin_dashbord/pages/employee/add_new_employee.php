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
  $photo_path = "images/employee-images/" . time() . $_FILES["image"]["name"];
  move_uploaded_file($user_image_tmp, $photo_path);
  // Uploading File in db Code End

  $address = $_POST["address"];
  $province = $_POST["province"];
  $qualification_id = $_POST["qualification_id"];
  $dob = $_POST["dob"];
  $start_date = $_POST["start_date"];
  $class_id = $_POST["class_id"];

  $query = "INSERT INTO tbl_employee_info VALUES (NULL, '$name','$fname','$gender',$phone_number,'$address',$qualification_id,'$province','$photo_path','$start_date','$dob',$class_id)";
  // Update tbl_class column -> class_employee_id_status
  if(mysqli_query($connection,$query)){
    $updateTblClass = mysqli_query($connection, "UPDATE tbl_class SET class_employee_id_status = $class_id WHERE class_id=$class_id");
    redirect("index.php?employee=a_n_emp&add_n_emp=1");
  }else{
    echo die("User Information Was not Saved" .mysqli_error($connection));
    showAlertBox("danger","Failed","User information have NOT been saved.");
  }
}


?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Employee Registration Form</h4>
                  <?php 
                    // if all class have employee show this
                    $class_need_employee = true;
                    $resultCheckClassHaveEmployee = mysqli_query($connection, "SELECT * FROM tbl_class WHERE class_employee_id_status = 0");
                    if(mysqli_num_rows($resultCheckClassHaveEmployee) <= 0){
                      showAlertBox("warning","Warning: ","All classes have employee you will not be able to add new employee. if you want to add new employee <a href='index.php?employee=em_cl'>Add new class</a>.");
                      $class_need_employee = false;
                    }                  
                  ?>
                  <form action="index.php?employee=a_n_emp" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Full Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" id="name" name="name" class="form-control" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Father Name<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" id="fname" name="fName" class="form-control" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters only)"/>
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
                            <input type="date" name="dob" class="form-control" id="dob_date" required/>
                          </div>
                        </div>
                      </div>
                    </div>  
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="text" name="address" class="form-control" id="address" required/>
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
                            <input type="tel" id="phone" name="phone_number" class="form-control" required pattern="[0-9]+" minlength="10" maxlength="15" title="Please enter a valid phone number"/>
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
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Class ID<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="class_id" class="form-control" required>
                              <?php 
                                // if class need employee show this else hide this
                                if($class_need_employee != true){
                                  echo "<option>*** All Classe Have Employee ***</option>";
                                }
                              
                              ?>
                              <!-- Select Class Table -->
                              <?php 
                                $resultClassTb = mysqli_query($connection, "SELECT * FROM tbl_class WHERE class_employee_id_status = 0");
                                while($resultSetClassTb = mysqli_fetch_assoc($resultClassTb)){
                                  ?>
                                  <option value="<?php echo $resultSetClassTb["class_id"]; ?>"><?php echo $resultSetClassTb["class_id"]; ?></option>
                              <?php
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group" >
                      <?php 
                        // if class need employee Enable this button else Disable it
                        if($class_need_employee ==  true){
                          echo "<button type='submit' name='create_account' class='form-control btn btn-primary'>Create Account</button>";
                        }
                        else{
                          echo "<button type='submit' name='create_account' class='form-control btn btn-primary' disabled title='Disabled: Create New Class First'>Create Account</button>";
                        }
                      ?>
                    </div>
                  </form>
                </div>
              </div>
            </div>
