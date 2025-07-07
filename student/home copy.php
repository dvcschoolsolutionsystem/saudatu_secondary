<?php
$title = "Home";
include 'includes/head.php';
$name = $auth->select12('school_name', 'calender');
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="panel-heading panele" id="p_heading">
								<div class="ig-area">
									<img src="<?php echo $img2 ?>" id="imgs" class="img-responsive dp" width="100px">
									<h4>
										<?php echo $name1 ?>
									</h4>
									<i><?php echo $level ?> level</i>
								</div>
							</div>
							<div class="rest">
								<div class="">
									<div class="row">
										<div class="col-lg-10">
											<h4><span class="glyphicon glyphicon-bullhorn"></span> General Anouncement </h4>
										</div>
										<div class="col-lg-1"></div>
										<div class="col-lg-1">
											<p class="che-hide"><span style="cursor: pointer;" class="glyphicon glyphicon-eye-open"></span></p>
										</div>
									</div>

								</div>
								<div class="panel-body anoucement-panel">
									<table class="table table-bordered table-striped">
										<?php
										$sl14 = mysqli_query($con, "SELECT * from anoucement where viewers = 'all' or viewers = 'student' limit 5 ");
										while ($sh19 = mysqli_fetch_array($sl14)) {
											$title19 = $sh19['title'];
											$content19 = $sh19['content'];
										?>
											<tr>
												<th><?php echo $title19 ?>
													<hr>
													<p style="font-size: 15px; font-weight: normal !important;">
														<?php echo $content19 ?>
													</p>
												</th>
											</tr>

										<?php
										}
										?>
									</table>
								</div>
								<hr>
								<div class="panel-body" style="background-color: #f7f7f7;">
									<h4 class="text-center">Todays Report (<?php echo date('l, d F, Y') ?>)</h4>
									<table class="table table-bordered">
										<tr>
											<th>Attendance</th>
											<td>
												<?php
												$today = date('d-m-y');
												$attendancex = "N/A";
												$js_query = mysqli_query($con, "SELECT * FROM attendance where date = '$today' and admission_no = '$student' ");
												if (!$js_query) {
													die("An error has occured.");
												}
												$num = mysqli_num_rows($js_query);
												if ($num > 0) {
													$report = mysqli_fetch_array($js_query);
													$status = $report['status'];
													if ($status == 1) {
														$attendancex = 'present';
													} else {
														$attendancex = 'absent';
													}
												}
												echo $attendancex;
												?>
											</td>
										</tr>
										<tr>
											<th>
												Daily Report
											</th>
											<td>
												<?php
												$status = "N/A";
												$today = date('d-m-y');
												$js_report = mysqli_query($con, "SELECT * FROM daily_report where date = '$today' and admission_no = '$student' ");
												$num2 = mysqli_num_rows($js_query);
												if ($num2 > 0) {
													$report = mysqli_fetch_array($js_report);
													$status = $report['report'];
												}

												echo $status;
												?>
											</td>
										</tr>
									</table>

								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			include 'includes/footer.php';
			?>
			<script type="text/javascript" src='jquery.js'></script>
			<script src="bootstrap/js/bootstrap.js"></script>
			<script type="text/javascript">
				$('.che-hide').click(function() {
					$('.anoucement-panel').toggle()
				})
			</script>
		</section>
	</main>
</body>

</html>