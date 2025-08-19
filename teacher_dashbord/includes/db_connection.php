<?php
ob_start();
session_start();

define("SERVER_NAME", "localhost");
define("USER_NAME", "webuser");
define("DATABASE_NAME", "kindergarden");
define("DATABASE_PASSWORD", "password123");

// Database Connection
global $connection;
$connection = mysqli_connect(SERVER_NAME, USER_NAME, DATABASE_PASSWORD, DATABASE_NAME);

// Check connection
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set character set to UTF-8
mysqli_set_charset($connection, 'utf8');

// Functions Path
require_once("function.php");
?>
