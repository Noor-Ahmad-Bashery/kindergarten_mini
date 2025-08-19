<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">All Student health records</h4>
                  <div class="table-responsive ">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            Image
                          </th>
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
                            Year
                          </th>
                          <th>
                            Height
                          </th>
                          <th>
                            Weight
                          </th>
                          <th>
                            Health Result
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Health Records (joining)
                            $healthResult = mysqli_query($connection, "SELECT stu_info.image,stu_info.user_id,stu_info.name,stu_info.father_name,stu_info.gender,stu_info.class_id,stu_lth_r.month,stu_lth_r.year,stu_lth_r.height,stu_lth_r.weight,stu_lth_r.health_result from tbl_student_info AS stu_info
                              JOIN tbl_student_health_records AS stu_lth_r ON
                                stu_info.user_id = stu_lth_r.user_id ORDER BY stu_info.user_id DESC");
                            while($healthResultSet= mysqli_fetch_assoc($healthResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td class="py-1">
                                    <img src="<?php echo $healthResultSet["image"]; ?>" alt="User Image" class="">
                                </td>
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
                                    <?php echo $healthResultSet["year"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["height"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["weight"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["health_result"]; ?>
                                </td>
                                <td>
                                  
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>