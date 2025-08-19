<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">Finance That Do Not Have Username(Profile)</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            User Profile
                          </th>
                          <th>
                            ID
                          </th>
                          <th>
                            Finance Name
                          </th>
                          <th>
                            Father Name
                          </th>
                        </tr>
                      </thead>
                      <tbody>  
                        <?php
                            // Show All Finance Records
                            $query = "SELECT * FROM tbl_finance_info WHERE user_status='no'";
                            
                            $financeResult = mysqli_query($connection,$query);
                            // Note: Display This message if{user > 1 : Student Record}else{all students have Username}
                            while($financeResultSet= mysqli_fetch_assoc($financeResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <img src="<?php echo $financeResultSet["image"]; ?>" alt="User Profile">
                                </td>
                                <td>
                                    <?php echo $financeResultSet["user_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $financeResultSet["name"]; ?>
                                </td>
                                <td>
                                    <?php echo $financeResultSet["father_name"]; ?>
                                </td>
                                <!-- Update -->
                                <td>
                                    <a href="index.php?finance=create_f_pro_f&u_id=<?php echo $financeResultSet["user_id"]; ?>" class="btn btn-primary">Create Profile</a>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>