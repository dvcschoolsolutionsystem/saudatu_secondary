<?php
$title = "Payments";
include 'includes/head.php';
if (isset($_GET['reference']) && isset($_SESSION['paying_id'])) {
	$reference = $_GET['reference'];
	if ($auth->countall5('paid_fees', 'reference_id', $reference, 'student', $my_admission_no) > 0) {
		header("location:finance.php");
		exit;
	}
} else {
	header("location:finance.php");
	exit;
}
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
						<div class="panel panel-default">
							<div class="panel-body">
								<?php
								if (isset($_GET['reference']) && isset($_SESSION['paying_id'])) {
									$is = $_SESSION['paying_id'];
									$reference = $_GET['reference'];
									$amount = $_GET['amount'];
									$method = "online";
									$sql3 = mysqli_query($con, "SELECT * FROM fees where sn = '$is' ");
									$sh3 = mysqli_fetch_array($sql3);
									$date = date('d-m-y');
									$receipt = rand(1000000, 1000000000);
									$q1 = $sh3['sn'];
									//$q2 = $sh3['title'];
									$q4 = $my_admission_no;
									$q5 = $_GET['amount'];
									$q6 = $sh3['title'];
									$payment_session = $sh3['session'];
									$term = $sh3['term'];
									$sql4 = mysqli_query($con, "INSERT into paid_fees (term,fees_id,student,receiptid,dates,amount,title,session,reference_id,method) VALUES ('$term','$is', '$q4','$receipt','$date','$q5','$q6','$payment_session','$reference','$method')");

									if (!$sql4) {
										die(mysqli_error($con));
									} else {

								?>
										<div class="alert alert-success ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											<h3 class="text-center">Payment Successful</h3>
											<p class="text-center" style="font-size: 50px;"><span class="glyphicon glyphicon-ok-circle"></span></p>
											<p class="text-center">Your payment of <?= $currency . number_format($amount, 2) ?> was successfull with the reference no: <?php echo $reference ?> and receipt no: <?php echo $receipt ?>. You can now print print your receipt </p>

											<p class="text-center"><a href="finance.php" class="btn btn-success btn-sm">Print Receipt</a></p>
										</div>
								<?php
									}
								} else {
									header("location:finance.php");
								}

								?>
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