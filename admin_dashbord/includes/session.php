<?php 

if($_SESSION["user_id"] == "" && $_SESSION["username"] == "" || $_SESSION["admin"] == ""){
    redirect("../login.php?login=0");
}


?>