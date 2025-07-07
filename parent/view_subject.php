<?php
$title = "Subject Info";
include 'includes/head.php';
error_reporting(0);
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
								$sbj_id = $_GET['is'];
								$fetch_sub = mysqli_query($con, "SELECT * FROM subject where sn = '$sbj_id'");
								$sb = mysqli_fetch_array($fetch_sub);
								$name = $sb['title'];
								$code = $sb['code'];
								$teacher = $sb['teacher'];
								$md = mysqli_query($con, "SELECT * FROM staff where employee = '$teacher'");
								$om = mysqli_fetch_array($md);
								$teacher2 = $om['fname'] . ' ' . $om['lname'];

								?>
								<div class="table-responsive">
									<table class="table table-bordered table-striped">
										<tr>
											<th>Subject</th>
											<td><?php echo $name ?></td>
										</tr>
										<tr>
											<th>Code</th>
											<td><?php echo $code ?></td>
										</tr>
										<tr>
											<th>Teacher</th>
											<td><?php echo $teacher2 ?></td>
										</tr>

									</table>
								</div>
								<h4 class="text-center"><span class="glyphicon glyphicon-time"></span> Schedule</h4><br>
								<ul class="list-group">
									<?php
									$time_che = mysqli_query($con, "SELECT * FROM time_table where subject_id = '$sbj_id' and arm = '$arm'");
									while ($time_get = mysqli_fetch_array($time_che)) {
										$day = $time_get['day'];
										$period = $time_get['period'];
										$time_fetch = mysqli_query($con, "SELECT * FROM period_format where period = '$period'");
										$time_extract = mysqli_fetch_array($time_fetch);
										$sti = date('g:i a', strtotime($time_extract['start_time']));
										$eti = date('g:i a', strtotime($time_extract['end_time']));
										echo "<li class='list-group-item'>$day at $sti to $eti</li>";
									}
									?>
								</ul>

							</div>
							<div class="panel-body">
								<h4 class="text-center">WEEKLY ACTIVITIES</h4>

								<?php
								$cur = mysqli_query($con, "SELECT * FROM curriculum where subject_id = '$sbj_id' and session = '$return2' and term = '$return1' order by week asc")
								?>

								<div class="table-responsive">
									<table class="table-bordered table-striped">
										<?php
										while ($cur2 = mysqli_fetch_array($cur)) {
											$topic = $cur2['topic'];
											$week = $cur2['week'];
											$description = $cur2['description'];
										?>
											<tr>
												<th style="padding: 10px;">
													<p><span class="glyphicon glyphicon-calendar"></span> WEEK <?php echo $week ?></p>
													<p><b>Topic</b>: <?php echo $topic ?> </p>
													<p style="font-weight: lighter;"><b>Description</b>:<?php echo $description ?>.</p>
												</th>
											</tr>
										<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>

						<div class="panel-body">
							<h4 class="text-center">Assignment panel</h4>

							<?php
							$sel_ass = mysqli_query($con, "SELECT * FROM assignment where sbj_id = '$sbj_id' order by sn desc");
							if (mysqli_num_rows($sel_ass) == 0) {
								echo "<h5 class='text-center'>No Assignment Yet</h5>";
							} else {
							?>
								<div class="table-responsive">
									<table class="table table-bordered table-striped">
										<tr>
											<th>TITLE</th>
											<th>Description</th>
											<th>Submission Deadline</th>
											<th>Attachment</th>
											<th>Action</th>
											<th>Grade</th>
										</tr>
									<?php
									while ($ass_show = mysqli_fetch_array($sel_ass)) {
										$titlex = $ass_show['title'];
										$description = $ass_show['description'];
										$deadline = $ass_show['deadline_date'];
										$file = $ass_show['file'];
										$ass_id = $ass_show['ass_id'];
										$current_date = date('Y-m-d');


										if (strtotime($deadline) <= strtotime($current_date) - 1) {
											$shom = "no more Submittion";
										} else {
											$shom =  "<button class='btn btn-danger asid'data-toggle='modal' data-target='.bs-example-modal-sms' data='$ass_id'>Submit</button>";

											$check_ass = mysqli_query($con, "SELECT * FROM ass_sub where ass_id = '$ass_id' AND student = '$admission'");
											if (mysqli_num_rows($check_ass) >= 1) {
												$shom =  "<button disabled class='btn btn-danger'>Submitted</button>";
											}
										}
										$grade_sel = mysqli_query($con, "SELECT * FROM ass_sub where ass_id = '$ass_id' and student = '$admission'");
										$num = mysqli_num_rows($grade_sel);
										if ($num > 0) {
											$grd = mysqli_fetch_array($grade_sel);
											$grd2 = $grd['grade'];
										} else {
											$grd2 = "N/A";
										}
										echo "<tr>
								        <td>$titlex</td>
								        <td>$description</td>
								        <td>$deadline</td>
								        <td><a class='btn btn-success' href='../staff/$file'>download</a></td>
								        <td>$shom</td>
								        <td>$grd2</td>
								        </tr>";
									}
								}
									?>

									</table>
								</div>

						</div>
					</div>
				</div>
			</div>
			</div>
			<div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
				<div class="modal-dialog modal-sm" role="document">
					<div class="modal-content" style="padding: 10px; color: #666;">
						<form id="ass_submit" method="POST" enctype="multipart/form-data">
							<div class="modal-header">Submit Assignment</div>
							<div class="input-group">
								<span class="input-group-addon" id="addon2"><span class="glyphicon glyphicon-paperclip"></span></span>
								<input type="file" name="file" class="form-control" aria-describedby="addon2" required>
							</div>
							<input type="hidden" name="sub_id" value="<?php echo $sbj_id ?>">
							<input type="hidden" name="ass_id" class="ass_id" value="">
							<div class="modal-footer">
								<button class="btn btn-sm btn-danger" data-dismiss="modal">cancel</button>
								<button class="btn btn-sm proceed" type="submit">proceed</button>

							</div>
						</form>
						<p class="result-display text-center"></p>
					</div>
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>

	<script type="text/javascript">
		$(document).ready(function() {
			$('.asid').click(function() {
				var asid = $(this).attr('data');
				$('.ass_id').val(asid);

			})
			// fetch registered students by degree, nce or all
			$('#ass_submit').on("submit", function(e) {
				e.preventDefault();
				$('.proceed').attr("disabled", "disabled");
				$.ajax({
					url: "ass_submit_controller.php",
					method: "POST",
					data: new FormData(this),
					contentType: false,
					cache: false,
					processData: false,
					success: function(data) {
						if (data == 'error') {
							$('.result-display').html("<div class='alert alert-danger'>invalid file</div");
							$('.proceed').removeAttr("disabled");
						} else {

							$('.result-display').html(data);
							$('.proceed').removeAttr("disabled");
							$('#ass_submit')[0].reset();



						}
					}
				});
			});
		});
	</script>
</body>

</html>