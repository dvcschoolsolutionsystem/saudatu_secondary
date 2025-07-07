<?php
$title = "Student Executives";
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
						<div class="report">
							<div class="panel-body">
								<center>
									<a href="cstudent.php" class="mt-2 btn btn-pink mb-2">
										<span class="icon">
											<i data-feather="plus"></i>
										</span>
										Create new student
									</a>
									<a href="student_records.php" class="mt-2 btn btn-pink mb-2">
										<span class="icon">
											<i data-feather="bar-chart-2"></i>
										</span>
										Student population
									</a>
									<a href="inactive_students.php" class="mt-2 btn btn-pink mb-2">
										<span class="icon">
											<i data-feather="slash"></i>
										</span>
										Inactive students
									</a>
									<a class="mt-2 btn btn-pink mb-2" href="imports.php">
										<span class="icon">
											<i data-feather="upload"></i>
										</span>
										Import students
									</a>
								</center>
							</div>
							<div class="panel-body">
								<table class="datatable_tag table table-bordered table-striped">
									<tr>
										<th>Post</th>
										<th>Desc</th>
										<th>Holder</th>
										<th>Action</th>
									</tr>

									<?php
									$exco = mysqli_query($con, "SELECT * FROM student_post");
									while ($exco_show = mysqli_fetch_array($exco)) {
										$post = $exco_show['post'];
										$des = $exco_show['job_description'];
										$holder = $exco_show['holder'];
										$sn = $exco_show['sn'];
										$sname = "";
										if ($auth->countall3('students', 'admission_no', $holder) > 0) {
											$query2 = mysqli_query($con, "SELECT * FROM students where admission_no = '$holder'");
											$fetch2 = mysqli_fetch_array($query2);
											$sname = $fetch2['lname'] . " " . $fetch2['fname'];
										}
									?>
										<tr>
											<td><?php echo $post ?></td>
											<td><?php echo $des ?></td>
											<td><?php echo $sname ?></td>
											<td>
												<select class="form-control change" required data="<?php echo $sn ?>">
													<option value="">Select Post Holder</option>
													<?php
													$std = mysqli_query($con, "SELECT * FROM students where class = 'SSS 3' || class = 'SSS 2' ");
													while ($std_show = mysqli_fetch_array($std)) {
														$studentid = $std_show['admission_no'];
														$name = $std_show['fname'] . " " . $std_show['lname'];
														echo "<option value='$studentid'>$name</option>";
													}
													?>
												</select>
											</td>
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
			$('.change').change(function() {
				var post = $(this).attr("data");
				var holder = $(this).val();
				$.ajax({
					url: "exco_controller.php",
					method: "POST",
					data: {
						holder: holder,
						post: post
					},
					success: function(data) {
						if (data == "error") {
							alert("This Student  is already a  post holder");
							$('.change').val();
						} else {
							$('.dada').html(data);

							window.location.reload();
						}
					}
				});
			});
		})
	</script>
</body>

</html>