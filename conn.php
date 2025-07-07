<?php
// echo password_hash("Password1234", PASSWORD_DEFAULT);
// exit;
error_reporting(0);
// $env = getenv("ENV");
// $site_link = getenv("SITE_LINK");
// $db_database = getenv("DB_NAME");
// $db_hostname = getenv("DB_HOST");
// $db_username = getenv("DB_USERNAME");
// $db_password = '';

$db_database = 'elon';
$db_hostname = 'localhost';
$db_username = 'root'; // Set your database username here
$db_password = ''; 


$con = $conn = mysqli_connect($db_hostname, $db_username, $db_password, $db_database);
if (mysqli_connect_errno()) {
    header("Location: 505.html");
    exit();
}

