<?php
$title = "Edit Calendar";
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
							$current_date = date("d-m-Y");
							if (isset($_POST['create'])) {
								$session = $_POST['session'];
								$term = $_POST['term'];
								$sstart = $_POST['sstart'];
								$sstop = $_POST['sstop'];
								$tstart = $_POST['tstart'];
								$tstop = $_POST['tstop'];
								$nterm = $_POST['nterm'];
								$query = mysqli_query($con, "UPDATE calender set session = '$session', current_term = '$term', s_start = '$sstart', s_stop = '$sstop', t_start = '$tstart', t_stop = '$tstop', nterm = '$nterm' ");
								if (!$query) {
									die(mysqli_errno($con));
								} else {
									$details = "$admin_id updated calendar";
									$auth->Log($admin_id, 'admin', 'update_calendar', $details);
							?>
						</div>
						<div class="panel-body">
							<div class="alert alert-success ">
								<a href="#" class="close" data-dismiss="alert">
									&times;
								</a>
								calender has been updated successfully
							</div>
					<?php
								}
							}
							$s2  = mysqli_query($con, "SELECT * FROM  calender ");
							$sh2 = mysqli_fetch_array($s2);
							$session1 = $sh2['session'];
							$term1 = $sh2['current_term'];
							$sstart1 = $sh2['s_start'];
							$sstop1 = $sh2['s_stop'];
							$tstart1 = $sh2['t_start'];
							$tstop1 = $sh2['t_stop'];
							$nterm1 = $sh2['nterm'];


					?>
					<form method="POST">
						<label>Session</label>
						<input type="" name="session" class="form-control" placeholder="session" value="<?php echo $session1 ?>" required><br>
						<label>Term</label>
						<select name="term" class="form-control" required>
							<option value="">Participant</option>
							<?php
							$sl3 = mysqli_query($con, "SELECT sn,term FROM term");
							while ($sh13 = mysqli_fetch_array($sl3)) {
								$term_name = $sh13['term'];
								$term_sn = $sh13['sn'];
							?>
								<option <?= $term1 == $term_sn ? 'selected' : '' ?> value="<?php echo $term_sn ?>"><?= ucwords($term_name)  ?></option>
							<?php
							}
							?>
						</select><br>
						<label>Term Start</label>
						<input type="date" name="tstart" placeholder="Term starts (dd-mm-yyyy)" value="<?php echo $tstart1 ?>" class="form-control" required>
						<br>
						<label>Term ends</label>
						<input type="date" name="tstop" placeholder="Term stops (dd-mm-yyyy)" value="<?php echo $tstop1 ?>" class="form-control" required><br>
						<label>Session Start</label>
						<input type="date" name="sstart" placeholder="session starts (dd-mm-yyyy)" value="<?php echo $sstart1 ?>" class="form-control" required>
						<br>
						<label>Session ends</label>
						<input type="date" name="sstop" placeholder="session stops (dd-mm-yyyy)" value="<?php echo $sstop1 ?>" class="form-control" required><br>
						<label>Next Term Starts </label>
						<input type="date" name="nterm" placeholder="Next term starts (dd-mm-yyyy)" value="<?php echo $nterm1 ?>" class="form-control" required><br>
						<p class="text-center"><button class="btn btn-primary" name="create">Update</button></p>
					</form>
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