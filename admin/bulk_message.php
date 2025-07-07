<?php
$title = "Bulk Message";
include 'includes/head.php';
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
						<div class="panel-body">
							<h4>Send SMS to Stake Holders</h4>
							<?php
							if (isset($_GET['event_id'])) {
								$event_id = $_GET['event_id'];
								$event_query = mysqli_query($con, "SELECT * FROM event where sn = '$event_id' ");
								$event_result = mysqli_fetch_array($event_query);
								$event = $event_result['event'];
								$date = $event_result['date'];
								$time = $event_result['time'];
								$venue = $event_result['venue'];

								$msg = "Please be reminded of the $event event.\nDate: $date. \nTime: $time \nVenue: $venue \nThanks";
							} else {
								$event = '';
								$msg = '';
							}
							?>
							<?php
							if (isset($_GET['msg'])) {
								echo $_GET['msg'];
								if ($_GET['msg'] == "sus") {
									echo "<p class='alert alert-success'>Message sent</p>";
								} else {
									echo "<p class='alert alert-danger'>Error in sending message</p>";
								}
							}
							?>
							<form method="POST" action="sms_send.php">
								<div class="form-group">
									<label for="receipient">Receipient</label>
									<select id="receipient" name="receipient" class="form-control receipient_sms" required>
										<option value="" selected>Select</option>
										<option id="parents">parents</option>
										<option value="staff" id="staff">Staff</option>
										<option value="students" class="students">Students</option>
										<option value="manual" id="manual">Manual input</option>
									</select>
								</div>
								<div class="all_sms_rec form-group" id="oth" style="display: none;">
									<label>Select category of students</label>
									<select class="form-control" name="students">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
										<?php
										$class_query = mysqli_query($con, "SELECT * FROM class");
										while ($class_res = mysqli_fetch_array($class_query)) {
											$cla = $class_res['class'];
											$cla_sn = $class_res['sn'];
											echo "<option value='$cla_sn'>$cla</option>";
										}
										?>


									</select>
								</div>

								<div class="all_sms_rec form-group" id="parents-input" style="display: none;">
									<label>Select category of parents</label>
									<select class="form-control" name="parents">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
										<?php
										$class_query = mysqli_query($con, "SELECT * FROM class");
										while ($class_res = mysqli_fetch_array($class_query)) {
											$cla = $class_res['class'];
											$cla_sn = $class_res['sn'];
											echo "<option value='$cla_sn'>$cla</option>";
										}
										?>


									</select>
								</div>
								<div class="all_sms_rec form-group" id="staff-input" style="display: none;">
									<label>Select category of staff</label>
									<select class="form-control" name="staff">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
										<!-- <option value="admin">Admin</option> -->
										<?php
										$dept_q = mysqli_query($con, "SELECT * FROM department");
										while ($dept_res = mysqli_fetch_array($dept_q)) {
											$department = $dept_res['department'];
											$sn = $dept_res['sn'];
											echo "<option value='$sn'>$department</option>";
										}
										?>


									</select>
								</div>

								<div class="all_sms_rec form-group" id="man-input" style="display: none;">
									<input type="" class="form-control" name="manual_input" placeholder="inpuut all number seperated by a comma eg, 08033445533,08098765432">
								</div>

								<div class="form-group">
									<input type="" name="title" value="<?php echo $event ?>" class="form-control" placeholder="Message title" required>
								</div>
								<div class="form-group">
									<textarea class="form-control" name="body" placeholder="message body" required><?php echo $msg ?></textarea>
								</div>
								<p class="text-center"><button type="submit" name="send" class="btn btn-success">Send</button></p>
							</form>
						</div>
						<div class="panel-body">
							<h4>Send Bulk Email</h4>
							<form method="POST" action="email_send.php">
								<div class="form-group">
									<label for="receipient">Receipient</label>
									<select id="res_email" name="receipient" class="form-control" required>
										<option value="" selected>Select</option>
										<option value="parents" id="parents1">parents</option>
										<option value="staff" id="staff1">Staff</option>
										<option value="students" class="students1">Students</option>
										<option value="manual" id="manual1">Manual input</option>
									</select>
								</div>
								<div class="all_email_rec form-group" id="oth1" style="display: none;">
									<label>Select category of students</label>
									<select class="form-control" name="students">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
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

								<div class="all_email_rec form-group" id="parents-input1" style="display: none;">
									<label>Select category of parents</label>
									<select class="form-control" name="parents">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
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
								<div class="all_email_rec form-group" id="staff-input1" style="display: none;">
									<label>Select category of staff</label>
									<select class="form-control" name="staff">
										<option value="" selected>Select</option>
										<option value="ALL">ALL </option>
										<?php
										$dept_q = mysqli_query($con, "SELECT * FROM department");
										while ($dept_res = mysqli_fetch_array($dept_q)) {
											$department = $dept_res['department'];
											$sn = $dept_res['sn'];
											echo "<option value='$sn'>$department</option>";
										}
										?>


									</select>
								</div>
								<div class="all_email_rec form-group" id="man-input1" style="display: none;">
									<input type="" class="form-control" name="manual_input" placeholder="inpuut all emails seperated by a comma eg, a@gmail.com,b@yahoo.com">
								</div>



								<div class="form-group">
									<input type="" name="title" value="<?php echo $event ?>" class="form-control" placeholder="Message title" required>
								</div>
								<div class="form-group">
									<textarea class="form-control" name="body" placeholder="message body" required><?php echo $msg ?></textarea>
								</div>
								<p class="text-center"><button type="submit" name="send" class="btn btn-success">Send</button></p>
							</form>
						</div>
					</div>
				</div>
			</div>


		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>

	<script type="text/javascript">
		$('.receipient_sms').change(function() {
			$(".all_sms_rec").hide();
			var res_sms = $(this).val();
			if (res_sms == 'students') {
				$('#oth').show();
			} else if (res_sms == "manual") {
				$('#man-input').show();
			} else if (res_sms == "parents") {
				$('#parents-input').show();

			} else if (res_sms == "staff") {
				$('#staff-input').show();
			}

		})
	</script>

	<script type="text/javascript">
		$('#res_email').change(function() {
			$(".all_email_rec").hide();
			var res_email = $(this).val();
			if (res_email == 'students') {
				$('#oth1').show();
			} else if (res_email == 'parents') {
				$('#parents-input1').show();

			} else if (res_email == 'staff') {
				$('#staff-input1').show();
			} else if (res_email == "manual") {
				$('#man-input1').show();
			}
		})
	</script>
</body>

</html>