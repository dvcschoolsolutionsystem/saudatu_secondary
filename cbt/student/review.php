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
						<div class="col-lg-9 col-md-9 col-sm-12">
							<div class="panel panel-info">
								<div class="panel-body">
									<?php
									// makes the page only avalable to users who have finished the test
									$is = $_GET["abcd1234abcd"];
									$exam_access_check = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code = '$is' ");
									$attempt = mysqli_fetch_array($exam_access_check);
									$attempt_x = $attempt['attempt'];
									$sqlque = $attempt['questions'];
									if ($attempt_x == 2) {
										//header("location:final.php?abcd1234abcd=$is");
									} else {
										die("access denied");
									}
									//time ended validation 
									$time = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$is' and NOW() BETWEEN start and ends");
									if (mysqli_num_rows($time) == 1) {
										echo "access denied! (you cannot review the exam until it is finally over )";
									} else {
										//pagination query
										$exam_details_query = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$is'");
										$prod = mysqli_fetch_array($exam_details_query);
										$time = $prod['duration'];
										$thenon = $prod['questions'];
										$limit = 1;
										$calculator = $prod['calculator'];
										$no_of_pages = ceil($thenon / $limit);
										if (!isset($_GET['page'])) {
											$page = 1;
										} else {
											$page = $_GET['page'];
										}

										$first_page = ($page - 1) * $limit;
										//display questions and option
										$first_query = mysqli_query($con, "SELECT * FROM student_option  where student = '$adno' and exam_code = '$is' limit " . $first_page . ',' . $limit . "");
										while ($first_fetch = mysqli_fetch_array($first_query)) {
											$no = $first_fetch['question_id'];
											$asumed_no = $first_fetch['asumed_no'];
											$sql = mysqli_query($con, "SELECT * FROM  questions  where exam_code = '$is' AND que_id = '$no'   ");
											$fetch = mysqli_fetch_array($sql);
											$question = $fetch['question'];
											$answer = $fetch['answer'];
											$total_options = $fetch['total_options'];
											$option1 = $fetch['option1'];
											$option2 = $fetch['option2'];
											$option3 = $fetch['option3'];
											$option4 = $fetch['option4'];
											$option5 = $fetch['option5'];
											$ans_query = mysqli_query($con, "SELECT * FROM student_option where question_id = '$no' and student = '$adno' and exam_code = '$is'");
											$mysql = mysqli_fetch_array($ans_query);
											$option_c = $mysql['option_c'];
											if ($option_c == '1') {
												$checked = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span> ";
											} else {
												$checked = " ";
											}
											if ($option_c == "2") {
												$checked1 = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span> ";
											} else {
												$checked1 = " ";
											}

											if ($option_c == "3") {
												$checked2 = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span> ";
											} else {
												$checked2 = " ";
											}
											if ($option_c == "4") {
												$checked3 = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span> ";
											} else {
												$checked3 = " ";
											}
											if ($option_c == "5") {
												$checked4 = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span>";
											} else {
												$checked4 = " ";
											}
											if ($option_c == "6") {
												$checked5 = "<span class='fa fa-circle' style='color:#5bc0de;float:left; margin-right:3px;'></span>";
											} else {
												$checked5 = " ";
											}
											if ($option_c == "") {
												$style = "";
											}
											$options = array();
											$sn = 1;
											for ($i = 1; $i <= $total_options; $i++) {
												$sn++;
												$x = "option$i";
												$y = "checked$i";

												$checked = $$y;
												$option = $$x;
												$optt = "<p>$checked <span style='float:left; margin-top:-50px; padding-left:10px;'> $option</span></p>";
												array_push($options, $optt);
											}
											array_push($options, "<p>$checked<span style='color:#3f0; float:left; margin-right:3px;' class='fa fa-check'></span> <span style='float:left; margin-top:-50px; padding-left:10px;'>$answer</span></p>");


											$rand = array_rand($options, $total_options + 1);
											shuffle($rand);
											// $opt1 = $options[$rand[0]];
											// $opt2 = $options[$rand[1]];
											// $opt3 = $options[$rand[2]];
											// $opt4 = $options[$rand[3]];

									?>

											<p>
												<span style="padding: 7px; border:1px solid #999 ;color:#FFF; background: #bbb; border-radius: 4px; "><span><?php echo $asumed_no ?></span> queid <?php echo $no ?></span>
												<span style="margin-left: 10px; font-size: 17px;"><?php echo $question ?></span>
											</p>
											<?php
											// echo "$opt1 $opt2 $opt3 $opt4";

											for ($i = 0; $i < count($options); $i++) {
												echo  $options[$rand[$i]];
											}
											?>
										<?php
										}
										?>
										<?php if ($option_c == '1') {
											echo "<p class='text-right'><span class='fa fa-check ' style='color:#3f0;'></span></p>";
										} else {
											echo "<p class='text-right'><span class='fa fa-close ' style='color:#f00;'></span></p>";
										}
										?>
								</div>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-12">
							<div class="panel panel-default">
								<div class="panel-footer">
									<div class=""></div>
									<ul class="pagination" id="pagination">
										<?php
										for ($page = 1; $page <= $no_of_pages; $page++) {
										?>
											<li class=""><a href="review.php?abcd1234abcd=<?php echo $is ?>&&page=<?php echo $page ?>" style=' width:45px;'><?php echo $page ?></a></li>
										<?php
										}
										?>

									</ul>
									<div class="btn-group">
										<?php
										if (isset($_GET['page'])) {
											$page1 = $_GET['page'] - 1;
											if ($page1 != 0) {

												echo "<a href= 'review.php?abcd1234abcd=$is&&page=$page1' class = 'btn btn-info'>PREVIOUS</a>";
											} else {
												echo "<a href= '#' class = 'btn btn-info' disabled='disabled'>PREVIOUS</a>";
											}
										} else {
											echo "<a href= '#' class = 'btn btn-info' disabled='disabled'>PREVIOUS</a>";
										}
										?>

									<?php
										if (isset($_GET['page'])) {
											$page2 = $_GET['page'] + 1;

											if ($_GET['page'] == $thenon) {
												echo "<a class='btn btn-info' href= '#' disabled='disabled' >FINISH</a>";
											} else {
												echo "<a href= 'review.php?abcd1234abcd=$is&&page=$page2' class = 'btn btn-info'>NEXT</a>";
											}
										} else {
											echo "<a href= 'review.php?abcd1234abcd=$is&&page=2' class = 'btn btn-info'>NEXT</a>";
										}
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
	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script src="datatable/js/jquery.dataTables.min.js"></script>
	<script src="datatable/js/dataTables.bootstrap.min.js"></script>
	<!-- colors the current pagenation button-->
	<script type="text/javascript">
		$(document).ready(function() {
			$("[href]").each(function() {
				if (this.href == window.location.href) {
					$(this).css("background", "#286090")
					$(this).css("color", "#FFF")
				}
			})
		})
	</script>
	<div style="height: 55px;"></div>
</body>

</html>