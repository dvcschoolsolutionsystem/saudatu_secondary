<?php
$title = "Create New Fee";
include 'includes/head.php';
error_reporting(0);
?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			?>
			<div class="content">
				<div class="col-sm-12 mb-5">
					<div class="content">

						<div class="report">
							<div class="panel-body">
								<?php
								include "includes/fee_nav.php"
								?>
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST['create'])) {
									extract($_POST);
									$error_msg = "";
									$session = $auth->Calender('session');
									$term = $auth->Calender('current_term');
									$snx = md5(uniqid());
									$ftitle = $title;
									if ($ftitle == "") {
										$error_msg = "Please enter a title";
									} elseif ($amount == "" || $amount < 1) {
										$error_msg = "Please enter a valid amount";
									} elseif ($participant == "") {
										$error_msg = "Please select participant";
									} else {
										$type = $participant;
										if ($participant == "individual" && $participant2 == "") {
											$error_msg = "Please enter student's admission number";
										} elseif ($participant == "individual" && $auth->countall3('students', 'admission_no', $participant2 !== 1) == "") {
											$error_msg = "Please enter a valid student's admission number";
										} elseif ($participant == "class" && $participant3 == "") {
											$error_msg = "Please select at least a class";
										} else {
											if ($participant == "individual") {
												$participant = $participant2;
											} elseif ($participant == "class") {
												$participant = implode(',', $participant3);
											}
										}
									}
									if ($error_msg == "") {
										$date = date("d-m-y");
										$sql = mysqli_query($con, "INSERT INTO fees(sn,title,amount,participant,dates,session,term,type)VALUES('$snx','$ftitle','$amount','$participant','$date','$session','$term','$type')");
										if (!$sql) {
											die(mysqli_error($con));
										} else {
											$fid = $con->insert_id;
											$auth->update5('fees', 'student_type', $student_type, 'code', $fid);
											$auth->update5('fees', 'payment_type', $payment_type, 'code', $fid);
											$auth->update5('fees', 'fee_duration', $fee_duration, 'code', $fid);
								?>
											<div class="alert alert-success ">
												<a href="#" class="close" data-dismiss="alert">
													&times;
												</a>
												Fees has been added successfully
											</div>
										<?php
										}
									} else { ?>
										<div class="alert alert-danger ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											<?= $error_msg ?>
										</div>
								<?php }
								}
								?>
								<form method="POST">
									<div class="row">
										<div class="col-md-6">
											<select name="title" value="<?= $title ?>" class=" form-control title1" required>
												<option value="">Select fees title</option>
												<?php
												$fee_query = mysqli_query($con, "SELECT * FROM fee_titles WHERE status = 1");
												while ($fee_res = mysqli_fetch_array($fee_query)) {
													$title = $fee_res['title'];
													echo "<option value='$title'>$title</option>";
												}

												?>
											</select>
										</div>
										<div class="col-md-6">
											<input type="number" name="amount" value="<?= $amount ?>" class="form-control" placeholder="amount" required>
											<small>note: the amount should not include comma eg not <strike>50,000</strike> but 50000 </small>
										</div>
										<div class="col-md-6">
											<label>Participant</label>
											<select id="mantu" value="<?= $participant ?>" class="form-control" name="participant" required>
												<option value="">Participant</option>
												<option value="all">ALL</option>
												<option value="individual" id="ind">Individual</option>
												<option value="class" id="by_class">BY class</option>
												<!-- <option value="boarding">Boarding Students</option>
												<option value="day">Day Students</option> -->
												<!-- <option value="department" id="Department">Department</option> -->
											</select>
										</div>
										<div class="col-md-6">
											<div class="options" id="clasms" style="display: none;">
												<label>Select Class</label>
												<select style="display:none" id="dates-field2" name="participant3[]" class="multiselect-ui form-control" multiple="multiple" class="form-control">
													<?php
													$class_query = mysqli_query($con, "SELECT * FROM class");
													while ($class_res = mysqli_fetch_array($class_query)) {
														$cla = $class_res['class'];
														$sn = $class_res['sn'];
														echo "<option value='$sn'>$cla</option>";
													}
													?>
												</select>
											</div>
											<div class="options departmentm" id="departmentm" style="display: none;">
												<br>
												<select name="participant4" class="form-control">
													<option value="">Select Department</option>
													<option value="science">Science</option>
													<option value="art">Art</option>
													<option value="commercial">Commercial</option>
												</select>
											</div>
											<label class="options std_ad_no" style="display: none;">Enter Admission no</label>
											<input type="" name="participant2" value="<?= $participant2 ?>" class="options std_ad_no form-control" id="oth" placeholder="Enter Admission no" style="display: none;">
										</div>
										<div class="more_conditions col-md-6">
											<label>Student Type:</label>
											<select name="student_type" class="form-control">
												<option value="returning">Returning Student</option>
												<option value="new">New Student</option>
											</select>
										</div>

										<div class="col-md-6">
											<label for="payment_type">Payment Type:</label>
											<select required class="form-control" name="payment_type">
												<option value="compulsory">Compulsory</option>
												<option value="optional">Optional</option>
											</select>
										</div>
										<div class="col-md-6">
											<label for="fee_duration">Fee Duration:</label>
											<select required class="form-control" name="fee_duration">
												<option value="onetime">One Time Payment</option>
												<option value="session">Per Session</option>
												<option value="term">Per Term</option>
											</select>
										</div>

									</div>
									<br>

									<div class="form-group">
										<p class="text-center"><button class="btn btn-primary" name="create">Create</button></p>
									</div>
								</form>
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

	<script type="text/javascript" src="multi/multi.js"></script>
	<script type="text/javascript">
		$(function() {
			$('.multiselect-ui').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,
			});
		});
	</script>
	<script type="text/javascript">
		$('#mantu').change(function() {
			$('.options').hide();
			$('.more_conditions').show();
			var pay = $('#mantu').val();
			if (pay == 'individual') {
				$('.std_ad_no').show();
				$('.more_conditions').hide();
			} else if (pay == 'class') {
				$('#clasms').show();
			} else if (pay == 'department') {
				$('#departmentm').show();
			} else if (pay == 'all') {
				$('.more_conditions').hide();
			}
		})
	</script>

</body>

</html>