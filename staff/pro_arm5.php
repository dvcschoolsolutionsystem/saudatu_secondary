<?php
$title = "Select Class";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$user = $_SESSION['users2'];
	$me = $auth->select14('sn', 'staff', 'employee', $user);
	if ($auth->countall5('subject', 'sn', $is, 'teacher', $me) < 1) {
		header('Location:subject.php');
		exit;
	}
} else {
	header('Location:subject.php');
	exit;
}
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<?php
							$is = $_GET['is'];
							$sl2 = mysqli_query($con, "SELECT * from subject where sn = '$is'");
							$sh2 = mysqli_fetch_array($sl2);
							$code = $sh2['code'];
							$participant = $sh2['participant'];
							$subject = $sh2['title'];
							$type = $sh2['type'];
							$subject_id = $sh2['sn'];
							?>
							<div class="panel-body">
								<div style="text-align: center;border:1px solid #d7d7d7; border-radius: 4px; padding: 3px;margin-bottom:10">
									<div class="row">
										<div class="col-lg-1"><img src="<?= $auth->SiteLogo() ?>" style="width: 90px; height: 90px;"></div>

										<div class="col-lg-10">
											<h4 class="text-center" style="font-weight: bold;"><?= $auth->Web("name") ?></h4>
											<p style="text-align: center; font-weight: bold;">Subject Assignment</p>
										</div>

									</div>
									<br>
									<?php
									$arm = mysqli_query($con, "SELECT * FROM class where type = '$participant' ");
									while ($arm2 = mysqli_fetch_array($arm)) {
										$sn = $arm2['sn'];
										$s_arm = $arm2['class'];
									?>


										<a href="c_assignment.php?is=<?php echo $is ?>&class=<?php echo $sn ?>" class="btn btn-danger"><?php echo $s_arm ?></a>
									<?php
									}
									?>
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

	</html>