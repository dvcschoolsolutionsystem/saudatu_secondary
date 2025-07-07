<?php include("../class.php") ?>
<?php
$number = array();
if (isset($_POST['send'])) {
	$receipient = "";
	$phone = $opc = "";

	$students = $_POST['students'];
	$parents = $_POST['parents'];
	$staff = $_POST['staff'];
	$manual = $_POST['manual_input'];
	$receiver = $_POST['receipient'];

	// $student_category = $_POST['student_category'];
	// $faculty = $_POST['faculty'];
	// $department = $_POST['department'];
	// $level = $_POST['level'];

	$title = strip_tags($_POST['title']);
	$body = strip_tags($_POST['body']);

	if ($receiver == "parents" && $parents != "") {
		$receipient = $parents;
		if ($receipient == "ALL") {
			$sql = mysqli_query($con, "SELECT * from students ");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['parents_phone1'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['parents_phone1'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		} else {
			$sql = mysqli_query($con, "SELECT * From students where class = '$receipient'");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['parents_phone1'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['parents_phone1'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		}
	} elseif ($receiver == "staff" && $staff != "") {
		$receipient = $staff;
		if ($receipient == "ALL") {
			$sql = mysqli_query($con, "SELECT * from staff ");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['phone'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['phone'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		} elseif ($receipient == "admin") {
			$sql = mysqli_query($con, "SELECT * from admin ");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['phone'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['phone'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		} else {
			$sql = mysqli_query($con, "SELECT * From staff where department = '$receipient'");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['phone'];
				if ($phone == "") {
					continue;
				}
				//echo $phone;
				$number[] = $res['phone'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		}
	} elseif ($receiver == "students" && $students != "") {
		$receipient = $students;
		if ($receipient == "ALL") {
			$sql = mysqli_query($con, "SELECT * from students ");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['phone'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['phone'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		} else {
			$sql = mysqli_query($con, "SELECT * From students where class = '$receipient'");
			while ($res = mysqli_fetch_array($sql)) {
				$phone = $res['phone'];
				if ($phone == "") {
					continue;
				}
				$number[] = $res['phone'];
			}
			//print_r($number);
			$opc = implode(",", $number);
		}
	} elseif ($receiver == 'manual' && $manual != "") {
		$receipient = $manual;
		$opc = $receipient;
	} else {
		echo "No recepient selected";
		exit();
	}
	//echo $opc;

	if ($opc == "") {
		echo "No number found under the selected category";
	} else {

		$message = "$title\n$body";
		$res = $auth->sms($opc, $message);
		$res = json_encode($res);
		print_r($res);
	}
} else {
	die("<p style='color:f00;'>restricted access</p>");
}

?>