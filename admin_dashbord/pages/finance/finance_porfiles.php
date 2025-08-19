<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Finance Profiles</h4>
      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_username_finance WHERE user_id=$did");
        if ($deleteQuery) {
          mysqli_query($connection,"UPDATE tbl_finance_info SET user_status='no' WHERE  user_id=$did");
          showAlertBox("success", "Success: ", "Finance Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", "Finance Record Have Not Been Deleted.");
        }
      }
      ?>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead class="text-center">
            <tr>
              <th>
                Student ID
              </th>
              <th>
                Name
              </th>
              <th>
                Username
              </th>
              <th>
                Password
              </th>
             
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Finance Records (joining)
            $financeResult = mysqli_query($connection, "SELECT ui.user_id,ui.name,ui.image,un.username,un.password from tbl_finance_info 
                                AS ui JOIN tbl_username_finance AS un ON  
                                  ui.user_id = un.user_id ORDER BY ui.user_id DESC");
            while ($financeResultSet = mysqli_fetch_assoc($financeResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td>
                  <?php echo $financeResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["username"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["password"]; ?>
                </td>
                
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Delete -->
                      <a href="index.php?finance=f_pro&did=<?php echo $financeResultSet["user_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete Username Record?');">Delete</a>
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