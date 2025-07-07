<?php
include("class2.php");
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
						<h4>Password recovery </h4>
					</div>
					<div class="panel-body">
						<?php
						if (isset($_POST['reset'])) {

							$det_query = mysqli_query($con, "SELECT name,code FROM  det");
							$det_row = mysqli_fetch_array($det_query);
							$wn = $det_row['name'];
							$code = $det_row['code'];


							$userid = mysqli_real_escape_string($con, $_POST['userid']);
							$query = mysqli_query($con, "SELECT * FROM  users where userid  = '$userid'");
							$query2 = mysqli_num_rows($query);
							if ($query2 > 0) {
								$fetch_query = mysqli_fetch_array($query);
								$type = $fetch_query['type'];
								if ($type == 'student') {
									$search = 'students';
									$col = 'admission_no';
								} elseif ($type == 'admin') {
									$search = 'admin';
									$col = 'employee_id';
								} else {
									$col = 'employee';
									$search = $type;
								}
								//echo $search;
								$fetch_mail = mysqli_query($con, "SELECT email FROM $search where $col = '$userid'");
								if (!$fetch_mail) {
									die(mysqli_error($con));
								}
								$rand_password = strtoupper(uniqid());
								$mail_query = mysqli_fetch_array($fetch_mail);
								$email = $mail_query['email'];
								$emailFrom = "info@$code.com";
								$emailFromName =  $wn;

								$to = $email;
								$subject = "YOUR $wn PASSWORD HAS BEEN CHANGED";
								$message = "Your new password is $rand_password, login to your dashboard to change your password now.";
								$headers = "From: $emailFrom\r\n";
								$headers .= "MIME-Version: 1.0\r\n";
								$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

								if (mail($to, $subject, $message, $headers)) {
									echo "<p class='alert alert-success'>We've sent you your new password to your email address</p>";
									$enc_rand_password = password_hash($rand_password, PASSWORD_DEFAULT);
									$upate_password = mysqli_query($con, "UPDATE users set password2 = '$enc_rand_password' where userid = '$userid'");
								} else {
									echo "<p class='alert alert-danger'>We couldn't send you your new password to your email address.</p>";
								}
							} else {
								echo "<p class='alert alert-danger'>User id does not exist</p>";
							}
						}
						?>

						<form method="POST">
							<br>
							<div class="input-group">
								<span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-user"></span></span>
								<input type="" name="userid" placeholder="username" class="form-control" aria-describedby="addon2">
							</div>
							<br>
					</div>
					<div class="panel-footer" id="p_footer">
						<p class="text-center"><button type="submit" name="reset" class="btn btn-primary" id="btn">reset</button></p>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<p id="footer">copyright &copy<?= $auth->Web('name') ?> all right reserved</p>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
</body>

</html>