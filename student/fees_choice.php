<?php
$title = "Fee Payment";
include 'includes/head.php';
if (isset($_GET['id'])) {
	$id = $_GET['id'];
	if ($auth->countall3('fees', 'sn', $id) != 1) {
		header("location:finance.php");
		exit;
	}
	$payment_title = $auth->select14('title', 'fees', 'sn', $id);
	$payment_amount = $auth->select14('amount', 'fees', 'sn', $id);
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
			if (isset($_GET['id'])) {
				$id = $_GET['id'];
				if ($auth->countall3('fees', 'sn', $id) != 1) {
					header("location:finance.php");
				}
				$payment_title = $auth->select14('title', 'fees', 'sn', $id);
				$payment_amount = $auth->select14('amount', 'fees', 'sn', $id);
			} else {
				header("location:finance.php");
			}
			?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-heading" id="P_heading">
								<?php
								$link = "";
								if (isset($_POST['proceed'])) {
									$method = $_POST['method'];
									if ($method == "pin") {
										$link = "fees_authentication.php?id=$id";
									} else {
										$link = "card_payment.php?id=$id";
									}
								}
								?>
							</div>
							<div class="panel-body">
								<center>
									<h4><?= $currency ?><?= number_format($payment_amount, 2) ?> Payment for <?= $payment_title ?></h4>
								</center>
								<h4>Select payment option</h4>
								<br>
								<form method="POST" action="">
									<ul class="list-group">
										<li class="list-group-item">
											<p>Manual Payment <input required type="radio" name="method" value="pin"></p>
										</li>
										<li class="list-group-item">
											<p>Online Payment <input required type="radio" name="method" value="card"> <i class="fa fa-cc-mastercard"></i> </p>
										</li>
									</ul>
									<p class="text-center"><button type="submit" name="proceed" class="btn btn-success">PROCEED</button></p>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<input type="hidden" value="<?= $link ?>" id="link_to">
	</main>
	<?php
	include 'includes/footer.php';
	?>
	<script>
		var link = $("#link_to").val();
		if (link != "") {
			location.href = link;
		}
	</script>
</body>

</html>