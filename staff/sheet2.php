<?php
$title = "Attendance Sheet";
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

	<style type="text/css">
		body {
			font-size: 10px;
		}

		.table_container {
			width: 90%;
			margin-left: auto;
			margin-right: auto;
			border-collapse: collapse;
		}

		.table_container th {
			padding: 2px;
		}

		.table_container td {
			padding: 2px;
		}

		.s_data {
			width: 50px;
		}
	</style>
	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<?php
							if (isset($_GET['is'])) {
								$is = $_GET['is'];
								// $arms = $_GET['arms'];
								$class = $_GET['class'];
								$i = 0;
								$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
								$sh2 = mysqli_fetch_array($sl2);
								$title = $sh2['title'];
								$code = $sh2['code'];
								$participant = $sh2['participant'];
								$type = $sh2['type'];
								$subject_id = $sh2['sn'];
								$qx = mysqli_query($con, "SELECT * FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$session = $sh3['session'];
								$term = $sh3['current_term'];
							}
							?>
							<div class="panel-body">
								<div class="row">

									<div class="col-lg-10">
										<h4 class="text-center" style="font-weight: bold;"><?= $auth->Calender("school_name") ?></h4>

										<h4 style="text-align: center;">Attendance sheet for <?php echo $title  ?></h4>
										<center>
											<?php echo $auth->select14('class', 'class', 'sn', $class) ?>
										</center>
										<?php
										if ($type == "elective") {
											$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and class = '$class' and session = '$session' ");
										} else {
											$sl3 = mysqli_query($con, "SELECT * from students where class = '$class'");
										}
										$num1 = mysqli_num_rows($sl3);
										?>
										<br>
										<center>
											<small>Total number of students:<?php echo $num1 ?></small>
										</center>
									</div>
								</div>
								<div>
									<table class="datatable_tag table table-bordered table-striped">
										<tr>
											<th>S/N</th>
											<th>Name</th>
											<th>Sheet No</th>
											<th>Sign In</th>
											<th>Sign Out</th>
										</tr>
										<?php
										if ($type == "elective") {
											$sli = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and session = '$session' ");
											while ($show_us = mysqli_fetch_array($sli)) {
												$idm = $show_us['student_id'];
												$no = mysqli_num_rows($sli);
												$i++;

												$sqlx = mysqli_query($con, "SELECT * FROM students where admission_no = '$idm' ");
												if (!$sqlx) {
													die(mysqli_error($con));
												}
												$sqlxx = mysqli_fetch_array($sqlx);
												$admission = $sqlxx['admission_no'];
												$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
										?>
												<tr>
													<td><?php echo $i ?></td>
													<td style="font-weight: bold;"><?php echo $name ?></td>
													<td></td>
													<td></td>
													<td></td>
												</tr>
											<?php

											}
										} else {
											?>
											<?php
											$sqlx = mysqli_query($con, "SELECT * from students where class = '$class'");
											while ($sqlxx = mysqli_fetch_array($sqlx)) {
												$admission =  $sqlxx['admission_no'];
												$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
												$i++;
											?>
												<tr>
													<td><?php echo $i ?></td>
													<td style="font-weight: bold;"><?php echo $name ?></td>
													<td></td>
													<td></td>
													<td></td>
												</tr>
										<?php

											}
										}
										?>
									</table>
								</div>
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
	<script>
		$(window).load(function() {
			window.print();
		})
	</script>

	</html>