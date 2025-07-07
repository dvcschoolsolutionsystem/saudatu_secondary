<?php
$title = "Calendar";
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
						<div class="report">
							<div class="panel-body">
								<?php
								if (isset($_POST['att_subs'])) {
									$att = $_POST['att'];
									$query = mysqli_query($con, "UPDATE calender set ttdays = '$att'");
									if (!$query) {
									}
								}
								$s2  = mysqli_query($con, "SELECT * FROM  calender ");
								$sh2 = mysqli_fetch_array($s2);
								$sn = $sh2['sn'];
								$session = $sh2['session'];
								$term = $sh2['current_term'];
								$sstart = $sh2['s_start'];
								$sstop = $sh2['s_stop'];
								$tstart = $sh2['t_start'];
								$tstop = $sh2['t_stop'];
								$nterm = $sh2['nterm'];
								$ttdays = $sh2['ttdays'];
								$current_date = date("d-m-Y");
								?>
								<h4 class="text-center mb-4">Key Event</h4>
								<div class="table-responsive table-box">
									<table class="table table-bordered">
										<tr>
											<th>Session</th>
											<th>Session Starts</th>
											<th>Session Ends</th>
											<th>Term</th>
											<th>Term Starts</th>
											<th>Term Ends</th>
											<th>Next Term</th>
											<th>Date</th>

											<th>Action</th>
										</tr>
										<tr>
											<td><?php echo $session ?></td>
											<td> <?php echo $sstart ?></td>
											<td><?php echo $sstop ?></td>
											<td><?php echo $auth->select14('term', 'term', 'sn', $term) ?></td>
											<td><?php echo $tstart ?></td>
											<td><?php echo $tstop ?></td>
											<td><?php echo $nterm ?></td>
											<td>
												<?php
												echo $current_date; ?>
											</td>

											<td><?php if (strtotime($tstop) <= strtotime($current_date)) {
												?>
													<br><a href='ccalendar.php' onclick="return confirm('Are you sure you want to end the term ?')" class='btn btn-danger'>End the term</a>

												<?php
												} else {
													echo "term in progress";
												}
												?> <a href='ecalendar.php' class='btn btn-info'><i class="fa fa-pencil"></i> Edit</a>
											</td>
										</tr>
									</table>
								</div>
								<div class="thumbnail">

									<h4 class="text-center">Attendance</h4>

									<table class="table table-bordered">
										<tr>
											<th>Total Number of Attendance Rcorded</th>
											<form method="POST">
												<th><input type="" name="att" value="<?php echo $ttdays ?>" class="form-control"></th>
												<th><button type="submit" name="att_subs" class="btn btn-success">Update</button></th>
											</form>
										</tr>
									</table>
								</div>
								<div id="opo" class="thumbnail">
									<h4 class="text-center">Sheduled Event for the session</h4>
									<div class="table-responsive">

										<table class="table table-bordered">
											<tr>
												<th>Event</th>
												<th>Date</th>
												<th>Time</th>
												<th>Venue</th>
												<th>action</th>
											</tr>
											<tbody class="load_event">

											</tbody>
										</table>
									</div>
									<p class="text-center"><a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class="btn btn-success"><span class="glyphicon glyphicon-plus"></span> Create New Event </a></p>
								</div>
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
							<h5 class="text-center">Create New Event</h5>
						</div>
						<form method="post" id="add_event">
							<label>Event Name</label>
							<input type="" name="event" class="form-control" placeholder="event name" required><br>
							<label>Event Date</label>
							<input type="date" name="date" class="form-control" placeholder="date" required><br>
							<label>Event Time</label>
							<input type="time" name="time" class="form-control" placeholder="time" required><br>
							<label>Event Venue</label>
							<input type="" name="venue" class="form-control" placeholder="venue" required><br>
							<p class="text-center"><button class="btn btn-success add" type="submit"><span class="glyphicon glyphicon-plus"></span> Add Event</button></p>
							<div class="view_result"></div>
						</form>

					</div>
				</div>
			</div>
			<!-- modal for create ends -->
			<!-- modal for edit event -->
			<div class="modal fade bs-example-modal-sms2" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
				<div class="modal-dialog modal-md" role="document">
					<div class="modal-content" style="padding: 10px; color: #666;">
						<div class="modal-header">
							<h5 class="text-center">Edit Event</h5>
						</div>
						<form method="post" id="add_event">
							<input type="" name="event" class="form-control" placeholder="event name" required><br>
							<input type="" name="date" class="form-control" placeholder="date" value="" required><br>
							<input type="" name="time" class="form-control" placeholder="time" value="" required><br>
							<input type="" name="venue" class="form-control" placeholder="time" value="" required><br>

							<p class="text-center"><button class="btn add" type="submit"><span class="glyphicon glyphicon-plus"></span> Add Event</button></p>
							<div class="view_result"></div>
						</form>

					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>


	<script type="text/javascript">
		function load_event() {
			$.ajax({
				url: "load_event_controller.php",
				method: "POST",
				data: {
					data: "us",
				},
				success: function(data) {
					$('.load_event').html(data);
				}
			});
		}
		$(document).ready(function() {

			load_event();
		})
		$(document).ready(function() {
			$('#add_event').on("submit", function(e) {
				e.preventDefault();
				$('.add').attr("disabled", "disabled");
				$.ajax({
					url: "event_controller.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function(data) {
						if (data == 'error') {
							$('.view_result').html("<div class='alert alert-danger'>error</div");
							$('.add').removeAttr("disabled");
						} else {
							$('.view_result').html(data);
							$('.add').removeAttr("disabled");
							load_event();


						}


					}
				});


			});
		});
	</script>
</body>

</html>