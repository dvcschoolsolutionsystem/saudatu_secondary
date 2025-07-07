<?php include("../class.php") ?>
<?php
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$event = $auth->select14('event', 'event', 'sn', $is);
	$sql = mysqli_query($con, "DELETE from event where sn = '$is'");
	if (!$sql) {
		die(mysqli_error($con));
	} else {
		$details = "$admin_id deleted event: $event";
		$auth->Log($admin_id, 'admin', 'delete_event', $details);
		header("Location:calendar.php");
	}
} else {
	die("error");
}
