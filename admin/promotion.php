<?php
$title = "Promotion Exercise";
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

							<?php
							$sql = mysqli_query($conn, "SELECT sn,class FROM class WHERE type !='special' ORDER BY sn DESC LIMIT 1");
							$last_class = mysqli_fetch_array($sql);
							$senior_class = $last_class['sn'];
							$senior_class_name = $last_class['class'];


							$detect = mysqli_query($conn, "SELECT * FROM calender");
							$tell = mysqli_fetch_array($detect);
							$session = $current_session = $tell['session'];
							$term = $current_term = $tell['current_term'];
							$session_stop = $tell['s_stop'];
							$current_date = date('d-m-Y');
							?>
							<div style="border: 1px solid #d7d7d7; border-radius: 5px; padding: 5px; ">
								<h4 class="text-center"><?= $session ?> Session Promotion exercise</h4>
							</div>

							<?php
							$default_class = array();
							$has_arm = $auth->Web('has_arm');
							if ($has_arm == 1) {
								$sql = mysqli_query($conn, "SELECT class_id,class FROM class_arm GROUP BY class_id ORDER BY class_id ASC");
								while ($row = mysqli_fetch_array($sql)) {
									$class_id = $row['class_id'];
									if ($auth->countall3('students', 'class', $class_id) == 0 or $class_id == $senior_class) {
										continue;
									}
									$class = $row['class'];

									$sql2 = mysqli_query($conn, "SELECT arm FROM class_arm WHERE class_id = '$class_id' ORDER BY arm ASC");
									while ($row2 = mysqli_fetch_array($sql2)) {
										$arm = $row2['arm'];
										if ($auth->countall5('students', 'class', $class_id, 'arm', $arm) == 0) {
											continue;
										}
										for ($x = 1; $x <= 3; $x++) {
											$term = $x;
											$tt = $auth->countall9('per', 'session', $session, 'term', $term, 'class', $class_id, 'arm', $arm);
											if ($tt == 0) {
												$arr = array(
													"class" => $class_id,
													"arm" => $arm,
													"class_name" => $class,
													"term" => $term,
												);
												array_push($default_class, $arr);
											}
										}
									}
								}
							} else {
								$sql = mysqli_query($conn, "SELECT sn,class FROM class ORDER BY sn ASC");
								while ($row = mysqli_fetch_array($sql)) {
									$class_id = $row['sn'];
									if ($auth->countall3('students', 'class', $class_id) == 0 or $class_id == $senior_class) {
										continue;
									}
									$class = $row['class'];

									for ($x = 1; $x <= 3; $x++) {
										$term = $x;
										$tt = $auth->countall7('per', 'session', $session, 'term', $term, 'class', $class_id);
										if ($tt == 0) {
											$arr = array(
												"class" => $class_id,
												"arm" => "",
												"class_name" => $class,
												"term" => $term,
											);
											array_push($default_class, $arr);
										}
									}
								}
							}
							?>
						</div>
						<?php
						if ($term != 3) {
							echo "<p class='text-center alert alert-danger'>You cannot carry promotion exercise at this time of the session, wait till third term.</p>";
						} elseif (strtotime($session_stop) > strtotime($current_date)) {
							echo "<p class='text-center alert alert-danger'>You cannot carry promotion exercise at this time of the session, the session has not ended.</p>";
						} elseif (count($default_class) > 0) {
							echo "<p class='text-center alert alert-danger'>You cannot carry promotion exercise at this time of the session, missing data.</p>";
							// print_r($default_class);
						?>
							<br>
							<center>The following classes are yet to Compute position for the specified term this session.</center>
							<table class='table table-striped'>
								<thead>
									<th>S/N</th>
									<th>Class</th>
									<?= $has_arm == 1 ? "<th>Arm</th>" : "" ?>
									<th>Term</th>
									<th>Action</th>
								</thead>
								<tbody>
									<?php
									$serial = 0;
									foreach ($default_class as $arr) {
										$serial++;
										$arm = $arr['arm'];
										$term = $arr['term'];
										$class_id = $arr['class'];
									?>
										<tr>
											<td><?= $serial ?></td>
											<td><?= $arr['class_name'] ?></td>
											<?= $has_arm == 1 ? "<td>$arm</td>" : "" ?>
											<td><?= $auth->select14('term', 'term', 'sn', $term) ?></td>
											<td>
												<button onclick="ComputePosition('<?= $session ?>','<?= $term ?>','<?= $class_id ?>','<?= $arm ?>',this)" class="btn btn-success btn-sm compute_btn">Compute now</button>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
							<?php
						} else {



							$promotion_default_class = array();
							$sql = mysqli_query($conn, "SELECT sn,class FROM class ORDER BY sn ASC");
							while ($row = mysqli_fetch_array($sql)) {
								$class_id = $row['sn'];
								if ($auth->countall3('students', 'class', $class_id) == 0 or $class_id == $senior_class) {
									continue;
								}
								$class = $row['class'];

								$tt = $auth->countall5('status', 'session', $session, 'class', $class_id);
								if ($tt == 0) {
									$arr = array(
										"class" => $class_id,
										"class_name" => $class,
										"session" => $session,
									);
									array_push($promotion_default_class, $arr);
								}
							}



							if (count($promotion_default_class) > 0) {
								echo "<p class='text-center alert alert-danger'>You cannot carry promotion exercise at this time, missing data.</p>";
								// print_r($default_class);
							?>
								<br>
								<center>The following classes are yet to Compute promotion for this session.</center>
								<table class='table table-striped'>
									<thead>
										<th>S/N</th>
										<th>Class</th>
										<th>Action</th>
									</thead>
									<tbody>
										<?php
										$serial = 0;
										foreach ($promotion_default_class as $arr) {
											$serial++;
											$class_id = $arr['class'];
										?>
											<tr>
												<td><?= $serial ?></td>
												<td><?= $arr['class_name'] ?></td>
												<td>
													<button onclick="ComputePromotion('<?= $session ?>','<?= $class_id ?>',this)" class="btn btn-success btn-sm compute_btn2">Compute now</button>
												</td>
											</tr>
										<?php } ?>
									</tbody>
								</table>
							<?php
							} else {
							?>
								<div class="panel-body">

									<div style="border: 1px solid #d7d7d7; border-radius: 5px; padding: 5px; ">

										<h4 class="text-center">select a class for summary</h4>
										<form method="GET" action="promotion2.php">
											<input type="hidden" value="<?= $session ?>" name="session">
											<select name="clas" class="form-control" id="class" required>
												<option value="">Select</option>
												<?php
												$s2 = mysqli_query($conn, "SELECT sn,class from class");
												while ($sh2 = mysqli_fetch_array($s2)) {
													$class = $sh2['class'];
													$class_id = $sh2['sn'];
												?>
													<option value="<?php echo $class_id ?>"><?php echo $class ?></option>
												<?php
												}
												?>
											</select> <br>
											<p class="text-center"><button type="submit" class="btn btn-primary">View Summary</button></p>
										</form>
										<div style="margin-left:50%; display: none;" id="loader"><img src="img/ajax-loader.gif"></div>
										<div class="table-responsive" id="record2"></div>
									</div>
								</div>
								<?php
								if ($session == $current_session && $auth->countall3('students', 'class', $senior_class) == 0) {
								?>
									<div class="panel-body">
										<div>
											<h4 class="text-center">Update class</h4>
											<p class="text-center alert alert-info">This is done to udate the classes of promoted students to their new class Please note that this operation should be carried out after the promoion exercise for all classes have been completed</p>
											<form id="Promotion" onsubmit="Form('Promotion')">
												<input type="hidden" name="session" value="<?= $session ?>">
												<p class="text-center"><a href="#" class="btn btn-primary" data-toggle='modal' data-target='.bs-example-modal-smsdel' class=" btn btn-default btn-sm">Update Classes</a></p>
												<div class="modal fade bs-example-modal-smsdel" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
													<div class="modal-dialog modal-sm" role="document">
														<div class="modal-content" style="color: #666;">
															<div class="modal-header">
																<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																	<span aria-hidden="true">&times;</span>
																</button>
																<h4 class="modal-title">Confirmation!</h4>
															</div>
															<div class="modal-body">
																<p class="text-center">
																	<span class="glyphicon glyphicon-update"></span><br>
																	Have you completed the promotion exercise for all classes? If not, do not proceed with this action until you have completed the promotion exercise for all the classes.
																</p>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
																<button type="submit" class="btn btn-default" id="Promotion_btn">Proceed</button>
															</div>
														</div>
													</div>
												</div>
											</form>
										</div>
									</div>
								<?php } ?>
							<?php } ?>







							<?php
							$x = 0;
							$sql = mysqli_query($conn, "SELECT admission_no FROM students WHERE class = '$senior_class' ORDER BY RAND() LIMIT 1");
							if (mysqli_num_rows($sql) > 0) {
								$row = mysqli_fetch_array($sql);
								$admission_no = $row['admission_no'];
								if ($auth->countall7('result', 'session', $session, 'class', $senior_class, 'student', $admission_no) > 0) {
									$x = 1;
								}
							}

							if ($x == 1 && $session == $current_session) {
							?>
								<div class="panel-body">
									<div style="border: 1px solid #d7d7d7; border-radius: 5px; padding: 5px; ">
										<h4 class="text-center">Graduate <?= $senior_class_name ?> students</h4>
										<p class="text-center"><button type="button" class="btn btn-success" data-toggle='modal' data-target='.bs-example-modal-smsdel2'>Graduate</button></p>



										<form id="GraduateSeniors" onsubmit="Form('GraduateSeniors')">
											<input type="hidden" name="session" value="<?= $current_session ?>">
											<div class="modal fade bs-example-modal-smsdel2" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
												<div class="modal-dialog modal-sm" role="document">
													<div class="modal-content" style="color: #666;">
														<div class="modal-header">
															<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																<span aria-hidden="true">&times;</span>
															</button>
															<h4 class="modal-title">Confirmation!</h4>
														</div>
														<div class="modal-body">
															<p class="text-center">
																<span class="glyphicon glyphicon-update"></span><br>
																NOTE: All <?= $senior_class_name ?> students will be marked as graduated and their profile will no longer appear on students list
															</p>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-success" data-dismiss="modal">Cancel</button>
															<button type="submit" class="btn btn-default" id="GraduateSeniors_btn">Proceed</button>
														</div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
							<?php } ?>
						<?php } ?>
					</div>
				</div>

			</div>
		</section>
		<div class="modal fade bs-example-modal-info" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
			<div class="modal-dialog modal-lg " role="document">
				<div class="modal-content" style="color: #666;">
					<div class="modal-header">
						<button class="close" data-dismiss="modal" aria-label="Close" type="button"><span aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">Guide on how to Carry out the Promtion Exercise</h4>
						<div class="modal-body">
							<p class="text-center"><span class="glyphicon glyphicon-update"></span><br></p>
						</div>
						<div class="modal-footer">
							<button class="btn btn-success" data-dismiss="modal">Cancle</button>
							<button class="btn btn-default" name="update"> Update</button>
						</div>
					</div>
				</div>
			</div>
		</div>

	</main>


	<?php
	include 'includes/footer.php';
	?>
	<script type="text/javascript">
		function ComputePosition(session, term, class_id, arm, x) {
			$('.compute_btn').attr("disabled", true);
			$(x).html("Computing...");
			var formData = "key=ComputePosition&session=" + session + "&term=" + term + "&class=" + class_id + "&arm=" + arm;
			$.post("../class.php/", formData, function(res) {
				$("#redr_add").val('');
				console.log(res);
				$('.compute_btn').attr("disabled", false);
				$(x).html("Compute now");
				var res = JSON.parse(res);
				var status = res.status;
				var message = res.message;
				if (status == "success") {
					var data = res.data;
					var loc = "";
					if (data.hasOwnProperty('location')) {
						var loc = data.location;
						if (loc != "") {
							$("#redr_add").val(loc);
						}
					}
					if (message != "") {
						success(message);
					} else {
						if (loc != "") {
							location.href = loc;
						}
					}
				} else {
					error_msg(message);
				}
			})
		}

		function ComputePromotion(session, class_id, x) {
			$('.compute_btn2').attr("disabled", true);
			$(x).html("Computing...");
			var arm = '';
			var formData = "key=ComputePromotion&session=" + session + "&class=" + class_id + "&arm=" + arm;
			$.post("../class.php/", formData, function(res) {
				$("#redr_add").val('');
				console.log(res);
				$('.compute_btn2').attr("disabled", false);
				$(x).html("Compute now");
				var res = JSON.parse(res);
				var status = res.status;
				var message = res.message;
				if (status == "success") {
					var data = res.data;
					var loc = "";
					if (data.hasOwnProperty('location')) {
						var loc = data.location;
						if (loc != "") {
							$("#redr_add").val(loc);
						}
					}
					if (message != "") {
						success(message);
					} else {
						if (loc != "") {
							location.href = loc;
						}
					}
				} else {
					error_msg(message);
				}
			})
		}
		$(document).ready(function() {
			$("#grad").click(function() {
				$("#grad").html("please wait");
				$.ajax({
					url: "graduate_ss3.php",
					method: "POST",
					data: {
						name: name
					},
					success: function(data) {
						$('#grad').html("done");
						$('#result').html(data);
					}
				})
			});
		});
	</script>
</body>

</html>
