<?php
$title = "Create Subject";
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
							<div class="panel-body">
								<a href="csubject.php" class="btn btn-pink"><span
										class="glyphicon glyphicon-plus"></span> Create new subject</a>
								<?php
								$sql = mysqli_query($con, "SELECT * FROM elective_window");
								$dop = mysqli_fetch_array($sql);
								$status_q = $dop['status'];
								if ($status_q == 0) {
									?>
									<!-- <a href="lock_elective.php?data=1" class="btn btn-pink"><span class="glyphicon glyphicon-lock"></span> Lock Elective subject</a> -->
									<?php
								} else {
									?>
									<!-- <a href="lock_elective.php?data2=0" class="btn btn-pink">open Elective subject</a> -->
									<?php
								}
								?>
								<!-- <a class="btn btn-pink" href="isubject.php"><span class="glyphicon glyphicon-import"></span> Import subjects</a> -->
							</div>
						</div>
						<div class="panel-body">
							<?php
							$errors = $successes = [];
							if (isset($_POST['create'])) {
								$title = mysqli_real_escape_string($con, $_POST['title']);
								$code = mysqli_real_escape_string($con, $_POST['code']);
								$type = mysqli_real_escape_string($con, $_POST['type']);
								$participant = mysqli_real_escape_string($con, $_POST['participant']);
								$teacher = mysqli_real_escape_string($con, $_POST['teacher']);
								$selected_class = mysqli_real_escape_string($con, $_POST['class']);
								$dates = $date = date("d-m-y");
								$code = trim($code);
								$title = trim($title);
								$type = trim($type);
								$code = strtoupper($code);
								$code_check = "$code-JSS1";
								$code_check2 = "$code-SS1";
								if ($auth->countall3('subject', 'code', $code) > 0) {
									echo $auth->error("$title already exits");
								} else {

									$classes = [];
									if ($selected_class == "all") {
										$sql = mysqli_query($conn, "SELECT sn FROM class WHERE status = 1 AND type = '$participant' ORDER BY sn");
									} else {
										$sql = mysqli_query($conn, "SELECT sn FROM class WHERE status = 1 AND sn = '$selected_class' ORDER BY sn");
									}
									while ($row = mysqli_fetch_array($sql)) {
										array_push($classes, intval($row['sn']));
									}
									foreach ($classes as $class) {
										$cl = $auth->select14('class', 'class', 'sn', $class);
										$new_code = $code . '-' . str_replace(' ', '', $cl);
										if ($auth->countall3('subject', 'code', $new_code) > 0) {
											$err_msg = "Could not add $title for $cl ($new_code already exists)";
											array_push($errors, $err_msg);
											continue;
										}

										$sqlstr = "INSERT INTO subject(title,code,teacher,dates,participant,type,class) VALUES(?,?,?,?,?,?,?)";
										$stmt = $conn->prepare($sqlstr);
										$stmt->bind_param("ssssssi", $title, $new_code, $teacher, $date, $participant, $type, $class);
										if ($stmt->execute()) {
											$msg = "$title added for $cl successfully";
											array_push($successes, $msg);
										} else {
											$err_msg = "Could not add $title for $cl. ERR:" . $conn->error;
											array_push($errors, $err_msg);
										}
									}
								}
							}


							if (count($errors) > 0) {
								foreach ($errors as $error) {
									echo $auth->error($error);
								}
							}




							if (count($successes) > 0) {
								foreach ($successes as $success) {
									echo $auth->success($success);
								}
							}
							?>
							<form method="POST">
								<label>Subject Title</label>
								<input type="" name="title" class="form-control" placeholder="Subject title"
									required><br>
								<!-- <input type="hidden" name="teacher" value=""> -->
								<label>Subject Short Code</label>
								<input type="" name="code" class="form-control" placeholder="Subject short code"
									required><br>
								<label>Subject Type</label>
								<select class="form-control" name="type" required>
									<option value="">Subject Type</option>
									<option value="compulsory">Compulsory</option>
									<option value="elective">Elective</option>
								</select><br>

								<label>Subject Participant</label>
								<select name="participant" class="form-control" required id="participants">
									<option value="">Participant</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT type FROM class GROUP BY type HAVING COUNT( *)>0");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$type = $sh13['type'];

										$type_text = ucwords($type) . " School";
										if ($type == "special") {
											$type_text = $auth->select14('class', 'class', 'type', $type) . " class";
										}
										?>
										<option value="<?php echo $type ?>"><?= $type_text ?></option>
										<?php
									}
									?>
								</select><br>


								<label>Select Class</label>
								<select name="class" id="opt" class="form-control" required>
									<option value="">Select Participant first</option>
								</select><br>


								<label>Subject Teacher</label>
								<select name="teacher" class="form-control search_select">
									<option value="">Teacher</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT sn,fname,lname FROM staff");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$sn = $sh13['sn'];
										$fname = $sh13['fname'];
										$lname = $sh13['lname'];
										?>
										<option value="<?php echo $sn ?>"><?= "$fname $lname" ?></option>
										<?php
									}
									?>
								</select><br>
								<br>
								<button class="btn btn-primary" name="create">Create</button>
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
	<script type="text/javascript">
		$(document).ready(function () {
			$('#participants').change(function () {
				var type = $(this).val();
				if (type == "") {
					return;
				}
				$.ajax({
					url: "load.php",
					method: "GET",
					data: {
						type: type,
						key: "FetchClassByType"
					},
					success: function (data) {
						// alert(data)
						$("#opt").html(data);
					}
				});
			});
		});
	</script>
</body>

</html>
