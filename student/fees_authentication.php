<?php
$title = "Pin Authentication";
include 'includes/head.php';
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
								<img src="<?php echo $img2 ?>" id="imgs" class="img-responsive">
								<h4><?php echo $name1 ?></h4>
								<i><?php echo $level ?></i>
							</div>
							<div class="panel-body">
								<h4>Pin Authentication</h4>
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST['pay'])) {
									$is = $_GET['is'];
									$pin = mysqli_real_escape_string($con, $_POST['pin']);
									$sql = mysqli_query($con, "SELECT * FROM pin where pin = '$pin'");
									$sql2 = mysqli_num_rows($sql);
									$sql5 = mysqli_fetch_array($sql);
									$sql6 = $sql5['status'];
									$sql17 = $sql5['admission'];
									$sql8 = $sql5['fees_id'];
									if ($sql2 == 0) {
										echo "<p class='alert alert-danger'>this pin does not exist</p>";
									} elseif ($sql6 == 1) {
										echo "<p class='alert alert-danger'>this pin has already been used</p>";
									} elseif ($sql17 != $admission) {
										echo "<p class='alert alert-danger'>your admission number does not match the admission number for the pin</p>";
									} elseif ($sql8 != $is) {
										echo "<p class='alert alert-danger'>this pin does not belong to this Fee</p>";
									} else {
										$sl2 = mysqli_query($con, "UPDATE pin set status = '1' where pin = '$pin' ");

										$sql3 = mysqli_query($con, "SELECT * FROM fees where sn = '$is' ");
										$sh3 = mysqli_fetch_array($sql3);
										$date = date('d-m-y');
										$receipt = rand(1000000, 1000000000);
										$q1 = $sh3['sn'];
										//$q2 = $sh3['title'];
										$q4 = $admission;
										$q5 = $sh3['amount'];
										$q6 = $sh3['title'];
										$method = "manual";
										$reference = date('Y') . rand(40005000, 50006000);
										$msql3 = mysqli_query($con, "SELECT * FROM calender");
										$fetch3 = mysqli_fetch_array($msql3);
										$session = $fetch3['session'];
										$term = $fetch3['current_term'];
										$sql4 = mysqli_query($con, "INSERT into paid_fees (fees_id,student,receiptid,dates,amount,title,session,term,method,reference_id) VALUES ('$is', '$q4','$receipt','$date','$q5','$q6','$session','$term','$method','$reference')");

										if (!$sql4) {
											die(mysqli_error($con));
										} else {

								?>
											<div class="alert alert-success ">
												<a href="#" class="close" data-dismiss="alert">
													&times;
												</a>
												payment made successfully you can print your receipt
											</div>
								<?php
										}
									}
								}

								?>
								<form method="POST">
									<input type="" name="pin" placeholder="pin" class="form-control"><br>
									<p class="text-center"><button type="submit" class="btn btn-primary" name="pay">Make payment</button></p>
								</form>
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