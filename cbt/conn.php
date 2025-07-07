<?php
$db_database = 'homaj';
$db_hostname = "localhost";
$db_username = "root";
$db_password = "";



// $db_hostname = "localhost";
// $db_database = "davak_homaj";
// $db_username = "davak_homajsch";
// $db_password = "Hom@j5school";
$con = $conn = mysqli_connect($db_hostname, $db_username, $db_password, $db_database);
if (mysqli_connect_errno()) {
    echo "failed" . mysqli_connect_error();
    exit();
}
// $site_link= "https://homaj.dvcsss.com.ng";
$site_link = "http://localhost/secondary/homaj";
