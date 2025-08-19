<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Finance Records</h4>
      <?php
      // delete Query
      if (isset($_GET["did"])) {
        $did = $_GET["did"];
        $deleteQuery = mysqli_query($connection, "DELETE FROM tbl_finance_info WHERE user_id=$did");
        $deleteQuery2 = mysqli_query($connection, "DELETE FROM tbl_username_finance WHERE user_id=$did");
        if ($deleteQuery && $deleteQuery2) {
          mysqli_query($connection, "DELETE FROM tbl_finance_attendance WHERE student_id=$did");
          showAlertBox("success", "Success: ", "Finance Record Have Been Deleted.");
        } else {
          showAlertBox("danger", "Failed: ", "Finance Record Have Not Been Deleted.");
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
                Student ID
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
                Province
              </th>
              <th>
                Start Date
              </th>
              <th>
                DOB
              </th>
              <th>
                Action
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // Show All Finance Records
            $financeResult = selectData("tbl_finance_info", $connection);
            // Note: Use if{ show if no student exist Message upto now}else{show students Records}
            while ($financeResultSet = mysqli_fetch_assoc($financeResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="<?php echo $financeResultSet["image"]; ?>" alt="User Image" class="">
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
                <td>
                  <?php echo $financeResultSet["gender"]; ?>
                </td>
                <td>
                  <?php echo "0" . $financeResultSet["phone_number"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["address"]; ?>
                </td>
               
                <td>
                  <?php echo $financeResultSet["province"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["start_date"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet["date_of_birth"]; ?>
                </td>
                <!-- Update -->
                <td>
                  <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuIconButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-cog mr-3 text-light"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuIconButton1">
                      <!-- Upate -->
                      <a href="index.php?finance=up_f_info&sid=<?php echo $financeResultSet["user_id"]; ?>" class="dropdown-item">Update</a>
                      <!-- Delete -->
                      <a href="index.php?finance=f_r&did=<?php echo $financeResultSet["user_id"]; ?>" class="dropdown-item" onclick="return confirm('Are Sure You Want To Delete This Record?');">Delete</a>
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