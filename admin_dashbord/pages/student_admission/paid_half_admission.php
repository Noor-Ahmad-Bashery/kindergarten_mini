<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">All Admin Records</h4>
                  <div class="table-responsive">
                    <table class="table table-primary table-striped table-hover">
                      <thead>
                        <tr>
                          <th>Action</th>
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
                            Amount Paid
                          </th>
                          <th>
                            Admissoin Date
                          </th>
                          <th>
                            Admission Ending Date
                          </th>
                          <th>
                            Profile
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Teachers Records
                            $admissionResult = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE admission_status_id=2 ORDER BY id DESC");
                            if(mysqli_num_rows($admissionResult) > 0){
                            while($admissionResultSet= mysqli_fetch_assoc($admissionResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          <i class="fas fa-cog mr-3 text-light"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                                          <!-- Update -->
                                          <a href="index.php?update_h_ion=u_h_ion&u_ion_id=<?php echo $admissionResultSet["id"]; ?>&u_ion_sid=<?php echo $admissionResultSet["sid"]; ?>" class="dropdown-item">Update</a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                  <?php echo $admissionResultSet["id"]; ?>
                                </td>
                                <td>
                                  <?php echo $admissionResultSet["sid"]; ?>
                                </td>
                                <td>
                                  <?php 
                                    $studentProfileResult = mysqli_query($connection,"SELECT * FROM tbl_student_info WHERE user_id=". $admissionResultSet["sid"]." LIMIT 1");
                                    $studentProfileResultSet = mysqli_fetch_assoc($studentProfileResult);
                                    echo $studentProfileResultSet["name"]; 
                                    ?>
                                </td>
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
                                <td>
                                    <?php echo $admissionResultSet["amount_paid"]; ?>
                                </td>
                                <td>
                                    <?php echo $admissionResultSet["admission_start_date"]; ?>
                                </td>
                                <td>
                                    <?php echo $admissionResultSet["admission_end_date"]; ?>
                                </td>
                                <td class="py-1">
                                  <?php  
                                  // Show Student Profile
                                    echo "<img src='".$studentProfileResultSet["image"]."' alt='Student Profile' />";
                                  ?>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                    <?php  
                            } // if Close
                            else{
                              echo "<h1 class='text-primary'><i class='fas fa-check-circle text-success'></i> All Students Have Paid Full Admission.</h1>";
                            }
                    
                    ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>