<?php
$title = "Lock Student Result";
include 'includes/head.php';
?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			$class = $term =  $result_type = $session = "All";
			if (isset($_GET)) {
				extract($_GET);
			}
			?>
			<div class="content">
				<div class="col-sm-12 mb-5">
					<div class="content">

						<div class="panel-body">
							<form class="form-horizontal" method="GET">
								<div class="row">
									<div class="col-md-6 col-lg-6">
										<label>Result type</label>
										<select class="form-control" name="result_type" id="result_type">
											<option selected value="<?= $result_type ?>"><?= $result_type ?></option>
											<option value="All">All</option>
											<option value="Mid Term Report">Mid Term Report</option>
											<option value="End of Term Report">End of Term Report</option>
										</select>
									</div>
									<div class="col-md-6 col-lg-6">
										<label>Session</label>
										<select class="form-control" name="session" id="session">
											<option selected value="<?= $session ?>"><?= $session ?></option>
											<option value="All">All</option>
											<?php
											$ssql = mysqli_query($conn, "SELECT session FROM result GROUP BY session");
											while ($row = mysqli_fetch_array($ssql)) :
											?>
												<option value="<?= $row['session'] ?>"><?= $row['session'] ?></option>
											<?php endwhile; ?>
										</select>
									</div>
									<div class="col-md-6 col-lg-6">
										<label>Term</label>
										<select class="form-control" name="term" id="term">
											<option selected value="<?= $term ?>"><?= $term == "All" ? "All" : $auth->select14('term', 'term', 'sn', $term) ?></option>
											<option value="All">All</option>
											<?php
											$ssql = mysqli_query($conn, "SELECT term FROM result GROUP BY term");
											while ($row = mysqli_fetch_array($ssql)) :
												$term_sn = $row["term"];
											?>
												<option value="<?= $row['term'] ?>"><?= $auth->select14('term', 'term', 'sn', $term_sn) ?></option>
											<?php endwhile; ?>
										</select>
									</div>
									<div class="col-md-6 col-lg-6">
										<label>Class</label>
										<select class="form-control" name="class" id="class">
											<option selected value="<?= $class ?>"><?= $class == "All" ? "All" : $auth->select14('class', 'class', 'sn', $class) ?></option>
											<option value="All">All</option>
											<?php
											$ssql = mysqli_query($conn, "SELECT class FROM result GROUP BY class");
											while ($row = mysqli_fetch_array($ssql)) :
												$class_sn = $row["class"];
											?>
												<option value="<?= $row['class'] ?>"><?= $auth->select14('class', 'class', 'sn', $class_sn) ?></option>
											<?php endwhile; ?>
										</select>
									</div>
								</div>
								<center>
									<br>
									<button type="submit" class="btn btn-success">Search</button>
									<br><br>
								</center>
							</form>




















							<?php
							if (isset($_GET['class'])) {
							?>
								<style>
									.loading {
										display: none;
									}
								</style>
								<div class="table-responsive" id="record">
									<table id="student_data" class="datatable_tag table table-bordered table-striped">
										<thead>
											<tr>
												<th>S/N</th>
												<th>Admission no</th>
												<th>Name</th>
												<th>Session</th>
												<th>Term</th>
												<th>Class</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$serial_sn = 0;
											$s2 = "SELECT * FROM result WHERE sn > 0";
											if ($class != "All") {
												$s2 .= " AND class = '$class'";
											}
											if ($term != "All") {
												$s2 .= " AND term = '$term'";
											}
											if ($session != "All") {
												$s2 .= " AND session = '$session'";
											}
											if ($result_type != "All") {
												if ($result_type == "Mid Term Report") {
													$s2 .= " AND (exam_type = 'assignment_mid_term' OR exam_type = 'note_attendance_mid_term' OR exam_type = 'first_periodic_test_mid_term')";
												} else {
													$s2 .= " AND (exam_type = 'CA1' OR exam_type = 'CA2' OR exam_type = 'CA3' OR exam_type = 'ett')";
												}
											}

											$s2 .= " GROUP BY student";
											$query  = mysqli_query($con, $s2);
											while ($sh2 = mysqli_fetch_array($query)) {
												extract($sh2);
												$class_name = $auth->select14('class', 'class', 'sn', $class);
												$fname = $auth->select14('fname', 'students', 'admission_no', $student);
												$lname = $auth->select14('lname', 'students', 'admission_no', $student);
												$serial_sn++;
												$lc = $uc = "";
												if ($locked == 0) {
													$uc = "style='display:none'";
												} else {
													$lc = "style='display:none'";
												}
											?>

												<tr>
													<td><?php echo $serial_sn ?></td>
													<td><?= $student ?></td>
													<td><?= "$lname $fname" ?></td>
													<td><?= $session ?></td>
													<td><?= $auth->select14('term', 'term', 'sn', $term) ?></td>
													<td><?= $class_name ?></td>
													<td>
														<a href='javascript:;' <?= $lc ?> onclick="LockRes('<?= $sn ?>','uc',this,'Are you sure you want to lock this result?')" class='btn locks<?= $sn ?> lc<?= $sn ?> '><span class="glyphicon glyphicon-lock"></span> LOCK</a>
														<a href='javascript:;' <?= $uc ?> onclick="LockRes('<?= $sn ?>','lc',this,'Are you sure you want to unlock this result?')" class='btn locks<?= $sn ?> uc<?= $sn ?>'><span class=glyphicon glyphicon-lock glyphicon-lock-open"></span> UNLOCK</a>
													</td>
												</tr>

											<?php
											}
											?>
										</tbody>
									</table>
									<!-- pagenation -->
								</div>
							<?php } ?>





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
		function LockRes(sn, type, x, msg) {
			if (confirm(msg)) {
				$(".locks" + sn).show();
				$(x).hide();
				var formData = "key=LockStdResult&sn=" + sn;
				$.post("../class.php/", formData);
			}
		}
	</script>
</body>

</html>