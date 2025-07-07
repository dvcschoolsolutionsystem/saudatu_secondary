<?php
$title = "View Students";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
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
								$return2 = $auth->Calender('session');
								if (isset($_GET['is'])) {
									$is = $_GET['is'];
									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
									$sh2 = mysqli_fetch_array($sl2);
									$code = $sh2['code'];
									$participant = $sh2['participant'];
									$subject = $sh2['title'];
									$type = $sh2['type'];
									$sub_class = $sh2['class'];
									$subject_id = $sh2['sn'];
									$qx = mysqli_query($con, "SELECT * FROM calender ");
									$sh3 = mysqli_fetch_array($qx);
									$session = $sh3['session'];
									$term = $sh3['current_term'];
								}
								if ($type == "elective") {
									$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' AND session='$return2' ");
								} else {
									// if ($participant == "junior") {
									// 	$sl3 = mysqli_query($con, "SELECT * from students where class <= 3");
									// } else {
									// 	$sl3 = mysqli_query($con, "SELECT * from students where class > 3");
									// }
									$sl3 = mysqli_query($con, "SELECT * from students where class = '$sub_class'");
								}
								$num1 = mysqli_num_rows($sl3);
								?>
							</div>
							<div class="panel-body">
								<div style="border:1px solid #d7d7d7; border-radius: 4px; padding: 3px;">
									<div class="row">
										<div class="col-lg-1"><img src="<?= $auth->SiteLogo() ?>" style="width: 90px; height: 90px;"></div>

										<div class="col-lg-10">
											<h4 class="text-center" style="font-weight: bold;"><?= $auth->Web("name") ?></h4>
											<p style="text-align: center; font-weight: bold;">Subject Sheet</p>
										</div>

									</div>
									<br>
									<?php
									if ($has_arm == 1) {
									?>
										<a href="javascript:;" onclick="$('.arms').show()" class=" btn btn-default"> score sheet</a>
										<?php
										$sql = mysqli_query($conn, "SELECT arm FROM class_arm WHERE class_id = '$sub_class'");
										while ($row = mysqli_fetch_array($sql)) :
											$arm = $row['arm'];
										?>
											<a href="sheet.php?is=<?php echo $subject_id ?>&class=<?= $sub_class ?>&arm=<?= $arm ?>" style="display: none" class="arms btn btn-primary"><?= $row['arm'] ?></a>
										<?php
										endwhile;
										?>
									<?php } else { ?>
										<a href="sheet.php?is=<?php echo $subject_id ?>" class=" btn btn-default"> score sheet</a>
									<?php } ?>
									<!-- <a href="pro_arm2.php?is=<?php echo $subject_id ?>" class=" btn btn-default">
										attendance </a> -->
									<a href="sendnot.php?is=<?php echo $subject_id ?>" class="btn btn-default">Send notification</a><br><br>
									<!--<p><button class="btn" onclick="codespeedy()">Print Attendance Sheet</button></p>-->
									<div class="table-responsive">
										<table class="table table-bordered">
											<thead>
												<tr>
													<th>Subject</th>
													<th>Subject code</th>
													<th>class</th>
													<th>Teacher</th>
													<th>No. of students</th>
												</tr>
											</thead>
											<tr>
												<td><?php echo $subject ?></td>
												<td><?php echo $code ?></td>
												<td><?php echo $auth->select14('class', 'class', 'sn', $sub_class) ?></td>
												<td><?php echo $name1 ?></td>
												<td id="no_student"><?php echo $num1 ?></td>
											</tr>
										</table>
										<table id="student_data" class="datatable_tag table table-bordered table-striped">
											<thead>
												<tr>
													<th>S/N</th>
													<th>Admission no</th>
													<th>Students</th>
													<th>Class</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$seen_students = array();
												$serial_no = $serial_no2 = 0;
												if ($type == "elective") {
													$sli = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' AND session='$return2'");
													if (mysqli_num_rows($sli) > 0) {
														while ($show_us = mysqli_fetch_array($sli)) {
															$idm = $show_us['student_id'];
															$no = mysqli_num_rows($sli);

															$sqlx = mysqli_query($con, "SELECT * FROM students where admission_no = '$idm' ");
															if (mysqli_num_rows($sqlx) < 1) {
																continue;
															}
															$sqlxx = mysqli_fetch_array($sqlx);
															$admission = $sqlxx['admission_no'];

															if (in_array($admission, $seen_students)) {
																continue;
															} else {
																array_push($seen_students, $admission);
															}
															$class = $sqlxx['class'];
															$name = $sqlxx['fname'] . " " . $sqlxx['lname'];
															$serial_no++;
												?>
															<tr>
																<td><?php echo $serial_no ?></td>
																<td><?php echo $admission ?></td>
																<td><?php echo $name ?></td>
																<td><?php echo $auth->select14('class', 'class', 'sn', $class) . " " . $sqlxx['arm'] ?></td>
															</tr>
														<?php
														}
													}
												} else {
													// if ($participant == "junior") {
													// 	$sqlx = mysqli_query($con, "SELECT * from students where class <= 3");
													// } else {
													// 	$sqlx = mysqli_query($con, "SELECT * from students where class > 3");
													// }
													$sqlx = mysqli_query($con, "SELECT * from students where class = '$sub_class'");
													while ($sqlxx = mysqli_fetch_array($sqlx)) {
														$admission =  $sqlxx['admission_no'];
														$class = $sqlxx['class'];
														$name = $sqlxx['lname'] . " " . $sqlxx['fname'];
														$serial_no++;

														?>
														<tr>
															<td><?php echo $serial_no ?></td>
															<td><?php echo $admission ?></td>
															<td><?php echo $name ?></td>
															<td><?php echo $auth->select14('class', 'class', 'sn', $class) . " " . $sqlxx['arm']  ?></td>
														</tr>

												<?php
													}
												}
												?>
											</tbody>
										</table>
									</div>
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
		$(document).ready(function() {
			$("#no_student").html("<?= $serial_no ?>")
		})
	</script>

	</html>