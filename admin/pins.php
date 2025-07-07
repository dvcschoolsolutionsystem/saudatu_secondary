<?php
$title = "Manage Fee Titles";
include 'includes/head.php';
?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			?>
			<div class="panel-body">
				<?php
				include "includes/fee_nav.php"
				?>
			</div>
			<div style="padding:20px">
				<?php
				if (isset($_POST['create'])) {
					$fee = mysqli_real_escape_string($con, $_POST['fee']);
					$student = mysqli_real_escape_string($con, $_POST['student']);
					$term = mysqli_real_escape_string($con, $_POST['term']);
					$session = mysqli_real_escape_string($con, $_POST['session']);
					$teller = mysqli_real_escape_string($con, $_POST['teller']);
					$pin = strtoupper(md5($student . $fee . $term . $session . $teller . uniqid()));
					if ($auth->countall3('pin', 'teller_no', $teller) > 0) {
						echo $auth->error("Teller number: $teller already exists");
					} elseif ($auth->countall3('pin', 'admission', $student, 'fees_id', $fee) > 0) {
						echo $auth->error("Payment PIN already exists for this student and this fee");
					} else {
						$sql = mysqli_query($con, "INSERT INTO pin(pin,teller_no,fees_id,admission,dates)VALUES('$pin','$teller','$fee','$student','$date')");
						if (!$sql) {
							die(mysqli_error($con));
						} else {
							$users = $_SESSION['users'];
							$details = "$users cretaed a new payment PIN for student:$student and PIN: $pin";
							$auth->Log($users, 'admin', 'create_fee_pin', $details);
							echo $auth->success("Payment PIN has been created successfully");
						}
					}
				}

				if (isset($_GET['action']) && $_GET['action'] == 'del') {
					$sn = $_GET['sn'];
					$pin = $auth->select14("pin", "pin", "sn", $sn);
					$sql = mysqli_query($con, "DELETE FROM pin WHERE sn = '$sn'");
					if (!$sql) {
						die(mysqli_error($con));
					} else {
						$users = $_SESSION['users'];
						$details = "$users deleted a payment PIN: $pin";
						$auth->Log($users, 'admin', 'delete_fee_title', $details);
						echo $auth->success("PIN deleted successfully");
					}
				}
				?>
			</div>
			<div class="content">
				<div class="col-sm-4 mb-10">
					<div class="content">

						<div class="report">
							<div class="panel-body">
								<form method="POST">
									<h3>Create new PIN</h3><br>

									<label>Select Student</label>
									<select required id="student_no" name="student" onchange="FetchFee()" class="form-control search_select change" style="height:100px">
										<option value="">Select Student</option>
										<?php
										$query3 = mysqli_query($con, "SELECT * FROM students ORDER BY fname");
										while ($fetch3 = mysqli_fetch_array($query3)) {
											$admission_no  = $fetch3['admission_no'];
											$name2 = $fetch3['lname'] . " " . $fetch3['fname'];
											echo "<option value='$admission_no' >$name2</option>";
										}
										?>
									</select><br><br>



									<label>Select Session</label>
									<select required id="session_no" name="session" onchange="FetchFee()" class="form-control search_select change" style="height:100px">
										<option value="">Select Session</option>
										<?php
										$current_session = $auth->Calender('session');

										$qss = mysqli_query($con, "SELECT session FROM fees GROUP BY session");
										while ($fss = mysqli_fetch_array($qss)) {
											$session  = $fss['session'];
											$x = '';
											if ($session == $current_session) {
												$x = 'selected';
											}
											echo "<option $x value='$session' >$session</option>";
										}
										?>
									</select><br><br>


									<label>Select Term</label>
									<select required id="term_no" name="term" onchange="FetchFee()" class="form-control search_select change" style="height:100px">
										<option value="">Select Term</option>
										<?php
										$current_term = $auth->Calender('term');

										$qss2 = mysqli_query($con, "SELECT term FROM fees GROUP BY term");
										while ($fss2 = mysqli_fetch_array($qss2)) {
											$term  = $fss2['term'];
											$x = '';
											if ($term == $current_term) {
												$x = 'selected';
											}
											$term_name = $auth->select14('term', 'term', 'sn', $term);
											echo "<option $x value='$term' >$term_name</option>";
										}
										?>
									</select><br><br>

									<div class="fee_div">

									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-8 mb-5">
					<div class="content">
						<div class="report">
							<div class="panel-body">
								<h3>All Payment PINs</h3><br>

								<div class="table-responsive ">
									<table id="pf_data" class="table table-bordered table-striped">
										<thead id="data">
											<tr>
												<th>SN</th>
												<th>Date Created</th>
												<th>PIN</th>
												<th>Student</th>
												<th>Payment</th>
												<th>Status</th>
												<th>Used Date</th>
												<th>Delete</th>
											</tr>
										</thead>
										<?php
										$x = 0;
										$sqlstr = "SELECT * FROM pin ORDER BY status";
										$stmt = $conn->prepare($sqlstr);
										$stmt->execute();
										$result = $stmt->get_result();
										while ($row = $result->fetch_assoc()) :
											$x++;
											extract($row);
											$sta = "Unused";
											if ($status > 0) {
												$sta = "Used";
											}
										?>
											<tr>
												<th class="text-center"><?= $x ?></th>
												<th class="text-center"><?= $dates ?></th>
												<th class="text-center"><?= $pin ?></th>
												<th class="text-center"><?= $admission ?></th>
												<th class="text-center"><?= $auth->select14('title', 'fees', 'code', $fees_id) ?></th>
												<th class="text-center"><?= $sta ?></th>
												<th class="text-center"><?= $used_date == "" ? "-" : $used_date ?></th>
												<th class="text-center"><a href='pins.php?sn=<?php echo $sn ?>&action=del' class='btn btn-danger'>Delete</a></th>

											</tr>
										<?php endwhile; ?>

									</table>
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
		function FetchFee() {
			$(".fee_div").empty();
			var student = $("#student_no").val();
			var session = $("#session_no").val();
			var term = $("#term_no").val();
			if (student != "" && session != "" && term != "") {
				$(".fee_div").html("<center>Loading fee...</center>");
				var formData = "key=FetchFee&student=" + student + "&term=" + term + "&session=" + session;
				$.get("load.php", formData, function(data) {
					$(".fee_div").html(data);
				})
			}
		}
	</script>
</body>

</html>