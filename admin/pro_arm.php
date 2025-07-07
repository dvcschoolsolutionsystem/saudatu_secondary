<?php
$title = "Vet Result";
include 'includes/head.php';
// if (isset($_GET['is'])) {
// 	$is = $_GET['is'];
// 	$user = $_SESSION['users2'];
// 	$me = $auth->select14('sn', 'staff', 'employee', $user);
// 	if ($auth->countall5('subject', 'sn', $is, 'teacher', $me) < 1) {
// 		header('Location:subject.php');
// 		exit;
// 	}
// } else {
// 	header('Location:subject.php');
// 	exit;
// }
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<div style="text-align: center;border:1px solid #d7d7d7; border-radius: 4px; padding: 3px;margin-bottom:10">
									<div class="row">
										<div class="col-lg-1"><img src="<?= $auth->SiteLogo() ?>" style="width: 90px; height: 90px;"></div>

										<div class="col-lg-10">
											<h4 class="text-center" style="font-weight: bold;"><?= $auth->Web("name") ?></h4>
											<p style="text-align: center; font-weight: bold;">Subject Sheet</p>
										</div>

									</div>
								</div>
								<form method="get" action="vet.php">
									<label>Select Class</label>
									<select class="form-control search_select" name="class" required onchange="Load('FetchClass',this.value)">
										<option value="">Select Class</option>
										<?php
										$get_function = mysqli_query($con, "SELECT * FROM class");
										while ($show_function = mysqli_fetch_array($get_function)) {
											$class_sn = $show_function['sn'];
											$class = $show_function['class'];
											$type = $show_function['type'];
										?>
											<option value="<?= $class_sn ?>"><?= $class ?></option>
										<?php } ?>
									</select>
									<label>Select subject</label>
									<select class="form-control search_select FetchClass" name="is" required>
										<option selected disabled value="">Select Class first</option>
									</select>



									<label>Select Session</label>
									<select class="form-control" name="sessioon">
										<option value="">Select Session </option>
										<?php
										$old_res = mysqli_query($con, "SELECT * FROM result group by session");
										while ($old_res2 = mysqli_fetch_array($old_res)) {
											$sessioon = $old_res2['session'];
											echo "<option value='$sessioon'>$sessioon</option>";
										}

										?>
									</select>


									<label>Select Term</label>
									<select class="form-control" name="termm">
										<option value="">Select Term </option>
										<?php
										$old_res = mysqli_query($con, "SELECT * FROM result group by term");
										while ($old_res2 = mysqli_fetch_array($old_res)) {
											$term = $old_res2['term'];
											$t = $auth->select14('term', 'term', 'sn', $term);
											echo "<option value='$term'>$t</option>";
										}

										?>
									</select>
									<br>
									<br>
									<center>
										<button class="btn btn-success" type="submit">View</button>
									</center>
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

	</html>