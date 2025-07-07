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
					<div class="col-sm-12 col-md-12" id="content">
						<div class="table-responsive">
							<table class="table table-bordered table-striped" id="student_data">
								<thead>
									<tr>
										<th>Subject</th>
										<th>Subject code</th>
										<th>Setup a test</th>
										<th>View recent test</th>
									</tr>
								</thead>
								<?php
								$user = $_SESSION['etestx'];
								$x_st  = mysqli_query($con, "SELECT sn FROM staff where username = '$user'");
								$x_s = mysqli_fetch_array($x_st);
								$sn = $x_s['sn'];
								$s2  = mysqli_query($con, "SELECT * FROM subject where teacher = '$sn'");
								while ($sh2 = mysqli_fetch_array($s2)) {
									$sn1 = $sh2['sn'];
									$title = $sh2['title'];
									$subject_code = $sh2['code'];
								?>
									<tbody>
										<tr>
											<td><?php echo $title ?></td>
											<td><?php echo $subject_code ?></td>
											<td><a href='setup_test.php?is=<?php echo $sn1 ?>' class='btn btn-sm btn-success' data="<?php echo $sn1 ?>"> <i class="fa fa-plus"></i> setup a new test</a></td>
											<td><a href='viewtest.php?is=<?php echo $sn1 ?>' class='btn btn-sm btn-info'><i class="fa fa-eye"></i> view created test</a></td>
										</tr>
									</tbody>
								<?php
								}
								?>
							</table>

						</div>
					</div>

				</div>
			</div>
		</div>
		<!-- /#page-wrapper -->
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