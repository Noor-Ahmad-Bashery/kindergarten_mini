<?php
require_once("includes/db_connection.php");
require_once("includes/function.php");
session_start();
session_destroy();
redirect("../login.php?logout=1");
?>