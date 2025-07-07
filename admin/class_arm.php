<?php include("../class.php") ?>

<?php
if (isset($_POST['clas'])) {
	$x = $_POST['clas'];
	$sql = mysqli_query($con, "SELECT * FROM class_arm where class_id = '$x' ");
	echo "<option value=''>Select Arm</option>";
	while ($sh4 = mysqli_fetch_array($sql)) {
		$arm = $sh4['arm'];
		echo "<option value='$arm'>$arm</option>";
	}
}
?>