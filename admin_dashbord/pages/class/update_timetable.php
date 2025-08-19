<?php
// DB Connection
require_once("includes/db_connection.php");
?>
<?php
// Inserting New Timetable
if (isset($_POST["ap_timetable"])) {
  $id = $_POST["up_time_t"];
  $class_id = $_POST["class_id"];
  $saturday = $_POST["saturday"];
  $sunday = $_POST["sunday"];
  $monday = $_POST["monday"];
  $tuesday = $_POST["tuesday"];
  $wednesday = $_POST["wednesday"];
  $thursday = $_POST["thursday"];
  $updateQuery = mysqli_query($connection, "UPDATE  tbl_timetable SET class_id='$class_id',saturday='$saturday',sunday='$sunday',monday='$monday',tuesday='$tuesday',wednesday='$wednesday',thursday='$thursday' WHERE id=$id");
  if($updateQuery){
    redirect("index.php?class=a_n_time&u_t=1");
  }else{
    showAlertBox("danger","Failed","timetable information have NOT been Updated.".mysqli_error($connection));
  }
  
}
?>
<?php 
// Take user information and display the record of it for updateing
if(isset($_GET["class"]) && isset($_GET["user_id"])){
    $class_id = $_GET["user_id"];
    $querytimetableInfo = mysqli_query($connection, "SELECT * FROM tbl_timetable WHERE class_id=$class_id LIMIT 1"); 
    $timetableInfoResultSet = mysqli_fetch_assoc($querytimetableInfo);
  ?>
<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Update Timetable</h4>
      <!-- update Timetable Form -->
      <form action="" method="POST" class="form-inline">
      <input type="hidden" name="up_time_t" value="<?php echo $timetableInfoResultSet ["id"]; ?>">  
      <div class="row">
      <div class="input-group mb-2 mr-sm-2">
        <div class="col-md-6">
        <div class="form-group row">
          <div class="col-sm-9">
            <input type="text" name="class_id" size="16"  class="form-control" value="<?php echo $timetableInfoResultSet["class_id"]; ?>" />
            </div>
              </div>
                </div>                  
        </div>

        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="saturday" class="form-control" id="inlineFormInputGroupUsername2" value="<?php echo $timetableInfoResultSet["saturday"]; ?>">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="sunday" class="form-control" id="inlineFormInputGroupUsername2" value="<?php echo $timetableInfoResultSet["sunday"]; ?>">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="monday" class="form-control" id="inlineFormInputGroupUsername2" value="<?php echo $timetableInfoResultSet["sunday"]; ?>">
        </div>
      </div>
      <div class="row">
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="tuesday"  class="form-control" id="inlineFormInputGroupUsername2"value="<?php echo $timetableInfoResultSet["monday"]; ?>">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="wednesday" class="form-control" id="inlineFormInputGroupUsername2" value="<?php echo $timetableInfoResultSet["wednesday"]; ?>">
        </div>
        <div class="input-group mb-2 mr-sm-2">
          <input type="text" name="thursday" class="form-control" id="inlineFormInputGroupUsername2" value="<?php echo $timetableInfoResultSet["thursday"]; ?>">
        </div>
        <button type="submit" name="ap_timetable" class="btn btn-primary mb-2">Update Timetable</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php 
}// IF 
else{
  showAlertBox("warning","Timetable not found: ","The Timetable you want to update it's information is not found.");
}

?>