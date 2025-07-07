<?php
include("../class.php");
$session = $auth->Calender('session');
$term = $auth->Calender('current_term');
if (isset($_POST['event'])) {
	$event  = mysqli_real_escape_string($con, $_POST['event']);
	$date = $_POST['date'];
	$time = $_POST['time'];
	$venue = $_POST['venue'];
	$insert_query = mysqli_query($con, "INSERT into event (event,date, time,venue,session,term)VALUES('$event','$date','$time','$venue','$session','$term')");
	if (!$insert_query) {
		die(mysqli_error($con));
	} else {
		$details = "$admin_id created event: $event";
		$auth->Log($admin_id, 'admin', 'create_event', $details);
		echo "<p class='alert alert-success'>Event Added Succesfully</p>";
	}
}
