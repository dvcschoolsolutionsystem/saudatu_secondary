<?php
include "../class.php";
?>
<?php session_start() ?>
<?php
$i = 0;
$query = mysqli_query($con, "SELECT * FROM questions where exam_code = '5a445fba90e16'");
while ($s1 = mysqli_fetch_array($query)) {
	$i++;
	$s2 = $s1['sn'];
	echo $s2;
	$s3 = mysqli_query($con, "UPDATE questions set que_id = '$i' where sn = '$s2' ");
	//$qi = mysql_query("UPDATE questions set que_id = '$i' where exam_code = '$no' ");
	//if(!$qi){
	//die(mysql_errno());
	//}
}
?>