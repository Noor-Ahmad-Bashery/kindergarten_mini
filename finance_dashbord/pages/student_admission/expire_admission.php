<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">Students That Need To Renew There Admission( Expire Admissions)</h4>
                  <div class="table-responsive">
                    <table class="table table-primary table-striped table-hover">
                      <thead>
                        <tr>
                          <th>
                            Action
                          </th>
                          <th>
                            ID
                          </th>
                          <th>
                            Student ID
                          </th>
                          <th>
                            Name
                          </th>
                          <th>
                            Month
                          </th>
                          <th>
                            Year
                          </th>
                          <th>
                            Class ID
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Teachers Records
                            $admissionResult = mysqli_query($connection,"SELECT * FROM tbl_expire_admission ORDER BY id DESC");
                            if(mysqli_num_rows($admissionResult) > 0){
                            while($admissionResultSet= mysqli_fetch_assoc($admissionResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                  <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fas fa-cog mr-3 text-light"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                                            <!-- Upate -->
                                          <a href="index.php?admission=n_ion&ex_sid=<?php echo $admissionResultSet["sid"]; ?>&ex_mid=<?php echo $admissionResultSet["month"]; ?>" class="dropdown-item">Take New Admission</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-1">
                                  <?php echo $admissionResultSet["id"]; ?>
                                </td>
                                <td>  
                                  <?php echo $admissionResultSet["sid"]; ?>
                                </td>
                                <th>
                                  <?php 
                                    // Show Student Name
                                    $student_info_Result = mysqli_query($connection,"SELECT * FROM tbl_student_info WHERE user_id=".$admissionResultSet["sid"]." LIMIT 1");
                                    $student_info_ResultSet = mysqli_fetch_assoc($student_info_Result);
                                    echo $student_info_ResultSet["name"]; 
                                  ?>
                                </th>
                                <td>
                                  <?php 
                                    // Show Month
                                    $monthResult = mysqli_query($connection,"SELECT * FROM tbl_month WHERE mid=".$admissionResultSet["month"]." LIMIT 1");
                                    $monthResultSet = mysqli_fetch_assoc($monthResult);
                                    echo $monthResultSet["name"]; 
                                  ?>
                                </td>
                                <td>
                                    <?php echo $admissionResultSet["year"]; ?>
                                </td>
                                <th>
                                  <?php 
                                    // Show Student Class Name
                                    echo $student_info_ResultSet["class_id"]; 
                                  ?>
                                </th>
                            </tr>
                    <?php } // while Loop Close ?> 
                    <?php } // IF Close 
                      else{
                        echo "<h1 class='text-primary'><i class='fas fa-check-circle text-success'></i> All Students Have Taken Admission.</h1>";
                      }
                    
                    ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>