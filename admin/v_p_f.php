<?php
$title = "Paid Fees";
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
								include "includes/fee_nav.php"
								?>
							</div>
							<div class="panel-body">

								<div class="table-responsive ">
									<table id="pf_data" class="table table-bordered table-striped">
										<thead id="data">
											<tr>
												<th>Fees</th>
												<th>Amount</th>
												<th>Student</th>
												<th>Session</th>
												<th>Action</th>
												<th>reference</th>
												<th>date</th>
											</tr>
										</thead>
										<?php
										$s2  = mysqli_query($con, "SELECT * FROM paid_fees");
										while ($sh2 = mysqli_fetch_array($s2)) {
											$sn = $sh2['sn'];
											$title = $sh2['title'];
											$amount = $sh2['amount'];
											$participant = $sh2['student'];
											$method = $sh2['method'];
											$date = $sh2['dates'];
											$reference = $sh2['reference_id'];
											$sessionx = $sh2['session'];

										?>
											<tr>
												<th><?php echo $title ?></th>
												<th><?php echo number_format($amount) ?></th>
												<th><?php echo $participant ?></th>
												<th><?php echo $sessionx ?></th>
												<th><a href='receipt.php?transactionid=<?php echo $reference ?>' class='btn btn-default'>Print receipt</a></th>
												<th><?php echo $reference ?></th>
												<th><?php echo $date ?></th>

											</tr>
										<?php
										}
										?>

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
</body>

</html>