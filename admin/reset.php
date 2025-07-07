<?php
$title = "Reset Password";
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
				<div class="row main">

					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<?php
								if (isset($_POST['reset'])) {
									$is = $_GET['is'];
									$password = mysqli_real_escape_string($con, $_POST['password']);
									$password2 = password_hash($password, PASSWORD_DEFAULT);
									$sql = mysqli_query($con, "UPDATE users SET password2 = '$password2' where userid2 = '$is'");
									if (!$sql) {
										die(mysqli_error($con));
									} else {
								?>
										<div class="alert alert-success ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											<span class="glyphicon glyphicon-ok"></span> Password has Changed to <?php echo $password; ?>
										</div>
								<?php
									}
								}
								?>
								<form method="POST">
									<input type="password" name="password" class="form-control" value="" required placeholder="enter default password here"><br>
									<p class="text-center"><button class="btn btn-primary" name="reset">Reset</button></p>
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
		$(document).ready(function() {
			$('#student_data').DataTable({
				"processing": true,
			});
		});
	</script>
</body>

</html>