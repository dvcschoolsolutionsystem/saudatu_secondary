<?php
include("class2.php");
if (isset($_GET['code'])) {
	$code = $_GET['code'];
	if ($auth->countall3('password_reset', 'code', $code) == 1) {
		$userid = $auth->select14('user', 'password_reset', 'code', $code);
		$status = $auth->select14('status', 'password_reset', 'code', $code);
		$type = $auth->select14('type', 'password_reset', 'code', $code);
	} else {
		header("Location: index.php");
		exit;
	}
} else {
	header("Location: index.php");
	exit;
}
$done = 0;
?>
<!DOCTYPE html>
<html>

<head>
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css.css">
	<meta name="viewport" content="width=device-width, initial- scale=1.0">
	<title>portal</title>
	<style type="text/css">
		body {
			background-image: url("img/background1.jpg");
			background-repeat: no-repeat;
			background-attachment: fixed;
			background-size: cover;
		}

		.panel-body a {
			color: #666;
			font-style: 12px;
			text-align: center;
		}

		#text_1 {
			text-align: center;
			color: #666;
		}
	</style>
</head>

<body>

	<div class="container">
		<div class="row">
			<div class="col-lg-4 col-lg-offset-4 col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3" id="panel_1">
				<div class="panel panel-default" id="panel_1">
					<div class="panel-heading" id="p_heading">
						<p class="text-center"><img src="img/logo.png" class="img-responsive logo"></p>
						<h4>Password Reset </h4>
					</div>
					<div class="panel-body">
						<?php
						if (isset($_POST['reset'])) {
							$password = $_POST['password'];
							$password2 = $_POST['password2'];
							if ($password == $password2) {
								$pass = password_hash($password, PASSWORD_DEFAULT);
								$auth->update5('users', 'password2', $pass, 'userid', $userid);
								$auth->update5('password_reset', 'status', 1, 'code', $code);
								echo $auth->success("Your password has been changed successfully");
								$link = "<a href='index.php'>Here to login</a>";
								echo "
								<div class='alert alert-info'>
									<center>Click $link</center>
								</div>
								";
								exit;
							} else {
								echo $auth->error("The two passwords do not match");
							}
						}
						?>

						<form method="POST">
							<br>
							<div class="input-group">
								<span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-user"></span></span>
								<input type="" name="userid" placeholder="username" value="<?= $userid ?>" readonly class="form-control" aria-describedby="addon2">
							</div>
							<?php
							if ($status == 0) {
							?>
								<div class="input-group">
									<span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-lock"></span></span>
									<input type="password" required name="password" placeholder="New password" class="form-control" aria-describedby="addon2">
								</div>
								<div class="input-group">
									<span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-lock"></span></span>
									<input type="password" required name="password2" placeholder="Confirm New password" class="form-control" aria-describedby="addon2">
								</div>
								<br>
								<div class="panel-footer" id="p_footer">
									<p class="text-center"><button type="submit" name="reset" class="btn btn-primary" id="btn">reset</button></p>
								</div>
							<?php } else { ?>
								<center>
									<b>Password reset link expired or used</b>
								</center>
							<?php } ?>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<p id="footer">copyright &copy nic all right reserved</p>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
</body>

</html>