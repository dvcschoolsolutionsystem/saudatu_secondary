<select name="subject" class="form-control subject_select" required>
	<option value="">Select Subject</option>
	<?php
	include("../class.php");
	$class = $_POST['clas'];
	$type = $auth->select14('type', 'class', 'sn', $class);
	$get_class = mysqli_query($con, "SELECT * FROM subject where participant  = '$type' ");
	while ($show_class = mysqli_fetch_array($get_class)) {
		$c_class = $show_class['title'];
		$c_sn = $show_class['sn'];
		echo "<option value='$c_sn'>$c_class</option>";
	}
	?>
</select>