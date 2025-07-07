<?php
$title = "Send Notification";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$user = $_SESSION['users2'];
	$me = $auth->select14('sn', 'staff', 'employee', $user);
	if ($auth->countall5('subject', 'sn', $is, 'teacher', $me) < 1) {
		header('Location:subject.php');
		exit;
	}
} else {
	header('Location:subject.php');
	exit;
}
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<?php
								if (isset($_GET['is'])) {
									$is = $_GET['is'];
									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
									$sh2 = mysqli_fetch_array($sl2);
									$title = $sh2['title'];
									$participant = $sh2['participant'];
									$class = $sh2['class'];
									$type = $sh2['type'];
									$subject_id = $sh2['sn'];
								}
								?>
								<h4><?= $auth->select14('class', 'class', 'sn', $class) ?> students taking <?php echo $title ?></h4>
								<?php
								if ($type == "elective") {
									$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' ");
								} else {
									$sl3 = mysqli_query($con, "SELECT * from students where class = '$class'");
								}
								$num1 = mysqli_num_rows($sl3);
								?>
								<small>Total number of students:<?php echo $num1 ?></small>
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST['send'])) {
									$title = mysqli_real_escape_string($con, $_POST['title']);
									$body = mysqli_real_escape_string($con, $_POST['body']);
									$date = date('d-m-y');
									if ($type == "elective") {
										$sli = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' ");
										while ($show_us = mysqli_fetch_array($sli)) {
											$idm = $show_us['student_id'];
											//echo $idm;
											$no = mysqli_num_rows($sli);
											//echo $no;
											$sqlx = mysqli_query($con, "SELECT * FROM students where admission_no = '$idm' ");
											if (!$sqlx) {
												die(mysqli_error($con));
											}
											$sqlxx = mysqli_fetch_array($sqlx);
											$admission = $sqlxx['username'];
											$ins1 = mysqli_query($con, "INSERT INTO notification(admission,title,content,dates,audience,sender)VALUES('$admission','$title','$body','$date', '$idm', '$name1')");
											if (!$ins1) {
												die(mysqli_error($con));
											}
										}
									} else {
										$sl4 = mysqli_query($con, "SELECT * from students where class = '$class'");
										while ($sh4 = mysqli_fetch_array($sl4)) {
											$admission = $sh4['username'];
											$admission_no = $sh4['admission_no'];
											$ins1 = mysqli_query($con, "INSERT INTO notification(admission,title,content,dates,audience,sender)VALUES('$admission','$title','$body','$date', '$admission_no', '$name1')");
											if (!$ins1) {
												die(mysqli_error($con));
											}
										}
									}
								?>
									<div class="alert alert-success ">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										notification sent sucessfully
									</div>
								<?php
								}

								?>
								<form method="POST">
									<input type="" name="title" placeholder="title" class="form-control" required><br>
									<textarea name="body" placeholder="notificaton" class="form-control" required></textarea><br>
									<p class="text-center"><button class="btn btn-success" name="send">SEND</button></p>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>

	</html>