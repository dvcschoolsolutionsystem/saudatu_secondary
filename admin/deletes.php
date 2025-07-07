<?php include("../class.php") ?>
<?php session_start() ?>
<?php
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$class = $_GET['class'];
	$code = $auth->select14('code', 'subject', 'sn', $is);
	$title = $auth->select14('title', 'subject', 'sn', $is);
	$sql = mysqli_query($con, "DELETE from subject where sn = '$is'");
	if (!$sql) {
		die(mysqli_error($con));
	} else {
		$details = "$admin_id deleted a subject with code: $code and title: $title";
		$auth->Log($admin_id, 'admin', 'delete_subject', $details);
		header("Location:m_sub_per.php?class=$class");
	}
} else {
	die("error");
}
