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
					<div class="col-md-12 col-sm-12">
						<div class="row">
							<div class="col-lg-12" style="background-color: #FFF; min-height: 550px;">
								<h4 class="text-center">Test Summary</h4>
								<div class="row">
									<?php
									$is = $_GET['is'];
									$subject_code = $_GET['subject_code'];
									$query = mysqli_query($con, "SELECT * FROM final_score where exam_code ='$is'");
									// $num = mysqli_num_rows($query);
									// $ave = mysqli_query($con, "SELECT SUM(time_spent) from final_score where exam_code = '$is'");

									// $ast = $ave['time_spent'];
									?>
									<?php
									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$subject_code'");
									$sh2 = mysqli_fetch_array($sl2);
									$title = $sh2['title'];
									$code = $sh2['code'];
									$participant = $sh2['participant'];
									$type = $sh2['type'];
									$subject_id = $sh2['sn'];
									?>
									<div class="col-lg-4">
										<div class="panel panel-primary" style="min-height: 180px;">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-user"></span>
													<span class="show-label" style="font-size: 45px; float: right;">
														<?php
														$exam_type = $auth->select14('exam_type', 'exam_details', 'exam_code', $is);
														$exam_class = $auth->select14('class', 'exam_details', 'exam_code', $is);
														if ($exam_type == "student") {
															if ($type == "elective") {
																$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' ");
															} else {
																$sl3 = mysqli_query($con, "SELECT * from students where class = '$participant'");
															}
															$num1 = mysqli_num_rows($sl3);
														} else {
															$num1 = $auth->countall5('applications', 'class', $exam_class, 'status', 1);
														}
														echo $num1;
														?></span>
												</h2>
												<p style="font-weight: bold; text-align: right; ">Total Candidates</p>
											</div>
											<div class="panel-body">
												<p style="color:#337ab7; ">View Details
													<a href="" style="float: right;"><i class="fa fa-arrow-circle-right"></i></a>
												</p>
											</div>
										</div>
									</div>

									<div class="col-lg-4">
										<div class="panel panel-success" style="min-height: 180px;">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-list"></span>
													<span class="show-label" style="font-size: 45px; float: right;">
														<?php
														$ct = mysqli_query($con, "SELECT * FROM exam_access where exam_code = '$is' and attempt = '1' ");
														$ct_num = mysqli_num_rows($ct);
														?>
														<?php echo $ct_num ?>
													</span>
												</h2>
												<p style="font-weight: bold; text-align: right;"> Currently Taking Test</p>
											</div>
											<div class="panel-body">
												<p style="color:#3c763d; "> view Details
													<a href="#" style="float: right" data-toggle='modal' data-target='.bs-example-modal-sm2'><span class="glyphicon glyphicon-eye-open"></span></a>
												</p>
											</div>
										</div>
									</div>

									<div class="col-lg-4">
										<div class="panel panel-danger" style="min-height: 180px;">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-book"></span>
													<span class="show-label" style="font-size: 45px; float: right;">
														<?php
														$tc = mysqli_query($con, "SELECT * FROM exam_access where exam_code = '$is' and attempt = '2' ");
														$tc_num = mysqli_num_rows($tc);
														?>
														<?php echo $tc_num ?>
													</span>
												</h2>
												<p style="font-weight: bold; text-align: right; ">Completed the test </p>
											</div>
											<div class="panel-body">
												<p style="color: #a94442;">View Scores <a href="#" style="float: right;" data-toggle='modal' data-target='.bs-example-modal-sm'><i class="fa fa-eye"></i></a></p>
											</div>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-lg-4" style="height: 180px;">
										<div class="panel panel-info">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-time"></span>
													<span class="show-label" style="font-size: 45px; float: right;">
														<?php
														$dur = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$is' ");
														$dur2 = mysqli_fetch_array($dur);
														$dur_x = $dur2['duration']

														?>
														<p class="show-label"><?php echo $dur_x ?> <small>mins</small></p>
													</span>
												</h2>
												<p style="font-weight: bold; text-align: right; ">Duration</p>
											</div>
											<div class="panel-body">
												<p style="color:#337ab7; "> Edit <a href="#" style="float: right;" onclick="alert('cannot edit the duration of this exam')" data-toggle='modal' data-target='.bs-example-modal-smdur'><span class='glyphicon glyphicon-pencil'></span> </a></p>
											</div>
										</div>
									</div>
									<?php
									$time_c = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$is' ");
									$ct_time = mysqli_fetch_array($time_c);
									$date_start = date('d-m-y g:i', strtotime($ct_time['start']));
									$date_stop = date('d-m-y g:i', strtotime($ct_time['ends']));

									$time_c2 = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$is' AND NOW() BETWEEN start and ends ");
									$in_no = mysqli_num_rows($time_c2);
									if ($in_no == 0) {
										$sata = "not Avaliable";
									} else {
										$sata = "on Going";
									}

									?>
									<div class="col-lg-4">
										<div class="panel panel-default" style="min-height:180px;">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-time"></span>
													<span class="show-label" style="font-size: 35px; float: right;">
														<?php echo $date_start ?>
													</span>
												</h2>
												<p style="font-weight: bold; text-align: right;">Start Time</p>
											</div>
											<div class="panel-body">
												<p>Edit <a href="#" style="float: right;" data-toggle='modal' data-target='.bs-example-modal-sm4'><span class="glyphicon glyphicon-pencil"></span> </a></p>
											</div>
										</div>
									</div>
									<div class="col-lg-4">
										<div class="panel panel-warning" style="min-height: 180px;">
											<div class="panel-heading">
												<h2 class="panel-show text-left" style="font-size: 45px;"><span class="glyphicon glyphicon-time"></span>
													<span class="show-label" style="font-size: 35px; float: right;">
														<?php echo $date_stop ?></span>
												</h2>
												<p style="font-weight: bold; text-align: right; ">End Time</p>
											</div>
											<div class="panel-body">
												<p style="color: #8a6d3b;"> Edit <a style="float: right;" href="#" data-toggle='modal' data-target='.bs-example-modal-sm3'><span class="glyphicon glyphicon-pencil"></span></a></p>
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>



					</div>

				</div>
			</div>
			<!-- modal begins -->
			<div class="modal fade bs-example-modal-sm2" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content" style="padding: 10px;">
						<div class="modal-header">Students currently taking the test</div>
						<div id="score">
							<table class="table table-bordered table-striped">
								<thead>
									<tr>
										<th>Admission no</th>
									</tr>
								</thead>
								<tbody>
									<?php
									while ($fetch_query = mysqli_fetch_array($ct)) {
										$student = $fetch_query['student'];
										echo "<tr>
						<td>$student</td>
						</tr>";
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="padding: 10px;">
				<div class="modal-header">Individual scores</div>
				<div id="score">
					<table class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>Admission no</th>
								<th>Score</th>
							</tr>
						</thead>
						<?php
						while ($fetch_query = mysqli_fetch_array($query)) {
							$student = $fetch_query['student'];
							$score = $fetch_query['score'];
							$time = $fetch_query['time_spent'];

							echo "<tr>
						<td>$student</td>
						<td>$score</td>
						</tr>";
						}
						?>
					</table>
				</div>

				<p class="text-center"><button class="btn btn-sm btn-info" id="create_excel">export to excel</button></p>

			</div>
		</div>
	</div>
	<div class="modal fade bs-example-modal-sm3" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="padding: 10px;">
				<div class="show_result"></div>
				<div class="modal-header">Edit Stop Date and Time</div>

				<form id="edit_stop" method="POST">
					<input type="hidden" name="exam_code" value="<?php echo $is ?>">
					<div class="row">
						<div class="col-lg-6">
							<div class="input-group">
								<span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-calendar"></span></span>
								<input type="date" name="date" required class="form-control" aria-describedby="addon1">
							</div>
						</div>
						<div class="col-lg-6">
							<div class="input-group">
								<span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-time"></span></span>
								<input type="time" name="time" required class="form-control" aria-describedby="addon1">
							</div>
						</div>
					</div>
					<br>
					<p class="text-center"><button type="submit" name="submit" class="btn btn-info save"><span class="glyphicon glyphicon-pencil"></span> Edit</button></p>

				</form>
			</div>
		</div>
	</div>
	<!-- start time edit-->
	<div class="modal fade bs-example-modal-sm4" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content" style="padding: 10px;">
				<div class="show_results"></div>
				<div class="modal-header">Edit Start Date & Time</div>

				<form id="edit_start" method="POST">
					<input type="hidden" name="exam_code" value="<?php echo $is ?>">
					<div class="row">
						<div class="col-lg-6">
							<div class="input-group">
								<span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-calendar"></span></span>
								<input type="date" name="date" required class="form-control" aria-describedby="addon1">
							</div>
						</div>
						<div class="col-lg-6">
							<div class="input-group">
								<span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-time"></span></span>
								<input type="time" name="time" required class="form-control" aria-describedby="addon1">
							</div>
						</div>
					</div>
					<br>
					<p class="text-center"><button type="submit" name="submit" class="btn btn-info save"><span class="glyphicon glyphicon-pencil"></span> Edit</button></p>

				</form>
			</div>
		</div>
	</div>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('#create_excel').click(function() {
				var excel_data = $('#score').html();
				var page = "excel.php?data=" + excel_data;
				window.location = page;
			})
		})
	</script>
	<script>
		$(document).ready(function() {
			$('#edit_stop').on("submit", function(e) {
				e.preventDefault();
				$.ajax({
					url: "edit_time2.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function(data) {
						if (data == 'success') {
							$('.show_result').html("<div class='alert alert-success'>Successfully Edited</div");
							$('.save').Attr("disabled");

						} else {

							$('.show_result').html("<div class='alert alert-danger'>" + data + "</div>");
							$('.save').removeAttr("disabled");

						}
					}
				})
			});
		});
	</script>

	<script>
		$(document).ready(function() {
			$('#edit_start').on("submit", function(e) {
				e.preventDefault();
				$.ajax({
					url: "edit_time3.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function(data) {
						if (data == 'success') {
							$('.show_results').html("<div class='alert alert-success'>Successfully Edited</div");
							$('.save').Attr("disabled");

						} else {

							$('.show_results').html("<div class='alert alert-danger'>" + data + "</div>");
							$('.save').removeAttr("disabled");

						}
					}
				})
			});
		});
	</script>
</body>

</html>