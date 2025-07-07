<?php
$title = "Change Password";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="panel-heading panele" id="p_heading">
								<?php
								$users = $_SESSION['users'];
								$s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
								$sh1 = mysqli_fetch_array($s1);
								$name1 = $sh1['fname'] . " " . $sh1['lname'];
								$img = $sh1['picture'];
								$department = $sh1['department'];
								if ($img == "") {
									$img2 = "passport/default.png";
								} else {
									$img2 = $img;
								}
								?>
							</div>
							<div class="rest">
								<div class="">
								</div>
								<div class="panel-body">
									<?php
									if (isset($_POST['create'])) {
										$user = $_SESSION['users'];
										$old = mysqli_real_escape_string($con, $_POST['old']);
										$new1 = mysqli_real_escape_string($con, $_POST['new1']);
										$new2 = mysqli_real_escape_string($con, $_POST['new2']);
										$new2a = password_hash($new2, PASSWORD_DEFAULT);
										$query1 = mysqli_query($con, "SELECT * from users where userid2 = '$user' ");
										$sh1 = mysqli_fetch_array($query1);
										$oldpassword = $sh1['password2'];
										$error = array();
										if (!password_verify($old, $oldpassword)) {
											$error['old'] = "Your old password is not correct";
										}
										if ($new1 != $new2) {
											$error['new'] = "your password does not match";
										}
										if (count($error) == 0) {
											$sql = mysqli_query($con, "UPDATE users SET password2 = '$new2a' where userid2 = '$user'");
											if (!$sql) {
												die(mysqli_error($con));
											} else {
												echo $auth->success("Password changed successfully");
											}
										} else {
											if (isset($error['old'])) {
												echo "<p class='alert alert-danger'>" . $error['old'] . "</p><br>";
											}
											if (isset($error['new'])) {
												echo "<p class='alert alert-danger'>" . $error['new'] . "</p><br>";
											}
										}
									}
									?>
									<form method="POST">
										<input type="password" name="old" class="form-control" placeholder="Enter your old password" required><br>
										<input type="password" name="new1" class="form-control" placeholder="enter the new password" required><br>
										<input type="password" name="new2" class="form-control" placeholder="enter the password again" required><br>
										<?php
										?>
										<p class="text-center"><button class="btn btn-primary" name="create">change</button></p>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- modal for create -->


				<div class="modal fade bs-example-modal-sms" tabindex="-1" id="addModal" role="dialog" aria-labelledby="mySmallModalLabel">
					<div class="modal-dialog modal-lg" role="document">
						<div class="modal-content" style="padding: 10px; color: #666;">
							<div class="modal-header">
								<h5 class="text-center">Create New Activity</h5>
							</div>
							<form method="post" id="add_schedule">
								<input type="hidden" name="subject" value="<?php echo $siv ?>">
								<input type="hidden" name="session" value="<?php echo $return2 ?>">
								<input type="hidden" name="term" value="<?php echo $return1 ?>">
								<label>Week</label>
								<select name="week" class="form-control" required>
									<option value="">Select Week</option>
									<?php
									for ($i = 1; $i < 14; $i++) {
										echo "<option value='$i'>Week $i</option>";
									}

									?>
								</select>
								<label>Topic</label>
								<input type="" name="topic" class="form-control" placeholder="Topic">
								<br>
								<label>Description</label>
								<textarea name="description" class="form-control" placeholder="Description"></textarea>
								<p class="text-center"><input type="submit" name="submit" class="btn btn-success add" value="Add"></p>
							</form>

						</div>
					</div>
				</div>
			</div>









		</section>
	</main>
	<?php
	include 'includes/footer.php';
	if (isset($_GET['sm'])) {

	?>
		<script>
			function ShowModal() {
				$('#addModal').modal('show')
			}
			ShowModal();
		</script>
	<?php } ?>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>

	</html>