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
			width: 70px;
		}

		.new_class {
			width: 100% !important;
			margin-left: 0 !important;
		}
	</style>
	<main id="super-box">
		<section class="viewbox">
			<div class="tohide">
				<?php
				include("includes/nav.php");
				?>
			</div>
			<div class="container-fluid main-container" style="width:100% !important">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<?php
							if (isset($_GET['is'])) {
								$is = $_GET['is'];
								$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
								$sh2 = mysqli_fetch_array($sl2);
								$title = $sh2['title'];
								$code = $sh2['code'];
								$participant = $sh2['participant'];
								$selected_class = $class = $sh2['class'];
								$type = $sh2['type'];
								$subject_id = $sh2['sn'];

								$qx = mysqli_query($con, "SELECT current_term,session FROM calender ");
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
								$i = 0;
							}
							if (isset($_GET['arm'])) {
								$arm = $_GET['arm'];
							} else {
								$arm = "";
							}
							$selected_arm = $arm;
							?>
							<div class="panel-body">
								<div class="row">

									<div class="col-lg-12">
										<h4 class="text-center" style="font-weight: bold;"><?= $auth->Web("name") ?>
										</h4>

										<h4 style="text-align: center;"><?= $session ?>
											<?= $auth->select14('term', 'term', 'sn', $term) ?> Score sheet for
											<?php echo $title ?> <br>
											<?php echo $auth->select14('class', 'class', 'sn', $class) . $arm ?>
											<?php
											if ($type == "elective") {
												$sl3 = mysqli_query($conn, "SELECT sn FROM elective_subject where subject_id = '$subject_id' and class = '$class' ");
												if ($arm != "") {
													$sl3 = mysqli_query($conn, "SELECT sn FROM elective_subject where subject_id = '$subject_id' and class = '$class' and arm = '$arm' ");
												}
											} else {
												$sl3 = mysqli_query($con, "SELECT sn from students where class = '$class'");
												if ($arm != "") {
													$sl3 = mysqli_query($con, "SELECT sn from students where class = '$class' and arm = '$arm' ");
												}
											}
											$num1 = mysqli_num_rows($sl3);
											?>
											<!-- <br><small>Total number of students:<?php echo $num1 ?></small> -->
										</h4>
									</div>
								</div>
								<div>
									<style>
										th,
										td {
											font-weight: bold !important;
											font-size: 4px !important;
										}
									</style>
									<table class="datatable_tag table table-bordered table-striped">
										<tr>
											<th>SN</th>
											<!-- <th>Type</th> -->
											<th>REG NO</th>
											<th>Name</th>
											<?php
											$ca_sql = mysqli_query($conn, "SELECT code,max FROM ca WHERE status = 1");
											while ($ca_row = mysqli_fetch_array($ca_sql)) {
												?>
												<th class="s_data"><?= $ca_row['code'] ?><br> <?php echo $ca_row['max'] ?>
												</th>
											<?php } ?>
										</tr>
										<?php
										$seen_students = array();
										if ($type == "elective") {
											$serial = 0;
											$sli = mysqli_query($conn, "SELECT student_id FROM elective_subject where subject_id = '$subject_id'");
											// if ($arm != "") {
											// 	$sli = mysqli_query($conn, "SELECT student_id FROM elective_subject where subject_id = '$subject_id' and class = '$class' and arm = '$arm' ");
											// }
											while ($show_us = mysqli_fetch_array($sli)) {
												$idm = $show_us['student_id'];
												$no = mysqli_num_rows($sli);
												$sqlx = mysqli_query($con, "SELECT admission_no,fname,lname,arm,class FROM students where admission_no = '$idm'");
												while ($sqlxx = mysqli_fetch_array($sqlx)) {
													$arm = $sqlxx['arm'];
													$student_class = $sqlxx['class'];
													$admission = $sqlxx['admission_no'];
													if ($selected_arm != "" && $selected_arm != $arm) {
														continue;
													}
													if ($student_class != $selected_class) {
														continue;
													}
													if (in_array($admission, $seen_students)) {
														continue;
													} else {
														array_push($seen_students, $admission);
													}
													$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
													$serial++;
													?>
													<tr>
														<td><?php echo $serial ?></td>
														<!-- <td><?php echo $type ?></td> -->
														<td><?php echo $admission ?></td>
														<td><?php echo $name ?></td>
														<?php
														$ca_sql = mysqli_query($conn, "SELECT code,max FROM ca WHERE status = 1");
														while ($ca_row = mysqli_fetch_array($ca_sql)) {
															?>
															<td class="s_data"></td>
														<?php } ?>
													</tr>
													<?php

												}
											}
										} else {

											?>
											<?php
											$serial = 0;
											$sqlx = mysqli_query($con, "SELECT admission_no,fname,lname,arm from students where class = '$class'");
											if ($selected_arm != "") {
												$sqlx = mysqli_query($con, "SELECT admission_no,fname,lname from students where class = '$class' and arm = '$arm'");
											}
											while ($sqlxx = mysqli_fetch_array($sqlx)) {
												$admission = $sqlxx['admission_no'];
												$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
												$serial++;
												?>
												<tr>
													<td><?php echo $serial ?></td>
													<!-- <td><?php echo $type ?></td> -->
													<td><?php echo $admission ?></td>
													<td><?php echo $name ?></td>
													<?php
													$ca_sql = mysqli_query($conn, "SELECT code,max FROM ca WHERE status = 1");
													while ($ca_row = mysqli_fetch_array($ca_sql)) {
														?>
														<td class="s_data"></td>
													<?php } ?>
												</tr>
												<?php

											}
										}

										?>
									</table>
									<center>
										<button onclick="printContent()" class="tohide btn btn-primary">Print</button>
										<!-- <button onclick="window.print()" class="btn btn-primary">Print</button> -->
									</center>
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
		function printContent() {
			$(".tohide").hide();
			$(".viewbox").addClass('new_class');
			window.print();
			setTimeout(() => {
				$(".tohide").show();
				$(".viewbox").removeClass('new_class');
			}, 1000);
		}
	</script>

	</html>
