<?php
include 'includes/head.php';
if (isset($_GET['action']) && isset($_GET['cid']) && isset($_GET['is']) && $_GET['action'] == 'del_cc') {
	$cid = $_GET['cid'];
	$is = $_GET['is'];
	$dept_name = $auth->select14("dept_code", "department", "sn", $is);
	$course_id = $auth->select14("course_id", "dept_curriculum_courses", "sn", $cid);
	$course_code = $auth->select14("code", "course", "sn", $course_id);
	$sqlstr = "DELETE FROM dept_curriculum_courses WHERE sn = '$cid'";
	$stmt = $conn->prepare($sqlstr);
	if ($stmt->execute()) {
		$_SESSION['success_msg'] = "Course deleted successfully";
		$details = "$users deleted a course ($course_code) from curriculum for $dept_name department";
		$auth->Log($users, 'staff', 'del_curriculum', $details);
	}
	$link = "manage_curriculum.php?is=$is";
	header("Location: $link");
	exit();
}
if (isset($_GET['is'])) {
	$dept_id = $_GET['is'];
	$dept_count = $auth->countall3('dept_curriculum', 'dept_id', $dept_id);
	$x = "Create";
	if ($dept_count > 0) {
		$x = "Manage";
	}
	$title = "$x Curriculum";
} else {
	header("Location:manage_class.php");
}
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="panel-body row">
				<!-- <a href="manage_faculty.php" class="btn btn-pink">Manage Faculties</a><br><br> -->
				<?php
				// Update Curriculum start
				if (isset($_POST['create'])) {
					$dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
					$prog = mysqli_real_escape_string($con, $_POST['prog']);
					$duration = mysqli_real_escape_string($con, $_POST['duration']);
					$max_sem = mysqli_real_escape_string($con, $_POST['max_sem']);
					$dept_name = $auth->select14("dept_code", "department", "sn", $dept_id);

					if ($duration < 1) {
						$_SESSION['error_msg'] = "Enter a valid program length";
					} elseif ($max_sem < 1) {
						$_SESSION['error_msg'] = "Enter a valid max semester length";
					} else {
						if ($dept_count == 0) {
							$sqlstr = "INSERT INTO dept_curriculum (dept_id,duration,max_sem,program,dateTime) VALUES ('$dept_id','$duration','$max_sem','$prog','$dateTime')";
							$stmt = $conn->prepare($sqlstr);
							if ($stmt->execute()) {
								$_SESSION['success_msg'] = "Curriculum created successfully";
								$details = "$users created curriculum for $dept_name department";
								$auth->Log($users, 'staff', 'create_curriculum', $details);
							} else {
								$_SESSION['error_msg'] = "An error occured while creating Curriculum " . $conn->error;
							}
						} else {
							$sqlstr = "UPDATE dept_curriculum SET duration = '$duration',max_sem = '$max_sem',program = '$prog' WHERE dept_id = '$dept_id'";
							$stmt = $conn->prepare($sqlstr);
							if ($stmt->execute()) {
								$_SESSION['success_msg'] = "Curriculum updated successfully";
								$details = "$users updated curriculum for $dept_name department";
								$auth->Log($users, 'staff', 'update_curriculum', $details);
							} else {
								$_SESSION['error_msg'] = "An error occured while updating Curriculum " . $conn->error;
							}
						}
					}
				}
				// Update Curriculum end



				// Update min/max loads start
				if (isset($_POST['Add_req'])) {
					$dept_id = mysqli_real_escape_string($con, $_POST['dept_id']);
					$dept_name = $auth->select14("dept_code", "department", "sn", $dept_id);
					$semester = mysqli_real_escape_string($con, $_POST['semester']);
					$level = mysqli_real_escape_string($con, $_POST['level']);
					$min = mysqli_real_escape_string($con, $_POST['min']);
					$max = mysqli_real_escape_string($con, $_POST['max']);
					$load_count = $auth->countall7('max_loads', 'semester', $semester, 'level', $level, 'dept_id', $dept_id);
					if ($min < 1) {
						$_SESSION['error_msg'] = "Enter a valid minimum load";
					} elseif ($max < 1) {
						$_SESSION['error_msg'] = "Enter a valid maimum load";
					} else {
						if ($load_count == 0) {
							$sqlstr = "INSERT INTO max_loads (min,max,level,semester,dept_id,dateTime) VALUES ('$min','$max','$level','$semester','$dept_id','$dateTime')";
							$stmt = $conn->prepare($sqlstr);
							if ($stmt->execute()) {
								$_SESSION['success_msg'] = "Requirement created successfully";
								$details = "$users created requirement for $dept_name department (Min load: $min, Max load: $max)";
								$auth->Log($users, 'staff', 'create_req', $details);
							} else {
								$_SESSION['error_msg'] = "An error occured while creating Requirement " . $conn->error;
							}
						} else {
							$sqlstr = "UPDATE max_loads SET min = '$min',max = '$max' WHERE dept_id = '$dept_id' && level = '$level' && semester = '$semester'";
							$stmt = $conn->prepare($sqlstr);
							if ($stmt->execute()) {
								$_SESSION['success_msg'] = "Requirement updated successfully";
								$details = "$users updated Requirement for $dept_name department (Min load: $min, Max load: $max)";
								$auth->Log($users, 'staff', 'update_req', $details);
							} else {
								$_SESSION['error_msg'] = "An error occured while updating Requirement " . $conn->error;
							}
						}
					}
				}
				// Update min/max loads end


				if (isset($_GET['is'])) {
					$dept_id = $_GET['is'];
					$dept_count = $auth->countall3('dept_curriculum', 'dept_id', $dept_id);
					$x = "Create";
					$duration = 0;
					$max_sem = 0;
					$prog_id = 0;
					if ($dept_count > 0) {
						$x = "Update";
						$duration = $auth->select14('duration', 'dept_curriculum', 'dept_id', $dept_id);
						$max_sem = $auth->select14('max_sem', 'dept_curriculum', 'dept_id', $dept_id);
						$prog_id = $auth->select14('program', 'dept_curriculum', 'dept_id', $dept_id);
					}
					$title = "$x Curriculum";
				}
				?>


				<?php
				if (isset($_SESSION['error_msg'])) {
				?>
					<div class="alert alert-danger">
						<a href="#" class="close" data-dismiss="alert">
							&times;
						</a>
						<?= $_SESSION['error_msg'] ?>
					</div>
				<?php } ?>

				<?php
				if (isset($_SESSION['success_msg'])) {
				?>
					<div class="alert alert-success">
						<a href="#" class="close" data-dismiss="alert">
							&times;
						</a>
						<?= $_SESSION['success_msg'] ?>
					</div>
				<?php } ?>


				<div class="col-lg-6 col-md-6">
					<h2><?= "$x Curriculum" ?></h2>
					<form method="POST">
						<input type="hidden" id="req_dept_id" name="dept_id" value="<?php echo $dept_id ?>">
						<label>Program</label>
						<select name="prog" class="form-control" required>
							<option value="">--Select Program---</option>
							<?php
							$sl3 = mysqli_query($con, "SELECT * FROM program");
							while ($sh13 = mysqli_fetch_array($sl3)) {
								$program_code = $sh13['program_code'];
								$program_sn = $sh13['sn'];
								$program_name = $sh13['program'];
								$program_status = $sh13['status'];
								$z = $y = '';
								if ($program_status == 0) {
									$y = "disabled";
								}
								if ($prog_id == $program_sn) {
									$z = 'selected';
								}
								$prog = "$program_name ($program_code)";
							?>
								<option <?= "$y $z" ?> value="<?= $program_sn ?>"><?= $prog ?></option>
							<?php
							}
							?>
						</select><br>
						<label>Program length</label>
						<input type="number" name="duration" class="form-control" value="<?php echo $duration ?>" required><br>
						<label>Maximum Semesters</label>
						<input type="number" name="max_sem" value="<?php echo $max_sem ?>" class="form-control" required><br>
						<br>
						<button class="btn btn-primary" name="create"><?= "$x Curriculum" ?></button>
					</form>
				</div>
				<div class="col-lg-6 col-md-6">
					<form method="POST">
						<h2>Add Requirements</h2>
						<input type="hidden" name="dept_id" value="<?php echo $dept_id ?>">
						<label>Level</label>
						<select id="min_max_load_level" name="level" onchange="LoadReq()" class="form-control" required>
							<option value="">--Select Level---</option>
							<?php
							$program_length = $auth->select14('duration', 'dept_curriculum', 'dept_id', $dept_id);
							for ($x = 1; $x <= $program_length; $x++) {
								$lvl = $x * 100;
							?>
								<option value="<?= $lvl ?>"><?= $lvl ?> Level</option>
							<?php } ?>
						</select><br>
						<label>Semester</label>
						<select id="min_max_load_sem" name="semester" onchange="LoadReq()" class="form-control" required>
							<option value="">--Select Semester---</option>
							<option value="1">First Semester</option>
							<option value="2">Second Semester</option>
						</select><br>
						<label>Minimum Load</label>
						<input type="number" name="min" id="req_min_load" placeholder="Select Semester and Level first" class="form-control" required><br>
						<label>Maximum Load</label>
						<input type="number" name="max" id="req_max_load" placeholder="Select Semester and Level first" class="form-control" required><br>
						<button class="btn btn-primary" name="Add_req">Add/Update</button>
						<br>
						<br>
					</form>
				</div>
				<hr>
				<hr>


				<div class="col-lg-4 col-md-4">
					<form method="POST">
						<h2>Add Courses</h2>
						<input type="hidden" id="add_course_dept_id" name="dept_id" value="<?php echo $dept_id ?>">
						<label>Level</label>
						<select id="add_course_level" onchange="LoadRegisteredSem(this.value,<?= $dept_id ?>);LoadCourse()" name="level" class="form-control" required>
							<option value="">--Select Level---</option>
							<?php
							$program_length = $auth->select14('duration', 'dept_curriculum', 'dept_id', $dept_id);
							for ($x = 1; $x <= $program_length; $x++) {
								$lvl = $x * 100;
								if ($auth->countall5('max_loads', 'level', $lvl, 'dept_id', $dept_id) < 1) {
									continue;
								}
							?>
								<option value="<?= $lvl ?>"><?= $lvl ?> Level</option>
							<?php } ?>
						</select><br>


						<label>Semester</label>
						<div class="load_course_sem">
							<select class="form-control">
								<option value="">Select Level first</option>
							</select>
						</div>
						<label>Course</label>
						<div id="add_course_div">
							<select class="form-control" name="course_id" required>
								<option selected disabled value="">Select Semester and Level first</option>
							</select>
						</div>
						<br>
						<button class="btn btn-primary" onclick="AddCourse()" type="button" name="Add_course">Add course</button>
					</form>
				</div>
				<style>
					div.gfg {
						/* width: 59%; */
						height: 500px;
						overflow: auto;
						text-align: justify;
					}
				</style>
				<div class="gfg LoadCorriculum col-lg-8 col-md-8 table-responsive table-box">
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
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>
	<script>
		function LoadReq() {
			var semester = $("#min_max_load_sem").val();
			var level = $("#min_max_load_level").val();
			var dept_id = $("#req_dept_id").val();
			if (semester == "" || level == "" || dept_id == "") {
				return;
			}
			var data = "key=LoadReq&semester=" + semester + "&level=" + level + "&dept_id=" + dept_id
			$.get("load.php", data, function(res) {
				var det = JSON.parse(res);
				var min_load = det.min_load;
				var max_load = det.max_load;
				$("#req_min_load").val(min_load);
				$("#req_max_load").val(max_load);
			})
		}


		function LoadCourse() {
			var semester = $("#add_course_sem").val();
			var level = $("#add_course_level").val();
			var dept_id = $("#add_course_dept_id").val();
			if (semester == "" || level == "" || dept_id == "") {
				return;
			}
			LoadCourse2(semester, level, dept_id);
		}


		function LoadCourse2(semester, level, dept_id) {
			var data = "key=LoadCourse&semester=" + semester + "&level=" + level + "&dept_id=" + dept_id
			$.get("load.php", data, function(res) {
				$("#add_course_div").html(res);
			})
		}

		function LoadCorriculum(semester, level, dept_id) {
			var data = "key=LoadCorriculum&semester=" + semester + "&level=" + level + "&dept_id=" + dept_id
			$.get("load.php", data, function(res) {
				$(".LoadCorriculum").html(res);
			})
		}


		function LoadRegisteredSem(level, dept_id) {
			if (level == "" || dept_id < 1) {
				return;
			}
			var data = "key=LoadRegisteredSem&level=" + level + "&dept_id=" + dept_id
			// console.log(data);
			$.get("load.php", data, function(res) {
				$(".load_course_sem").html(res);
			})
		}



		function AddCourse() {
			var semester = $("#add_course_sem").val();
			var level = $("#add_course_level").val();
			var dept_id = $("#add_course_dept_id").val();
			var add_course_id = $("#add_course_id").val();
			if (semester == "" || level == "" || dept_id == "" || add_course_id == "") {
				return;
			}
			var data = "key=AddCourse&semester=" + semester + "&level=" + level + "&dept_id=" + dept_id + "&course_id=" + add_course_id
			$.get("load.php", data, function(res) {
				if (res == 1) {
					alert("Added successfully");
					LoadCorriculum(semester, level, dept_id);
					LoadCourse2(semester, level, dept_id);
				} else {
					alert(res);
				}
			})
		}
	</script>

	</html>