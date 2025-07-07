<?php
// error_reporting(0);
include("../class.php");
if (isset($_POST['act'])) {
	$act = $_POST['act'];
	if ($act == "register") {
		$student = $_POST['student'];
		$subject_id = $_POST['subject_id'];
		$created_at = date('Y-m-d H:i:s');
		$session = $auth->Calender('session');
		$term = $auth->Calender('term');
		$class = $auth->select14('class', 'students', 'admission_no', $student);
		$mon = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and  student_id= '$student'");
		if (mysqli_num_rows($mon) == 0) {
			$sqlstr = "INSERT INTO elective_subject (subject_id,class,student_id,admission_no,session,term) VALUES ('$subject_id','$class','$student','$student','$session','$term')";
			$stmt = $conn->prepare($sqlstr);
			if ($stmt->execute()) {
				echo "Subject added successfully";
			} else {
				echo "Subject not added successfully";
			}
		}
	} else {
		$sn = $_POST['sn'];
		$sql = mysqli_query($con, "DELETE from elective_subject where sn = '$sn' ");
		if (!$sql) {
			die(mysqli_error($con));
		} else {
			echo "done";
		}
	}
} else {
	echo "No data supplied";
}
