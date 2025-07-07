<?php
$title = "Create New Staff";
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
								if (isset($_POST['create'])) {
									extract($_POST);
									if ($email == "") {
										$y = substr(strtolower($fname), 0, 1);
										$code = $auth->Web('code');
										$x = strtolower($lname);
										$email = "$y.$x@$code.com";
									}
									$employee = $email;
									$username = md5($employee);

									// $password = uniqid();
									$fname = trim($fname);
									$lname = trim($lname);
									if($pass==""){
										$password = strtoupper($lname);
									}else{
										$password = $pass;
									}
									$password2 = password_hash($password, PASSWORD_DEFAULT);
									$type = "staff";
									$date = date("d-m-y");

									if ($auth->countall3('staff', 'email', $email) > 0) {
										$_SESSION['error_msg'] = "Email already exists";
									}

									// elseif ($auth->countall3('staff', 'phone', $phone) > 0) {
									// 	$_SESSION['error_msg'] = "Phone number already exists";
									// }

									else {
										mysqli_query($conn,"DELETE FROM users WHERE userid='$employee' AND type = '$type'");
										$sql = mysqli_query($con, "INSERT INTO users(userid,userid2,password2,type,dates)VALUES('$employee','$username','$password2','$type','$date')");
										if (!$sql) {
											die(mysqli_error($con));
										} else {
											$users_id = $con->insert_id;
										}
										$country = "Nigeria";
										$sql2 = mysqli_query($con, "INSERT INTO staff(fname,mname,lname,gender,username,employee,job_description,email,country,department)
							                VALUES('$fname','$mname','$lname','$gender','$username','$employee','$job_description','$email','$country','$department')");
										if (!$sql2) {
											die(mysqli_error($con));
										} else {
											$staff_id = $con->insert_id;
											$auth->update5('users', 'staff_id', $staff_id, 'sn', $users_id);
											$_SESSION['success_msg'] = "Staff added successfully";
											$details = "$users added a new staff with staff id $employee";
											$auth->Log($users, 'admin', 'create_staff', $details);
										}
									}
								}
								?>

								<?php
								if (isset($_SESSION['success_msg'])) {
								?>
									<div class="alert alert-success ">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										<?= $_SESSION['success_msg'] ?>
									</div>
								<?php } ?>




								<?php
								if (isset($_SESSION['error_msg'])) {
								?>
									<div class="alert alert-error">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										<?= $_SESSION['error_msg'] ?>
									</div>
								<?php } ?>

								<?php
								unset($_SESSION['success_msg']);
								unset($_SESSION['error_msg']);
								?>
								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<label>First name</label>
											<input type="" name="fname" class="form-control" placeholder="" required><br>
											<label>Last name</label>
											<input type="" name="lname" class="form-control" placeholder="" required><br>
											<label>Other name (Optional)</label>
											<input type="" name="mname" class="form-control" placeholder=""><br>
											<label>Email</label>
											<input type="email" name="email" class="form-control" placeholder=""><br>
										</div>
										<div class="col-md-6">
											<label>Gender</label>
											<select name="gender" class="form-control" required>
												<option value="">Select</option>
												<option selected value="Male">Male</option>
												<option value="Female">Female</option>
											</select><br>
											<label>Job description</label>
											<input type="" name="job_description" class="form-control" required><br>

											<label>Select Department</label>
											<div class="dept_add">
												<select name="department" class="form-control" required>
													<option value="">Select</option>
													<?php
													$get_department = mysqli_query($con, "SELECT * FROM department");
													while ($show_department = mysqli_fetch_array($get_department)) {
														$department = $show_department['department'];
														$dept_code = $show_department['sn'];

														echo  "<option value='$dept_code'>$department</option>";
													}

													?>

												</select>
												<br>
											</div>
											<label>Password</label>
											<input type="text" name="pass" class="form-control" placeholder=""><br>
										</div>
									</div>

									<p class="text-center"><button class="btn btn-pink" name="create">Create</button></p>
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
	<script>
		function FetchDept(x) {
			if (x != "") {
				var data = "key=FetchDept&x=" + x
				$.get("load.php", data, function(dept) {
					$(".dept_add").html(dept)
				})
			}
		}
	</script>
</body>

</html>