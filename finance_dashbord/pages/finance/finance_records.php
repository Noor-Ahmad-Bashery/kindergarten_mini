<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Your Full Informaion</h4>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead class="text-center">
            <tr>
            
              <th>
                Finance ID
              </th>
              
              <th>
                Name
              </th>
              <th>
                Father Name
              </th>
              <th>
                phone Number
              </th>
              <th>
                address
              </th>
              <th>
                Provine
              </th>
              <th>
                DOB
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            $financetResult = mysqli_query($connection, "SELECT * FROM tbl_finance_info WHERE user_id=".$_SESSION["user_id"]."");
            // Note: Use if{ show if no student exist Message upto now}else{show students Records}
            while ($financeResultSet = mysqli_fetch_assoc($financetResult)) { ?>
              <!-- while loop Start -->
              <tr>
               
                <td>
                  <?php echo $financeResultSet ["user_id"]; ?>
                </td>
               
                <td>
                  <?php echo $financeResultSet ["name"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet ["father_name"]; ?>
                </td>
                <td>
                  <?php echo "0". $financeResultSet ["phone_number"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet ["address"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet ["province"]; ?>
                </td>
                <td>
                  <?php echo $financeResultSet ["date_of_birth"]; ?>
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