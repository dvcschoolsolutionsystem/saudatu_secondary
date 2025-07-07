<?php
$title = "Uploaded Result";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$user = $_SESSION['users2'];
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
								$is = $_GET['is'];
								$run1 = mysqli_query($con, "SELECT * FROM subject where sn = '$is'");
								$return = mysqli_fetch_array($run1);
								$code = $return['code'];
								$subject = $return['title'];
								// echo "<h4 class='text-center'>Edit Result for $subject</h4";
								
								$qx = mysqli_query($con, "SELECT session,current_term FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$session = $sh3['session'];
								$term = $sh3['current_term'];
								if (isset($_GET['session'])) {
									$session = $_GET['session'];
								}
								if (isset($_GET['term'])) {
									$term = $_GET['term'];
								}

								$disc_result_term = mysqli_query($conn, "SELECT sn FROM result where set_by = '$my_employee' AND score ='' AND subject = '$is' AND session = '$session' and term = '$term' ");
								$total_disc_result_sub_term = mysqli_num_rows($disc_result_term);
								?>


								<form method="GET">
									<input type="hidden" name="is" value="<?= $is ?>">
									<div class="row">
										<div class="col-6 col-md-6 col-lg-6">
											<center>
												<label>Session</label>
												<select class="form-control" name="session" required>
													<option value="">Session</option>
													<?php
													$old_res = mysqli_query($con, "SELECT session FROM result  GROUP BY session ");
													while ($old_res2 = mysqli_fetch_array($old_res)) {
														$ses = $old_res2['session'];
														$x = '';
														if ($session == $ses) {
															$x = 'selected';
														}
														echo "<option $x value='$ses'>$ses</option>";
													}
													?>
												</select>
											</center>
										</div>
										<div class="col-6 col-md-6 col-lg-6">
											<center>
												<label>Term</label>
												<select class="form-control" name="term" required>
													<option value="">Term</option>
													<?php
													$old_res = mysqli_query($con, "SELECT * FROM term");
													while ($old_res2 = mysqli_fetch_array($old_res)) {
														$t = $old_res2['sn'];
														$x = '';
														if ($term == $t) {
															$x = 'selected';
														}
														$termmm = $old_res2['term'];
														echo "<option $x value='$t'>$termmm</option>";
													}
													?>
												</select>
											</center>
										</div>
										<div class="col-12 col-md-12 col-lg-12">
											<center>
												<br>
												<button class="btn btn-primary">View</button>
											</center>
										</div>
									</div>
								</form>
								<br>
								<h4 class='text-center'>Edit Result for <?= $subject ?>,
									<?= $auth->select14('term', 'term', 'sn', $term) ?>, <?= $session ?> session
									(<?= $total_disc_result_sub_term ?> omitted scores)</h4>
								<select class="form-control" name="val" id="sel">
									<option value="">Select</option>
									<?php
									$run = mysqli_query($con, "SELECT *  FROM  result_record where subject = '$is' AND session = '$session' and term = '$term' ");
									while ($return2 = mysqli_fetch_array($run)) {
										$title = $return2['name'];
										$sn = $return2['sn'];
										$uniq = $return2['uniq'];
										$type = $return2['type'];
										$subject = $return2['subjectid'];
										?>
										<option value="<?php echo $sn ?>"><?php echo $title ?></option>
										<?php
									}
									?>
								</select>
								<div style="margin-left:50%; display: none;" id="loader"><img src="img/ajax-loader.gif">
								</div>


								<div id="record">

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
	<script type="text/javascript">
		$(document).ready(function () {
			$("#sel").change(function () {
				var val = $('#sel').val();
				if (val == "") {
					$('#record').empty();
					return;
				}
				$('#loader').show();
				$.ajax({
					method: "POST",
					url: "filter.php",
					data: {
						is: val
					},
					success: function (data) {
						$('#record').html(data);
						$('#loader').hide();
					}
				})
			})
		})
	</script>

	</html>