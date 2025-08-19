<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card print-table-1">
<div class="card">
                <div class="card-body"> 
                  <!-- Go to css and start code the print part of the page and JS -->
                  <h4 class="card-title text-center">All Class Report</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead class="text-center">
                        <tr>
                          <th>
                            NO#
                          </th>
                          <th>
                            Class ID
                          </th>
                          <th>
                            Student Age
                          </th>
                          <th>
                            Student Total
                          </th>
                        </tr>
                      </thead>
                      <tbody class="text-center">  
                        <?php
                            // Show All Health Records (joining)
                            $healthResult = mysqli_query($connection, "SELECT * FROM tbl_class");
                            while($healthResultSet= mysqli_fetch_assoc($healthResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <?php echo $healthResultSet["id"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["class_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["class_age"]; ?>
                                </td>
                                <td>
                                    <?php echo $healthResultSet["student_total"]; ?>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>