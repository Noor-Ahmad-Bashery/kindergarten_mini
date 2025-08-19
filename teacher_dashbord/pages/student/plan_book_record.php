


<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Plan Book Records</h4>

      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM  tbl_plane_book WHERE plane_id=$did");
        if ($deleteQuery) {
          showAlertBox("success", "Success: ", "Plan Book Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", "Plan Book Have Not Been Deleted.");
        }
      }
      ?>
   
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>
              subject
              </th>
              <th>
              topic
              </th>
              
              <th>
              Goal
              </th>
              <th>
              material
              </th>
              <th>
              activities
              </th>
              <th>
              evaluation
              </th>
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All plan book Records
            $planResult = selectData("tbl_plane_book", $connection);
            while ($planResultSet = mysqli_fetch_assoc($planResult)) { ?>
              <!-- while loop Start -->
              <tr>
                
                <td>
                  <?php echo $planResultSet["subject"]; ?>
                </td>
                <td>
                  <?php echo $planResultSet ["topic"]; ?>
                </td>
                <td>
                  <?php echo $planResultSet ["goal"]; ?>
                </td>
                <td>
                  <?php echo $planResultSet ["material"]; ?>
                </td>
                
                <td>
                  <?php echo $planResultSet ["activities"]; ?>
                </td>
                <td>
                  <?php echo $planResultSet ["evaluation"]; ?>
                </td>
               
          
                
               
               
                <!-- Update -->
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Upate -->
                      <a href="index.php?teacher=up_t_p_b&tid=<?php echo $planResultSet ["plane_id"]; ?>" class="dropdown-item">Update</a>
                      <!-- Delete -->
                      <a href="index.php?teacher=d_p_b&did=<?php echo $planResultSet ["plane_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Record?');">Delete</a>
                    </div>
                  </div>
                </td>
              </tr>
            <?php } ?>
            <!-- while Loop Close -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>