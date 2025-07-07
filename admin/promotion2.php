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
			$clas = $_GET['clas'];
			$session = $_GET['session'];
			$class_name = $auth->select14('class', 'class', 'sn', $clas);
			?>
			<div class="content">
				<div class="col-sm-12 mb-5">
					<div class="content">
						<div class="panel-body">
							<center>
								<h4>Promotion exercise for <?= $class_name ?>, <?= $session ?> session</h4>
							</center>
							<div class="table-responsive">
								<table class="datatable_tag table table-bordered table-striped">
									<thead>
										<tr>
											<td>S/N</td>
											<td>Admission no</td>
											<td>Overall score (/100%)</td>
											<td>Status</td>
											<td>Action</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$serial = 0;
										$s2  = mysqli_query($conn, "SELECT * FROM status where class = '$clas' AND session= '$session'");
										if (mysqli_num_rows($s2) == 0) {
											echo "no record found";
										} else {
											while ($sh2 = mysqli_fetch_array($s2)) {
												extract($sh2);
												$serial++;
												$x = "Promote";
												$new_status = "promoted";
												if ($status == "promoted") {
													$x = "Repeat";
													$new_status = "to repeat";
												}

										?>

												<tr>
													<td><?= $serial ?></td>
													<td><?= $student ?></td>
													<td><?= $overall ?>%</td>
													<td><?= $status ?></td>
													<td>
														<button onclick="UpdatePromotion('<?= $sn ?>','<?= $new_status ?>','<?= $x ?>',this)" class="btn btn-primary btn-sm compute_btn2"><?= $x ?></button>
													</td>
												</tr>
											<?php
											}

											?>
									</tbody>

								<?php
										}
								?>
								</table>
								<div class="thumbnail">
									<h4 class="text-center">Summary</h4>
									<p class="text-center">
										<?php
										$for_good = mysqli_query($conn, "SELECT student from status where class ='$clas' AND session = '$session' AND status = 'promoted' ");
										echo $no_pro = mysqli_num_rows($for_good) . " Students Promoted while ";
										$for_bad = mysqli_query($conn, "SELECT student from status where class = '$clas' AND session = '$session' AND status = 'to repeat' ");
										echo $no_rep = mysqli_num_rows($for_bad) . " students  are to repeat";
										?></p>
								</div>
							</div>
						</div>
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
	<script>
		function UpdatePromotion(sn, new_status, text, x) {
			if (confirm('Are you sure you want to ' + text + ' this student?')) {

				$('.compute_btn2').attr("disabled", true);
				$(x).html("Processing...");
				var arm = '';
				var formData = "key=UpdatePromotion&sn=" + sn + "&new_status=" + new_status;
				// alert(formData);
				// return;
				$.post("../class.php/", formData, function(res) {
					$("#redr_add").val('');
					console.log(res);
					$('.compute_btn2').attr("disabled", false);
					// $(x).html("Compute now");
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
		}
	</script>
</body>

</html>