<?php
include("../class.php");
if (!isset($_SESSION['users'])) {
	header("location:..\index.php");
}
?>
<?php
$date = date('d-m-Y');
if (isset($_POST['admission'])) {
	$admission = $_POST['admission'];
	$sql1 =  mysqli_query($con, "SELECT * FROM students where admission_no = '$admission'");
	if (!$sql1) {
		die(mysqli_error($con));
	} else {
		$check_inactive =  mysqli_query($con, "SELECT * FROM inactive where admission_no = '$admission'");
		$check_inactive_res = mysqli_fetch_array($check_inactive);
		$inactive_date = $check_inactive_res['dates'];
		$date_expired = date('d-m-Y', strtotime('+30days', strtotime($inactive_date))) . PHP_EOL;
		//echo $date_expired;
		$now = strtotime($date);
		$valid = strtotime($date_expired);
		if ($now < $valid) {
			//echo $valid."<br>".$now;
			echo "<p class='alert alert-danger'>you can only delete a student after 30 days of remaining in inactive zone</p>";
		} else {
			$sql2 = mysqli_fetch_array($sql1);
			$student = $sql2['admission_no'];
			$sql3 = mysqli_query($con, "INSERT INTO gone(fname,mname,lname,admission_no,email,phone,gender,class,address,religion,lga,state,country,picture,house,status,active,dates,parents,parents_phone1,parents_phone2,date_admitted,batch) SELECT fname,mname,lname,admission_no,email,phone,gender,class,address,religion,lga,state,country,picture,house,status,active,dates,parents,parents_phone1,parents_phone2,date_admitted,batch FROM students where admission_no = '$student'");
			if (!$sql3) {
				die(mysqli_error($con));
			} else {
				$sql5 = mysqli_query($con, "DELETE from students where admission_no ='$student'");

				if (!$sql5) {
					die(mysqli_error($con));
				} else {
					$sql6 = mysqli_query($con, "UPDATE users set presence = '0' where userid = '$admission'");
					if (!$sql6) {
						die(mysqli_error($con));
					} else {

						echo "You have marked this student has left $student";
					}
				}
			}
		}
	}
}
?>