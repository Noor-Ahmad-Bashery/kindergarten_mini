<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
<div class="card">
                <div class="card-body"> 
                  <!-- Go to css and start code the print part of the page and JS -->
                  <h4 class="card-title text-center">All Student Report</h4>
                  <div class="table-responsive">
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
                            Joining Date
                          </th>
                          <th>
                            Class ID
                          </th>
                          <th>
                            Address
                          </th>
                          <th>
                            Phone Number
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Health Records (joining)
                            $healthResult = mysqli_query($connection, "SELECT * FROM tbl_student_info");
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
                                    <?php echo $healthResultSet["start_date"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["class_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["address"]; ?>
                                </td>
                                <td>
                                    <?php echo "0" . $healthResultSet["phone_number"]; ?>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>