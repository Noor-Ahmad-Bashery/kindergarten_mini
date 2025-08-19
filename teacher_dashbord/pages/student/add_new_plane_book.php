<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<!-- Insert Data Into Database -->
<?php
if(isset($_POST["add_plane"])){
  $time = date("h:i:s");
  $subject = $_POST["subject"];
  $topic = $_POST["topic"]; 
  $goal = $_POST["goal"];
  $material = $_POST["material"];
  $activite = $_POST["activite"];
  $evaluation = $_POST["evaluation"];
  
  // insert Plane
  $insertPlan = mysqli_query($connection, "INSERT INTO tbl_plane_book VALUES (NULL,'$time','$subject','$topic','$goal','$material','$activite','$evaluation')");
  if($insertPlan){
    showAlertBox("success","Plan Save: ","Your Plan have been saved.");
    redirect('');
  }
  else{
    showAlertBox("danger","Plan Not Save: ","You Plan have been Not saved.");
  }
}
?>
  <div class="col-12 grid-margin">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title text-primary ">Add New Plane <?php echo $_SESSION["name"]; ?></h4>
        <form action="index.php?teacher=p_b" method="POST" enctype="multipart/form-data" class="form-sample">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p>Enter Subject </p>
                  <textarea name="subject"  class="form-control" required="required" cols="30" rows="5"></textarea>
                </div>
                <span id="sub_error"></span>

              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p >Enter Topic </p>
                  <textarea name="topic"  class="form-control" required="required" cols="30" rows="5"></textarea>

                </div>
                <span id="top_error"></span>

              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p >Enter Goal </p>
                  <textarea name="goal" class="form-control" cols="30" rows="5"></textarea>

                </div>
                <span id="gol_error"></span>

              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p>Enter Material </p>
                  <textarea name="material" class="form-control" required="required" cols="30" rows="5"></textarea>

                </div>
                <span id="mat_error"></span>

              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p>Enter Class Activities </p>
                  <textarea name="activite"  class="form-control" required="required" cols="30" rows="10"></textarea>

                </div>
                <span id="act_error"></span>

              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group row">
                <div class="col-sm-9">
                  <p >Enter Evaluation </p>
                  <textarea name="evaluation"  class="form-control" required="required" cols="30" rows="5"></textarea>

                </div>
                <span id="eval_error"></span>

              </div>
            </div>
          </div>
          <div class="form-group">
            <input type="submit"  name="add_plane" class="form-control btn btn-primary" value="Save Plane">
            <span id="submit_error"></span>

          </div>
        </form>
      </div>
    </div>
  </div>
<?php
?>