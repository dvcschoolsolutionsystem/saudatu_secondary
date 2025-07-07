<?php include("../class.php") ?>
<?php
$coordinator = $_POST['coordinator'];
$clas = $_POST['clas'];
$query = mysqli_query($con, "UPDATE class_arm set teacher = '$coordinator' where arm_id = '$clas' ");
// $check = mysqli_query($con, "SELECT * FROM class_arm where coordinator  = '$coordinator'");
// if (mysqli_num_rows($check) > 0) {
// 	echo "error";
// } else {
// 	$query = mysqli_query($con, "UPDATE class_arm set teacher = '$coordinator' where arm_id = '$clas' ");
// }

?>