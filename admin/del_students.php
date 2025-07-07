<?php include("../class.php") ?>
<?php
if (!isset($_SESSION['users'])) {
	header("location:..\index.php");
}
?>
<?php
$date = date('d-m-Y');
if (isset($_GET['sid'])) {
	$admission = $_GET['sid'];
	$sql1 =  mysqli_query($con, "SELECT * FROM students where admission_no = '$admission'");
	if (!$sql1) {
		die(mysqli_error($con));
	} else {
		$sql2 = mysqli_fetch_array($sql1);
		$student = $sql2['admission_no'];
		// echo $student;
		$sql3 = mysqli_query($con, "INSERT INTO gone SELECT * FROM students where admission_no = '$student'");
		if (!$sql3) {
			die(mysqli_error($con));
		} else {
			$sql5 = mysqli_query($con, "DELETE from students where admission_no ='$student'");

			if (!$sql5) {
				die(mysqli_error($con));
			} else {
				$sql6 = mysqli_query($con, "DELETE from users where userid ='$admission'");
				if (!$sql6) {
					die(mysqli_error($con));
				} else {
					echo "
					<script>
					alert('Student data deleted successfully');location.href='mstudent.php'
					</script>
					";
					// header("Location: mstudent.php");
				}
			}
		}
	}
}
?>