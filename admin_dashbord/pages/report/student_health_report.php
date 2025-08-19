<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
<div class="card">
                <div class="card-body"> 
                  <!-- Go to css and start code the print part of the page and JS -->
                  <h4 class="card-title text-center">All Student Health Report</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead class="text-center">
                        <tr>
                          <th>
                            User ID
                          </th>
                          <th>
                            Name
                          </th>
                          <th>
                            Father Name
                          </th> 
						  <th>
                            Gender
                          </th> 
						  <th>
                            Class ID
                          </th> 
                          <th>
                            Month
                          </th>
                          <th>
                            Health Report
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Health Records (joining)
                            $healthResult = mysqli_query($connection, "SELECT * 
                              from tbl_student_health_records
                              JOIN tbl_student_info ON
                              tbl_student_health_records.user_id = tbl_student_info.user_id");
                            while($healthResultSet= mysqli_fetch_assoc($healthResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <?php echo $healthResultSet["user_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["name"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["father_name"]; ?>
                                </td>
								<td>
                                    <?php echo $healthResultSet["gender"]; ?>
                                </td>
								<td>
                                    <?php echo $healthResultSet["class_id"]; ?>
                                </td>
                                <td>
                                    <?php
										// Show Month
										$monthResult = mysqli_query($connection, "SELECT * FROM tbl_month WHERE mid=" . $healthResultSet["month"] . " LIMIT 1");
										$monthResultSet = mysqli_fetch_assoc($monthResult);
										echo $monthResultSet["name"];
									?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["health_result"]; ?>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>