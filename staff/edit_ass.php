	<?php
	$title = "Edit Assignment";
	include 'includes/head.php';
	// error_reporting(0);
	if (isset($_GET['ass_id'])) {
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
									<a href="c_assignment.php" class="btn btn-danger">Create Assignment</a>
									<br><br>
									<div>
										<?php
										$ass_id = $_GET['ass_id'];
										if (isset($_GET['ass_id'])) {
											$sel_ass = mysqli_query($con, "SELECT * FROM assignment where ass_id = '$ass_id'");
											$show_ass = mysqli_fetch_array($sel_ass);
											$title1 = $show_ass['title'];
											$desc1 = $show_ass['description'];
											$dead = $show_ass['deadline_date'];
											$ass_id = $show_ass['ass_id'];
											$time1 = $show_ass['deadline_time'];
											$file_in = $show_ass['file'];
											$class = $show_ass['class'];
										}
										?>
										<?php
										if (isset($_POST['send'])) {
											$title = mysqli_real_escape_string($con, $_POST['title']);
											$date_end = mysqli_real_escape_string($con, $_POST['date']);
											$time = mysqli_real_escape_string($con, $_POST['time']);
											$description = mysqli_real_escape_string($con, $_POST['description']);
											if ($_FILES['file']['name'] == "") {
												$fdir = $file_in;
											} else {
												$file = $_FILES['file']['name'];
												$ext = pathinfo($file, PATHINFO_EXTENSION);
												$newname = "file_" . uniqid() . '.' . $ext;
												move_uploaded_file($_FILES["file"]["tmp_name"], "file/" . $newname);
												$fdir = "file/" . $newname;
											}
											$insert = mysqli_query($con, "UPDATE assignment set title = '$title',description = '$description',deadline_date = '$date_end',deadline_time = '$time',file = '$fdir' where ass_id = '$ass_id'");
											if (!$insert) {
												die(mysqli_error($con));
											} else {
												echo "<p class='alert alert-success'>edited successfully</p>";
											}
										}
										?>
										<form method="POST" enctype="multipart/form-data">
											<label>Class</label>
											<input type="" name="x" value="<?= $auth->select14('class', 'class', 'sn', $class) ?>" class="form-control" disabled><br>
											<label>Title</label>
											<input type="" name="title" placeholder="title" class="form-control" value="<?php echo $title1 ?>" required><br>
											<label>Deadline Date</label>
											<input type="date" name="date" placeholder="deadline date" class="form-control" value="<?php echo $dead ?>" required><br>
											<label>Deadline Time</label>
											<input type="time" name="time" placeholder="dead line time" class="form-control" value="<?php echo $time1 ?>" required><br>
											<label>Upload attachment </label>
											<input type="file" name="file" accept=".pdf,.docx" placeholder="title" class="form-control"><br>
											<label>Description</label>
											<textarea name="description" placeholder="description" class="form-control" required><?php echo $desc1 ?></textarea><br>
											<p class="text-center"><button class="btn btn-primary" name="send">UPDATE</button></p>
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
	</body>

	</html>