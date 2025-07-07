<?php
include "../class.php";
if (isset($_GET['is'])) {
} else {
	header("location:home.php");
	exit;
}
ob_start();
?>
<!DOCTYPE html>
<html>

<head>
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<meta charset="utf-8">
	<meta name="language" content="EN">
	<meta name="viewport" content="width=device-width, initial- scale=1.0">
	<title>E test platform</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="../font-awesome/css/font-awesome.min.css">
	<link href="../../img/logo.png" rel="icon">
	<link href="../../img/logo.png" rel="apple-touch-icon">

</head>

<body>

	<div id="throbber" style="display:none; min-height:120px;"></div>
	<div id="noty-holder"></div>
	<div id="wrapper">
		<!-- Navigation -->
		<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
			<!-- Brand and toggle get grouped for better mobile display -->
			<div class="navbar-header">
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="home.php">
					<h4><i class="fa fa-graduation-cap "></i> CBT Platform</h4>
				</a>
			</div>
			<!-- Top Menu Items -->
			<ul class="nav navbar-right top-nav">
				<li><a href="#" data-placement="bottom" data-toggle="tooltip" href="#" data-original-title="Stats"><i class="fa fa-bar-chart-o"></i>
					</a>
				</li>
				<li class="dropdown">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo $name1 ?> <b class="fa fa-angle-down"></b></a>
					<ul class="dropdown-menu">
						<li><a href="logout.php"><i class="fa fa-fw fa-power-off"></i> Logout</a></li>
					</ul>
				</li>
			</ul>
			<!-- Sidebar Menu Items - These collapse to the responsive navigation menu on small screens -->
			<div class="collapse navbar-collapse navbar-ex1-collapse">
				<ul class="nav navbar-nav side-nav">
					<li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
					<li>
						<a href="#" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cog"></i> Settings <i class="fa fa-fw fa-angle-down pull-right"></i></a>
						<ul id="submenu-1" class="collapse">
							<li><a href="logout.php"><i class="fa fa-fw fa-power-off"></i> Log out</a></li>

						</ul>
					</li>
				</ul>
			</div>
			<!-- /.navbar-collapse -->
		</nav>

		<div id="page-wrapper">
			<div style="height:120px;" class="hidden-lg hidden-md"></div>
			<div class="container-fluid">
				<div class="row" id="main">
					<div class="col-sm-12 col-md-12" id="content">
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-12 col-lg-offset-3 col-md-offset-3">
								<div class="panel panel-default" style="margin-top:15%;">
									<div class="panel-body">

										<?php
										$wrong = '';
										$exam_code = $_GET['is'];
										// $check_time_out = mysqli_query($con, "SELECT * from exam_details where exam_code = '$exam_code' AND NOW() between start and ends ");
										$check_time_out = mysqli_query($con, "SELECT * from exam_details where exam_code = '$exam_code'");
										if (mysqli_num_rows($check_time_out) == 0) {
											echo "<p class='text-center'>this test is no longer available</p>";
											//header("location:home.php");
										} else {
										?>
											<h4 class="text-center">You are about to start this test</h4>
											<?php
											$select_query = mysqli_query($con, "SELECT * from exam_details where exam_code = '$exam_code'");
											$fetch = mysqli_fetch_array($select_query);
											$start = $fetch['start'];
											$ends = $fetch['ends'];

											$start2 = date("ymdHis", strtotime($start));
											$end2 = date("ymdHis", strtotime($end));
											$now = date("ymdHis");

											if ($start2 > $now) {
												echo "<p class='text-center'>this test starts: $start</p>";
												exit;
											} elseif ($end2 < $now) {
												echo "<p class='text-center'>this test ended: $start</p>";
												exit;
											}

											$duration = $fetch['duration'];
											$password = $fetch['password'];
											$no = $fetch['questions'];
											$duration_sec = $duration * 60;
											$subject_id = $fetch['subject_code'];
											$exam_code = $fetch['exam_code'];
											echo "<p class='text-center'>You have $duration mins for this test</p>";
											if (isset($_POST['start'])) {
												$password1 = $_POST['password'];
												$encrypt = md5($password1);
												if ($encrypt == $password) {
													$sql_que = mysqli_query($con, "SELECT * from questions where exam_code = '$exam_code'");
													$no_of_que = mysqli_num_rows($sql_que);
													$exam_option_check = mysqli_query($con, "SELECT * FROM student_option where student = '$adno' and exam_code = '$exam_code' ");
													if (!$exam_option_check) {
														die(mysqli_error($con));
													}
													$num_opt = mysqli_num_rows($exam_option_check);
													$selque =  array();
													while ($fetch2 = mysqli_fetch_array($sql_que)) {
														$queno = $fetch2['que_id'];
														$selque[] = $fetch2['que_id'];
													}
													shuffle($selque);
													$his = (array_slice($selque, 0, $no));
													$i = 0;
													foreach ($his as $key) {
														$i++;
														if ($num_opt == 0) {
															$opt_quert = mysqli_query($con, "INSERT INTO student_option (student,subject_id, exam_code,question_id,asumed_no) VALUES('$adno','$subject_id','$exam_code','$key','$i')");
															if (!$opt_quert) {
																die(mysqli_error($con));
															}
														}
													}
													$exam_access_check = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code = '$exam_code' ");
													if (!$exam_access_check) {
														die(mysqli_error($con));
													}
													$num_check = mysqli_num_rows($exam_access_check);
													$attempt = mysqli_fetch_array($exam_access_check);
													$attempt_x = $attempt['attempt'];
													if ($num_check == 0) {
														$exam_access   = mysqli_query($con, "INSERT into exam_access (student,subject_code,exam_code,attempt,time_left)VALUES('$adno','$subject_id','$exam_code','1','$duration_sec')");
														if (!$exam_access) {
															die(mysqli_error($con));
														}
													}
													if ($attempt_x == 2) {
														//header("location:final.php?abcd1234abcd=$exam_code");
														echo "<script>window.location.href='final.php?abcd1234abcd=$exam_code';</script>";
													} else {
														//header("location:thetest2.php?abcd1234abcd=$exam_code");
														echo "<script>window.location.href='thetest2.php?abcd1234abcd=$exam_code';</script>";
													}
												} else {
													$wrong =  "<p class = 'alert alert-danger'>worng password</p>";
												}
											}
											?>
											<p class="text-center">Attempt: 1<br> You will need the password to attempt this test</p>
											<h4 class="text-center">Good Luck!</h4>
											<p class="text-center"></p>
											<?php echo $wrong ?>
											<form method="POST">
												<div class="col-lg-6 col-lg-offset-3 text-center"><input type="password" name="password" placeholder="test password" class="form-control input-sm"><br><button type="submit" name="start" class="btn btn-info btn-sm">start test</button></div>
											</form>
										<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
</body>

</html>