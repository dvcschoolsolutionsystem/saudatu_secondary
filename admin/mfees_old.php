<?php
$title = "Manage Fees";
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
								<h4>Manage fees</h4>
								<a href="cfee.php" class="btn btn-pink">
									<span class="glyphicon glyphicon-plus"></span> Create New fee</a>
								<a href="view_pin.php" class="btn btn-pink">
									Financial Statement</a> <a href="cleared_students.php" class="btn btn-pink">Cleared students</a>
								<a href="v_p_f.php" class="btn btn-pink">Paid Fees</a>

							</div>
							<div class="panel-body">
								<div class="table-responsive">
									<table id="fees_data" class="datatable_tag table table-bordered table-striped">
										<thead>
											<tr>
												<th>Fees</th>
												<th>Amount</th>
												<th>Participant</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$cal  = mysqli_query($con, "SELECT * FROM  calender ");
											$sh2 = mysqli_fetch_array($cal);
											$session = $sh2['session'];
											$term = $sh2['current_term'];
											$s2  = mysqli_query($con, "SELECT * FROM fees where session = '$session' AND term = '$term' ");
											while ($sh2 = mysqli_fetch_array($s2)) {
												$sn = $sh2['sn'];
												$title = $sh2['title'];
												$amount = $sh2['amount'];
												$participant = $sh2['participant'];
											?>
												<tr>
													<td><?php echo $title ?></td>
													<td><?php echo number_format($amount) ?></td>
													<td><?php echo $participant ?></td>
													<td><a href="#" data='deletefees.php?is=<?php echo $sn ?>' data-toggle='modal' data-target='.bs-example-modal-smsdel' class="btn btn-default remove"><span class="glyphicon glyphicon-trash"></span></a>
														<a href="fees_details.php?is=<?php echo $sn ?>" class="btn btn-default remove"><span class="glyphicon glyphicon-list-alt"></span></a>
													</td>

												</tr>
											<?php
											}
											?>
										</tbody>

									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-md-4">
						<div class="modal-box">
							<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">×</span>
										</button>
										<div class="modal-body">

											<h4 class="modal-title text-center title"><span class="glyphicon glyphicon-trash"></span> Delete Fees Confirmation</h4>
											<p class="text-center"><br> Are you sure you want to delete this Fees?<br><small>NB: this action cannot be reversed</small> </p>

											<center>
												<br>
												<button class="btn btn-success" data-dismiss="modal">Cancel</button>
												<a href="" class="btn btn-danger remove1" data="">Delete</a>
											</center>
										</div>
									</div>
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

	<script>
		$(document).ready(function() {
			$('.remove').click(function() {
				var dat = $(this).attr("data");
				$('.remove1').attr("href", dat);
			})
		})
	</script>
</body>

</html>