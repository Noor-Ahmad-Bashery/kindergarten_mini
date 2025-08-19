<?php
// DB Connection
require_once("includes/db_connection.php"); 
// Deleting Teacher Record
if(isset($_GET["d_t_id"])){
  $t_id = $_GET["d_t_id"];
  // tb_user_info
  // $delete_t_id_result = mysqli_query($connection,"DELETE FROM tb_user_info WHERE user_id = $t_id");
  // tb_username
  // $delete_t_id_result = mysqli_query($connection,"DELETE FROM tb_username WHERE user_id = $t_id");
  // tbl_class 
  // $delete_t_id_result = mysqli_query($connection,"UPDATE tbl_class SET user_id_first");
}
?>