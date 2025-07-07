<?php
$title = "Change your password";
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
						<div class="panel-body report">
							<div class="panel-body">
								<?php
								if (isset($_POST['create'])) {
									$user = $_SESSION['users'];
									$old = mysqli_real_escape_string($con, $_POST['old']);
									$new1 = mysqli_real_escape_string($con, $_POST['new1']);
									$new2 = mysqli_real_escape_string($con, $_POST['new2']);
									$new2a = password_hash($new2, PASSWORD_DEFAULT);
									$query1 = mysqli_query($con, "SELECT password2 from users where userid2 = '$user' ");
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
									<p class="text-center"><button class="btn btn-pink" style="color:#fff; border-radius:10px;" name="create">Change</button></p>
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
</body>

</html>