<?php
if (isset($_GET['is'])) {
	$is = $_GET['is'];
} else {
	header('Location:subject.php');
	exit;
}
$title = "Timetable";
include 'includes/head.php';
// error_reporting(0);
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
								<center>
									<h3>Time table schedule for <?= $auth->select14('title', 'subject', 'sn', $is) ?></h3>
								</center>
								<div class="table-responsive">
									<p><a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class="btn btn-success">Add new schedule</a></p>
									<table class="table table-bordered table-striped">
										<tr>
											<th>Class</th>
											<th>Schedule</th>
										</tr>
										<?php
										if (isset($_GET['is'])) {
											$is = $_GET['is'];
											$sbj = mysqli_query($con, "SELECT * FROM subject where sn = '$is'");
											if (!$sbj) {
												die(mysqli_error($con));
											}
											$get_class = mysqli_fetch_array($sbj);
											$participant = $get_class['participant'];
											$class = $get_class['class'];
											//echo $class;
											$arm_get = mysqli_query($con, "SELECT * FROM class where sn = '$class'");
											while ($show_arm = mysqli_fetch_array($arm_get)) {
												$class = $show_arm['sn'];
												$arm = "";
										?>
												<tr>
													<td><?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>
													<td>
														<?php
														$time_get = mysqli_query($con, "SELECT * FROM time_table where arm = '$arm' and class = '$class' and subject_id = '$is'");
														if (mysqli_num_rows($time_get) == 0) {
															echo "No schedule set";
														} else {
															echo "<table class='table table-bordered'>
													<tr>
													<th>Day</th>
													<th>Period</th>
													<th>Time</th>
													<th>Action</th>
													</tr>";
															while ($show_time = mysqli_fetch_array($time_get)) {
																$day = $show_time['day'];
																$period = $show_time['period'];
																$sn = $show_time['sn'];
																$time_find = mysqli_query($con, "SELECT * FROM period_format where day='$day' and period = '$period'");
																$per_show = mysqli_fetch_array($time_find);
																$for_time = $per_show['start_time'] . '-' . $per_show['end_time'];

																echo "<tr>
														<td>$day</td>
														<td>$period</td>
														<td>$for_time</td>
														<td>
														<a data-toggle='modal' data-target='.bs-example-modal-sm2'class='btn btn-danger btn-sm remove' data='del_schedule.php?is=$sn&&ir=$is'>Delete</a>
														</td>

														</tr>";
															}
														}


														?>
													</td>
												<tr>
									</table>
							<?php
											}
										}
							?>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- modal for create -->
				<div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
					<div class="modal-dialog modal-md" role="document">
						<div class="modal-content" style="padding: 10px; color: #666;">
							<div class="modal-header">
								<h5 class="text-center">Create New Period</h5>
							</div>
							<form method="post" id="add_schedule">
								<input type="hidden" name="subject" value="<?php echo $is ?>">
								<input type="hidden" name="set_by" value="<?php echo $admin_id ?>">
								<input type="hidden" name="class" value="<?php echo $class ?>">
								<!-- <label>Class</label>
										<select name="class" class="form-control" required>
											<option value="">Select Class</option>
											<?php
											$arm_get = mysqli_query($con, "SELECT * FROM class where type = '$participant'");
											while ($show_arm = mysqli_fetch_array($arm_get)) {
												$arm = $show_arm['sn'];
												$clas = $show_arm['class']; ?>
												<option value="<?= $arm ?>"><?= $clas ?></option>
											<?php
											}
											?>
										</select> -->
								<label>Day</label>
								<select name="day" class="form-control day_sel" required>
									<option value="">Select Day</option>
									<option value="monday">Monday</option>
									<option value="tuesday">Tuesday</option>
									<option value="wednesday">Wednesday</option>
									<option value="thursday">Thursday</option>
									<option value="friday">Friday</option>
								</select><br>
								<label>Period</label>
								<select name="period" class="form-control sel_per" required="">
									<option value="">Select Day First</option>
								</select><br>
								<p class="text-center"><input type="submit" name="submit" class="btn btn-success add" value="Add"></p>
								<div class="view_result"></div>

							</form>

						</div>
					</div>
				</div>
				<!-- modal for create ends -->
				<!-- modal for create -->
				<div class="modal fade bs-example-modal-sm2" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
					<div class="modal-dialog modal-sm" role="document">
						<div class="modal-content" style="padding: 10px; color: #666;">
							<div class="modal-header">
								<h4 class="text-center">Delete Schedule</h4>
							</div>
							<p class="text-center"><span class="glyphicon glyphicon-trash"></span></p>
							<p class="text-center">Are you sure tou want to delete data ?</p>
							<div class="modal-footer">
								<p><a class="btn btn-success remove1" href=''>Delete</a>
									<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
								</p>
							</div>
						</div>
					</div>
				</div>
				<!-- modal for create ends -->
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>
	<script type="text/javascript">
		$(document).ready(function() {
			$('.day_sel').change(function() {
				var day = $(this).val();
				$.ajax({
					url: "fetch_period.php",
					method: "POST",
					data: {
						day,
						day
					},
					success: function(data) {
						$('.sel_per').html(data);
					}
				})
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('#add_schedule').on("submit", function(e) {
				e.preventDefault();
				$('.add').attr("disabled", "disabled");
				$.ajax({
					url: "add_schedule.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function(data) {

						if (data == 'done') {
							$('.view_result').html("<div class='alert alert-success'>Period added successfully</div>");
						} else {
							$('.view_result').html("<div class='alert alert-danger'>" + data + "</div>");

						}
						$('.add').removeAttr("disabled");
						load_period();

					}
				});


			});
		});
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('.remove').click(function() {
				var data = $(this).attr('data');
				//alert( data);
				$('.remove1').attr("href", data);
			})
		})
	</script>
</body>

</html>