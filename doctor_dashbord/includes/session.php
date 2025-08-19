<?php 

if($_SESSION["user_id"] == "" && $_SESSION["username"] == "" || $_SESSION["doctor"] == ""){
    redirect("../login.php?login=0");
}


?>