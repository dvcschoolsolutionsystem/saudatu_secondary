<?php
include "../class.php";
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	if ($auth->countall3('subject', 'sn', $is) < 1) {
		header("location: home.php");
		exit;
	}
} else {
	header("location: home.php");
	exit;
}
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
	<link rel="stylesheet" href="datatable/css/dataTables.bootstrap.min.css" />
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
					<li>
						<a href="#" data-toggle="collapse" data-target="#submenu-1"><i class="fa fa-cog"></i> Settings <i class="fa fa-fw fa-angle-down pull-right"></i></a>
						<ul id="submenu-1" class="collapse">
							<li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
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
							<div class="col-lg-10 col-lg-offset-1">
								<h4 class="text-center">SET UP A NEW TEST FOR <?= strtoupper($auth->select14('title', 'subject', 'sn', $is)) ?></h4>
								<?php
								$go = "";
								$participant = $auth->select14('participant', 'subject', 'sn', $is);
								$user = $_SESSION['etestx'];
								$x_st  = mysqli_query($con, "SELECT sn FROM staff where username = '$user'");
								$x_s = mysqli_fetch_array($x_st);
								$admin_id = $x_s['sn'];
								if (isset($_POST['create'])) {
									$subject_id = $_GET['is'];
									// print_r($_POST);
									// exit;
									$class = mysqli_real_escape_string($con, $_POST['class']);
									$name = mysqli_real_escape_string($con, $_POST['name']);
									$no = mysqli_real_escape_string($con, $_POST['no']);
									$options = mysqli_real_escape_string($con, $_POST['options']);
									$not = $_POST['not'];
									$duration = $_POST['duration'];
									$from = mysqli_real_escape_string($con, $_POST['from']);
									$type = mysqli_real_escape_string($con, $_POST['type']);
									$to = mysqli_real_escape_string($con, $_POST['to']);
									$from1 = date("Y-m-d", strtotime($from));
									$to1 = date("Y-m-d", strtotime($to));
									$start_time = mysqli_real_escape_string($con, $_POST['time_x']);
									$end_time = mysqli_real_escape_string($con, $_POST['time_y']);
									$start_time_mil = date("H:i", strtotime($start_time));
									$end_time_mil = date("H:i", strtotime($end_time));
									$final_start = $from1 . " " . $start_time_mil . ":00";
									$final_end = $to1 . " " . $end_time_mil . ":00";
									$calculator = mysqli_real_escape_string($con, $_POST['calculator']);
									$password = mysqli_real_escape_string($con, md5($_POST['password']));
									$display = $_POST['display'];
									$exam_code =  uniqid();
									if ($no > $not) {
										echo "<p class='alert alert-danger'>number of questions to answer cannot be greater than total number of question</p>";
									} else {
										$insert_query = mysqli_query($con, "INSERT into exam_details(exam_type,class,subject_code,name,nons,questions,duration,start,ends,password,display,exam_code,set_by,calculator)
										VALUES ('$type','$class','$subject_id', '$name','$not','$no','$duration','$final_start','$final_end','$password','$display','$exam_code','$admin_id','$calculator')");
										if (!$insert_query) {
											die(mysqli_error($con));
										}
										for ($i = 1; $i < $not + 1; $i++) {
											$insert_query2 = mysqli_query($con, "INSERT into questions (total_options,exam_code, subject_id, question,answer, option1,option2,option3,option4,option5,que_id,option_arr)VALUES ('$options','$exam_code','$subject_id','','','','','','','', '$i','')");
										}
										$go = "create_questions.php?is=$exam_code&ir=$subject_id&page=1";
									}
								}

								?>
								<form method="POST">
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Class</label>
											<select class="form-control" name="class" required>
												<option value="">Select Class</option>
												<?php
												$get_colleges = mysqli_query($con, "SELECT * FROM class WHERE type = '$participant'");
												while ($show_college = mysqli_fetch_array($get_colleges)) {
													$sn = $show_college['sn'];
													$class = $show_college['class'];
													echo  "<option value='$sn'>$class</option>";
												}

												?>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Exam Type</label>
											<select class="form-control" name="type" required>
												<option value="applicant">Entrance Exam</option>
												<option value="student">School Exam</option>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Name of test</label>
											<input type="" name="name" class="form-control" placeholder="name of examination" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">

										<div class="form-group">
											<label>No of questions</label>
											<input type="" name="no" class="form-control" placeholder="no of questions each student will answer" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">

										<div class="form-group">
											<label>No of questions in total</label>
											<input type="" name="not" class="form-control" placeholder="Total number of Questions you will Set" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Number of options per question</label>
											<select class="form-control" name="options" required>
												<option value="1">One</option>
												<option value="2">Two</option>
												<option value="3">Three</option>
												<option value="4">Four</option>
												<option value="5">Five</option>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">

										<div class="form-group">
											<label>Duration</label>
											<select class="form-control" required name="duration">
												<option value="">duration</option>
												<option value="2">2 mins</option>
												<option value="5">5 mins</option>
												<option value="10">10 mins</option>
												<option value="15">15 mins</option>
												<option value="30">30 mins</option>
												<option value="60">1 hr</option>
												<option value="90">1.5 hrs</option>
												<option value="120">2 hrs</option>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-md-12">
										<div class="form-group">
											<label>Start Date</label>
											<input type="" name="from" class="form-control" placeholder="day" required id="date">
										</div>
									</div>

									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>End Date</label>

											<input type="" name="to" class="form-control" placeholder="day" required id="date1">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Start Time</label>

											<input type="time" name="time_x" placeholder="time" class="form-control" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>End Time</label>

											<input type="time" name="time_y" placeholder="time" class="form-control" required>
										</div>
									</div>

									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>set exam password</label>
											<input type="password" name="password" class="form-control" placeholder="password" required>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>display result to students</label>
											<select class="form-control" name="display" required>
												<option value="yes">Display</option>
												<option value="no">Don't display</option>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12">
										<div class="form-group">
											<label>Enable the use of caculator</label>
											<select class="form-control" name="calculator" required>
												<option value="1">Yes</option>
												<option value="0">No</option>
											</select>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-sm-12"> <br><br>
										<input type="submit" class="btn btn-info btn-block" name="create" value="Create">

									</div>
								</form>
							</div>

						</div>
					</div>
				</div>
				<!-- /.container-fluid -->
			</div>
			<!-- /#page-wrapper -->
		</div><!-- /#wrapper -->
		<?php
		ob_end_flush();
		?>
		<script type="text/javascript" src='jquery.js'></script>
		<script src="bootstrap/js/bootstrap.js"></script>
		<script src="datatable/js/jquery.dataTables.min.js"></script>
		<script src="datatable/js/dataTables.bootstrap.min.js"></script>
</body>
<input type="hidden" value="<?= $go ?>" id="red_link">

</html>
<script type="text/javascript" src="bootstrap-datepicker.js"></script>
<script type="text/javascript">
	var go = $("#red_link").val();
	if (go != "") {
		location.href = go;
	}
	$(document).ready(function() {
		$("#date,#date1").datepicker({
			format: "dd-mm-yyyy",
			autoclose: true
		});
	});
</script>