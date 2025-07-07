<?php
include "../class.php";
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
						<?php
						$is = $_GET['abcd1234abcd'];
						$first_query = mysqli_query($con, "UPDATE exam_access set attempt = '2' where exam_code = '$is' and student = '$adno' ");
						if (!$first_query) {
							die(mysqli_error($con));
						}
						?>
						<div class="col-lg-6 col-lg-offset-3">

							<h3 class="text-center">Exam Summary</h3>
							<?php
							$second_query = mysqli_query($con, "SELECT * FROM exam_details where exam_code ='$is'");
							$second_fetch = mysqli_fetch_array($second_query);
							$name = $second_fetch['name'];
							$duration = $second_fetch['duration'];
							$no = $second_fetch['questions'];
							$display_result = $second_fetch['display'];
							$third_query = mysqli_query($con, "SELECT * FROM exam_access where exam_code = '$is' and student = '$adno'");
							$third_fetch = mysqli_fetch_array($third_query);
							$attempt = $third_fetch['attempt'];
							$time_spent = $third_fetch['time_left'];
							$cal1 = $duration * 60;
							$cal2 = $cal1 - $time_spent;
							$cal3 = $cal2 / 60;
							$cal4 = ceil($cal3);
							if ($attempt == 2) {
								$attempt1 = "no more attempt";
							}
							$fifth_query = mysqli_query($con, "SELECT * FROM student_option where exam_code = '$is' and student = '$adno' and option_c = '1'");
							$final_score  = mysqli_num_rows($fifth_query);;

							if ($display_result == "no") {
								$final_score_x = "Classified";
							} else {
								$final_score_x = $final_score . "/$no";
							}
							$percent = ($final_score / $no) * 100;

							if ($percent <= 35) {
								$grade = "Poor";
							} elseif ($percent <= 49) {
								$grade = "below average";
							} elseif ($percent == 50) {
								$grade = "average";
							} elseif ($percent > 50 && $percent < 60) {
								$grade = "good";
							} elseif ($percent >= 60 && $percent < 70) {
								$grade = "very Good";
							} elseif ($percent >= 70) {
								$grade = "excellent";
							}

							?>
							<div class="thumbnail" style="font-size: 17px;">
								<img src="ill/8.jpeg">
								<div class="caption">
									<h4>Examination: <?php echo $name ?></h4>
									<p><span class="glyphicon glyphicon-time"></span>Duration: <?php echo $duration . "mins" ?> </p>
									<p><span class="glyphicon glyphicon-file"></span>No of Questions: <?php echo $no ?></p>
									<p><span class="glyphicon glyphicon-cog"></span> Attempt: <?php echo $attempt1 ?></p>
									<p><span class="glyphicon glyphicon-time"></span> Time spent: <?php echo $cal4 ?> mins</p>
									<h4 class="score alert alert-info" style="text-align: center; display:none;">Score: <?php echo $final_score . '<br> Percentage: ' . $percent . '%' . '<br> performance:' . $grade
																														?></h4>

									<p class="text-center"><a href="review.php?abcd1234abcd=<?php echo $is ?>" class="btn btn-info">Review</a></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<script type="text/javascript" src='jquery.js'></script>
		<script src="bootstrap/js/bootstrap.js"></script>
		<script type="text/javascript">
			setTimeout(function() {
				$('.score').fadeIn(600);
			}, 2000);
		</script>
		<?php
		$ins_check = mysqli_query($con, "SELECT * FROM final_score where student='$adno' and exam_code  = '$is'");
		$num_ins = mysqli_num_rows($ins_check);
		if ($num_ins > 0) {
			die("");
		} else {
			$insert = mysqli_query($con, "INSERT into final_score (student,exam_code,score,time_spent)VALUES ('$adno','$is','$final_score','$cal4')");
		}
		?>
		<script type="text/javascript" src='jquery.js'></script>
		<script src="bootstrap/js/bootstrap.js"></script>
		<script src="datatable/js/jquery.dataTables.min.js"></script>
		<script src="datatable/js/dataTables.bootstrap.min.js"></script>
	</div>
</body>

</html>