<?php
$title = "Create Assignment";
include 'includes/head.php';
if (isset($_GET['is'])) {
	$is = $_GET['is'];
	$user = $_SESSION['users2'];
	$class = $auth->select14('class', 'subject', 'sn', $is);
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
							<div class="panel-body">
								<div>
									<?php
									if (isset($_POST['send'])) {
										$sbj_id = $_GET['is'];
										$class = $auth->select14('class', 'subject', 'sn', $sbj_id);
										$title = mysqli_real_escape_string($con, $_POST['title']);
										$date_end = mysqli_real_escape_string($con, $_POST['date']);
										$time = mysqli_real_escape_string($con, $_POST['time']);
										$date =  date('d-m-Y');
										$ass_id = uniqid();
										$description = mysqli_real_escape_string($con, $_POST['description']);
										$file = $_FILES['file']['name'];
										$fdir = "";
										if ($file != "") {
											$ext = pathinfo($file, PATHINFO_EXTENSION);
											$newname = "file_" . uniqid() . '.' . $ext;
											move_uploaded_file($_FILES["file"]["tmp_name"], "file/" . $newname);
											$fdir = "file/" . $newname;
										}
										$mydate = new DateTime($date_end);
										$now = new DateTime();
										if ($mydate < $now) {
											echo $auth->error("Deadline date is invalid");
										} else {
											$insert = mysqli_query($con, "INSERT into assignment(class,ass_id,sbj_id,title,description,date_created,deadline_date,deadline_time,file,created_by)VALUES('$class','$ass_id','$sbj_id','$title','$description','$date','$date_end','$time','$fdir','$admin_id')");
											if (!$insert) {
												die(mysqli_error($con));
											} else {
												echo $auth->success("Assignment added successfully");
											}
										}
									}
									?>

									<form method="POST" enctype="multipart/form-data">
										<label>Class</label>
										<input type="" name="x" value="<?= $auth->select14('class', 'class', 'sn', $class) ?>" class="form-control" disabled><br>
										<label>Title</label>
										<input type="" name="title" placeholder="title" class="form-control" required><br>
										<label>Deadline Date</label>
										<input type="date" name="date" placeholder="deadline date" class="form-control" required><br>
										<label>Deadline Time</label>
										<input type="time" name="time" placeholder="dead line time" class="form-control" required><br>
										<label>Upload attachment </label>
										<input type="file" accept=".pdf,.docx" name="file" placeholder="File" class="form-control"><br>
										<label>Description</label>
										<textarea name="description" placeholder="description" class="form-control" required></textarea><br>
										<p class="text-center"><button class="btn btn-primary" name="send">SEND</button></p>
									</form>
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