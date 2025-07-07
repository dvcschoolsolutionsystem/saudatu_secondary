<?php
$title = "Attendance";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<?php
							$users = $_SESSION['users'];
							$s1 = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
							$sh1 = mysqli_fetch_array($s1);
							$my_sn = $sh1['sn'];
							$employee = $sh1['employee'];
							?>
							<div class="panel-body">
								<?php

								$today = date('Y-m-d');

								if ($has_arm == 0) {
									$check_query = mysqli_query($con, "SELECT * FROM class where coordinator = '$my_sn'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['sn'];
										$class_name = $data['class'];
										// $arm = $data['arm'];
										$arm = "";
										echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
						            	<p class='text-center'>
									 	<a href='prev_attendance.php' class='btn btn-danger'>Previous Attendance</a></p>";
									}
								} else {

									$check_query = mysqli_query($con, "SELECT * FROM class_arm where teacher = '$employee'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['class_id'];
										$class_name = $data['class'];
										$arm = $data['arm'];
										echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
						            	<p class='text-center'>
									 	<a href='prev_attendance.php' class='btn btn-danger'>Previous Attendance</a></p>";
									}
								}
								?>
								<?php
								$show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class = '$class' ");
								$num = mysqli_num_rows($show_students);
								echo "<p class='text-center'>STUDENTS in $class_name $arm<br> $num students in total</p>";
								?>
								<h4 class="text-center"> Attendance Sheet for Today <?php echo date('l, d F, Y') ?></h4>

								<div class="table-responsive">
									<br>
									<table id="attendance_data" class="datatable_tag table table-bordered">
										<thead>
											<tr>
												<th>Admission no</th>
												<th>First name</th>
												<th>Last name</th>
												<th>Morning</th>
												<th>Afternoon</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($show_it = mysqli_fetch_array($show_students)) {
												$fname = $show_it['fname'];
												$lname = $show_it['lname'];
												$admin = $show_it['admission_no'];



												$report_check = mysqli_query($conn, "SELECT morning,evening FROM daily_report where admission_no = '$admin ' and date = '$today'");
												if (mysqli_num_rows($report_check) > 0) {
													$rrow = mysqli_fetch_array($report_check);
													$m = $rrow['morning'];
													$e = $rrow['evening'];
												} else {
													$m = $e = 0;
												}




												?>
												<tr>
													<td><?php echo $admin ?></td>
													<td><?php echo $fname ?></td>
													<td><?php echo $lname ?></td>


													<td>
														<center>
															<input <?= $m == 1 ? 'checked' : '' ?>
																data-admission_no="<?= $admin ?>" data-date="<?= $today ?>" data-day="morning"
																onchange="MarkAttendance(this)" type="checkbox">
														</center>
													</td>

													<td>
														<center>
															<input <?= $e == 1 ? 'checked' : '' ?>
																data-admission_no="<?= $admin ?>" data-date="<?= $today ?>" data-day="evening"
																onchange="MarkAttendance(this)" type="checkbox">
														</center>
													</td>

												</tr>
												<?php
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
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>
	<script>
		function MarkAttendance(el) {
			let $checkbox = $(el);
			let admission_no = $checkbox.data('admission_no');
			let date = $checkbox.data('date');
			let day = $checkbox.data('day');
			let isChecked = $checkbox.is(':checked');

			// console.log('Admission No:', admission_no);
			// console.log('Day:', day);
			// console.log('Checked:', isChecked);
			var sta = 1;
			if (isChecked == false) {
				var sta = 0;
			}

			var formData = "key=MarkAttendance&day=" + day + "&admission_no=" + admission_no + "&sta=" + sta+ "&date=" + date
			// alert(formData);
			$.post("../class.php",formData);
		}

	</script>
	<!-- <script type="text/javascript">
		$(document).ready(function () {
			$('.present').click(function () {
				var student = $(this).attr("data");
				//alert(student);
				$.ajax({
					url: "attendance_control.php",
					method: "POST",
					data: {
						student: student,
					},
					context: this,
					success: function (data) {
						$(this).hide();
						$(this).siblings('.absent').hide();
						$(this).siblings('.status').html(data);


					}
				});
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.absent').click(function () {
				var student1 = $(this).attr("data");
				//alert(student);
				$.ajax({
					url: "attendance_control.php",
					method: "POST",
					data: {
						student1: student1,
					},
					context: this,
					success: function (data) {
						$(this).hide();
						$(this).siblings('.present').hide();
						$(this).siblings('.status').html(data);


					}
				});
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function () {
			$('.report').keypress(function (event) {
				if (event.which == 13) {
					event.preventDefault();
				}
			})
			$('.report').keypress(function (event) {
				if (event.which == 13) {
					var report = $(this).val();
					var student2 = $(this).attr("data");
					$.ajax({
						url: "attendance_control.php",
						method: "POST",
						context: this,
						data: {
							report: report,
							student2: student2
						},
						success: function (data) {
							$(this).hide()
							$(this).siblings('.res').html(data);
						}
					});
				};
			});
		});
	</script> -->
</body>

</html>