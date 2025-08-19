<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
<div class="card">
                <div class="card-body"> 
                  <!-- Go to css and start code the print part of the page and JS -->
                  <h4 class="card-title text-center">All Teachers Report</h4>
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
                            Qualification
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
                            $healthResult = mysqli_query($connection, "SELECT t_info.image,t_info.user_id,t_info.name,t_info.father_name,t_info.qualification_id,t_info.start_date,c_info.class_id,t_info.address,t_info.phone_number 
                              from tbl_teacher_info AS t_info
                              JOIN tbl_class AS c_info ON
                                t_info.user_id = c_info.user_id_first OR t_info.user_id = c_info.user_id_second");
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
                                      <?php
                                      //  Show User Data
                                      $qualificationQuery = "SELECT * FROM tb_qualification WHERE qualification_id = ".$healthResultSet["qualification_id"]. " LIMIT 1";
                                      $qualificationResult = mysqli_query($connection,$qualificationQuery);
                                      $qualificationResultSet = mysqli_fetch_assoc($qualificationResult);
                                      echo $qualificationResultSet["qualification_name"];
                                      ?>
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