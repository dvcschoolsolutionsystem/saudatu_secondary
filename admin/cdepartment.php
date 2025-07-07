<?php
$title = "Create New Department";
include 'includes/head.php';
// if (isset($_GET['x'])) {
// 	$x = $_GET['x'];
// 	$table = "department";
// 	$table2 = "college";
// 	$y = "Academic";
// } else {
// 	header("location:mdepartment.php");
// }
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
							<a href="mdepartment.php" class="btn btn-pink"> Manage Departments</a>
						</div>
						<div class="panel-body">
							<?php
							if (isset($_POST['create'])) {
								$dept_name = mysqli_real_escape_string($con, $_POST['dept_name']);
								// $dept_code = mysqli_real_escape_string($con, $_POST['dept_code']);
								$dept_name = strtoupper($dept_name);
								// $dept_code = strtoupper($dept_code);
								$hod = $_POST['HOD'];
								$date = date("d-m-y");
								$sql = mysqli_query($con, "INSERT INTO department (department,HOD)VALUES('$dept_name','$hod')");
								if (!$sql) {
									die(mysqli_error($con));
								} else {
									$details = "$admin_id created department $dept_name";
									$auth->Log($admin_id, 'admin', 'create_department', $details);
							?>
									<div class="alert alert-success ">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										Department has been added successfully
									</div>
							<?php
								}
							}
							?>
							<form method="POST">
								<!-- <input type="" name="dept_code" required placeholder="Department Short Code" class="form-control">
								<br> -->
								<label>Department Name</label>
								<input type="" name="dept_name" required placeholder="Department Name" class="form-control">
								<br>

								<label>Select HOD</label>
								<select name="HOD" class="form-control search_select">
									<option value="">Select HOD</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT * FROM staff");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$staff_code = $sh13['sn'];
										$staff_name = $sh13['fname'] . " " . $sh13['lname'];
									?>
										<option value="<?php echo $staff_code ?>"><?php echo $staff_name ?></option>
									<?php
									}
									?>
								</select><br>
								<br>
								<button class="btn btn-primary" name="create">Create</button>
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