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
					<div class="col-sm-12 col-md-12">
						<div class="col-lg-10 col-lg-offset-1">
							<div id="page-content" style="padding-left:35px; font-family: times new roman;  background-color: #FFF; text-align: left; font-size: 16px; box-shadow: 2px 2px 2px 3px #999;">
								<?php
								$exam_code = $_GET['is'];
								$first_query = mysqli_query($con, "SELECT * FROM questions where exam_code = '$exam_code'");
								$num_1 = mysqli_num_rows($first_query);
								$second_query = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$exam_code' ");
								$fetch = mysqli_fetch_array($second_query);
								$no_of_que = $fetch['questions'];
								$name = $fetch['name'];
								?>
								<h4 align="center"><br><img src="../../img/logo.png" style="width: 50px; height: 50px;">CBT platform Question generator</h4>
								<h4 align="center"><?php echo $name ?></h4>
								<p align="center">Questions</p>
								<?php
								$inserted = mysqli_query($con, "SELECT * FROM questions where exam_code = '$exam_code'order by sn asc ");
								while ($inserted2 = mysqli_fetch_array($inserted)) {
									$sn = $inserted2['que_id'];
									$question1 = $inserted2['question'];
									$answer1 = $inserted2['answer'];
									$total_options = $inserted2['total_options'];
									$option11 = $inserted2['option1'];
									$option21 = $inserted2['option2'];
									$option31 = $inserted2['option3'];
									$option41 = $inserted2['option4'];
									$option51 = $inserted2['option5'];
								?>

									<span><?php echo $sn . '. Question: ' . $question1  ?></span><br>
									<?php
									for ($i = 1; $i <= $total_options; $i++) {
										$opt = $inserted2['option' . $i];
										echo "<p>Option $i. $opt</p>";
									}
									?>
									<br>
								<?php
								}
								?>


							</div><br>
							<p class="text-center"><a href="javascript:void(0)" name="" class="btn btn-primary jquery-word-export"><span class="fa fa-file-word-o"></span> Export to docs</a></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script type="text/javascript" src="filesaver.js"></script>

	<script type="text/javascript" src="jquery.wordexport.js"></script>
	<script type="text/javascript">
		jQuery(document).ready(function($) {
			$("a.jquery-word-export").click(function(event) {
				$("#page-content").wordExport();
			});
		});
	</script>
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
</body>

</html>