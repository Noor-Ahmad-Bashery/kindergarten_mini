<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["admission_done"])){
  $sid = $_POST["sid"];
  $month = $_POST["month"];
  $year = date("Y");
  $admission_start_date = date("Y-m-d");
  $admission_end_date = $_POST["admission_end_date"];
  $ex_sid = $_POST["ex_sid"];
  $ex_mid = $_POST["ex_mid"];
  $amount_paid = $_POST["amount_paid"];
  $fee = 80;
  // Assiging Value to admission_status_id
  $admission_status_id = NULL;
  if($amount_paid == 80){
    $admission_status_id = 1;
  }
  else{
    $admission_status_id = 2;
  }

// Student Exist OR NOT
$checkStudentExist = mysqli_query($connection,"SELECT * FROM tbl_student_info WHERE user_id=$sid");
if(mysqli_num_rows($checkStudentExist) > 0){
    // Check If Student have all ready take Admission
    $checkAdmission = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE sid=$sid AND month=$month AND year='$year' LIMIT 1");
    if(mysqli_num_rows($checkAdmission) > 0){
      $checkAdmissionResultSet = mysqli_fetch_assoc($checkAdmission);
      if($checkAdmissionResultSet["amount_paid"] == 80){
        showAlertBox("danger","Admission Full Paid:","This student have all ready Paid <strong>$".$checkAdmissionResultSet["amount_paid"]."</strong> in this month.");
      }else{
        showAlertBox("danger","Admission Half Paid:","This student have all ready Paid <strong>$".$checkAdmissionResultSet["amount_paid"]."</strong> in this month. You can update this record only. <a href='index.php?admission=py_h_ion'>Update Record.</a>");
      }
      
    }else{
      $query = "INSERT INTO tbl_admission VALUES (NULL, $sid,$month,'$year','$admission_start_date','$admission_end_date',$amount_paid,$fee,  $admission_status_id)"; 
      if(mysqli_query($connection,$query)){
        // Code for tbl_expire_admission
        mysqli_query($connection,"UPDATE tbl_admission SET admission_end_date='2021-11-01' WHERE sid=$ex_sid AND month=$ex_mid");
        mysqli_query($connection,"DELETE FROM tbl_expire_admission WHERE sid=$ex_sid AND month=$ex_mid");
        // Code for updaing tbl_student_info admission_status_id
        mysqli_query($connection,"UPDATE tbl_student_info SET admission_status_id=$admission_status_id WHERE user_id=$ex_sid");
        redirect("index.php?admission=n_ion&n_ion=1");
      }else{
      showAlertBox("danger","Failed","Admission Not Paid Successfully. Try agin!!!");
      }
    }
  }else{
    showAlertBox("danger","Student Not Found: ","Pleas First Rigester<strong> Student.</strong> <a href='index.php?student=a_n_s'>Rigester Student.</a>");
  }

}
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Student Admission</h4>
                  <form action="index.php?admission=n_ion" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Student ID<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <!-- For displaying data to user just -->
                          <input type="number" min="1" name="sid" class="form-control" required="required" placeholder="Enter Student ID" value="<?php if(isset($_GET["ex_sid"]) && isset($_GET["ex_mid"])){ echo $_GET["ex_sid"]; }elseif(isset($_GET["roll_sid"])){ echo $_GET["roll_sid"]; } ?>" disabled/>
                          <!-- For sending Value -->
                            <input type="hidden" min="1" name="sid" class="form-control" required="required" placeholder="Enter Student ID" value="<?php if(isset($_GET["ex_sid"]) && isset($_GET["ex_mid"])){ echo $_GET["ex_sid"]; }elseif(isset($_GET["roll_sid"])){ echo $_GET["roll_sid"]; } ?>" />
                            <!-- SID + MID -->
                            <input type="hidden" name="ex_sid" value="<?php if(isset($_GET["ex_sid"])){echo $_GET["ex_sid"];}elseif(isset($_GET["roll_sid"])){echo $_GET["roll_sid"];} ?>">
                            <input type="hidden" name="ex_mid" value="<?php if(isset($_GET["ex_mid"])){echo $_GET["ex_mid"];} ?>">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Select Month<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <select name="month" class="form-control">
                              <!-- Select Month -->
                              <?php 
                                $resultClassTb = selectData("tbl_month",$connection);
                                while($resultSetClassTb = mysqli_fetch_assoc($resultClassTb)){
                                  ?>
                                  <option value="<?php echo $resultSetClassTb["mid"]; ?>"><?php echo $resultSetClassTb["name"]; ?></option>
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
                          <label class="col-sm-3 col-form-label">Select Year<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <input type="number" min="2021" max="3000" name="year" class="form-control" value="2021" required="required" placeholder="Select Year"/>
                          </div>
                        </div>
                      </div>
                        <div class="col-md-6">
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Admission End Date<sup class="text-danger">*</sup></label>
                            <div class="col-sm-9">
                              <input type="date" name="admission_end_date" class="form-control" required="required"/>
                            </div>
                          </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                            <label class="col-sm-3 col-form-label">Amount Paying<sup class="text-danger">*</sup></label>
                            <div class="col-sm-9">
                            <input type="number" min="1" max="80" name="amount_paid" class="form-control" value="80" required="required" placeholder="Enter The Paying Amount"/>
                            </div>
                          </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <input type="submit" name="admission_done" class="form-control btn btn-primary" value="Create Account">
                    </div>
                  </form>
                </div>
              </div>
            </div>