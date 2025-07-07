<?php
$title = "Finance";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php
			include("includes/nav.php");
			?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="rest">
								<div class="">
									<center>
										<img height="100" src="<?= $auth->SiteLogo() ?>">
									</center>
									<div id="contentx">
										<h4 class="text-center"> <?= $auth->Web('name') ?></h4>
										<?php
										$term = $auth->Calender('term');
										$term_name = $auth->select14('term', 'term', 'sn', $term);
										$session = $auth->Calender('session');
										?>
										<h4 class="text-center">Financial Statement For <?php echo $name1 ?> For <?php echo $session . " " . $term_name  ?></h4>
										<div class="col-lg-6 col-sm-12">
											<div class="table-responsive">
												<table class="table table-bordered table-striped">
													<tr>
														<th colspan="4">Fees Breakdown</th>
													</tr>
													<tr>
														<th>Fees</th>
														<th>Amount</th>
														<th>Paid</th>
														<th>Act</th>
													</tr>
													<?php
													$my_fees = $auth->GetFees($my_admission_no);
													$total = $total_paid = 0;
													$class = $auth->select14('class', 'students', 'admission_no', $my_admission_no);

													foreach ($my_fees as $code1) {
														$sl2 = mysqli_query($con, "SELECT * FROM fees where code = '$code1'");
														while ($sh2 = mysqli_fetch_array($sl2)) {
															$sn1 = $sh2['sn'];
															$title = $sh2['title'];
															$amount = $sh2['amount'];
															$total += $amount;
															$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where  student = '$my_admission_no' and fees_id = '$sn1'");
															$num1 = mysqli_num_rows($mis3);
															if ($num1 > 0) {
																$pay_check = mysqli_query($con, "SELECT SUM(amount) AS paid  FROM paid_fees where student = '$my_admission_no' and fees_id = '$sn1'");
																$res = mysqli_fetch_array($pay_check);
																$paid = $res['paid'];
																if ($paid < $amount) {
																	$action = "<a href='card_payment.php?id=$sn1' class='btn btn-warning'>Balance Payment</a> ";
																	$bal = $amount - $paid;
																} else {
																	$action = "<a href='javascript:;' class='btn btn-info'>Paid</a>";
																}
															} else {
																$paid = 0;
																$action = "<a href='card_payment.php?id=$sn1' class='btn btn-primary'>Pay</a> ";
															}
															$total_paid += $paid;
													?>
															<tr>
																<td><?php echo $title ?></td>
																<td><?php echo number_format($amount) ?></td>
																<td><?php echo number_format($paid) ?></td>
																<td>
																	<?= $action ?>
																</td>
															</tr>
													<?php
														}
													}
													?>
													<tr>
														<th>Total</th>
														<th><?php echo number_format($total) ?></th>
														<th><?php echo number_format($total_paid) ?></th>
													</tr>
													<?php
													$check = mysqli_query($con, "SELECT SUM(amount) AS ttotal  FROM paid_fees where student = '$admission' and session = '$session' and term = '$term'");
													$res = mysqli_fetch_array($check);
													$sum = $res['ttotal'];
													?>


												</table>
											</div>
										</div>
										<div class="col-lg-6 col-sm-12">
											<div class="table-responsive">
												<table class="table table-bordered table-striped">
													<tr>
														<th colspan="4">Payment History</th>
													</tr>
													<tr style="padding: 2px;">
														<th>Title</th>
														<th>Amount</th>
														<th>Date</th>
														<th>Receipt</th>
													</tr>
													<?php

													$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where  student = '$admission' and session = '$session' and term = '$term' ");
													while ($mis4 = mysqli_fetch_array($mis3)) {
														$title1 = $mis4['title'];
														$amount1 = $mis4['amount'];
														$refrence_id1 = $mis4['reference_id'];
														$date1 = $mis4['dates'];
													?>
														<tr>
															<td><?php echo $title1 ?></td>
															<td><?php echo number_format($amount1) ?></td>
															<td><?php echo $date1 ?></td>
															<td><a href='receipt.php?transactionid=<?php echo $refrence_id1 ?> ' class='btn btn-default'>Receipt</a></td>
														</tr>
													<?php
													}
													?>
													<tr>
														<td colspan="1">Total</td>
														<td><?php echo number_format($sum)  ?></td>
													</tr>
													<tr>
														<td colspan="1">Balance </td>
														<td><?php echo number_format($total - $sum)  ?></td>
													</tr>
												</table>
											</div>

										</div>
										<div class="col-lg-12">
											<p class="text-center">&copy <?php echo date("Y") ?> <?php echo $auth->Web('name')  ?></p>
										</div>
									</div>
									<div class="col-lg-12">
										<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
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
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>
</body>

</html>