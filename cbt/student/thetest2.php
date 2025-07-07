<?php
include "../class.php";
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
	<script src="cal/cal.js"></script>
	<link rel="stylesheet" type="text/css" href="cal/cal.css">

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
					<div class="col-sm-12 col-md-12">
						<div class="col-lg-9 col-md-9 col-sm-12">
							<div class="panel panel-info">
								<div class="panel-body">
									<?php
									$is = $_GET["abcd1234abcd"];
									$exam_access_check = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code = '$is' ");
									$attempt = mysqli_fetch_array($exam_access_check);
									$attempt_x = $attempt['attempt'];
									$sqlque = $attempt['questions'];
									if ($attempt_x == 2) {
										header("location:final.php?abcd1234abcd=$is");
										exit;
									}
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
											$checked = "checked = 'checked' ";
										} else {
											$checked = " ";
										}
										if ($option_c == "2") {
											$checked1 = "checked = 'checked' ";
										} else {
											$checked1 = " ";
										}

										if ($option_c == "3") {
											$checked2 = "checked = 'checked' ";
										} else {
											$checked2 = " ";
										}
										if ($option_c == "4") {
											$checked3 = "checked = 'checked' ";
										} else {
											$checked3 = " ";
										}
										if ($option_c == "5") {
											$checked4 = "checked = 'checked' ";
										} else {
											$checked4 = " ";
										}
										if ($option_c == "6") {
											$checked5 = "checked = 'checked' ";
										} else {
											$checked5 = " ";
										}
										if ($option_c == "") {
											$style = "";
										}
										$options = array(
											"<input type='radio' id='opt1' name=' $no' value='1' class='opt' $checked> <label for='opt1' style='cursor:pointer'>$answer</label><br>",
											// "<input type='radio' id='opt2' name=' $no' value='2'class='opt' $checked1> <label for='opt2' style='cursor:pointer'>$option1</label><br>",
											// "<input type='radio' id='opt3' name=' $no' value='3'class='opt' $checked2> <label for='opt3' style='cursor:pointer'>$option2</label><br>",
											// "<input type='radio' id='opt4' name=' $no' value='4'class='opt' $checked3> <label for='opt4' style='cursor:pointer'>$option3</label><br>",
											// "<input type='radio' id='opt5' name=' $no' value='5'class='opt' $checked4> <label for='opt5' style='cursor:pointer'>$option4</label><br>",
											// "<input type='radio' id='opt6' name=' $no' value='6'class='opt' $checked5> <label for='opt6' style='cursor:pointer'>$option5</label><br>",
										);

										$sn = 1;
										for ($i = 1; $i <= $total_options; $i++) {
											$sn++;
											$x = "option$i";
											$y = "checked$i";

											$checked = $$y;
											$option = $$x;
											$opt = "<input type='radio' id='opt$sn' name=' $no' value='$sn'class='opt' $checked> <label for='opt1' style='cursor:pointer'>$option</label><br>";
											array_push($options, $opt);
										}


									?>

										<p>
											<span style="padding: 7px; border:1px solid #999 ;color:#FFF; background: #bbb; border-radius: 4px; ">Question <span><?php echo $asumed_no ?></span> of <?php echo $thenon ?></span>
											<span style="margin-left: 10px; font-size: 17px;"><?php echo $question ?></span>
										</p>
										<?php
										$rand = array_rand($options, $total_options + 1);
										shuffle($rand);
										// $opt1 = $options[$rand[0]];
										// $opt2 = $options[$rand[1]];
										// $opt3 = $options[$rand[2]];
										// $opt4 = $options[$rand[3]];
										// echo "$opt1 $opt2 $opt3 $opt4";



										for ($i = 0; $i < count($options); $i++) {
											echo  $options[$rand[$i]];
										}
										?>
									<?php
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
											$selected_ans = mysqli_query($con, "SELECT * FROM student_option where asumed_no = '$page' and student = '$adno' and exam_code = '$is'");
											$msql = mysqli_fetch_array($selected_ans);
											$anst = $msql['option_c'];
											if ($anst == "") {
												$style = "style=' width:45px;'";
											} else {
												$style = "style=' width:45px;background-color:#bbb; color:#FFF;' ";
											}
										?>
											<li class=""><a href="thetest2.php?abcd1234abcd=<?php echo $is ?>&&page=<?php echo $page ?>" <?php echo $style ?>><?php echo $page ?></a></li>
										<?php
										}
										?>

									</ul>
									<div class="btn-group">
										<?php
										if (isset($_GET['page'])) {
											$page1 = $_GET['page'] - 1;
											if ($page1 != 0) {

												echo "<a href= 'thetest2.php?abcd1234abcd=$is&&page=$page1' class = 'btn btn-info'>PREVIOUS</a>";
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
												echo "<a href= '#'  data-toggle='modal' data-target='.bs-example-modal-sm' class = 'btn btn-info'>FINISH</a>";
											} else {
												echo "<a href= 'thetest2.php?abcd1234abcd=$is&&page=$page2' class = 'btn btn-info'>NEXT</a>";
											}
										} else {
											echo "<a href= 'thetest2.php?abcd1234abcd=$is&&page=2' class = 'btn btn-info'>NEXT</a>";
										}
										?>
									</div>
									<?php if ($calculator == 1) {
										echo "<p class='text-right'><button class='btn btn-sm btn-info'data-toggle='modal' data-target='.bs-example-modal-sm1'><img src='icon/calculator.png'></button></p>";
									}
									?>

									<?php
									$time_check = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and exam_code = '$is' ");
									$time_check2 = mysqli_fetch_array($time_check);
									$time1 =  $time_check2['time_left'];
									?>


									<div class="timex" style=" background-color: #63718e; color: #f7f7f7; width: 100px; height: 70px; box-shadow: 2px 2px 2px 2px #555; padding: 3px; text-align: center; border-radius:4px; display: none;">

										<script type="text/javascript" src='jquery.js'></script>

										<script language="JavaScript">
											var hoursleft = 0;
											var minutesleft = 0; // you can change these values to any value greater than 0
											var secondsleft = <?php echo $time1 ?>;
											var millisecondsleft = 0;
											var finishedtext = "Countdown finished!" // text that appears when the countdown reaches 0
											end = new Date();
											end.setHours(end.getHours() + hoursleft);
											end.setMinutes(end.getMinutes() + minutesleft);
											end.setSeconds(end.getSeconds() + secondsleft);
											end.setMilliseconds(end.getMilliseconds() + millisecondsleft);

											function cd() {
												now = new Date();
												diff = end - now;
												diff = new Date(diff);
												var msec = diff.getMilliseconds();
												var sec = diff.getSeconds();
												var min = diff.getMinutes();
												var hr = diff.getHours() - 1;
												my_cal = hr * 60 + min;
												if (min < 10) {
													min = "0" + min;
												}
												if (sec < 10) {
													sec = "0" + sec;
												}
												if (msec < 10) {
													msec = "00" + msec;
												} else if (msec < 100) {
													msec = "0" + msec;
												}
												my_cal = hr * 60 + min;
												if (now >= end) {
													clearTimeout(timerID);
													//document.getElementById("cdtime").innerHTML = finishedtext;
													//alert("time allocated over")

												} else {
													document.getElementById("cdtime").innerHTML = hr + ":" + min + ":" + sec;


												} // you can leave out the + ":" + msec if you want...
												// If you do so, you should also change setTimeout to setTimeout("cd()",1000)
												timerID = setTimeout("cd()", 10);

											}

											window.onload = cd;
											//-->
										</script>
										<h5 style="font-family:calabri;">Time left</h5>

										<span id="cdtime" class="ctime" style="font-size: 18px;">...</span>

									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- modal for submition confirmation -->
	<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
		<div class="modal-dialog modal-sm" role="document">
			<div class="modal-content" style="padding: 10px;">
				<div class="modal-header"><span class="glyphicon glyphicon-alert"></span> Warning</div>
				<p style="font-weight: bold;"> You are about to make the final submission for this exam<br>
					<small>
						click on cancel to return back to your exam and click on submit to make final submission note that once you make the final submission you cannot access this page again
					</small>
				</p>
				<div class="modal-footer">
					<button class="btn btn-sm btn-danger" data-dismiss="modal">cancel</button>
					<a href="final.php?abcd1234abcd=<?php echo $is ?>" class="btn btn-sm btn-success">Submit</a>
				</div>
			</div>
		</div>
	</div>
	<!-- modal for calculator -->
	<div class="modal fade bs-example-modal-sm1" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
		<div class="modal-dialog modal-md" role="document">
			<div class="modal-content">
				<div id="calculator">
					<!-- header and cls button -->
					<!-- Screen and clear key -->
					<div class="top">
						<input class="screen ml-5" id="screen" value="" type="text" disabled>
					</div>

					<div class="keys" id="keys">
						<!-- operators and other keys -->

						<span class="ml-5" onclick="keys('7')">7</span>
						<span onclick="keys('8')">8</span>
						<span onclick="keys('9')">9</span>
						<span class="operator" onclick="keys('+')">+</span>
						<span class="ml-5" onclick="keys('4')">4</span>
						<span onclick="keys('5')">5</span>
						<span onclick="keys('6')">6</span>
						<span class="operator" onclick="keys('-')">-</span>
						<span class="ml-5" onclick="keys('1')">1</span>
						<span onclick="keys('2')">2</span>
						<span onclick="keys('3')">3</span>
						<span class="operator" onclick="keys('/')">÷</span>
						<span class="ml-5" onclick="keys('0')">0</span>
						<span onclick="keys('.')">.</span>
						<span onclick="keys('00')">00</span>
						<span class="operator" onclick="keys('*')">x</span>
						<span class="operator ml-5" onclick="square()">²</span>
						<span class="operator" onclick="squareroot()">√</span>
						<span class="eval" onclick="solve()">=</span>
						<span class="operator ml-5" onclick="cos()">COS</span>
						<span class="operator" onclick="sin()">SIN</span>
						<span class="operator" onclick="tan()">TAN</span>
						<span class="clear" onclick="clearit()">C</span>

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
		$(document).ready(function() {
			$('.opt').click(function() {
				var val = $(this).val();
				var no = "<?php echo $no ?>";
				var adno = "<?php echo $adno ?>";
				var exam_code = "<?php echo $is ?>";
				//alert(exam_code);
				$.ajax({
					url: "save.php",
					method: "POST",
					data: {
						no: no,
						val: val,
						adno: adno,
						exam_code,
						exam_code
					},
					success: function(data) {
						//alert(data)
					}
				});
			})
		})
	</script>
	<script type="text/javascript">
		var time = 1;
		var adno = "<?php echo $adno ?>";
		var exam_code = "<?php echo $is ?>";
		setInterval(function() {
			$.ajax({
				url: "save.php",
				method: "POST",
				data: {
					time: time,
					adno: adno,
					exam_code,
					exam_code
				},
				success: function(data) {
					//alert(data);
					if (data == "time up") {

						window.location.replace("final.php?abcd1234abcd=<?php echo $is ?>");
					}
				}
			});
		}, 1000);
	</script>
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
	<script type="text/javascript">
		$(window).load(function() {
			$(".timex").fadeIn(500)
		})
	</script>
	<div style="height: 55px;"></div>
</body>

</html>