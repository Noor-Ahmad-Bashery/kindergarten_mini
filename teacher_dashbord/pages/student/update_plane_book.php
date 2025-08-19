<?php
// DB Connection
require_once("includes/db_connection.php");
?>
<?php
if(isset($_POST["up_plane"])){
  
  $p_id = $_POST["up_p_b"];
  $subject = $_POST["subject"];
  $topic = $_POST["topic"]; 
  $goal = $_POST["goal"];
  $material = $_POST["material"];
  $activite = $_POST["activite"];
  $evaluation = $_POST["evaluation"];
  
  // update Plane
  $upPlandate = mysqli_query($connection, "UPDATE tbl_plane_book SET subject='$subject',topic='$topic',goal='$goal',material='$material',activities='$activite',evaluation='$evaluation' WHERE plane_id=$p_id");
  if($upPlandate){
    showAlertBox("success","Plan Updated: ","Your Plan have been updated.");
    redirect("index.php?teacher=p_b_r&up_p_done=1");

  }
  else{
    showAlertBox("danger","Plan Not Update: ","You Plan have been Not Updated.");
  }
}

// Take plane information and display the record of it for updateing
if(isset($_GET["teacher"]) && isset($_GET["tid"])){
  $tid = $_GET["tid"];
  $queryplaneInfo = mysqli_query($connection, "SELECT * FROM  tbl_plane_book WHERE plane_id=$tid LIMIT 1"); 
  $planeInfoResultSet = mysqli_fetch_assoc($queryplaneInfo);

?>
  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary ">Update Plane <?php echo $_SESSION["name"]; ?></h4>
        <form action="" method="POST" class="form-sample">
        <input type="hidden" name="up_p_b" value="<?php echo $planeInfoResultSet["plane_id"]; ?>">  

          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="subject"  class="form-control"  cols="30" rows="5"><?php echo $planeInfoResultSet["subject"]; ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="topic"  class="form-control"  cols="30" rows="5"><?php echo $planeInfoResultSet["topic"]; ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="goal"  class="form-control"  cols="30" rows="5"><?php echo $planeInfoResultSet["goal"]; ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="material"  class="form-control" cols="30" rows="5"><?php echo $planeInfoResultSet["material"]; ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="activite"  class="form-control" cols="30" rows="10"><?php echo $planeInfoResultSet["activities"]; ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <textarea name="evaluation"  class="form-control" cols="30" rows="5"><?php echo $planeInfoResultSet["evaluation"]; ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="submit" name="up_plane" class="form-control btn btn-primary" value="Update Plane">
          </div>
        </form>
      </div>
    </div>
  </div>
<?php
?>
<?php 
}// IF 
else{
  showAlertBox("warning","plane not found: ","The plane you want to update it's information is not found.");
}

?>