<?php
$title = "Print Result";
include 'includes/head.php';
// error_reporting(0);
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
								$s2 = mysqli_query($con, "SELECT * FROM  calender ");
								$sh2 = mysqli_fetch_array($s2);
								$sn = $sh2['sn'];
								$return2 = $sh2['session'];
								$return1 = $sh2['current_term'];
								$school_name = $sh2['school_name'];
								if (isset($_GET['is'])) {
									$is = $_GET['is'];
									// $class = $_GET['class'];
									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
									$sh2 = mysqli_fetch_array($sl2);
									$class = $sh2['class'];
									$participant = $sh2['participant'];
									$subject = $sh2['title'];
								}
								?>
								<div class='thumbnail'>
									<h4 class="text-center">View Previous Results for <?= $subject ?>
										<?= $auth->select14('class', 'class', 'sn', $class) ?>
									</h4>
									<form method="POST">
										<div class="col-lg-6">
											<small>Select Sesssion</small>
											<select class="form-control" name="sessioon">
												<option value="">Select Session </option>
												<?php
												$old_res = mysqli_query($con, "SELECT session FROM result group by session");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$sessioon = $old_res2['session'];
													echo "<option value='$sessioon'>$sessioon</option>";
												}

												?>
											</select>
										</div>

										<div class="col-lg-6">
											<small>Select term</small>
											<select class="form-control" name="termm">
												<option value="">Select Term </option>
												<?php
												$old_res = mysqli_query($con, "SELECT term FROM result group by term");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$term = $old_res2['term'];
													$t = $auth->select14('term', 'term', 'sn', $term);
													echo "<option value='$term'>$t</option>";
												}

												?>
											</select>
											<br>
										</div>

										<p class="text-center"><button class="btn btn-success"
												name="view_res">View</button></p>
									</form>
								</div>
							</div>
							<div class="panel-body" id="contentx">
								<?php
								if (isset($_POST['view_res'])) {
									$se_session = $_POST['sessioon'];
									$se_term = $_POST['termm'];

									$return2 = $se_session;
									$return1 = $se_term;
								}
								?>
								<div
									style="background-color:#fff; color: #999; border:1px solid #D7D7D7; padding:10px; border-radius: 4px;">
									<div class="row">
										<div class="col-lg-1"><img src="<?= $auth->SiteLogo() ?>"
												style="width: 90px; height: 90px;"></div>

										<div class="col-lg-10">
											<h4 class="text-center" style="font-weight: bold;">
												<?php echo $auth->Web('name') ?>
											</h4>
											<p style="text-align: center; font-weight: bold;">
												<?= $auth->select14('class', 'class', 'sn', $class) ?> <?= $return2 ?>
												<?= $auth->select14('term', 'term', 'sn', $return1) ?> Result Sheet for
												<?= $auth->select14('title', 'subject', 'sn', $is) ?>
											</p>
										</div>
									</div>
									<br>
									<div class="table-responsive">
										<table class="table table-striped table-bordered">
											<tr>
												<th>SUBJECT</th>
												<th>CLASS</th>
												<th>SESSION</th>
												<th>TERM</th>
											</tr>
											<tr>
												<td><?php echo $subject ?></td>
												<td><?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>
												<td><?php echo $return2 ?></td>
												<td><?php echo $auth->select14('term', 'term', 'sn', $return1) ?></td>
											</tr>
										</table>
										<table id="class_data" class="table table-striped table-bordered">
											<thead>
												<tr>
													<th>Student</th>
													<?php
													$all_cas = [];
													$sql = mysqli_query($conn, "SELECT code,ca FROM ca WHERE status = 1 AND code !='ett'");
													while ($carow = mysqli_fetch_assoc($sql)) {
														array_push($all_cas, $carow['code']);
														?>
														<th><?= $carow['ca'] ?></th>
													<?php } ?>

													<?php
													if (count($all_cas) > 1) {
														?>
														<th>CA TOTAL</th>
													<?php } ?>
													<th>EXAM</th>
													<th>TOTAL</th>
													<th>GRADE</th>
													<th>POS <a
															href="position1.php?sbj=<?php echo $is ?>&class=<?php echo $class ?>&session=<?= $return2 ?>&term=<?= $return1 ?>"
															title="compute position" class="btn btn-sm"><span
																class="glyphicon glyphicon-edit"></span></a></th>
												</tr>
											</thead>
											<tbody>
												<?php
												$grade1 = [];
												$subject_type = $auth->select14('type', 'subject', 'sn', $is);
												if ($subject_type == "elective") {
													$pag = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$is' and session = '$return2' and class = '$class'");
												} else {
													$pag = mysqli_query($con, "SELECT * from students where class = '$class'");
												}

												while ($sqlxx = mysqli_fetch_array($pag)) {
													$studenty = $sqlxx['admission_no'];
													$sc = mysqli_query($con, "SELECT fname,lname from students where admission_no = '$studenty'");
													$st_name2 = mysqli_fetch_array($sc);
													$st_name = $st_name2['fname'] . " " . $st_name2['lname'];

													$catotal = $maxt = 0;
													foreach ($all_cas as $ca_code) {
														$catotal += $auth->CA($is, $studenty, $return2, $return1, $ca_code);
														$maxt += $auth->select14('max', 'ca', 'code', $ca_code);
													}
													$exam_score = $auth->CA($is, $studenty, $return2, $return1, 'ett');
													$maxt = $max1 + $max2;
													$half_ca = $maxt / 2;
													$ct = "#f30";
													if ($catotal >= $half_ca) {
														$ct = "#03f";
													}



													$total1 = $catotal + $exam_score;
													$last = 0;

													//check subject position
													$final = mysqli_query($con, "SELECT pos FROM subject_pos where student= '$studenty' and code ='$is' and session = '$return2' and term = '$return1' ");
													if (mysqli_num_rows($final) > 0) {
														$pos_x = mysqli_fetch_array($final);
														$pox_y = $pos_x['pos'];
													} else {
														$pox_y = "N/A";
													}
													$x = $auth->Grade($total1, $class, "total");
													$grade1[] = $grade = $x['grade'];

													$exam_color = $auth->Grade($exam_score, $class, "ett")['color'];
													$c4 = $x['color'];
													?>


													<tr>
														<td><?= "$st_name ($studenty)" ?></td>
														<?php

														foreach ($all_cas as $ca_code) {
															$ca_score = $auth->CA($is, $studenty, $return2, $return1, $ca_code);
															$ca_color = $auth->Grade($ca_score, $class, $ca_code)['color'];
															?>
															<td style="color: <?= $ca_color ?>"><?= $ca_score ?></td>
														<?php } ?>

														<?php

														if (count($all_cas) > 1) {
															?>
															<td style="color: <?= $ct ?>"><?= $catotal ?></td>

														<?php } ?>
														<td style="color: <?= $exam_color ?>"><?= $exam_score ?></td>
														<td style="color: <?= $c4 ?>"><?= $total1 ?></td>
														<td style="color: <?= $c4 ?>"><?= $grade ?></td>
														<td><?= $pox_y ?></td>
													</tr>

													<?php

												}
												?>
											</tbody>
										</table>
									</div>
									<hr>
									<div class="row">
										<div class="col-lg-6">
											<p>recorded by:</p>
											<small>name........................................................................</small>
											<small>signature & date
												..................................................................</small>
										</div>
										<div class="col-lg-6">
											<p>approved by:</p>
											<small>name
												..........................................................................</small>
											<small>signature & date
												.....................................................................</small>
										</div>
									</div>

									<p class="text-center"><br><button class="btn btn-info"
											onclick="generatePDF()">print result</button></p>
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
	<script type="text/javascript"
		src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>

	</html>
