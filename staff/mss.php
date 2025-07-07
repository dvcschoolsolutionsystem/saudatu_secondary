<?php
$title = "Manage Student Subjects";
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
							$stis = $_GET['is'];
							$student_class = mysqli_query($con, "SELECT * FROM students where username = '$stis'");
							$mfetch = mysqli_fetch_array($student_class);
							$class = $mfetch['class'];
							$class_type = $auth->select14('type', 'class', 'sn', $class);
							$admission = $mfetch['admission_no'];

							?>
							<h4>Compulsory subjects</h4>
							<div class="table-responsive">
								<table class="table table-bordered">
									<tr>
										<th>Subject Code</th>
										<th>Subjects</th>
										<th>Action</th>
									</tr>
									<?php
									$sub = mysqli_query($con, "SELECT * from subject where class = '$class' and type = 'compulsory'");
									while ($subjects = mysqli_fetch_array($sub)) {
										$subject_name = $subjects['title'];
										$subject_code = $subjects['code'];
									?>

										<tr>
											<td><?php echo $subject_code ?></td>
											<td><?php echo $subject_name ?></td>
											<th>No Action</th>
										</tr>
									<?php
									}
									?>
								</table>
							</div>

							<h4>Elective subjects</h4>
							<div class="table-responsive">
								<table class="table table-bordered">
									<tr>
										<th>Subject Code</th>
										<th>Subjects</th>
										<th>Action</th>
									</tr>
									<?php
									$return2 = $auth->Calender('session');
									$return1 = $auth->Calender('term');
									$sub = mysqli_query($con, "SELECT * from subject where class = '$class' and type = 'elective'");
									while ($subjects = mysqli_fetch_array($sub)) {
										$subject_name = $subjects['title'];
										$subject_code = $subjects['code'];
										$subject_id = $subjects['sn'];
									?>

										<tr>
											<td><?php echo $subject_code ?></td>
											<td><?php echo $subject_name ?></td>
											<th><?php
												$mon = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and  student_id = '$admission'");
												if (mysqli_num_rows($mon) == 0) {
													echo "<button type='button' class='btn btn-select btn-success' data='$subject_id'>SELECT</button>";
												} else {
													echo "<button type='button' class='btn btn-select btn-secondary' data='$subject_id' disabled>SELECTED</button>";
												}
												?>
											</th>
										</tr>
									<?php
									}
									?>
								</table>
							</div>
							<?php

							$ses = mysqli_query($con, "SELECT * FROM calender");
							$sete = mysqli_fetch_array($ses);
							$return2 = $sete['session'];
							$return1 = $sete['current_term'];
							?>
							<h4>Registered Elective subjects <?php echo $return2 ?></h4>
							<div class="table-responsive">
								<table class="table table-bordered">
									<tr>
										<th>Subject Code</th>
										<th>Subjects</th>
										<th>Action </th>
									</tr>
									<?php
									$ses = mysqli_query($con, "SELECT * FROM calender");
									$sete = mysqli_fetch_array($ses);
									$return2 = $sete['session'];
									$return1 = $sete['current_term'];
									$sub = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission' ");
									while ($subjects = mysqli_fetch_array($sub)) {

										$subject_id = $subjects['subject_id'];
										$e_sn = $subjects['sn'];
										$sub2 = mysqli_query($con, "SELECT * from subject where sn = '$subject_id' ");
										$sb_name = mysqli_fetch_array($sub2);
										$sb_name2 = $sb_name['title'];
										$sb_code = $sb_name['code'];
										$sn = $sb_name['sn'];
									?>

										<tr>
											<td><?php echo $sb_code ?></td>
											<td><?php echo $sb_name2 ?></td>
											<th>
												<button type='button' class='btn btn-remove btn-danger' data='<?php echo $e_sn ?>'>Remove</button>
											</th>
										</tr>
									<?php
									}
									?>
								</table>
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
	<script type="text/javascript">
		$(document).ready(function() {
			$(".btn-select").click(function() {
				var subject_id = $(this).attr("data");
				var student = "<?php echo $admission ?>";
				// alert(student);
				// return;
				$(this).hide();
				$.ajax({
					method: "POST",
					url: "register.php",
					data: {
						subject_id: subject_id,
						act: "register",
						student: student
					},
					success: function(data) {
						window.location.reload();
					}
				})
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$(".btn-remove").click(function() {
				var sn = $(this).attr("data");
				$.ajax({
					method: "POST",
					url: "register.php",
					data: {
						sn: sn,
						act: "remove"
					},
					success: function(data) {
						window.location.reload();
					}
				})
			})
		})
	</script>
</body>

</html>