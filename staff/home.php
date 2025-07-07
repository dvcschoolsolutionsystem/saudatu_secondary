<?php
$title = "Home";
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
										$sl14 = mysqli_query($con, "SELECT * from anoucement where viewers = 'all' or  viewers = 'staff' limit 5 ");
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
		$('.che-hide').click(function() {
			$('.anoucement-panel').toggle()
		})
	</script>
</body>

</html>