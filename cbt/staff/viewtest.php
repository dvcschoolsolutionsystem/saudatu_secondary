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
					<div class="col-sm-12 col-md-12" style="background-color: #FFF; padding: 5px; min-height: 550px;">
						<?php
						$is = $_GET['is'];
						$query = mysqli_query($con, "SELECT * FROM exam_details where subject_code = '$is' order by sn desc");
						if (mysqli_num_rows($query) == 0) {
							echo "<h4 class='text-center'>No test created yet</h4>";
						} else {
						?>
							<table class='table table-bordered table-striped' id="student_data">
								<thead>
									<tr>
										<th>Name of exam</th>
										<th>Start time</th>
										<th>End time</th>
										<th>Action</th>
									</tr>
								</thead>
							<?php
							while ($fetch = mysqli_fetch_array($query)) {
								$exam_code = $fetch['exam_code'];
								$name = $fetch['name'];
								$start = $fetch['start'];
								$ends = $fetch['ends'];
								$subject_code = $fetch['subject_code'];
								$rsd = date('d-m-Y', strtotime($start));
								$red = date('d-m-Y', strtotime($ends));
								$rst = date('h:i a', strtotime($start));
								$ret = date('h:i a', strtotime($ends));
								echo "
			<tbody>
			<tr>
			<td>$name</td>
			<td>$rsd at $rst</td>
			<td>$red at $ret</td>
			<td><a href='test.php?is=$exam_code&&subject_code=$subject_code' class='btn btn-info btn-sm'><span class='glyphicon glyphicon-list'></span> view</a>
				<a href='view_que.php?is=$exam_code' class='btn btn-danger btn-sm'><span class='glyphicon glyphicon-eye-open'></span> view que</a>
				<a href='create_questions.php?is=$exam_code && ir=$subject_code&&page=1' class='btn btn-primary btn-sm'><span class='glyphicon glyphicon-pencil'> Edit</a>
			</td>
			</tr>
			</tbody>
			";
							}
							echo "</table>";
						}
							?>

					</div>
				</div>
			</div>
		</div>
	</div>

	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
</body>

</html>
<script>
	$(document).ready(function() {
		$('#student_data').DataTable({
			"processing": true,
		});
	});
</script>