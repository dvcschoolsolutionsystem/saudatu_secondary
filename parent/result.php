<?php
$title = "Result";
include 'includes/head.php';
error_reporting(0);
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<!--This style is to transform the Subject into sentence case-->
			<style>
				.form-label {
					text-transform: lowercase;
				}

				.form-label:first-letter {
					text-transform: uppercase;
				}

				th {
					color: #555 !important;
				}
			</style>
			<div class="container-fluid main-container">

				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-heading" id="p_heading">
								<?php
								$users = $_SESSION['users'];
								$s1  = mysqli_query($con, "SELECT * FROM students where admission_no = '$my_admission_no'");
								$sh1 = mysqli_fetch_array($s1);
								$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
								$img = $sh1['picture'];
								$dobs = $sh1['dob'];
								$arm = $sh1['arm'];
								$department = $sh1['department'];

								function ageProcessor($bday = '')
								{
									$broken_pieces = explode('-', $bday);
									$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
									$now = date_create(date('Y-m-d H:i:s'));
									return date_diff($dob, $now)->format('%y');
								}
								if ($dobs == "" || $birthday == "0000-00-00") {
									$age = "N/A";
								} else {
									$ageget =  ageProcessor($dobs);
									$age = $ageget;
								}








								if ($img == '') {
									$img1 = 'passport/default.png';
								} else {
									$img1 = $img;
								}
								$class = $sh1['class'];
								$admission = $sh1['admission_no'];
								$s2  = mysqli_query($con, "SELECT * FROM  calender ");
								$sh2 = mysqli_fetch_array($s2);
								$sn = $sh2['sn'];
								$term_begins = $sh2['t_start'];
								$term_ends = $sh2['t_stop'];
								$nterm = $sh2['nterm'];
								$ttdays = $sh2['ttdays'];
								if (isset($_POST['view'])) {
									$return2 = $_POST['session'];
									$return1 = $_POST['term'];
								} else {
									$return2 = $sh2['session'];
									$return1 = $sh2['current_term'];
								}
								$att_get = mysqli_query($con, "SELECT * FROM daily_report where session = '$return2' AND term = '$return1' and admission_no = '$admission' ");
								$att_abs = mysqli_num_rows($att_get);
								$day_pre  = $ttdays - $att_abs;

								?>
							</div>
							<div class="panel-body">
								<input type="hidden" value="<?= $return2 ?>" id="c_sess">
								<input type="hidden" value="<?= $return1 ?>" id="c_term">
								<h4 class="text-center">View past result</h4>
								<div class="row">
									<form method="post">
										<div class="col-lg-6">

											<br>
											<select class="form-control" name="session" required>
												<option value="">Session</option>
												<?php
												$old_res = mysqli_query($con, "SELECT * FROM  result where student = '$admission'  GROUP BY session ");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$ses = $old_res2['session'];
													echo "<option  value='$ses'>$ses</option>";
												}
												?>
											</select>
										</div>
										<br>
										<div class="col-lg-6 col-sm-12">
											<select class="form-control" name="term" required>
												<option value="">Term</option>
												<?php
												$old_res = mysqli_query($con, "SELECT * FROM  result where student = '$admission'  GROUP BY term ");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$tt = $old_res2['term'];
													$t_name = $auth->select14('term', 'term', 'sn', $tt);
													echo "<option  value='$tt'>$t_name</option>";
												}
												?>
											</select>
											<br>
										</div>

										<p class="text-center"><button class="btn btn-success" name="view">VIEW</button></p>
									</form>
								</div>

							</div>
							<div class="panel-body">
								<br>
								<?php
								$tsum = $psum = 0;
								$dal = mysqli_query($con, "SELECT * FROM daily_report where admission_no = '$admission' ");
								$ret = mysqli_fetch_array($dal);
								$abs = $ret['report'];
								$query = mysqli_query($con, "SELECT * FROM fees WHERE session = '$return2' and term = '$return1' ");
								$total_mark_score = 0;
								while ($fetch2 = mysqli_fetch_array($query)) {
									$part = $fetch2['participant'];
									$code = $fetch2['code'];
									$list = explode(',', $part);
									$hay = array('all', $class, $admin_id);
									if (count(array_intersect($hay, $list)) > 0) {

										$code1 = $code;
									} else {

										$code1 = '';
									}
									$sl2 = mysqli_query($con, "SELECT SUM(amount) AS ttotal FROM fees where code = '$code1'  ");
									$num0 = mysqli_fetch_array($sl2);
									$tsum += $num0['ttotal'];
								}
								//echo $tsum."<br>";
								$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where student = '$admission'AND session = '$return2' AND term = '$return1' ");
								while ($num1 = mysqli_fetch_array($mis3)) {
									$psum += $num1['amount'];
								}
								//echo $psum."<br>";
								$sql1 = mysqli_query($con, "SELECT * FROM result_access");
								$sql2 = mysqli_fetch_array($sql1);
								$status = $sql2['status'];
								if ($status == 0) {
									echo "<p class='alert alert-danger'>result computation in progess ...</p>";
								} elseif ($psum < $tsum) {
									$fname = $auth->select14('fname', 'students', 'admission_no', $my_admission_no);
									echo "<p class='alert alert-danger'>$fname is yet to complete School fees payment</p>";
								} else {

								?>
									<div id="contentx">
										<div style="border:1px solid #d7d7d7; border-radius: 4px; padding:1px;">
											<div id="editor"></div>
											<div class="row">
												<div class="col-lg-12">
													<span>
														<img src="<?= $auth->SiteLogo() ?>" style="width: 70px; height: 70px; position:absolute; left: 100px; top: 30px;">
													</span>&nbsp &nbsp &nbsp
													<h3 class="text-center" style="font-weight: bold;"><?php echo $auth->Web('name') ?></h3>
													<p style="text-align: center; font-weight: bold; font-size:12px;"><?= $auth->Web('address') ?></p>

													<p style="text-align: center; font-weight: bold; font-size:14px;"><?php echo $auth->select14('term', 'term', 'sn', $return1); ?> Report Sheet</p>
													<p style="text-align: center; font-weight: bold; color:#1d3390; font-size: 14px; font-family: Script MT Bold;">
														<?php
														$class_detect = $auth->select14('type', 'class', 'sn', $class);
														if ($class_detect == "junior") {
															echo "JUNIOR SECONDARY SCHOOL";
														} else {
															echo "SENIOR SECONDARY SCHOOL";
														}
														?>
													</p>
												</div>
											</div>

											<br>

											<div class="table-responsive panel-1" style="font-size:12px; padding: 2px;">
												<table class="table">
													<tr>
														<th style='font-weight:bold;'>Name:&nbsp <?php echo $name1 ?></td>
														<th style='font-weight:bold;'>Class:&nbsp <?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>

														<th style='font-weight:bold;'>AGE:&nbsp <?php echo $age ?></td>
														<th style='font-weight:bold;'>Session:&nbsp <?php echo $return2 ?></td>
														<th style='font-weight:bold;'>Admission no:&nbsp <?php echo $admission ?></td>
													</tr>
												</table>
												<table class="table">
													<tr>

														<th style='font-weight:bold;'>ATTENDANCE:&nbsp <?php echo $day_pre . " out of " . $ttdays ?> </td>
														<th style='font-weight:bold;'>TERM BEGINS:&nbsp <?php echo $term_begins ?></td>

														<th style='font-weight:bold;'>TERM ENDS:&nbsp <?php echo $term_ends ?></td>
														<th style='font-weight:bold;'>NEXT TERM BEGINS: &nbsp <?php echo $nterm ?></th>
													</tr>
												</table>
											</div>
											<div class=" col-lg-9 col-sm-12 panel-1">
												<br>
												<div class="table-responsive">
													<table class="table table-bordered">
														<tr>
															<th>SUBJECTS</th>
															<th>CA1</th>
															<th>CA2</th>
															<th>CA TOTAL</th>
															<th>EXAM</th>
															<th>TOTAL</th>
															<!-- <th>LTC</th>
															<th>T2</th> -->
															<th>GRADE</th>
															<th>POS</th>
														</tr>

														<?php
														$ich = substr($class, 0, 3);
														$uman = $_SESSION['users2'];
														$run2 = mysqli_query($con, "SELECT * FROM result where student = '$uman' and session = '$return2' and term = '$return1' group by subject");

														while ($result2 = mysqli_fetch_array($run2)) {
															$subject = $result2['subject'];
															$m1 = mysqli_query($con, "SELECT * FROM result where student = '$uman' and session = '$return2' and term = '$return1' and subject = '$subject' and exam_type = 'CA1'  ");
															if (mysqli_num_rows($m1) > 0) {
																$ms1 = mysqli_fetch_array($m1);
																$ca1 = $ms1['score'];
															} else {
																$ca1 = 0;
															}

															// ca2

															$m2 = mysqli_query($con, "SELECT * FROM result where student = '$uman' and session = '$return2' and term = '$return1' and subject = '$subject' and exam_type = 'CA2'  ");
															if (mysqli_num_rows($m2) > 0) {
																$ms2 = mysqli_fetch_array($m2);
																$ca2 = $ms2['score'];
															} else {
																$ca2 = 0;
															}

															//exam

															$e1 = mysqli_query($con, "SELECT * FROM result where student = '$uman' and session = '$return2' and term = '$return1' and subject = '$subject' and exam_type = 'ett'  ");
															if (mysqli_num_rows($e1) > 0) {
																$e2 = mysqli_fetch_array($e1);
																$ett = $e2['score'];
															} else {
																$ett = 0;
															}

															//last
															// $last1 = mysqli_query($con, "SELECT * FROM result where student = '$uman' and session = '$return2' and term = '$return1' and subject = '$subject' and exam_type = 'last'  ");
															// $last2 = mysqli_fetch_array($last1);
															// $ltc = $last2['score'];
															$ltc = "";
															$total1 = $ca1 + $ca2;
															$total3 = $total1 + $ett;
															$final = mysqli_query($con, "SELECT * FROM subject_pos where student= '$admission' and code ='$subject' and session = '$return2' and term = '$return1' ");
															if (mysqli_num_rows($final) > 0) {
																$pos_x = mysqli_fetch_array($final);
																$pox_y = $pos_x['pos'];
															} else {
																$pox_y = "N/A";
															}

															if ($ltc == "") {
																$total2 = $total3;
															} else {
																$total2 = ceil(($total3 + $ltc) / 2);
															}
															$total_mark_score += $total2;
															if ($class_detect == "senior") {
																if ($total2 >= 75) {
																	$grade = "A1";
																} elseif ($total2 >= 70) {
																	$grade = "B2";
																} elseif ($total2 >= 65) {
																	$grade = "B3";
																} elseif ($total2 >= 60) {
																	$grade = "C4";
																} elseif ($total2 >= 55) {
																	$grade = "C5";
																} elseif ($total2 >= 50) {
																	$grade = "C6";
																} elseif ($total2 >= 45) {
																	$grade = "D7";
																} elseif ($total2 >= 40) {
																	$grade = "E8";
																} else {
																	$grade = "F9";
																}
															} else {
																if ($total2 >= 70) {
																	$grade = "A";
																} elseif ($total2 >= 60) {
																	$grade = "B";
																} elseif ($total2 >= 50) {
																	$grade = "C";
																} elseif ($total2 >= 45) {
																	$grade = "D";
																} elseif ($total2 >= 40) {
																	$grade = "E";
																} else {
																	$grade = "F";
																}
															}

															//ca1
															if ($ca1 < 10) {
																$color = "#f30";
															} else {
																$color = "#03f";
															}
															//ca2
															if ($ca2 < 10) {
																$color11 = "#f30";
															} else {
																$color11 = "#03f";
															}
															// ca total
															if ($total1 < 20) {
																$color2 = "#f30";
															} else {
																$color2 = "#03f";
															}
															//exam
															if ($ett < 30) {
																$color3 = "#f30";
															} else {
																$color3 = "#03f";
															}
															//gross total
															if ($total2 < 50) {
																$color4 = "#f30";
															} else {
																$color4 = "#03f";
															}
															//net total
															if ($total3 < 50) {
																$color5 = "#f30";
															} else {
																$color5 = "#03f";
															}
															//last
															if ($ltc < 50) {
																$color6 = "#f30";
															} else {
																$color6 = "#03f";
															}
															if ($total2 >= 70) {
																$pre = "Excellent";
															} elseif ($total2 >= 60) {
																$pre = "Good";
															} elseif ($total2 >= 50) {
																$pre = "Average ";
															} elseif ($total2 >= 40) {
																$pre = "fair ";
															} else {
																$pre = " very poor ";
															}
														?>

															<tr>
																<th style="text-transform: capitalize; font-size:12px;"><?php echo $auth->select14('title', 'subject', 'sn', $subject) ?></th>
																<td style="color:<?php echo $color ?>"><?php echo $ca1 ?> </td>
																<td style="color:<?php echo $color11 ?>"><?php echo $ca2 ?></td>
																<td style=" color: <?php echo $color2 ?>"><?php echo $total1 ?></td>
																<td style="color: <?php echo $color3 ?>"><?php echo $ett ?></td>
																<!-- <td style="color: <?php echo $color5 ?>"><?php echo $total3 ?></td> -->
																<td style="color: <?php echo $color4 ?>"><?php echo $total2 ?> </td>
																<td style="color: <?php echo $color4 ?>"><?php echo $grade ?></td>
																<td style="color: <?php echo $color4 ?>"><?php echo $pox_y ?></td>



															</tr>
														<?php
														}
														$sub = mysqli_query($con, "SELECT * from subject where participant = '$class_detect' and type = 'compulsory'");
														$number_of_c_subjects = mysqli_num_rows($sub);
														$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admin_id'");
														$number_of_e_subjects = mysqli_num_rows($el_show);
														$total_subjects = $number_of_e_subjects + $number_of_c_subjects;
														$total_mark = $total_subjects * 100;
														// $total_mark_score;
														?>
														<tr>
															<th style="text-transform: capitalize; font-size:14px;"><b>TOTAL</b></th>
															<td></td>
															<td></td>
															<td></td>
															<td></td>
															<td><?php echo $total_mark_score ?></td>

															<td></td>
															<td></td>

														</tr>
													</table>

												</div>
												<?php
												$sub = mysqli_query($con, "SELECT * from subject where participant = '$class_detect' and type = 'compulsory'");
												$number_of_c_subjects = mysqli_num_rows($sub);
												$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission' and session = '$return2'");
												$number_of_e_subjects = mysqli_num_rows($el_show);
												$total_subjects = $number_of_e_subjects + $number_of_c_subjects;
												$total_mark = $total_subjects * 100;
												// $total_mark_score;
												$percentage = round(($total_mark_score / $total_mark) * 100, 1);
												$pos = mysqli_query($con, "SELECT * FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
												$position = mysqli_fetch_array($pos);
												$post = $position['position'];
												$st_no = mysqli_query($con, "SELECT * FROM  students where class = '$class'");
												$no = mysqli_num_rows($st_no);
												if ($percentage > 40) {
													$promotion_status = "PROMOTED";
												} else {
													$promotion_status = "TO REPEAT";
												}
												?>
												<div class="thumbnail">
													<?php

													$extral2 = mysqli_query($con, "SELECT * FROM extral_score where student_id = '$admission' and session = '$return2' and term = '$return1' and  activity = 'class teachers remarks' ");
													$extral_show = mysqli_fetch_array($extral2);

													$activity = $extral_show['activity'];
													$score = $extral_show['score'];

													echo "<p  style='font-weight:bold; text-transform:capitalize;'> $activity: <span style='border-bottom:1px dotted #999; font-weight:normal !important;'>$score</span></p>";

													?>
												</div>
											</div>
											<div class="col-lg-3 col-md-12 col-sm-12 panel-1">
												<br>
												<table class="table table-bordered">
													<tr>
														<th>SkillS</th>
														<th>Rating</th>
													</tr>

													<?php
													$extral = mysqli_query($con, "SELECT * FROM extral_score where student_id = '$admission' and session = '$return2' and term = '$return1' and  activity != 'class teachers remarks' and  activity != 'Principals Remark' ");
													while ($extral_show = mysqli_fetch_array($extral)) {
														$activity = $extral_show['activity'];
														$ex_score = $extral_show['score'];
													?>
														<tr>
															<th><span style='font-size:12px;'><?php echo $activity ?></span></th>
															<td><?php echo $ex_score ?></td>
														</tr>
													<?php
													}
													?>
												</table>
												<div class='thumbnail'>
													<table class="table table-bordered table-striped">
														<tr>
															<th>Overall Percentage: <?php echo $percentage . "%" ?></th>
														</tr>
														<tr>
															<th>Position: <?php echo $post . " out of " . $no ?></th>
														</tr>
														<tr>
															<th><?php if ($return1 == 3) {

																	echo "<span class='' style='padding:5px' id='stamp'>Promotion Status: <span style='text-transform:uppercase; font-weight:bold;'>$promotion_status</span></span>";
																} ?>

															</th>
														</tr>
													</table>

													<p class="text-center"><span style='border-bottom:1px dotted #000;'>&nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp</span><br>Principal's Signature <br></p>
												</div>
												<p style="font-size: 10px;">&copy<?php echo date("Y") ?> <?php echo $name ?></p>
											</div>
										<?php
									}
										?>
										</div>
									</div>
									<div class="col-lg-12">
										<p class="text-center"><br><a class="btn btn-info" href="javascript:;" onclick="PrintRes('<?= $admission ?>')"><span class="glyphicon glyphicon-print"></span> Print Result</a></p>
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
	<script type="text/javascript">
		function PrintRes(std) {
			var c_sess = $("#c_sess").val();
			var c_term = $("#c_term").val();
			var link = "bulk_result.php?student=" + std + "&c_term=" + c_term + "&c_sess=" + c_sess;
			location.href = link;
		}

		function generatePDF() {
			const element = document.getElementById("contentx");
			var opt = {
				margin: 0.5,
				filename: "<?php echo $name1 . ' ' . $return2 . ' ' . $return1 ?>",
				image: {
					type: 'jpeg',
					quality: 100
				},
				html2canvas: {
					scale: 4
				},
			}

			html2pdf()
				.set(opt)
				.from(element)
				.save();
		}
	</script>
</body>

</html>