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
						<h4 class="text-center">Avaliable Exam</h4>

						<div class="row">
							<span class="col-lg-3 col-lg-offset-8">
								<div class="input-group">
									<span class="input-group-addon " id="addon1"><span class="glyphicon glyphicon-filter"></span></span>
									<select type="" class="form-control filter" aria-describedby="addon1">
										<option value="ongoing">On Going</option>
										<option value="all">All</option>
									</select>
								</div>
								<br>
							</span>
						</div>
						<div class="test_show"></div>

					</div>
				</div>
			</div>


		</div>
	</div>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
	<script type="text/javascript">
		function test_display() {
			$.ajax({
				method: "POST",
				url: "test_display.php",
				data: {
					display: "display"
				},
				success: function(data) {
					$('.test_show').html(data);
				}
			});
		}
		$(window).load(function() {
			//alert("gsna");
			test_display();
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('.filter').change(function() {
				var select = $('.filter').val();
				$.ajax({
					method: "POST",
					url: "test_display.php",
					data: {
						select: select
					},
					success: function(data) {
						$('.test_show').html(data);
					}
				});
			})

		})
	</script>
</body>

</html>