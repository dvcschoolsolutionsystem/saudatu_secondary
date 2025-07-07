<?php
$title = "Fees Details";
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
							include "includes/fee_nav.php"
							?>
						</div>
						<div class="panel-body">
							<?php
							$fees_id = $_GET['is'];
							$my_query = mysqli_query($con, "SELECT * FROM fees where sn = '$fees_id'");
							$array = mysqli_fetch_array($my_query);
							$title = $array['title'];
							$amount = $array['amount'];
							$participant = $array['participant'];
							$date = $array['dates'];
							?>
							<div class="table-responsive">
								<table class="datatable_tag table table-bordered">
									<tr>
										<th>Fees Title</th>
										<td><?php echo $title ?></td>
									</tr>
									<tr>
										<th>Amount</th>
										<td><?php echo number_format($amount) ?></td>
									</tr>
									<tr>
										<th>Participant</th>
										<td><?php echo $participant ?></td>
									</tr>
									<tr>
										<th>Date Created</th>
										<td><?php echo $date ?></td>
									</tr>
								</table>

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