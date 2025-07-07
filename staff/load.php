<?php
include '../class.php';
if (isset($_GET['key'])) {
	$key = $_GET['key'];
	extract($_GET);

	if ($key == "LoadReq") {
		$min_load = $auth->select18('min', 'max_loads', 'dept_id', $dept_id, 'semester', $semester, 'level', $level);
		$max_load = $auth->select18('max', 'max_loads', 'dept_id', $dept_id, 'semester', $semester, 'level', $level);
		$res = array("min_load" => $min_load, "max_load" => $max_load);
		echo json_encode($res);
	}



	if ($key == "AddCourse") {
		if ($auth->countall5('dept_curriculum_courses', 'dept_id', $dept_id, 'course_id', $course_id) == 0) {
			$min_load = $auth->select18('min', 'max_loads', 'dept_id', $dept_id, 'semester', $semester, 'level', $level);
			$max_load = $auth->select18('max', 'max_loads', 'dept_id', $dept_id, 'semester', $semester, 'level', $level);

			$sql = "SELECT *, SUM(unit) AS RegUnits FROM dept_curriculum_courses WHERE dept_id='$dept_id' && semester = '$semester' && level = '$level'";
			$result = mysqli_query($conn, $sql);
			$row = mysqli_fetch_array($result);
			$RegUnits = $row['RegUnits'];
			$to_add_unit = $auth->select14('unit', 'course', 'sn', $course_id);
			$new_total = $to_add_unit + $RegUnits;
			// echo $new_total;
			// exit();
			if ($new_total > $max_load) {
				echo "You cannot register this course ($to_add_unit units), you have already added $RegUnits units, maximum load is $max_load units";
			} else {
				$sqlstr = "INSERT INTO dept_curriculum_courses (dept_id,course_id,unit,level,semester,dateTime) VALUES ('$dept_id','$course_id','$to_add_unit','$level','$semester','$dateTime')";
				$stmt = $conn->prepare($sqlstr);
				if ($stmt->execute()) {
					echo 1;
				} else {
					echo "An error occurred. " . $conn->error;
				}
			}
		} else {
			echo "Course already added";
		}
	}



	if ($key == "LoadCourse") { ?>
		<select name="course" id="add_course_id" class="form-control" required>
			<option value="">--Select Course---</option>
			<?php
			$sl3 = mysqli_query($con, "SELECT * FROM course WHERE level ='$level' && semester = '$semester'");
			while ($sh13 = mysqli_fetch_array($sl3)) {
				$sn = $sh13['sn'];
				if ($auth->countall5('dept_curriculum_courses', 'dept_id', $dept_id, 'course_id', $sn) > 0) {
					continue;
				}
				$title = $sh13['title'];
				$code  = $sh13['code'];
				$unit = $sh13['unit'];
				$type = $sh13['type'];
				$prog = "$code ($unit units, $type)";
			?>
				<option value="<?= $sn ?>"><?= $prog ?></option>
			<?php
			}
			?>
		</select><br>
	<?php }




	if ($key == "LoadRegisteredSem") { ?>
		<select id="add_course_sem" onchange="LoadCourse()" name="semester" class="form-control" required>
			<option value="">--Select Semester---</option>
			<?php
			$count = 0;
			for ($x = 1; $x <= 2; $x++) {
				if ($x == 1) {
					$sem = "First";
				}
				if ($x == 2) {
					$sem = "Second";
				}
				if ($auth->countall7('max_loads', 'level', $level, 'dept_id', $dept_id, 'semester', $x) < 1) {
					continue;
				}
				$count++;
			?>
				<option value="<?= $x ?>"><?= $sem ?> Semester</option>
			<?php }
			if ($count == 0) {
				echo "<option>You have not registered any requirement for $level level</option>";
			}
			?>
		</select><br>
	<?php }







	if ($key == "LoadCorriculum") { ?>
		<?php
		$program_length = $auth->select14('duration', 'dept_curriculum', 'dept_id', $dept_id);
		for ($x = 1; $x <= $program_length; $x++) {
			$level = $x * 100;
		?>
			<?php
			for ($y = 1; $y <= 2; $y++) {
				$semester = "First";
				$sem = $y;
				if ($sem == 2) {
					$semester = "Second";
				}
			?>
				<center>
					<h3><?= $level ?> Level <?= $semester ?> semester courses</h3>
					<b>Minimum Load: <?= $auth->select18('min', 'max_loads', 'dept_id', $dept_id, 'semester', $sem, 'level', $level) ?></b><br>
					<b>Maximum Load: <?= $auth->select18('max', 'max_loads', 'dept_id', $dept_id, 'semester', $sem, 'level', $level) ?></b><br><br>
				</center>
				<table class="datatable_tag table table-bordered table-striped">
					<thead id="data">
						<tr>
							<th>SN</th>
							<th>Course Code</th>
							<th>Course Tite</th>
							<th>Units</th>
							<th>Type</th>
							<th>Lecturer</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$serial = 0;
						$s2  = mysqli_query($con, "SELECT * FROM dept_curriculum_courses WHERE dept_id = '$dept_id' && level = '$level' && semester = '$sem'");
						while ($sh2 = mysqli_fetch_array($s2)) {
							$sn = $sh2['sn'];
							$course_id = $sh2['course_id'];


							$course_title = $auth->select14('title', 'course', 'sn', $course_id);
							$course_code  = $auth->select14('code', 'course', 'sn', $course_id);
							$unit  = $auth->select14('unit', 'course', 'sn', $course_id);
							$lecturer = $auth->select14('teacher', 'course', 'sn', $course_id);
							$type = $auth->select14('type', 'course', 'sn', $course_id);
							if ($lecturer == "" || $auth->countall3('staff', 'employee', $lecturer) < 1) {
								$lecturer_name = "N/A";
							} else {
								$title = $auth->select14('title', 'staff', 'employee', $lecturer);
								$fname = $auth->select14('fname', 'staff', 'employee', $lecturer);
								$lname = $auth->select14('lname', 'staff', 'employee', $lecturer);
								$mname = $auth->select14('mname', 'staff', 'employee', $lecturer);
								$lecturer_name = "$title $lname $fname $mname";
							}
							$serial++;
						?>

							<tr>
								<td><?php echo $serial ?></td>
								<td><?php echo $course_code ?></td>
								<td><?php echo $course_title ?></td>
								<td><?php echo $unit ?> Units</td>
								<td><?php echo $type ?></td>
								<td><?php echo $lecturer_name ?></td>
								<td></a>
									<a href="manage_curriculum.php?is=<?php echo $dept_id ?>&action=del_cc&cid=<?= $sn ?>" class=" btn btn-danger btn-sm">Delete</span></a>
								</td>
							</tr>

						<?php
						}
						?>
					</tbody>
				</table>

			<?php } ?>

		<?php } ?>
	<?php }



	if ($key == "LoadLGA") {
	?>
		<option value="">Select LGA</option>
		<?php
		if ($auth->countall3('states', 'state', $state) == 1) {
			$lga = $auth->select14('lga', 'states', 'state', $state);
			$lga = json_decode($lga, true);
			foreach ($lga as $lg) { ?>
				<option <?= $lg == $my_lga ? 'selected' : '' ?> value="<?= $lg ?>"><?= $lg ?></option>
		<?php }
		} ?>

<?php }
}
