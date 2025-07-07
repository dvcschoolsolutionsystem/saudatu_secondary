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
			<script type="text/javascript" src='jquery.js'></script>
			<script src="bootstrap/js/bootstrap.js"></script>
			<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
			<div class="container-fluid">
				<div class="row" id="main">
					<div class="col-sm-12 col-md-12" id="content">
						<?php










						$exam_code = $_GET['is'];
						$subject_code = $_GET['ir'];
						$second_query = mysqli_query($con, "SELECT * FROM exam_details where exam_code = '$exam_code' ");
						$fetch = mysqli_fetch_array($second_query);
						$no_of_que = $fetch['nons'];
						$limit = 1;
						$no_of_pages = $no_of_que;
						if (!isset($_GET['page'])) {
							$page = 1;
						} else {
							$page = $_GET['page'];
							if ($page == $no_of_pages) {
								$go_page = $page;
							} else {
								$go_page = $page + 1;
							}
						}
						$first_page = ($page - 1) * $limit;
						if (isset($_POST['submit'])) {
							$exam_code = $_GET['is'];
							$subject_code = $_GET['ir'];
							$page = $_GET['page'];
							$question = mysqli_real_escape_string($con, rtrim($_POST['question']));
							$answer = mysqli_real_escape_string($con, rtrim($_POST['answer']));
							// $option1 = mysqli_real_escape_string($con, rtrim($_POST['option1']));
							// $option2 = mysqli_real_escape_string($con, rtrim($_POST['option2']));
							// $option3 = mysqli_real_escape_string($con, rtrim($_POST['option3']));

							$insert_query = mysqli_query($con, "UPDATE questions set exam_code = '$exam_code', subject_id ='$subject_code', question ='$question', answer = '$answer' where exam_code = '$exam_code' and que_id = '$page' and subject_id= '$subject_code'");
							if (!$insert_query) {
								die(mysqli_error($con));
							} else {
								$x = mysqli_query($con, "SELECT * FROM questions where exam_code = '$exam_code' and que_id = '$page'");
								$x2 = mysqli_fetch_array($x);
								$total_options = $x2['total_options'];
								for ($i = 1; $i <= $total_options; $i++) {
									$textarea_name = "option" . $i;
									if (isset($_POST[$textarea_name])) {
										$val = $_POST[$textarea_name];
										mysqli_query($con, "UPDATE questions set $textarea_name = '$val' where exam_code = '$exam_code' and que_id = '$page' and subject_id= '$subject_code'");
									}
								}
								echo "<div class='alert alert-success'>question inserted successfully</div>";
								header("location:create_questions.php?is=$exam_code && ir=$subject_code&&page=$go_page");
							}
						}

						$inserted = mysqli_query($con, "SELECT * FROM questions where exam_code = '$exam_code' and que_id = '$page'");
						$inserted2 = mysqli_fetch_array($inserted);
						$sn = $inserted2['que_id'];
						$question1 = $inserted2['question'];
						$answer1 = $inserted2['answer'];
						$option_arr = $inserted2['option_arr'];
						$total_options = $inserted2['total_options'];
						$option1 = $inserted2['option1'];
						$option2 = $inserted2['option2'];
						$option3 = $inserted2['option3'];
						$option4 = $inserted2['option4'];
						$option5 = $inserted2['option5'];
						?>
						<form method="POST" enctype="multipart/form-data">
							<table class="table table-bordered table-striped">
								<tr>
									<th>
										Question <?php echo $sn ?>
										<textarea class="ckeditor" id="editor1" name="question" placeholder="news body here"><?php echo $question1 ?></textarea>
										<br>
										Answer
										<textarea class="ckeditor" id="editor1" name="answer" placeholder="answer"><?php echo $answer1 ?></textarea><br>

										<?php
										$sn = 0;
										for ($i = 1; $i <= $total_options; $i++) {
											$sn++;
											$x = "option$i";
										?>
											Option <?= $i ?>
											<textarea class="ckeditor" id="editor1" name="option<?= $i ?>" placeholder="option<?= $i ?>"><?php echo $$x ?></textarea><br>
										<?php } ?>

									</th>
								</tr>
							</table>
							<p class="text-center"><button class="btn btn-info" name="submit">Save</button></p>
						</form>
						<div class="text-center">
							<ul class="pagination" id="pagination">
								<?php
								for ($page = 1; $page <= $no_of_pages; $page++) {

									echo "<li class= ''><a href='create_questions.php?is=$exam_code&&ir=$subject_code&&page=$page' style='width: 50px !important;'> $page</a></li>";
								}
								ob_end_flush();
								?>

							</ul>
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
</body>

</html>