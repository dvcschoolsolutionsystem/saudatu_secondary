<?php 
$db_database="admin_emc_portal";
$db_hostname = "localhost";
$db_username = "admin_emc_portal";
$db_password = "Emcportal1";
$con= mysqli_connect($db_hostname,$db_username,$db_password,$db_database);
if(mysqli_connect_errno()){
    echo "failed".mysqli_connect_error();
}
?>
