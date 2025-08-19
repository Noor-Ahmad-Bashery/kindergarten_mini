<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">Students That Registered But Have Not Taken <strong class="text-primary text-uppercase">( Admission )</strong></h4>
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
                            Father Name
                          </th>
                          <th>
                            Class ID
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            $numberID = 1;
                            // Show All Teachers Records
                            $tbl_student_info_Result = mysqli_query($connection,"SELECT * FROM tbl_student_info WHERE admission_status_id=3");
                            if(mysqli_num_rows($tbl_student_info_Result) > 0){
                            while($tbl_student_info_ResultSet= mysqli_fetch_assoc($tbl_student_info_Result)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                  <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fas fa-cog mr-3 text-light"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                                          <a href="index.php?admission=n_ion&roll_sid=<?php echo $tbl_student_info_ResultSet["user_id"]; ?>" class="dropdown-item">Take New Admission</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-1">
                                  <?php
                                    echo $numberID++; ?>
                                </td>
                                <td>  
                                  <?php echo $tbl_student_info_ResultSet["user_id"]; ?>
                                </td>
                                <td>
                                  <?php echo $tbl_student_info_ResultSet["name"]; ?>
                                </td>
                                <td>
                                  <?php echo $tbl_student_info_ResultSet["father_name"]; ?> Start Here
                                </td>
                                <td>
                                  <?php 
                                    // Show Student Class ID
                                    echo $tbl_student_info_ResultSet["class_id"];
                                  ?>
                                </td>
                            </tr>
                    <?php } // while Loop Close ?> 
                    <?php } // IF Close 
                      else{
                        echo "<h2 class='text-primary'><i class='fas fa-check-circle text-success'></i> All Registered Students Have Taken Admission.</h2>";
                      }
                    
                    ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>