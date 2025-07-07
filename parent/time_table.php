<?php
$title = "Time table";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="panel-body">
								<div id="contentx">
									<h4 class="text-center"><b><?php echo $auth->Web('name') ?></b><br>Time Table For <?php echo $auth->select14('class', 'class', 'sn', $class) . $arm ?></h4>
									<div class="table-responsive">
										<table class="table table-bordered table-striped">
											<tr>
												<th>Day</th>
												<th>Schedule/subject
												</th>
												<?php
												$sql_time = mysqli_query($con, "SELECT * FROM time_table where class = '$class' and arm = '$arm' Group by day order by sn asc");
												while ($get = mysqli_fetch_array($sql_time)) {
													$day = $get['day'];
												?>
											<tr>
												<th><span style="writing-mode: vertical-lr;"><?php echo substr($day, 0, 3) ?></span></th>
												<th>
													<table class="table table-bordered">
														<tr>
															<?php
															$set_time = mysqli_query($con, "SELECT * FROM time_table where class = '$class' and arm = '$arm' and day = '$day' order by period asc ");
															while ($write = mysqli_fetch_array($set_time)) {
																$period = $write['period'];
																$subject_id = $write['subject_id'];
																$time_get = mysqli_query($con, "SELECT * FROM period_format where period = '$period' and day = '$day' ");
																$time_hold = mysqli_fetch_array($time_get);
																$start_time = $time_hold['start_time'];
																$end_time = $time_hold['end_time'];

																$subget = mysqli_query($con, "SELECT * FROM subject where sn = '$subject_id' ");
																$sub_show = mysqli_fetch_array($subget);
																$sub_code = $sub_show['code'];
																$sub_rel = $sub_show['title'];
															?>
																<th><small><?php echo $period ?> Period<br> (<?php echo date('g:i', strtotime($start_time)) . '-' . date('g:i', strtotime($end_time)) ?>)<br></small> <small>
																		<hr> <?php echo $sub_code ?>
																	</small></th>

															<?php
															}

															?>
														</tr>
													</table>
												</th>
											</tr>
											</tr>
										<?php
												}
										?>
										</table>
									</div>
								</div>
								<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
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


	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print2.js"></script>
</body>

</html>