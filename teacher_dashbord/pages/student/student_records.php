<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Student Records</h4>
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
                Name
              </th>
              <th>
                Father Name
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // select class that have the id of the teacher 
            $classResult = mysqli_query($connection, "SELECT class_id FROM tbl_class WHERE user_id_first =" . $_SESSION["user_id"] . "  OR user_id_second =" . $_SESSION["user_id"] . " LIMIT 1");
            $classResultSet = mysqli_fetch_assoc($classResult);
            // Show Students that is in (x Class) of this teacher 
            $teacherResult = mysqli_query($connection, "SELECT * FROM tbl_student_info WHERE class_id = " . $classResultSet["class_id"] . "");
            // Note: Use if{ show if no student exist Message upto now}else{show students Records}
            while ($teacherResultSet = mysqli_fetch_assoc($teacherResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="../admin_dashbord/<?php echo $teacherResultSet["image"]; ?>" alt="User Image" class="">

                </td>
                <td>
                  <?php echo $teacherResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $teacherResultSet["father_name"]; ?>
                </td>
                <td>
                  <a href="index.php" class="btn btn-primary">Go to home page.</a>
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