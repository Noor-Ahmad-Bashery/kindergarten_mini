<?php
// DB Connection
require_once("includes/db_connection.php"); 
?>

<div class="col-md-12 grid-margin stretch-card">
<div class="card">
                <div class="card-body">
                  <h4 class="card-title">Doctor That Do Not Have Username(Profile)</h4>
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
                            Teacher Name
                          </th>
                        </tr>
                      </thead>
                      <tbody>  
                        <?php
                            // Show All Teachers Records
                            $query = "SELECT * FROM tbl_doctor_info WHERE user_status='no'";
                            $teacherResult = mysqli_query($connection,$query);
                            while($teacherResultSet= mysqli_fetch_assoc($teacherResult)){ ?> <!-- while loop Start -->
                            <tr>
                                <td>
                                    <img src="<?php echo $teacherResultSet["image"]; ?>" alt="User Profile">
                                </td>
                                <td>
                                    <?php echo $teacherResultSet["user_id"]; ?>
                                </td>
                                <td>
                                    <?php echo $teacherResultSet["name"]; ?>
                                </td>
                                <!-- Update -->
                                <td>
                                    <a href="index.php?doctor=create_doc_pro_f&u_id=<?php echo $teacherResultSet["user_id"]; ?>" class="btn btn-primary">Create Profile</a>
                                </td>
                            </tr>
                    <?php } ?> <!-- while Loop Close -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
</div>