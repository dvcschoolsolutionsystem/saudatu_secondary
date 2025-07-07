<?php
$title = "Result Upload";
include 'includes/head.php';
if (isset($_GET['resultid'])) {
	$is = $_GET['resultid'];
	// if ($auth->countall5('result_record', 'sn', $is, 'added_by', $admin_id) < 1) {
	// 	header('Location:subject.php');
	// 	exit;
	// }
	if ($auth->countall3('result_record', 'sn', $is) < 1) {
		header('Location:subject.php');
		exit;
	}
} else {
	header('Location:subject.php');
	exit;
}
$selected_arm = "all";
if (isset($_GET['selected_arm'])) {
	$selected_arm = $_GET['selected_arm'];
}
$init_url = "uploadresult.php?resultid=$is";
$base_url = "uploadresult.php?resultid=$is&selected_arm=$selected_arm";
// error_reporting(0);
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<!-- <script>
				window.onbeforeunload = function(e) {
					e = e || window.event;

					if (e) {
						e.returnValue = 'please ensure you click the upload button before leaving this page';
					}

					return 'please ensure you click the upload button before leaving this page';
				};
			</script> -->
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<div class="alert alert-danger">
									<a href="#" class="close" data-dismiss="alert">
										&times;
									</a>
									Please take note
									<ul>
										<li>Always click upload before leaving the page or closing the page </li>
										<li>Goodluck!</li>
									</ul>
								</div>
								<?php

								if (!isset($_GET['page'])) {
									$current_page = $page = 1;
								} else {
									$current_page = $page = $_GET['page'];
								}
								if (isset($_GET['resultid'])) {
									$resultid = $_GET['resultid'];
									$subject = $auth->select14('subject', 'result_record', 'sn', $resultid);
									$record_term = $auth->select14('term', 'result_record', 'sn', $resultid);
									$record_session = $auth->select14('session', 'result_record', 'sn', $resultid);
									$record_type = $auth->select14('type', 'result_record', 'sn', $resultid);
									$uniq = $auth->select14('uniq', 'result_record', 'sn', $resultid);
									$class = $auth->select14('class', 'subject', 'sn', $subject);

									$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$subject'");
									$sh2 = mysqli_fetch_array($sl2);
									$title=$subject_title = $sh2['title'];
									$participant = $sh2['participant'];
									$type2 = $sh2['type'];
									$subject_id = $sh2['sn'];
								}
								?>
								<h4><?= $auth->select14('class', 'class', 'sn', $class) ?> students taking
									<?php echo $title ?></h4>
								<?php
								if ($type2 == "elective") {
									$sl3 = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' ");
								} else {
									$sl3 = mysqli_query($con, "SELECT * from students where class = '$class'");
								}
								$num1 = mysqli_num_rows($sl3);
								?>
								<small>Total number of students:<?php echo $num1 ?></small>
							</div>
							<div class="panel-body">
								<div class="thumbnail">
									<h4 class="text-center">Upload the result from an external file</h4>
									<small>*select the file NB file must be in CSV format Download File format <a
											href="Result_upload_format.csv" target="_blank">Here</a></small>
									<form method="POST" enctype="multipart/form-data" id="upload_csv" type="csv">
										<input type="hidden" name="is" value="<?php echo $resultid ?>">
										<input type="file" name="file_result" accept=".csv" class="form-control">
										<br>
										<p class="text-center"><button type="submit" name="upload_file" id="upload"
												class="btn btn-success">Upload</button></p>
									</form>

									<div id="loaded2"></div>
								</div>
							</div>
							<div class="panel-body">
								<h4>Select Arm</h4>
								<a class="btn btn-<?= $selected_arm == 'all' ? 'primary' : 'secondary' ?>"
									href="<?= "$init_url&selected_arm=all&page=1" ?>">All Arms</a>
								<?php
								$sql = mysqli_query($conn, "SELECT arm FROM class_arm WHERE class_id = '$class' ORDER BY arm");
								while ($s_armrow = mysqli_fetch_array($sql)):
									$new_arm = $s_armrow['arm'];
									$farm_url = "$init_url&selected_arm=$new_arm&page=1";
									?>
									<a class="btn btn-<?= $selected_arm == $new_arm ? 'primary' : 'secondary' ?>"
										href="<?= $farm_url ?>"><?= $s_armrow['arm'] ?></a>
								<?php endwhile; ?>
								<center>
									<h4>Score sheet for <?= $title ?>,
										<?= $auth->select14('class', 'class', 'sn', $class) ?>,
										<?= $auth->select14('term', 'term', 'sn', $record_term) ?>,
										<?= $record_session ?> session</h4>
								</center>
								<div class="table-responsive">
									<table class="table table-bordered">
										<tr>
											<th>S/N</th>
											<th>Admission no</th>
											<th>Name</th>
											<?php
											$ca_array = [];
											$ca_query = mysqli_query($conn, "SELECT sn,ca,max,code FROM ca WHERE status = 1 ORDER BY sn,ca,max,code");
											while ($ca_row = mysqli_fetch_array($ca_query)) {
												$ca = $ca_row['ca'];
												$max = $ca_row['max'];
												$code = $ca_row['code'];
												$ca_array[$code] = $ca;
												?>
												<th><?= $ca ?> (Over <?= $max ?>)</th>
												<?php
											}
											?>
										</tr>
										<?php
										$is = $_GET['resultid'];
										$record_date = date('d-m-Y');
										$session = $auth->select14('session', 'result_record', 'sn', $resultid);
										$term = $auth->select14('term', 'result_record', 'sn', $resultid);

										$run5 = mysqli_query($con, "SELECT * FROM result_record where sn = '$resultid'");
										$return5 = mysqli_fetch_array($run5);
										$xsubject = $return5['subject'];
										$xtype = $return5['type'];
										$atype = $return5['type'];
										$xuniq = $return5['uniq'];
										$max_error = '';
										$total_added = 0;
										if (isset($_POST['upload'])) {
											$scores_arr = $_POST['score'];
											// print_r($scores);
											// exit;
											$students = $_POST['student'];

											// Loop through each student
											foreach ($scores_arr as $student => $scores) {
												// Loop through each CA score for the student
												foreach ($scores as $xtype => $score1) {
													if($score1==""){
														continue;
													}
													$aval = mysqli_query($con, "SELECT sn from result where student  = '$student' and resultid = '$resultid' and exam_type = '$xtype'");
													$num_record_check = mysqli_num_rows($aval);
													if ($num_record_check > 0) {
														$c_x = mysqli_fetch_array($aval);
														$sn = $c_x['sn'];
														$auth->update5('result', 'score', $score1, 'sn', $sn);
													} else {
														$max = $auth->select14('max', 'ca', 'code', $xtype);
														$exam_type_name = $auth->select14('ca', 'ca', 'code', $xtype);
														$arm = $auth->select14('arm', 'students', 'admission_no', $student);
														$msql = mysqli_query($con, "INSERT INTO  result (subject_title,max,resultid,exam_type,exam_type_name,score,date_created,subject,student,class,arm,set_by,term,session,uniqid) 
														VALUES('$subject_title','$max','$resultid','$xtype','$exam_type_name','$score1','$record_date','$xsubject','$student','$class','$arm','$admin_id','$term','$session','$xuniq')");
														if (!$msql) {
															echo $auth->error(mysqli_error($con));
														} else {
															$total_added++;
														}
													}
												}
											}
											echo $auth->success("Updated successfully.");
										}
										?>
										<form method="POST">
											<?php
											$limit = 100;
											// echo $atype;
											if ($type2 == "elective") {
												$pag1 = mysqli_query($con, "SELECT sn FROM elective_subject where subject_id = '$subject_id' and session = '$session'");
											} else {
												if ($selected_arm == "all") {
													$pag1 = mysqli_query($con, "SELECT sn from students where class = '$class' ");
												} else {
													$pag1 = mysqli_query($con, "SELECT sn from students where class = '$class' AND arm = '$selected_arm'");
												}
											}
											$num_of_row = mysqli_num_rows($pag1);
											$no_of_pages = ceil($num_of_row / $limit);
											$first_page = ($page - 1) * $limit;
											$serial = 0;
											if ($current_page > 0) {
												$serial = $limit * ($current_page - 1);
											}
											if ($type2 == "elective") {
												$pag = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and session = '$session' limit " . $first_page . ',' . $limit . "  ");
											} else {
												if ($selected_arm == "all") {
													$pag = mysqli_query($con, "SELECT * from students where class = '$class' limit " . $first_page . ',' . $limit . "  ");
												} else {
													$pag = mysqli_query($con, "SELECT * from students where class = '$class' AND arm = '$selected_arm' limit " . $first_page . ',' . $limit . "  ");
												}
												//limit ".$first_page.','. $limit. "
											}
											while ($sqlxx = mysqli_fetch_array($pag)) {
												$studenty = $sqlxx['admission_no'];
												// fetch students name from student table 
											
												$get_name = mysqli_query($con, "SELECT * FROM students where admission_no = '$studenty' order by admission_no asc ");
												while ($show_name = mysqli_fetch_array($get_name)) {
													$name_get = $show_name['lname'] . " " . $show_name['fname'];
													$display_admin = $show_name['admission_no'];
													// fetch score from result table
											
													$show_score = mysqli_query($con, "SELECT * FROM result where student  = '$studenty' and resultid = '$resultid'");
													$added = mysqli_num_rows($show_score);
													if ($added > 0) {
														$show_score2 = mysqli_fetch_array($show_score);
														$thescore = $show_score2['score'];
													} else {
														$thescore = '';
													}
													$serial++;
													?>
													<tr>
														<th><?php echo $serial ?></th>
														<th><?php echo $display_admin ?></th>
														<th><?php echo $name_get ?></th>
														
														<?php
															foreach ($ca_array as $exam_type => $ca) {
																$show_score = mysqli_query($con, "SELECT score FROM result where student  = '$studenty' and resultid = '$resultid' and exam_type = '$exam_type'");
																$added = mysqli_num_rows($show_score);
																if ($added > 0) {
																	$show_score2 = mysqli_fetch_array($show_score);
																	$score = $show_score2['score'];
																} else {
																	$score = '';
																}
																$x = $exam_type;
																$status = $auth->select14('status', 'result_query', 'result', $exam_type);
																$max = $auth->select14('max', 'ca', 'code', $exam_type);
																?>
															<td>
																<input <?= $status == 0 ? 'readonly' : '' ?> max="<?= $max ?>" type="text"
																	name="score[<?php echo $studenty; ?>][<?php echo $exam_type; ?>]" class="form-control"
																	value="<?php echo $score ?>">
															</td>
															<?php
															}
															?>
														<input type="hidden" name="student[]" value="<?php echo $studenty ?>">
													</tr>
													<?php
												}
											}
											?>

									</table>
								</div>
								<p class="text-center"><button class="btn btn-success" name="upload">Update</button></p>
								</form>
								<ul class="pagination">
									<?php
									for ($page = 1; $page <= $no_of_pages; $page++) {
										?>
										<li><a href="uploadresult.php?resultid=<?php echo $resultid ?>&page=<?php echo $page ?>&selected_arm=<?= $selected_arm ?>"
												class="<?= $page == $current_page ? 'bg-success text-white' : 'bg-white text-black' ?>"><?php echo $page ?></a>
										</li>
										<?php
									}
									?>
								</ul>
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
		$(document).ready(function () {
			$('#upload_csv').on("submit", function (e) {
				e.preventDefault(); //form will not submitted  
				$('#upload').html("uploading <img src='img/ajax-loader.gif' style='width:20px; height:20px;'>");
				$.ajax({
					url: "result_file_upload.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function (data) {
						console.log(data);
						$('#upload').html("Upload")
						$('#loaded2').html(data);
						$('#loaded').val("");

					}
				})
			});
		});
	</script>

	</html>