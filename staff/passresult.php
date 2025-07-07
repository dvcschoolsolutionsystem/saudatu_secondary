<?php
$title = "Upload Result";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$user = $_SESSION['users2'];
	// $me = $auth->select14('sn', 'staff', 'employee', $user);
	// if ($auth->countall5('subject', 'sn', $is, 'teacher', $me) < 1) {
	// 	header('Location:subject.php');
	// 	exit;
	// }
} else {
	header('Location:subject.php');
	exit;
}
ob_start();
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
								<?php
								//get some details from the calander
								$qx = mysqli_query($conn, "SELECT * FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$session = $current_session = $sh3['session'];
								$term = $current_term = $sh3['current_term'];
								$current_term_name = $auth->select14('term', 'term', 'sn', $current_term);
								?>
								<?php
								ob_start();
								if (isset($_POST['create'])) {
									$subject = $_GET['is'];
									$name = mysqli_real_escape_string($conn, $_POST['name']);
									// $type = mysqli_real_escape_string($conn, $_POST['type']);
									$type = "total";
									$class = $auth->select14('class', 'subject', 'sn', $subject);

									$selected_session = mysqli_real_escape_string($conn, $_POST['session']);
									$selected_term = mysqli_real_escape_string($conn, $_POST['term']);
									// $class = mysqli_real_escape_string($conn, $_POST['class']);
									$uniq = uniqid();
									$error_msg = "";


									$ca1_status = $auth->select14('status', 'result_query', 'result', 'CA1');
									$ca2_status = $auth->select14('status', 'result_query', 'result', 'CA2');
									$exam_status = $auth->select14('status', 'result_query', 'result', 'ett');
									if ($type == "total") {
										if ($ca1_status == 0 || $ca2_status == 0 || $exam_status == 0) {
											$proceed = 0;
											$error_msg = "uploading or editing of result has been restrained by the administrator";
										} else {
											$proceed = 1;
										}
									} else {
										$c_status = $auth->select14('status', 'result_query', 'result', $type);
										if ($c_status == 0) {
											$proceed = 0;
											$error_msg = "uploading or editing of $type result has been restrained by the administrator";
										} else {
											$proceed = 1;
										}
									}
									if ($proceed == 0) {
										echo $auth->error($error_msg);
									}else {
										$sqlmix = mysqli_query($conn, "SELECT sn FROM  result_record where subject = '$subject' AND type= '$type'  AND session = '$selected_session' and term = '$selected_term'");
										if (mysqli_num_rows($sqlmix) > 0) {
											$x_check = mysqli_fetch_array($sqlmix);
											$resultid = $x_check['sn'];
											echo "<script>window.location.href='uploadresult.php?resultid=$resultid';</script>";
											exit;
										} else {
											$sqlxx = mysqli_query($conn, "INSERT INTO result_record (added_by,name,session,term,subject,class,type,uniq)VALUES('$admin_id','$name','$selected_session','$selected_term','$subject','$class','$type','$uniq')");
											if (!$sqlxx) {
												die(mysqli_error($conn));
											} else {
												$resultid = $conn->insert_id;
												$c = $auth->select14('class', 'class', 'sn', $class);
												$s = $auth->select14('title', 'subject', 'sn', $subject);
												$details = "$admin_id added result for subject: $s for class: $c";
												$auth->Log($admin_id, 'staff', 'add_result', $details);
												echo "<script>window.location.href='uploadresult.php?resultid=$resultid';</script>";
												exit;
											}
										}
									}
								}
								?>
								<form method="POST">
									<?php
									if (isset($_GET['is'])) {
										$snx = $_GET['is'];
									}
									$q1 = mysqli_query($conn, "SELECT * FROM subject where sn = '$snx'");
									$sh2 = mysqli_fetch_array($q1);
									$subject = $sh2['title'];
									$participant = $sh2['participant'];
									?>
									<label>Result Name</label>
									<input value="<?=$subject?> result for <?=$current_term_name?> <?=$current_session?> session" name="name" placeholder="Result name" class="form-control" required>
									<small>eg MATJSS1 test 1 result for 1st term of 2017/2018 session </small><br><br>
									<label>Session</label>
									<!-- <input type="" name="session" placeholder="session" class="form-control" value="<?php echo $session ?>" disabled><br> -->
									<select class="form-control" name="session" required>
										<option value="">Session</option>
										<option selected value="<?=$current_session?>"><?=$current_session?></option>
										<?php
										$old_res = mysqli_query($conn, "SELECT session FROM result WHERE session!='$current_session' GROUP BY session ");
										while ($old_res2 = mysqli_fetch_array($old_res)) {
											$ses = $old_res2['session'];
											$x = '';
											if ($current_session == $ses) {
												$x = 'selected';
											}
											echo "<option $x value='$ses'>$ses</option>";
										}
										?>
									</select><br>
									<label>Term</label>
									<!-- <input type="" name="term" class="form-control" value="<?php echo $auth->select14('term', 'term', 'sn', $term) ?>" disabled><br> -->
									<select class="form-control" name="term" required>
										<option value="">Term</option>
										<?php
										$old_res = mysqli_query($conn, "SELECT * FROM term");
										while ($old_res2 = mysqli_fetch_array($old_res)) {
											$t = $old_res2['sn'];
											$x = '';
											if ($current_term == $t) {
												$x = 'selected';
											}
											$termmm = $old_res2['term'];
											echo "<option $x value='$t'>$termmm</option>";
										}
										?>
									</select><br>
									<label>Subject</label>
									<input type="" name="subject" placeholder="" class="form-control" value="<?php echo $subject ?>" disabled><br>
									<!-- <label>Select exam type</label>
									<select name="type" class="form-control" required>
										<option value="">Select exam type</option>
										<?php
										$sl3 = mysqli_query($conn, "SELECT * FROM ca WHERE status = 1");
										while ($sh13 = mysqli_fetch_array($sl3)) {
											$ca = $sh13['ca'];
											$code = $sh13['code'];
										?>
											<option value="<?php echo $code ?>"><?php echo $ca ?></option>
										<?php
										}
										?>
									</select><br> -->
									<!-- <label>Select class</label>
									<select name="class" class="form-control" required>
										<option value="">Select class</option>
										<?php
										$cl1 = mysqli_query($conn, "SELECT sn,class FROM class WHERE type='$participant'");
										while ($cl22 = mysqli_fetch_array($cl1)) {
											$sn = $cl22['sn'];
											$class = $cl22['class'];
										?>
											<option value="<?php echo $sn ?>"><?= $class ?></option>
										<?php
										}
										?>
									</select><br> -->
									<p class="text-center"><button class="btn btn-success" name="create">Proceed</button></p>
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