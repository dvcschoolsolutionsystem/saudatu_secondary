<?php
$title = "Edit Subject";
include 'includes/head.php';
if (isset($_GET['is']) && isset($_GET['class'])) {
	$is = $_GET["is"];
	$class = $_GET["class"];
	if ($auth->countall3('subject', 'sn', $is) < 1) {
		header("Location:m_sub_per.php?class=$class");
		exit;
	}
} else {
	header("Location:m_sub_per.php?class=all");
	exit;
}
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
							<a href="csubject.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new subject</a>
						</div>
						<div class="panel-body">
							<?php
							if (isset($_POST['create'])) {
								$sn1 = $_GET['is'];


								$title = mysqli_real_escape_string($con, $_POST['title']);
								// $code = mysqli_real_escape_string($con, $_POST['code']);
								$type = mysqli_real_escape_string($con, $_POST['type']);
								$participant = mysqli_real_escape_string($con, $_POST['participant']);
								$teacher = mysqli_real_escape_string($con, $_POST['teacher']);
								$date = date("d-m-y");
								// $code = trim($code);
								$title = trim($title);
								$type = trim($type);
								// $code = strtoupper($code);
								$sql = mysqli_query($con, "UPDATE subject SET title='$title',teacher='$teacher',participant='$participant',type='$type' WHERE sn = $sn1");
								if (!$sql) {
									echo $auth->error(mysqli_error($con));
								} else {
									echo $auth->success('Subject has been updated successfully');
									$details = "$admin_id updated a subject with title: $title";
									$auth->Log($admin_id, 'admin', 'update_subject', $details);
								}
							}
							?>
							<?php
							$sn = $_GET['is'];
							$s2  = mysqli_query($con, "SELECT * FROM subject where sn = '$sn' ");
							$sh2 = mysqli_fetch_array($s2);
							$sn = $sh2['sn'];
							extract($sh2);
							?>
							<form method="POST">
								<label>Subject Title</label>
								<input type="" value="<?= $title ?>" name="title" class="form-control" placeholder="Subject title" required><br>
								<label>Subject Short Code</label>
								<input type="" value="<?= $code ?>" name="code" class="form-control" placeholder="Subject short code" disabled><br>
								<label>Subject Type </label>
								<select class="form-control" name="type" required>
									<option value="">Subject Type</option>
									<option <?= $type == 'compulsory' ? 'selected' : '' ?> value="compulsory">Compulsory</option>
									<option <?= $type == 'elective' ? 'selected' : '' ?> value="elective">Elective</option>
								</select><br>

								<input type="hidden" value="<?= $participant ?>" name="participant" class="form-control" required>
								<!-- <label>Subject Participant</label>
								<select name="participant" class="form-control" required>
									<option value="">Participant</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT type FROM class GROUP BY type HAVING COUNT( *)>0");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$type = $sh13['type'];
									?>
										<option <?= $participant == $type ? 'selected' : '' ?> value="<?php echo $type ?>"><?= ucwords($type)  ?> School</option>
									<?php
									}
									?>
								</select><br> -->


								<label>Subject Teacher</label>
								<select name="teacher" class="form-control search_select">
									<option value="">Teacher</option>
									<?php
									$sl3 = mysqli_query($con, "SELECT sn,fname,lname FROM staff");
									while ($sh13 = mysqli_fetch_array($sl3)) {
										$this_sn = $sh13['sn'];
										$fname = $sh13['fname'];
										$lname = $sh13['lname'];
									?>
										<option <?= $this_sn == $teacher ? 'selected' : '' ?> value="<?php echo $this_sn ?>"><?= "$fname $lname"  ?></option>
									<?php
									}
									?>
								</select><br>
								<br>
								<button class="btn btn-success" name="create">Update</button>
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

	<script>
		$(document).ready(function() {
			$('#upload_csv').on("submit", function(e) {
				e.preventDefault(); //form will not submitted  
				$('#upload').html("uploading <img src='img/loader.gif' style='width:20px; height:20px;'>");
				$.ajax({
					url: "isubject2.php",
					method: "POST",
					data: new FormData(this),
					contentType: false, // The content type used when sending data to the server.  
					cache: false, // To unable request pages to be cached  
					processData: false, // To send DOMDocument or non processed data file it is set to false  
					success: function(data) {
						if (data == 'Error1') {
							alert("Invalid File");
						} else if (data == "Error2") {
							alert("Please Select File");
						} else {
							$('#upload').html("Upload")
							$('#loaded2').html(data);
							$('#loaded').val("");
						}
					}
				})
			});
		});
	</script>
</body>

</html>