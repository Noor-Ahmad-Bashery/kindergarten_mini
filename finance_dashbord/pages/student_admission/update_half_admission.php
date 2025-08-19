<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<!-- Insert Data Into Database -->
<?php

if(isset($_POST["update_admission"])){
  $ion_id = $_POST["ion_id"];
  $ion_sid = $_POST["ion_sid"];
  $new_amount_paid = $_POST["new_amount_paid"];

  // Check if admission is equal to 80 if yes assgin (full paid) else (Half Paid)
  $checkAdmissionAmountPaidResult = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE id=$ion_id AND sid=$ion_sid LIMIT 1");
  $checkAdmissionAmountPaidResultSet = mysqli_fetch_assoc($checkAdmissionAmountPaidResult);
  $net_amount = $new_amount_paid + $checkAdmissionAmountPaidResultSet["amount_paid"];
  // net_amount = 80 || 81 .... etc
  if($net_amount >= 80){
    // Update Query
    $new_amount_paid += $checkAdmissionAmountPaidResultSet["amount_paid"];
    $query = "UPDATE tbl_admission SET amount_paid=$new_amount_paid,admission_status_id=1 WHERE id=$ion_id AND sid=$ion_sid"; 
    if(mysqli_query($connection,$query)){
      // Update the admission_status_id of tbl_student_info
      mysqli_query($connection,"UPDATE tbl_student_info SET admission_status_id=1 WHERE sid=$ion_sid");
      redirect("index.php?admission=py_h_ion&u_ion_id_done=1");
    }else{
      showAlertBox("danger","Failed","Student information Was not Updated.1");
    }
  }else{
    // Update Query
    $new_amount_paid += $checkAdmissionAmountPaidResultSet["amount_paid"];
    $query = "UPDATE tbl_admission SET amount_paid=$new_amount_paid,admission_status_id=2 WHERE id=$ion_id AND sid=$ion_sid"; 
    if(mysqli_query($connection,$query)){
      // Update the admission_status_id of tbl_student_info
      mysqli_query($connection,"UPDATE tbl_student_info SET admission_status_id=2 WHERE sid=$ion_sid");
      redirect("index.php?admission=py_h_ion&u_ion_id_h_done=1");
    }else{
      showAlertBox("danger","Failed","Student information Was not Updated.2");
    }
  }
}


?>

<?php 
// Get Admission ID and Admission SID
$ion_id = "NULL";
$ion_sid = "NULL";
if(isset($_GET["u_ion_id"]) && isset($_GET["u_ion_sid"])){
  $ion_id = $_GET["u_ion_id"];
  $ion_sid = $_GET["u_ion_sid"];
}
?>

<div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title text-primary">Update Half Paid Admission</h4>
                  <?php 
                  // Select Student_info
                  $admission_info_result = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE id=$ion_id AND sid=$ion_sid");
                  if(mysqli_num_rows($admission_info_result) > 0){
                  while($admission_info_result_set = mysqli_fetch_assoc($admission_info_result)){
                  ?>
                  <form action="index.php?update_h_ion=u_h_ion" method="POST" enctype="multipart/form-data" class="form-sample">
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Enter The Remaining Amount(<?php echo $admission_info_result_set["fee"] - $admission_info_result_set["amount_paid"]; ?>)<sup class="text-danger">*</sup></label>
                          <div class="col-sm-9">
                            <!-- ion_id + ion_SID -->
                            <input type="hidden" name="ion_id" value="<?php echo $ion_id; ?>">
                            <input type="hidden" name="ion_sid" value="<?php echo $ion_sid; ?>">
                            <input type="number" name="new_amount_paid" class="form-control" required="required" min="1" max="<?php $total = $admission_info_result_set["fee"] - $admission_info_result_set["amount_paid"]; echo $total; ?>" value="<?php echo $total; ?>" />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <input type="submit" name="update_admission" class="form-control btn btn-primary" value="Update Admission">
                    </div>
                  </form>
                  <?php } // while loop Close
                  } // if Close 
                  else{
                    showAlertBox("warning","No Student Selected: ","Pleas first select student Admission ID in order to Update the Admission Amount. <a href='index.php?admission=py_h_ion'>Go To Half Paid Admission</a>");
                  }
                  ?>
                </div>
              </div>
            </div>