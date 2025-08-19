<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Admin Records</h4>
      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_admin_info WHERE user_id=$did");
        if ($deleteQuery) {
          mysqli_query($connection, "DELETE FROM tbl_username_admin WHERE user_id=$did");
          showAlertBox("success", "Success: ", "Admin Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", "Admin Record Have Not Been Deleted.");
        }
      }
      ?>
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
                Gender
              </th>
              <th>
                Phone Number
              </th>
              <th>
                Address
              </th>
              <th>
                Qualification
              </th>
              <th>
                Province
              </th>
              <th>
                Start Date
              </th>
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Admin Records
            $adminResult = selectData("tbl_admin_info", $connection);
            while ($adminResultSet = mysqli_fetch_assoc($adminResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="<?php echo $adminResultSet["image"]; ?>" alt="User Image" class="">
                </td>
                <td>
                  <?php echo $adminResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $adminResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $adminResultSet["father_name"]; ?>
                </td>
                <td>
                  <?php echo $adminResultSet["gender"]; ?>
                </td>
                <td>
                  <?php echo "0" . $adminResultSet["phone_number"]; ?>
                </td>
                <td>
                  <?php echo $adminResultSet["address"]; ?>
                </td>
                <td>
                  <?php
                  //  Show User Data
                  $qualificationQuery = "SELECT * FROM tb_qualification WHERE qualification_id = " . $adminResultSet["qualification_id"] . " LIMIT 1";
                  $qualificationResult = mysqli_query($connection, $qualificationQuery);
                  $qualificationResultSet = mysqli_fetch_assoc($qualificationResult);
                  echo $qualificationResultSet["qualification_name"];
                  ?>
                </td>
                <td>
                  <?php echo $adminResultSet["province"]; ?>
                </td>
                <td>
                  <?php echo $adminResultSet["start_date"]; ?>
                </td>
                <!-- Update -->
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Upate -->
                      <a href="index.php?admin=up_min_info&min_id=<?php echo $adminResultSet["user_id"]; ?>" class="dropdown-item">Update</a>
                      <!-- Delete -->
                      <a href="index.php?admin=min_r&did=<?php echo $adminResultSet["user_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Record? All the Information related to this Admin will be deleted.');">Delete</a>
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