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
                Image
              </th>
              <th>
                Student ID
              </th>
              <th>
                Student Class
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
            $studentResult = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE user_id=".$_SESSION["user_id"]."");
            // Note: Use if{ show if no student exist Message upto now}else{show students Records}
            while ($studentResultSet = mysqli_fetch_assoc($studentResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="../admin_dashbord/<?php echo $studentResultSet["image"]; ?>" alt="User Image" class="">

                </td>
                <td>
                  <?php echo $studentResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["class_id"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["father_name"]; ?>
                </td>
                <td>
                  <?php echo "0". $studentResultSet["phone_number"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["address"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["province"]; ?>
                </td>
                <td>
                  <?php echo $studentResultSet["date_of_birth"]; ?>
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