<?php
$title = "Course Registration";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<?php
							$my_level = $level;
							$course_reg_checker = $auth->countall7('course_registration', 'matric_no', $matric_no, 'session', $current_session, 'semester', $current_semester);
							// Course reg
							if (isset($_POST['course_reg'])) {
								if ($course_reg_checker > 0) {
									$_SESSION['error_msg'] = "You have already registered courses for this semester";
									// header("location: course_reg.php");
								} else {
									$courses_arr = array();
									$load = 0;
									if (!empty($_POST['courses'])) {
										foreach ($_POST['courses'] as $course) {
											array_push($courses_arr, $course);
											$unit = $auth->select14('unit', 'course', 'code', $course);
											$load += $unit;
										}
									}
									$min_load = $auth->select18('min', 'max_loads', 'level', $my_level, 'semester', $current_semester, 'dept_id', $dept_id);
									$max_load = $auth->select18('max', 'max_loads', 'level', $my_level, 'semester', $current_semester, 'dept_id', $dept_id);
									if ($load > $max_load) {
										$err_msg = "Maximum load you can register this semester is $max_load units";
										$_SESSION['error_msg'] = $err_msg;
										// header("location: course_reg.php");
									} elseif ($load < $min_load) {
										$err_msg = "Minimum load you can register this semester is $min_load units";
										$_SESSION['error_msg'] = $err_msg;
										// header("location: course_reg.php");
									} else {
										$courses = json_encode($courses_arr);
										if (!empty($_POST['courses'])) {
											$created_at = date('Y-m-d H:i:s');
											foreach ($_POST['courses'] as $course) {
												$unit = $auth->select14('unit', 'course', 'code', $course);
												$sqlstr = "INSERT INTO course_registration (course_code,matric_no,session,semester,unit,created_at) VALUES ('$course','$matric_no','$current_session','$current_semester','$unit','$created_at')";
												$stmt = $conn->prepare($sqlstr);
												if ($stmt->execute()) {
													$_SESSION['success_msg'] = "Course form submitted successfully";
													// header("location: course_reg.php");
												}
											}
										}
									}
								}
								// print_r($courses);
								// exit();

							}
							?>
							<div class="rest">
								<div class="">
									<div id="contentx">

										<h4> </h4>
										<h4 class="text-center">Course form registration for <?php echo $return2 . " session" ?></h4>
										<?php
										if (isset($_SESSION['error_msg'])) {
											$msg = $_SESSION['error_msg'];
										?>
											<div class='alert alert-danger '>
												<a href='#' class=' close' data-dismiss='alert'>
													&times;
												</a>
												<center>
													<b><?= $msg ?></b>
												</center>
											</div>
										<?php } ?>

										<?php
										if (isset($_SESSION['success_msg'])) {
											$msg = $_SESSION['success_msg'];
										?>
											<div class='alert alert-success'>
												<a href='#' class=' close' data-dismiss='alert'>
													&times;
												</a>
												<center>
													<b><?= $msg ?></b>
												</center>
											</div>
										<?php } ?>


										<?php
										unset($_SESSION['error_msg']);
										unset($_SESSION['success_msg']);
										?>

										<div class="col-lg-6 col-sm-12">
											<div class="table-responsive table-box">
												<table class="fee_tables table table-bordered table-striped">
													<tr>
														<th colspan="2">Outstanding courses</th>
													</tr>
													<tr>
														<th>SN</th>
														<th>Course summary</th>
													</tr>
													<?php
													$course_reg_checker = $auth->countall7('course_registration', 'matric_no', $matric_no, 'session', $current_session, 'semester', $current_semester);
													$total = $serial = 0;
													$sqlstr = "SELECT * FROM result where matric_no = '$matric_no' and semester = '$current_semester' and score < 45 GROUP BY code HAVING COUNT(*) > 0 ORDER BY sn DESC";
													$stmt = $conn->prepare($sqlstr);
													$stmt->execute();
													$result = $stmt->get_result();
													while ($row = $result->fetch_assoc()) :
														extract($row);
														$serial++;
													?>
														<tr>
															<td><?= $serial ?></td>
															<td><?= $code . "[" . $unit . "u," . $score . "F]" ?></td>
														</tr>
													<?php endwhile; ?>
												</table>
											</div>
										</div>
										<div class="col-lg-6 col-sm-12">
											<div class="table-responsive table-box">
												<form method="POST">
													<table class="fee_tables table table-bordered table-striped">
														<tr>
															<th colspan="4">Proposed Courses</th>
														</tr>
														<tr style="padding: 2px;">
															<th>SN</th>
															<th>Course code</th>
															<th>Unit</th>
														</tr>
														<?php
														$total = $serial = 0;
														$sqlstr1 = "SELECT * FROM result where matric_no = '$matric_no' and semester = '$current_semester' and score < 45 GROUP BY code HAVING COUNT(*) > 0 ORDER BY sn DESC";
														$stmt1 = $conn->prepare($sqlstr1);
														$stmt1->execute();
														$result1 = $stmt1->get_result();
														while ($row1 = $result1->fetch_assoc()) :
															extract($row1);
															$serial++;
															$total += $unit;
														?>
															<tr>
																<td><?= $serial ?></td>
																<td><?= $code ?></td>
																<td><?= $unit ?> Units</td>
															</tr>
															<input style="display:none" type='checkbox' checked name='courses[]' value='<?= $code ?>'>
														<?php endwhile; ?>


														<?php
														$sqlstr = "SELECT * FROM dept_curriculum_courses where dept_id = '$dept_id' AND level = '$my_level' AND semester = '$current_semester'";
														$stmt = $conn->prepare($sqlstr);
														$stmt->execute();
														$result = $stmt->get_result();
														while ($row = $result->fetch_assoc()) :
															extract($row);
															$serial++;
															$code = $auth->select14("code", "course", "sn", $course_id);
															$unit = $auth->select14("unit", "course", "sn", $course_id);
															$total += $unit;
														?>
															<tr>
																<td><?= $serial ?></td>
																<td><?= $code ?></td>
																<td><?= $unit ?> Units</td>
															</tr>
															<input style="display:none" type='checkbox' checked name='courses[]' value='<?= $code ?>'>
														<?php endwhile; ?>
														<tr>
															<td></td>
															<td>Total Units</td>
															<td><?= $total ?> Units</td>
														</tr>
													</table>
													<?php
													$school_fee = $auth->select16('sn', 'fees', 'title', 'Tuition Fee', 'session', $current_session);
													if ($school_fee == 0 || $school_fee == "") {
														$x = 0; //School fee has not been created by the admin
													} else {
														if ($auth->countall5('paid_fees', 'fees_id', $school_fee, 'student', $matric_no) > 0) {
															$x = 1; //Paid school fees for d session
														} else {
															$x = 3; //Has not paid school fees for d session
														}
													}
													if ($course_reg_checker < 1) {
													?>
														<div class="col-lg-12">
															<p class="text-center">
																<?php
																if ($x == 0) { ?>
																	<button class="btn btn-danger" disabled></span> You can not submit course form at this time</button>
																<?php } ?>



																<?php
																if ($x == 1) { ?>
																	<button class="btn btn-success" name="course_reg"></span> Submit</button>
																<?php } ?>



																<?php
																if ($x == 3) { ?>
																	<small class="text-danger">
																		Your are yet to pay Tuition fee for this session
																	</small><br><br>
																	<a href="fees_choice.php?id=<?= $school_fee ?>">
																		<button type="button" class="btn btn-info"></span> Pay and Register</button>
																	</a>
																<?php } ?>


															</p>
														</div>
													<?php } else { ?>
														<div class="col-lg-12">
															<p class="text-center">
																<button class="btn btn-danger" type="button" disabled></span> Registered</button>
															</p>
														</div>
													<?php } ?>
												</form>
											</div>

										</div>
										<!-- <div class="col-lg-12">
								<p class="text-center">&copy <?php echo date("Y") ?> <?php echo $name ?></p>
							</div> -->
									</div>
									<!-- <div class="col-lg-12">
							<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
						</div> -->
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
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>
</body>

</html>