<?php
$title = "Set up a new term";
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

				<div class="panel-body">
					<?php
					$s2  = mysqli_query($con, "SELECT * FROM calender ");
					$sh2 = mysqli_fetch_array($s2);
					$sn = $sh2['sn'];
					$session = $sh2['session'];
					$term = $sh2['current_term'];
					$sstart = $sh2['s_start'];
					$sstop = $sh2['s_stop'];
					$tstart = $sh2['t_start'];
					$tstop = $sh2['t_stop'];


					if ($term == '1') {
						$new_term = '2';
						$new_session = $session;
						$new_sstart = $sstart;
						$new_sstop = $sstop;
					} elseif ($term == '2') {
						$new_term = '3';
						$new_session = $session;
						$new_sstart = $sstart;
						$new_sstop = $sstop;
					} elseif ($term == '3') {
						$new_term = '1';
						$fyear = substr($session, 0, 4) + 1;
						$syear = substr($session, -4) + 1;
						$new_session = $fyear . '/' . $syear;
						$new_sstart = '';
						$new_sstop = '';
					}
					$current_date = date("d-m-Y");
					if (isset($_POST['create'])) {
						// delete oudated information in the db
						$itm = mysqli_query($con, "INSERT IGNORE into session SELECT * FROM calender");
						if (!$itm) {
							die(mysqli_error($con));
							exit();
						}
						// $sql3 = mysqli_query($con, "TRUNCATE anoucement");
						// $sql4 = mysqli_query($con, "TRUNCATE event");
						// $sql6 = mysqli_query($con, "TRUNCATE status");
						// $sql6 = mysqli_query($con, "TRUNCATE notification");
						// $sql5 = mysqli_query($con, "UPDATE result_query SET status = '1'");
						//start the setup process

						$session = $_POST['session'];
						$term = $_POST['term'];
						$sstart = $_POST['sstart'];
						$sstop = $_POST['sstop'];
						$tstart = $_POST['tstart'];
						$tstop = $_POST['tstop'];
						$query = mysqli_query($con, "UPDATE calender set session = '$session', current_term = '$term', s_start = '$sstart', s_stop = '$sstop', t_start = '$tstart', t_stop = '$tstop' ");
						if (!$query) {
							die(mysqli_errno($con));
						} else {
							$details = "$admin_id created new term";
							$auth->Log($admin_id, 'admin', 'create_term', $details);
					?>
				</div>
				<div class="panel-body">
					<div class="alert alert-success ">
						<a href="#" class="close" data-dismiss="alert">
							&times;
						</a>
						Term has been added successfully
					</div>
			<?php
						}
					}
			?>
			<form method="POST">
				<label>Session</label>
				<input type="text" name="session" class="form-control" placeholder="session" value="<?php echo $new_session ?>" required><br>
				<label>Session Starts</label>
				<input type="" name="sstart" placeholder="session starts" class="form-control" value="<?php echo $new_sstart ?>" required>
				<br>
				<label>Session Ends</label>
				<input type="" name="sstop" placeholder="session stops" class="form-control" required value="<?php echo $new_sstop ?>"><br>
				<label>New Term</label>
				<select name="term" class="form-control" required>
					<option value="">Participant</option>
					<?php
					$sl3 = mysqli_query($con, "SELECT sn,term FROM term");
					while ($sh13 = mysqli_fetch_array($sl3)) {
						$term_name = $sh13['term'];
						$term_sn = $sh13['sn'];
					?>
						<option <?= $new_term == $term_sn ? 'selected' : '' ?> value="<?php echo $term_sn ?>"><?= ucwords($term_name)  ?></option>
					<?php
					}
					?>
				</select>
				<br>
				<label>New Term Starts</label>
				<input type="date" name="tstart" placeholder="Term starts" class="form-control" required>
				<br>
				<label>New Term Ends</label>
				<input type="date" name="tstop" placeholder="Term stops" class="form-control" required><br>
				<button class="btn btn-primary" name="create">Create</button>
			</form>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>
</body>

</html>