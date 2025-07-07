<?php
$title = "Edit Arm";
include 'includes/head.php';
?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			?>
			<div class="content">
				<div class="col-sm-12 mb-5">
					<div class="content">
						<div class="panel-body">
							<?php
							if (isset($_POST['create'])) {
								$armid2 = $_GET['armid'];
								$arm = mysqli_real_escape_string($con, $_POST['arm']);
								$teacher = mysqli_real_escape_string($con, $_POST['teacher']);
								$date = date("d-m-y");
								$class_id = $_POST['class_id'];
								$check_coordinator = mysqli_query($con, "SELECT * FROM class where coordinator = '$teacher'");
								$check_teacher = mysqli_query($con, "SELECT * FROM class_arm where teacher = '$teacher' && arm_id != '$armid2'");
								$arm_check = mysqli_query($con, "SELECT * FROM class_arm where arm = '$arm' AND class_id = '$class_id' ");
								if (mysqli_num_rows($check_coordinator) >= 1) {
									echo "<p class='alert alert-danger'>Teacher is already a class coordinator</p>";
								} elseif (mysqli_num_rows($arm_check) >= 1) {
									echo "<p class='alert alert-danger'>This arm exist for this class</p>";
								} elseif (mysqli_num_rows($check_teacher) >= 1) {
									echo "<p class='alert alert-danger'>Teacher is already a class teacher</p>";
								} else {
									$sql = mysqli_query($con, "UPDATE class_arm set arm = '$arm', teacher='$teacher' WHERE arm_id = '$armid2'");
									if (!$sql) {
										die(mysqli_error($con));
									} else {

										echo "<div class='alert alert-success '> 
								<a href='#' class='close' data-dismiss='alert'> 
								&times; 
								</a> 
								Arm edited successfully
								</div>";
									}
								}
							}
							?>
							<?php
							$armid = $_GET['armid'];
							$showing = mysqli_query($con, "SELECT * FROM class_arm where arm_id = '$armid'");
							$showing2 = mysqli_fetch_array($showing);
							$arm_s = $showing2['arm'];
							$teacher_s = $showing2['teacher'];
							$class_s = $showing2['class'];
							$class_ids = $showing2['class_id'];

							$lname = $auth->select14('lname', 'staff', 'employee', $teacher_s);
							$fname = $auth->select14('fname', 'staff', 'employee', $teacher_s);
							$teacher = "$lname $fname";
							?>
							<form method="POST">
								<input type="" name="arm" class="form-control" value="<?php echo $arm_s ?>" required><br><br>
								<input type="" name="class" class="form-control" value="<?php echo $class_s ?>" required readonly><br><br>
								<input type="hidden" value="$class_ids" name="class_id">
								<select class="form-control" name="teacher" required>
									<option value="">SELECT CLASS TEACHER</option>
									<option selected value="<?php echo $teacher_s ?>"><?php echo $teacher ?></option>
									<?php
									$query3 = mysqli_query($con, "SELECT * FROM staff");
									while ($fetch3 = mysqli_fetch_array($query3)) {
										$id = $fetch3['employee'];
										$name2 = $fetch3['lname'] . " " . $fetch3['fname'];
										echo "<option value='$id' class='change'>$name2</option>";
									}
									?>
								</select><br><br>

								<p class="text-center"> <button class="btn btn-primary" name="create">Update</button></p>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>
</body>

</html>