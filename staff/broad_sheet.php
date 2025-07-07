<?php
$title = "Broad Sheet";
include 'includes/head.php';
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
								$users = $_SESSION['users'];
								$s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
								$sh1 = mysqli_fetch_array($s1);
								$my_sn = $sh1['sn'];
								$employee = $sh1['employee'];

								if ($has_arm == 0) {
									$check_query = mysqli_query($con, "SELECT * FROM class where coordinator = '$my_sn'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									}

									$data = mysqli_fetch_array($check_query);
									$class = $data['sn'];
									$class_name = $data['class'];
									$arm = "";
								} else {
									$check_query = mysqli_query($con, "SELECT * FROM class_arm where teacher = '$employee'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									}

									$data = mysqli_fetch_array($check_query);
									$class = $data['class_id'];
									$class_name = $data['class'];
									$arm = $data['arm'];
								}
								echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
					              	<p class='text-center'><a href='attendance.php' class='btn btn-danger'>Attendance & daily report</a>";
								?>
								<a class="btn btn-danger" href="broad_sheet.php?class=<?php echo $class ?>&&arm=<?php echo $arm ?>">Broad Sheet</a>
								<a href='class_position.php?class=<?php echo $class ?>&&arm=<?php echo $arm ?>' class='btn btn-danger' onclick="return confirm('This Action Should be carried out at the end of the term when all results have been recorded\nAre you sure you want to proceed?')">Compute Position</a>

								<?php
								$show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class =  '$class'");
								$num = mysqli_num_rows($show_students);
								echo "<p class='text-center'>STUDENTS in $class_name $arm <br>$num students in total</p>";
								?>
								<div class="table-responsive">
									<br>
									<h4 class="text-center">Broad Sheet</h4>
									<table id="attendance_data" class="datatable_tag table table-bordered table-body">
										<thead>
											<tr>
												<th>Name</th>
												<th>Percentage Score </th>
												<th>Position</th>
											</tr>
										</thead>
										<tbody>
											<?php
											while ($show_it = mysqli_fetch_array($show_students)) {
												$fname = $show_it['fname'];
												$lname = $show_it['lname'];
												$admin = $show_it['admission_no'];

												$get_per = mysqli_query($con, "SELECT * From per where admission_no = '$admin' and session = '$return2' and term = '$return1' ");
												$check = mysqli_num_rows($get_per);
												$percentage = $position = "N/A";
												if ($check > 0) {
													$show_per = mysqli_fetch_array($get_per);
													$percentage =  $show_per['per'] . "%";
													$position = $show_per['position'];
												}

											?>
												<tr>
													<td><?php echo $fname . " " . $lname ?></td>
													<td><?php echo $percentage ?></td>
													<td><?php echo $position ?></td>
												</tr>
											<?php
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
</body>

</html>