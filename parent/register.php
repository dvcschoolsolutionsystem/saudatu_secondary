<?php
include("../class.php");
$users = $_SESSION['users'];
$s1 = mysqli_query($con, "SELECT * FROM students where username = '$users'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $my_name = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
$class = $sh1['class'];
$student = $admission_no = $admission = $sh1['admission_no'];


$ses = mysqli_query($con, "SELECT * FROM calender");
$sete = mysqli_fetch_array($ses);
$return2 = $sete['session'];
$return1 = $sete['current_term'];
if (isset($_POST['student'])) {
	$student = $_POST['student'];
	$subject_id = $_POST['subject_id'];
	$mon = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and  student_id= '$student'");
	if (mysqli_num_rows($mon) == 0) {
		$sql = mysqli_query($con, "INSERT into elective_subject (class,subject_id,student_id,admission_no,session,term)VALUES('$class','$subject_id','$student', '$student','$return2','$return1')");
		if (!$sql) {
			die(mysqli_error($con));
		}
	} else {
		echo "subject Already Selected";
	}
}
