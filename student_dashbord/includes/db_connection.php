<?php
ob_start();
session_start();
define("SERVER_NAME", "localhost");
define("USER_NAME", "webuser");
define("DATABASE_NAME", "kindergarden");
define("DATABASE_PASSWORD", "password123");

// Database Connection
global $connection;
$connection = mysqli_connect(SERVER_NAME,USER_NAME,DATABASE_PASSWORD,DATABASE_NAME);
// Used for showing other languages data to
mysqli_set_charset($connection, 'utf8');

// Functions Path
require_once("function.php");
?>