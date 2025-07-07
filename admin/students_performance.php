<?php
$title = "Student Performance";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="main">
					<div class="panel-container">
						<div class="panel">
							<div class="panel-body">
								<h4 class="text-center">View students performance</h4>
								<form method="POST" action="students_performance.php">
									<div class="row">
										<div class="col-lg-8 col-lg-offset-2">
											<input type="" name="admission_no" class="form-control" placeholder="Admission number" required><br>
											<div class="text-center"><button class="btn btn-info" name="view">View</button>
											</div>
										</div>

									</div>
								</form>
							</div>
							<div class="panel-body">
								<?php
								$return1 = $auth->Calender('term');
								$return2 = $auth->Calender('session');
								if (isset($_POST["view"])) {
									$admission_no = mysqli_real_escape_string($con, $_POST['admission_no']);
									$check = mysqli_query($con, "SELECT * FROM students where admission_no = '$admission_no'");
									$num = mysqli_num_rows($check);
									if ($num == 0) {
										echo "<p class='alert alert-danger'>admission number does not exist</p>";
									} else {
										$data = mysqli_fetch_array($check);
										$name = $data['lname'] . " " . $data['fname'];
										$class = $data['class'];
										$admission = $data['admission_no'];
								?>
										<div style="background-color: #FFF; padding: 5px; color: #666;">
											<div class="table-responsive">
												<table class="table">
													<tr>
														<th>Name:</th>
														<th><?php echo $name ?></th>

														<th>Admission no:</th>
														<th><?php echo $admission ?></th>

														<th>Class:</th>
														<th><?php echo $auth->select14('class', 'class', 'sn', $class) ?></th>
													</tr>
												</table>
												<h4 class="text-center">Current Result</h4>
												<table class="table table-bordered">
													<tr>
														<th>Subject</th>
														<th>CA1</th>
														<th>CA2</th>
														<th>CA TOTAL</th>
														<th>EXAM</th>
														<th>TOTAL</th>
														<!-- <th>LTC</th>
													<th>T2</th> -->
														<th>GRADE</th>
													</tr>
													<?php
													$run2 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by subject  ");

													while ($result2 = mysqli_fetch_array($run2)) {
														$codec = $result2['code'];
														$subject = $result2['subject'];




														$ca1 = $auth->CA($subject, $admission, $return2, $return1, 'CA1');
														$ca2 = $auth->CA($subject, $admission, $return2, $return1, 'CA2');
														$ca3 = $auth->CA($subject, $admission, $return2, $return1, 'ett');
														$catotal = $ca1 + $ca2;
														$max1 = $auth->select14('max', 'ca', 'code', 'CA1');
														$max2 = $auth->select14('max', 'ca', 'code', 'CA2');
														$maxt = $max1 + $max2;
														$half_ca = $maxt / 2;
														$ct = "#f30";
														if ($catotal >= $half_ca) {
															$ct = "#03f";
														}
														$total1 = $ca1 + $ca2 + $ca3;
														$last = 0;

														$x = $auth->Grade($catotal, $class, "total");
														$grade = $x['grade'];

														$c1 = $auth->Grade($ca1, $class, "CA1")['color'];
														$c2 = $auth->Grade($ca2, $class, "CA2")['color'];
														$c3 = $auth->Grade($ca3, $class, "ett")['color'];
														$c4 = $x['color'];
													?>
														<tr>
															<th><?php echo $auth->select14('title', 'subject', 'sn', $subject)  ?></th>
															<td style="color: <?php echo $c1 ?>"><?php echo $ca1 ?></td>
															<td style="color: <?php echo $c2 ?>"><?php echo $ca2 ?></td>
															<td style="color: <?php echo $ct ?>"><?php echo $catotal ?></td>
															<td style="color: <?php echo $c3 ?>"><?php echo $ca3 ?></td>
															<td style="color: <?php echo $c4 ?>"><?php echo $total1 ?></td>
															<td style="color: <?php echo $c4 ?>"><?php echo $grade ?></td>
														</tr>
													<?php
													}
													?>
												</table>
											</div>
										</div>
								<?php
									}
								}
								?>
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