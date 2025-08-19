<?php 

if($_SESSION["user_id"] == "" && $_SESSION["username"] == "" || $_SESSION["teacher"] == ""){
    redirect("../login.php?login=0");
}


?>