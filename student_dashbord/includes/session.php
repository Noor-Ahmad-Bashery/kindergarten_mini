<?php 

if($_SESSION["user_id"] == "" && $_SESSION["username"] == "" || $_SESSION["student"] == ""){
    redirect("../login.php?login=0");
}


?>