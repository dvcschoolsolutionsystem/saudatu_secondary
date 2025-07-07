<?php
$title = "Vet Result";
include 'includes/head.php';
// error_reporting(0);
if (isset($_GET['is']) && isset($_GET['class'])) {
	$is = $_GET['is'];
	// $user = $_SESSION['users2'];
	// $me = $auth->select14('sn', 'staff', 'employee', $user);
	// if ($auth->countall5('subject', 'sn', $is, 'teacher', $me) < 1) {
	// 	header('Location:subject.php');
	// 	exit;
	// }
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
								$s2  = mysqli_query($con, "SELECT * FROM  calender ");
								$sh2 = mysqli_fetch_array($s2);
								$sn = $sh2['sn'];
								$return2 = $sh2['session'];
								$return1 = $sh2['current_term'];
								$school_name = $sh2['school_name'];
								if (isset($_GET['is'])) {
									$is = $_GET['is'];
									$class = $_GET['class'];
									$return2 = $_GET['sessioon'];
									$return1 = $_GET['termm'];
									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
									$sh2 = mysqli_fetch_array($sl2);
									$participant = $sh2['participant'];
									$subject = $sh2['title'];
								}
								?>
								<div class='thumbnail'>
									<h4 class="text-center">View Previous Results for <?= $subject ?> <?= $auth->select14('class', 'class', 'sn', $class) ?></h4>
									<form method="POST">
										<div class="col-lg-6">
											<small>Select Sesssion</small>
											<select class="form-control" name="sessioon">
												<option value="">Select Session </option>
												<?php
												$old_res = mysqli_query($con, "SELECT * FROM result group by session");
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
												$old_res = mysqli_query($con, "SELECT * FROM result group by term");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$term = $old_res2['term'];
													$t = $auth->select14('term', 'term', 'sn', $term);
													echo "<option value='$term'>$t</option>";
												}

												?>
											</select>
											<br>
										</div>

										<p class="text-center"><button class="btn btn-success" name="view_res">View</button></p>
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
								<div style="background-color:#fff; color: #999; border:1px solid #D7D7D7; padding:10px; border-radius: 4px;">
									<div class="row">
										<div class="col-lg-1"><img src="<?= $auth->SiteLogo() ?>" style="width: 90px; height: 90px;"></div>

										<div class="col-lg-10">
											<h4 class="text-center" style="font-weight: bold;"><?php echo $auth->Web('name') ?></h4>
											<p style="text-align: center; font-weight: bold;"><?= $auth->select14('class', 'class', 'sn', $class) ?> <?= $return2 ?> <?= $auth->select14('term', 'term', 'sn', $return1) ?> Result Sheet for <?= $auth->select14('title', 'subject', 'sn', $is) ?></p>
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
												<td><?php echo $auth->select14('term', 'term', 'sn', $return1)  ?></td>
											</tr>
										</table>
										<table id="class_data" class="table table-striped table-bordered">
											<thead>
												<tr>
													<th>Student</th>
													<th>CA1</th>
													<th>CA2</th>
													<th>CA TOTAL</th>
													<th>EXAM</th>
													<th>TOTAL</th>
													<!-- <th>LTC</th>
													<th>T2</th> -->
													<th>GRADE</th>
													<th>POS <a href="position1.php?sbj=<?php echo $is ?>&class=<?php echo $class ?>&session=<?= $return2 ?>&term=<?= $return1 ?>" title="compute position" class="btn btn-sm"><span class="glyphicon glyphicon-edit"></span></a></th>
												</tr>
											</thead>
											<tbody>
												<?php
												$grade1 = array();
												$subject_type = $auth->select14('type', 'subject', 'sn', $is);
												if ($subject_type == "elective") {
													$pag = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$is' and session = '$return2' and class = '$class'");
												} else {
													$pag = mysqli_query($con, "SELECT * from students where class = '$class'");
												}

												while ($sqlxx = mysqli_fetch_array($pag)) {
													$studenty =  $sqlxx['admission_no'];
													$sc = mysqli_query($con, "SELECT fname,lname from students where admission_no = '$studenty'");
													$st_name2 = mysqli_fetch_array($sc);
													$st_name = $st_name2['fname'] . " " . $st_name2['lname'];

													$ca1 = $auth->CA($is, $studenty, $return2, $return1, 'CA1');
													$ca2 = $auth->CA($is, $studenty, $return2, $return1, 'CA2');
													$ca3 = $auth->CA($is, $studenty, $return2, $return1, 'ett');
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

													//check subject position
													$final = mysqli_query($con, "SELECT * FROM subject_pos where student= '$studenty' and code ='$is' and session = '$return2' and term = '$return1' ");
													if (mysqli_num_rows($final) > 0) {
														$pos_x = mysqli_fetch_array($final);
														$pox_y = $pos_x['pos'];
													} else {
														$pox_y = "N/A";
													}
													$x = $auth->Grade($total1, $class, "total");
													$grade1[] = $grade = $x['grade'];

													$c1 = $auth->Grade($ca1, $class, "CA1")['color'];
													$c2 = $auth->Grade($ca2, $class, "CA2")['color'];
													$c3 = $auth->Grade($ca3, $class, "ett")['color'];
													$c4 = $x['color'];
												?>


													<tr>
														<td><?php echo "$st_name ($studenty)" ?></td>
														<td style="color: <?php echo $c1 ?>"><?php echo $ca1 ?></td>
														<td style="color: <?php echo $c2 ?>"><?php echo $ca2 ?></td>
														<td style="color: <?php echo $ct ?>"><?php echo $catotal ?></td>
														<td style="color: <?php echo $c3 ?>"><?php echo $ca3 ?></td>
														<td style="color: <?php echo $c4 ?>"><?php echo $total1 ?></td>
														<td style="color: <?php echo $c4 ?>"><?php echo $grade ?></td>
														<td><?php echo $pox_y ?></td>
													</tr>

												<?php

												}
												?>
											</tbody>
										</table>
									</div>
									<hr>
									<h4 class="text-center">Result Summary</h4>
									<div class="row">
										<div class="col-lg-12">
											<?php
											$ss = array_count_values($grade1);
											$type = $auth->select14('type', 'class', 'sn', $class);
											if ($type == "junior") {
												if (empty($ss['A'])) {
													$ss1  = "0";
												} else {
													$ss1 = $ss['A'];
												}
												if (empty($ss['B'])) {
													$ss2  = "0";
												} else {
													$ss2 = $ss['B'];
												}
												if (empty($ss['C'])) {
													$ss3  = "0";
												} else {
													$ss3 = $ss['C'];
												}
												if (empty($ss['D'])) {
													$ss4  = "0";
												} else {
													$ss4 = $ss['D'];
												}
												if (empty($ss['E'])) {
													$ss5  = "0";
												} else {
													$ss5 = $ss['E'];
												}
												if (empty($ss['F'])) {
													$ss6  = "0";
												} else {
													$ss6 = $ss['F'];
												}
												echo "<table class='table table-bordered table-striped'>
								<tr><th>Grades </th>
								<th>No of students</th>
								</tr>
								<tr>
									<td>A</td><td>$ss1</td>
								</tr>
								<tr>
									<td>B</td><td>$ss2</td>
								</tr>
								<tr>
									<td>C</td><td>$ss3</td>
								</tr>
								<tr>
									<td>D</td><td>$ss4</td>
								</tr>
								<tr>
									<td>E</td><td>$ss5</td>
								</tr>
								<tr>
									<td>F</td><td>$ss6</td>
								</tr>

								</table>";
											} else {

												if (empty($ss['A1'])) {
													$ss1  = "0";
												} else {
													$ss1 = $ss['A1'];
												}
												if (empty($ss['B2'])) {
													$ss2  = "0";
												} else {
													$ss2 = $ss['B2'];
												}
												if (empty($ss['B3'])) {
													$ss3  = "0";
												} else {
													$ss3 = $ss['B3'];
												}
												if (empty($ss['C4'])) {
													$ss4  = "0";
												} else {
													$ss4 = $ss['C4'];
												}
												if (empty($ss['C5'])) {
													$ss5  = "0";
												} else {
													$ss5 = $ss['C5'];
												}
												if (empty($ss['C6'])) {
													$ss6  = "0";
												} else {
													$ss6 = $ss['C6'];
												}
												if (empty($ss['D7'])) {
													$ss7  = "0";
												} else {
													$ss7 = $ss['D7'];
												}
												if (empty($ss['E8'])) {
													$ss8  = "0";
												} else {
													$ss8 = $ss['E8'];
												}
												if (empty($ss['F9'])) {
													$ss9  = "0";
												} else {
													$ss9 = $ss['F9'];
												}
												echo "<table class='table table-bordered table-striped'>
								<tr><th>Grades </th>
								<th>No of students</th>
								</tr>
								<tr>
									<td>A1</td><td>$ss1</td>
								</tr>
								<tr>
									<td>B2</td><td>$ss2</td>
								</tr>
								<tr>
									<td>B3</td><td>$ss3</td>
								</tr>
								<tr>
									<td>C4</td><td>$ss4</td>
								</tr>
								<tr>
									<td>C5</td><td>$ss5</td>
								</tr>
								<tr>
									<td>C6</td><td>$ss6</td>
								</tr>
								<tr>
									<td>D7</td><td>$ss7</td>
								</tr>
								<tr>
									<td>E8</td><td>$ss8</td>
								</tr>
								<tr>
									<td>F9</td><td>$ss9</td>
								</tr></table>";
											}
											?>
										</div>

									</div>
									<div class="row">
										<div class="col-lg-6">
											<p>recorded by:</p>
											<small>name........................................................................</small>
											<small>signature & date ..................................................................</small>
										</div>
										<div class="col-lg-6">
											<p>approved by:</p>
											<small>name ..........................................................................</small>
											<small>signature & date .....................................................................</small>
										</div>
									</div>

									<p class="text-center"><br><button class="btn btn-info" onclick="generatePDF()">print result</button></p>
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

	</html>