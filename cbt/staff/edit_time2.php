<?php

include "../class.php";

if (isset($_POST['date'])) {
	$to = mysqli_real_escape_string($con, $_POST['date']);
	$to1 = date("Y-m-d", strtotime($to));
	$time_y = mysqli_real_escape_string($con, $_POST['time']);
	$end_time_mil = date("H:i", strtotime($time_y));
	$final_end = $to1 . " " . $end_time_mil . ":00";
	$exam = $_POST['exam_code'];
	$query = mysqli_query($con, "UPDATE exam_details set ends ='$final_end' where exam_code = '$exam' ");
	if (!$query) {
		die(mysqli_error($con));
	} else {
		echo "success";
	}
}
