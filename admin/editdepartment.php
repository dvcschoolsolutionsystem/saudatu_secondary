<?php
$title = "Edit Department";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	if ($auth->countall3('department', 'sn', $is) < 1) {
		header("location:mdepartment.php");
		exit;
	}
} else {
	header("location:mdepartment.php");
	exit;
}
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
							<h4>Edit Department</h4>
							<a href="cdepartment.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new Department</a>
							<a href="mdepartment.php" class="btn btn-pink"> Manage Departments</a>
						</div>
						<div class="panel-body">
							<?php
							if (isset($_POST['create'])) {
								$hod = mysqli_real_escape_string($con, $_POST['hod']);
								$name = mysqli_real_escape_string($con, $_POST['name']);
								$name = strtoupper($name);
								$sn = $_POST['sn'];
								$date = date("d-m-y");
								$old_dept2 = $auth->select14('department', 'department', 'sn', $sn);
								$sql = mysqli_query($con, "UPDATE department set department = '$name',HOD = '$hod' where sn = '$sn' ");
								if (!$sql) {
									die(mysqli_error($con));
								} else {
									$details = "$admin_id changed department name from $old_dept2 to $name";
									$auth->Log($admin_id, 'admin', 'edit_department', $details);
							?>
									<div class="alert alert-success ">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										Department has been updated successfully
									</div>
							<?php
								}
							}
							?>


							<?php
							if (isset($_GET['is'])) {
								$is = $_GET['is'];
								$check_college = mysqli_query($con, "SELECT * FROM department where sn  = '$is'");
								$show_college = mysqli_fetch_array($check_college);
								$sn = $show_college['sn'];
								$hod = $show_college['HOD'];
								$department = $show_college['department'];
								$sn = $show_college['sn'];
							}

							?>
							<form method="POST">
								<input type="hidden" name="sn" value="<?php echo $sn ?>">
								<label>Department Name</label>
								<input type="" name="name" class="form-control" placeholder="title" value="<?php echo $department ?>" required><br>

								<label>HOD</label>
								<select name="hod" class="form-control">
									<option value="">--Select HOD---</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT * FROM staff");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$staff_code = $sh13['sn'];
										$x = '';
										if ($hod == $staff_code) {
											$x = 'selected';
										}
										$staff_name = $sh13['fname'] . " " . $sh13['lname'];
									?>
										<option <?= $x ?> value="<?php echo $staff_code ?>"><?php echo $staff_name ?></option>
									<?php
									}
									?>
								</select><br>
								<br>
								<button class="btn btn-primary" name="create">Update</button>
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