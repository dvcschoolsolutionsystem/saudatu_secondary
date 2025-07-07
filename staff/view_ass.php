	<?php
	$title = "Submitted Assignments";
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
									<div class='table-responsive'>
										<table class="datatable_tag table table-bordered table-striped" id="class_data">
											<thead>
												<tr>
													<th>Student</th>
													<th>Submitted file</th>
													<th>Date submitted</th>
													<th>Grade</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$ass_id = $_GET['ass_id'];
												if (isset($_POST['grade'])) {
													$grd = mysqli_real_escape_string($con, $_POST['grade']);
													$std = $_POST['std'];
													$grd_en = mysqli_query($con, "UPDATE ass_sub set grade = '$grd' where student = '$std' and ass_id = '$ass_id'");
												}
												$sel_ass = mysqli_query($con, "SELECT * FROM ass_sub where ass_id = '$ass_id'");
												while ($ass_show = mysqli_fetch_array($sel_ass)) {
													$student = $ass_show['student'];
													$file = $ass_show['file'];
													$date = $ass_show['sub_date'];
													$grade = $ass_show['grade'];
													if ($grade == '') {
														$grade2 = "<form method='POST'><input type='' class='form-control' name='grade' placeholder='enter grade and press enter'><input type='hidden' name='std' value='$student' ></form>";
													} else {
														$grade2 = $grade;
													}
													echo "

					                    <tr>
					                    	<td>$student</td>
					                    	<td><a class='btn' href='../student/$file'>download</a></td>
					                    	<td>$date</td>
					                    	<td>$grade2</td>
					                    </tr>
					                    	";
												}
												?>
											</tbody>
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

		</html>