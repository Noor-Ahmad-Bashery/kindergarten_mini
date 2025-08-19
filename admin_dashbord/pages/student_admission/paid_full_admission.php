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
                          <th>Admission ID</th>
                          <th>
                            Name
                          </th>
                          <th>
                            Student ID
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
                            Image
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Teachers Records
                            $admissionResult = mysqli_query($connection,"SELECT * FROM tbl_admission WHERE admission_status_id=1 ORDER BY id DESC");
                            while($admissionResultSet= mysqli_fetch_assoc($admissionResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                  <?php echo $admissionResultSet["id"]; ?>
                                </td>
                                <td class="py-1">
                                  <?php  
                                  // Show Student Profile
                                    $studentProfileResult = mysqli_query($connection,"SELECT * FROM tbl_student_info WHERE user_id=". $admissionResultSet["sid"]." LIMIT 1");
                                    $studentProfileResultSet = mysqli_fetch_assoc($studentProfileResult);
                                    echo $studentProfileResultSet["name"];
                                  ?>
                                </td>
                                <td>
                                  <?php echo $admissionResultSet["sid"]; ?>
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
                                <td>
                                    <?php 
                                      // Show Student Profile
                                    echo "<img src='".$studentProfileResultSet["image"]."' alt='Student Profile' />";
                                    ?>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>