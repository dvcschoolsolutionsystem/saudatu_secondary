<?php
$title = "Create New Student Profile";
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

						<div class="report">
							<div class="panel-body">

								<?php
								include "includes/mstudent.php";
								?>
							</div>
							<div class="panel-body">
								<?php
								$error = $success = array();
								if (isset($_POST['create'])) {
									$admission = mysqli_real_escape_string($con, $_POST['admission']);
									$username = $admission;
									$fname = mysqli_real_escape_string($con, $_POST['fname']);
									$lname = mysqli_real_escape_string($con, $_POST['lname']);
									// $adate = mysqli_real_escape_string($con, $_POST['adate']);
									$batch = mysqli_real_escape_string($con, $_POST['batch']);
									$arm = "";
									if ($has_arm == 1) {
										$arm = mysqli_real_escape_string($con, $_POST['arm']);
									}
									$class = $_POST['class'];
									$username2 = md5($username);
									$fname = trim($fname);
									$lname = trim($lname);
									$password = strtoupper($lname);
									$password2 = password_hash($password, PASSWORD_DEFAULT);
									$type = "student";
									$date = date("d-m-y");
									$verify = mysqli_query($con, "SELECT * FROM users where userid = '$admission'");
									$num = mysqli_num_rows($verify);
									if ($num > 0) {
										array_push($error, "Admission number already exist");
									} else {
										$sql = mysqli_query($con, "INSERT INTO users(userid,userid2,password2,type,dates)VALUES('$username','$username2','$password2','$type','$date')");
										if (!$sql) {
											array_push($error, mysqli_error($con));
										} else {
											$sqlstr = "INSERT INTO students(arm,admission_no,fname,lname,username,class,batch) VALUES (?,?,?,?,?,?,?)";
											$stmt = $conn->prepare($sqlstr);
											$stmt->bind_param("sssssss", $arm, $admission, $fname, $lname, $username2, $class, $batch);
											if ($stmt->execute()) {
												array_push($success, "$lname $fname data added successfully");
											} else {
												array_push($error, $conn->error);
											}
										}
									}
								}
								?>


								<?php
								if (count($error) > 0) {
									foreach ($error as $error) {
								?>
										<div class="alert alert-error">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											<?= $error ?>
										</div>
								<?php }
								} ?>



								<?php
								if (count($success) > 0) {
									foreach ($success as $success) {
								?>
										<div class="alert alert-success ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											<?= $success ?>
										</div>
								<?php }
								} ?>

								<form method="POST">
									<label>Admission No.</label>
									<input type="" name="admission" class="form-control" placeholder="admission No" required><br>
									<label>Last Name (Surname)</label>
									<input type="" name="lname" class="form-control" placeholder="Last name" required><br>
									<label>First Name</label>
									<input type="" name="fname" class="form-control" placeholder="First name" required><br>
									<!-- <label>Admission Date</label>
									<input type="date" name="adate" class="form-control" placeholder="Admission date" required><br> -->
									<label>Session Admitted</label>
									<input value="2023/2024" name="batch" class="form-control" placeholder="Session admitted" required><br>
									<label>Gender</label>
									<select name="gender" class="form-control" required>
										<option value="">Select Gender</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
									</select><br>
									<label>Class</label>
									<select name="class" class="form-control class">
										<option value="">select class</option>
										<?php
										$sl3 = mysqli_query($con, "SELECT * FROM class");
										while ($sh13 = mysqli_fetch_array($sl3)) {
											$class = $sh13['class'];
											$sn = $sh13['sn'];
										?>
											<option <?= $sn == 4 ? 'selected' : '' ?> value="<?php echo $sn ?>"><?php echo $class ?></option>
										<?php
										}
										?>
									</select><br>
									<?php
									if ($has_arm == 1) {
									?>
										<label>Arm</label>
										<select name="arm" class="form-control" id="opt">
											<option value="">Select Class first</option>
											<div></div>
										</select><br>
									<?php } ?>
									<p class="text-center"><button class="btn btn-primary" name="create">Create</button></p>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>


	<script type="text/javascript">
		$(document).ready(function() {
			$('.class').change(function() {
				var clas = $(this).val();
				$.ajax({
					url: "class_arm.php",
					method: "POST",
					data: {
						clas: clas
					},
					success: function(data) {
						$("#opt").html(data);
						//alert(data);

					}
				});
			});
		});
	</script>
</body>

</html>