<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>
<?php 
// Inserting New Timetable
if(isset($_POST["add_class"])){
  $class_id = $_POST["class_id"];
  $user_id_first = $_POST["user_id_first"];
  $user_id_second = $_POST["user_id_second"];
  // Check uesr_id & user_2 must not have same class_id(Number).
  if($user_id_first == $user_id_second){
    showAlertBox("danger","Warning class not created: ","You must select tow diffrent <strong>TEACHER</strong> in one class.");
  }else{
    // Check if teachers have class already or not
    $checkTeacherClass = mysqli_query($connection,"SELECT * FROM tbl_class WHERE user_id_first = $user_id_first OR user_id_second = $user_id_second");
    if(mysqli_num_rows($checkTeacherClass) > 0){
      showAlertBox("danger","Class not created:  ","These <strong>TEACHERS</strong> Have already have a Class to teach. Please select new teacher or <a href='index.php?teacher=a_n_t'>Add new teacher.</a>.");
    }
    else{
      $insertQuery = "INSERT INTO tbl_class VALUES (NULL,$class_id,$user_id_first,$user_id_second,3,25,'no',0)";
      if(mysqli_query($connection,$insertQuery)){
        redirect("index.php?class=a_n_c_show_r&c_r_add=1");
        // Start Here
      }else{
        showAlertBox("danger","Failed:", "Class Not Created. Try Agin");
      } 

    }
  }
}


?>

<div class="col-md-12 grid-margin stretch-card">

<div class="card">

                <div class="card-body">
                <?php 
   // delete Query
 if (isset($_GET["user_id"])) {
  $did = $_GET["user_id"];
  $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_class WHERE class_id=$did");
  if ($deleteQuery) {
    showAlertBox("success", "Success: ", "Class Record Have Been Deleted.");
   
  } else {
    showAlertBox("danger", "Failed: ", "Class Record Have Not Been Deleted.");
  }
}
   ?><br>
                  <h4 class="card-title">Add New Class</h4>
                  <form action="index.php?class=a_n_c_show_r" method="POST" class="form-inline" enctype="multipart/form-data">
                      <div class="input-group mb-2 mr-sm-2">
                        <input type="number" min="1" name="class_id" required="required" class="form-control" id="inlineFormInputGroupUsername2" placeholder="Enter Class ID">
                      </div>
                      <div class="input-group mb-2 mr-sm-2">
                      <select name="user_id_first" class="form-control" id="inlineFormInputGroupUsername2" required="required">
                        <option value="NULL">-- Select First Teacher --</option>
                      <?php 
                      // Teacher 1
                      $userInfoResult = mysqli_query($connection,"SELECT * FROM tbl_teacher_info");
                      if(mysqli_num_rows($userInfoResult) > 0){
                        while($userInfoResultSet = mysqli_fetch_assoc($userInfoResult)){
                          echo "<option value='".$userInfoResultSet["user_id"]."'>".$userInfoResultSet["name"]."</option>";
                        }
                      }
                      ?>
                      </select>
                    </div>
                    <div class="input-group mb-2 mr-sm-2">
                      <select name="user_id_second" class="form-control" id="inlineFormInputGroupUsername2" required="required">
                        <option value="NULL">-- Select Second Teacher --</option>
                      <?php 
                      // Teacher 2
                      $userInfoResult = mysqli_query($connection,"SELECT * FROM tbl_teacher_info");
                      if(mysqli_num_rows($userInfoResult) > 0){
                        while($userInfoResultSet = mysqli_fetch_assoc($userInfoResult)){
                          echo "<option value='".$userInfoResultSet["user_id"]."'>".$userInfoResultSet["name"]."</option>";
                        }
                      }
                      ?>
                      </select>
                    </div>
                   
                    <button type="submit" name="add_class" class="btn btn-primary mb-2">Add Class</button>
                  </form>
                  <!-- Timetable Records -->
                  <h4 class="card-title">All Classes Records</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead class="text-center">
                        <tr>
                          <th>
                            Class ID
                          </th>
                          <th>
                            Student Class Age
                          </th>
                          <th>
                            First Teacher
                          </th>
                          <th>
                            Second Teacher
                          </th>
                          <th>
                            Total Student
                          </th>
                          <th>
                            Action
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Teachers Records
                            $tbl_class_Result = selectData("tbl_class",$connection);
                            while($tbl_class_Result_Set= mysqli_fetch_assoc($tbl_class_Result)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <?php echo $tbl_class_Result_Set["class_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $tbl_class_Result_Set["class_age"]; ?>
                                </td>
                                <td>
                                    <?php 
                                    $user_info_result = mysqli_query($connection,"SELECT * FROM tbl_teacher_info WHERE user_id = ".$tbl_class_Result_Set["user_id_first"]."");
                                    // Check If teacher is still in Kindergarden or no
                                    if(mysqli_num_rows($user_info_result) > 0){
                                    $user_info_result_set = mysqli_fetch_assoc($user_info_result);
                                    echo $user_info_result_set["name"]; 
                                    }else{
                                      echo "Undefined";
                                    }
                                    ?>
                                </td>
                                <td>
                                <?php 
                                    $user_info_result = mysqli_query($connection,"SELECT * FROM tbl_teacher_info WHERE user_id = ".$tbl_class_Result_Set["user_id_second"]."");
                                    // Check If teacher is still in Kindergarden or no
                                    if(mysqli_num_rows($user_info_result) > 0){
                                    $user_info_result_set = mysqli_fetch_assoc($user_info_result);
                                    echo $user_info_result_set["name"]; 
                                  }else{
                                      echo "Undefined";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php echo $tbl_class_Result_Set["student_total"]; ?>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fas fa-cog mr-3 text-light"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                                            <!-- Upate -->
                                            <!-- Delete -->
                                          <a href="index.php?class=del_teacher&user_id=<?php echo $tbl_class_Result_Set["class_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Username?');">Delete</a>

                                        </div>
                                    </div>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>