<?php
include("class2.php");
// $old_conn = mysqli_connect("localhost", "admin_focus", "@Dav@k@If3", "admin_focus");
// $new_conn = mysqli_connect("localhost", "davak_focus", "@Dav@k@If3oluwaqwerty", "davak_fmcportal");
$added = 0;
$sql = mysqli_query($conn, "SELECT sn,userid,type FROM users WHERE pc = 0 AND (type='student' OR type ='staff') ORDER BY sn LIMIT 1000");
while ($row = mysqli_fetch_array($sql)) {
	$type = $row['type'];
	$uid = $row['userid'];
	$sn = $row['sn'];

	$table = "students";
	$col = "admission_no";

	if ($type == "staff") {
		$table = "staff";
		$col = "employee";
	}
	if ($auth->countall3($table, $col, $uid) == 1) {
		$lname = $auth->select14('lname', $table, $col, $uid);
		$staff_id = $auth->select14('sn', $table, $col, $uid);
		$new_pass = password_hash(strtoupper(trim($lname)), PASSWORD_DEFAULT);

		$auth->update5('users', 'password2', $new_pass, 'sn', $sn);
		$auth->update5('users', 'pc', 1, 'sn', $sn);
		if ($type == "staff") {
			$auth->update5('users', 'staff_id', $staff_id, 'sn', $sn);
		}
		$added++;
	}
}



// $sql = mysqli_query($conn, "SELECT subject FROM result WHERE subject_title='0' LIMIT 50");
// while ($row = mysqli_fetch_array($sql)) {
// 	$subject = $row['subject'];
// 	$subject_title = $auth->select14('title', 'subject_old', 'sn', $subject);
// 	$subject_code = $auth->select14('code', 'subject_old', 'sn', $subject);
// 	$auth->update5('result', 'subject_title', $subject_title, 'subject', $subject);
// 	$auth->update5('result', 'subject_code', $subject_code, 'subject', $subject);
// 	$added++;
// }



// $sql = mysqli_query($conn, "SELECT department FROM staff GROUP BY department");
// while ($row = mysqli_fetch_array($sql)) {
// 	$department = $row['department'];
// 	if ($auth->countall3('department', 'department', $department) == 0) {
// 		mysqli_query($conn, "INSERT INTO department (department) VALUES ('$department')");
// 		$new_d = $conn->insert_id;
// 		// $new_subject = $auth->select14('sn', 'class', 'class', $class);
// 		mysqli_query($conn, "UPDATE staff SET department = '$new_d' WHERE department = '$department'");
// 		$added++;
// 	}
// }
echo $added;
exit;

