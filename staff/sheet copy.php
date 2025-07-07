<?php
$title = "Score Sheet";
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
								$arms = '';
								$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
								$sh2 = mysqli_fetch_array($sl2);
								$title = $sh2['title'];
								$code = $sh2['code'];
								$participant = $sh2['participant'];
								$class = $sh2['class'];

								$qx = mysqli_query($con, "SELECT * FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$session = $sh3['session'];
								$term = $sh3['current_term'];
								if ($participant == "senior") {
									$st_mark = 15;
									$st_mark2 = 70;
								} else {
									$st_mark = 20;
									$st_mark2 = 60;
								}
								$type = $sh2['type'];
								$subject_id = $sh2['sn'];
								$i = 0;
							}
							?>
							<div class="panel-body">
								<div class="row">

									<div class="col-lg-10">
										<h4 class="text-center" style="font-weight: bold;"><?= $auth->Web("name") ?></h4>

										<h4 style="text-align: center;"><?= $session ?> <?= $auth->select14('term', 'term', 'sn', $term) ?> Score sheet for <?php echo $title ?> <br>
											<?php echo $auth->select14('class', 'class', 'sn', $class) ?>
											<?php
											if ($type == "elective") {
												$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and class = '$class' and session = '$session' and term = '$term' ");
											} else {
												$sl3 = mysqli_query($con, "SELECT * from students where class = '$class'");
											}
											$num1 = mysqli_num_rows($sl3);
											?>
											<br><small>Total number of students:<?php echo $num1 ?></small>
										</h4>
									</div>
								</div>
								<div>
									<table class="datatable_tag table table-bordered table-striped">
										<tr>
											<th>SN</th>
											<th>REG NO</th>
											<th>Name</th>
											<th class="s_data">1st CA<br> <?php echo $st_mark ?></th>
											<th class="s_data">2nd CA<br> <?php echo $st_mark ?></th>
											<th class="s_data">Exam <br><?php echo $st_mark2 ?></th>
										</tr>
										<?php
										if ($type == "elective") {
											$sli = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and session = '$session' and term = '$term' ");
											while ($show_us = mysqli_fetch_array($sli)) {
												$idm = $show_us['student_id'];
												$no = mysqli_num_rows($sli);
												$i++;
												$sqlx = mysqli_query($con, "SELECT * FROM students where admission_no = '$idm' and class = '$class' ");
												if (!$sqlx) {
													die(mysqli_error($con));
												}

												while ($sqlxx = mysqli_fetch_array($sqlx)) {
													$admission = $sqlxx['admission_no'];
													$name = $sqlxx['fname'] . " " . $sqlxx['lname'];


													$ca1_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'CA1' && session = '$session' && term='$term' && class='$class'");
													$no1 = mysqli_num_rows($ca1_check);
													if ($no1 > 0) {
														$arr_1 = mysqli_fetch_array($ca1_check);
														$score1 = $arr_1['score'];
													} else {
														$score1 = "N/A";
													}



													$ca2_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'CA2' && session = '$session' && term='$term' && class='$class'");
													$no2 = mysqli_num_rows($ca2_check);
													if ($no2 > 0) {
														$arr_2 = mysqli_fetch_array($ca2_check);
														$score2 = $arr_2['score'];
													} else {
														$score2 = "N/A";
													}




													$ca3_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'ett' && session = '$session' && term='$term' && class='$class'");
													$no3 = mysqli_num_rows($ca3_check);
													if ($no3 > 0) {
														$arr_3 = mysqli_fetch_array($ca3_check);
														$score3 = $arr_3['score'];
													} else {
														$score3 = "N/A";
													}
										?>
													<tr>
														<td><?php echo $i ?></td>
														<td style="font-weight: bold;"><?php echo $admission  ?></td>
														<td style="font-weight: bold;"><?php echo $name  ?></td>
														<td class="s_data"><?= $score1 ?></td>
														<td class="s_data"><?= $score2 ?></td>
														<td class="s_data"><?= $score3 ?></td>
													</tr>
											<?php

												}
											}
										} else {

											?>
											<?php
											$sqlx = mysqli_query($con, "SELECT * from students where class = '$class'");
											while ($sqlxx = mysqli_fetch_array($sqlx)) {
												$admission =  $sqlxx['admission_no'];
												$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
												$i++;
												$ca1_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'CA1' && session = '$session' && term='$term' && class='$class'");
												$no1 = mysqli_num_rows($ca1_check);
												if ($no1 > 0) {
													$arr_1 = mysqli_fetch_array($ca1_check);
													$score1 = $arr_1['score'];
												} else {
													$score1 = "N/A";
												}



												$ca2_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'CA2' && session = '$session' && term='$term' && class='$class'");
												$no2 = mysqli_num_rows($ca2_check);
												if ($no2 > 0) {
													$arr_2 = mysqli_fetch_array($ca2_check);
													$score2 = $arr_2['score'];
												} else {
													$score2 = "N/A";
												}




												$ca3_check = mysqli_query($con, "SELECT * FROM result WHERE student='$admission' && subject='$subject_id' && exam_type = 'ett' && session = '$session' && term='$term' && class='$class'");
												$no3 = mysqli_num_rows($ca3_check);
												if ($no3 > 0) {
													$arr_3 = mysqli_fetch_array($ca3_check);
													$score3 = $arr_3['score'];
												} else {
													$score3 = "N/A";
												}
											?>
												<tr>
													<td><?php echo $i ?></td>
													<td style="font-weight: bold;"><?php echo $admission ?></td>
													<td style="font-weight: bold;"><?php echo $name ?></td>
													<td class="s_data"><?= $score1 ?></td>
													<td class="s_data"><?= $score2 ?></td>
													<td class="s_data"><?= $score3 ?></td>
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

	</html>