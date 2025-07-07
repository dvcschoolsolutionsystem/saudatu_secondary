<?php
include "../class.php";
?>
<?php
if (isset($_POST['val'])) {
	$val = $_POST['val'];
	$no = $_POST['no'];
	$adno = $_POST['adno'];
	$exam_code = $_POST['exam_code'];
	$st = mysqli_query($con, "UPDATE student_option set option_c= '$val' where question_id = '$no' and exam_code = '$exam_code' and student='$adno'");
	if (!$st) {
		die(mysqli_error($con));
	}
}
if (isset($_POST['time'])) {
	$time = $_POST['time'];
	$adno = $_POST['adno'];
	$exam_code = $_POST['exam_code'];
	$sm = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code ='$exam_code' ");
	$sw = mysqli_fetch_array($sm);
	$time_left = $sw['time_left'];
	$time_left2 = $time_left - $time;
	//echo $time_left;
	if ($time_left2 == 0) {
		echo ("time up");
	} else {
		$st = mysqli_query($con, "UPDATE exam_access set time_left= '$time_left2' where student  = '$adno' and exam_code = '$exam_code'");
		if (!$st) {
			die(mysqli_error($con));
		} else {
			$sb = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code ='$exam_code' ");
			$sc =  mysqli_fetch_array($sb);
			$used_sec = $sc['time_left'];
		}
	}
}
?>