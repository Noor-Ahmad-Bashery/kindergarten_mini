<?php
// DB Connection
require_once("includes/db_connection.php");
?>

<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">All Student health records</h4>
      <div class="table-responsive ">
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
                Month
              </th>
              <th>
                Year
              </th>
              <th>
                Height
              </th>
              <th>
                Weight
              </th>
              <th>
                Health Result
              </th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php
            // select class that have the id of the teacher (SELECT THE CLASS OF THIS TEACHER)
            $classResult = mysqli_query($connection, "SELECT class_id FROM tbl_class WHERE user_id_first =" . $_SESSION["user_id"] . "  OR user_id_second =" . $_SESSION["user_id"] . " LIMIT 1");
            $classResultSet = mysqli_fetch_assoc($classResult);
            // Show All Health Records (joining)
            $healthResult = mysqli_query($connection, "SELECT stu_info.image,stu_info.user_id,stu_info.name,stu_info.father_name,stu_info.gender,stu_lth_r.month,stu_lth_r.year,stu_lth_r.height,stu_lth_r.weight,stu_lth_r.health_result from tbl_student_info AS stu_info
                              JOIN tbl_student_health_records AS stu_lth_r ON
                                stu_info.user_id = stu_lth_r.user_id WHERE class_id=".$classResultSet["class_id"]." ORDER BY stu_info.user_id DESC");
            while ($healthResultSet = mysqli_fetch_assoc($healthResult)) { ?>
              <!-- while loop Start -->
              <tr>
                <td class="py-1">
                  <img src="../admin_dashbord/<?php echo $healthResultSet["image"]; ?>" alt="User Image" class="">
                </td>
                <td>
                  <?php echo $healthResultSet["user_id"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["name"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["father_name"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["gender"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["month"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["year"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["height"]; ?>
                </td>
                <td>
                  <?php echo $healthResultSet["weight"]; ?>
                </td>
                <td>
                  <textarea class="change-style" cols="30" rows="5" disabled = "disabled"><?php echo $healthResultSet["health_result"]; ?></textarea>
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