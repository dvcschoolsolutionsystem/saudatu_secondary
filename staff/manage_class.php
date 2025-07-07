<?php
$title = "Manage Class";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="rest">
								<div class="">
									<?php
									$users = $_SESSION['users'];
									$s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
									$sh1 = mysqli_fetch_array($s1);
									$name1 = $sh1['fname'] . " " . $sh1['lname'];
									$employee = $sh1['employee'];
									$my_sn = $sh1['sn'];

									$s2  = mysqli_query($con, "SELECT * FROM  calender ");
									$sh2 = mysqli_fetch_array($s2);
									$sn = $sh2['sn'];
									$return2 = $sh2['session'];
									$return1 = $sh2['current_term'];
									?>
								</div>
							</div>
							<?php
							if ($has_arm == 0) {
							?>
								<div class="panel-body">
									<?php
									$check_query = mysqli_query($con, "SELECT * FROM class where coordinator = '$my_sn'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['sn'];
										$class_name = $data['class'];
										// $arm = $data['arm'];
										$arm = "";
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
											<table id="attendance_data" class="datatable_tag table table-bordered table-body">
												<thead>
													<tr>
														<th>Admission no</th>
														<th>Class</th>
														<th>First name</th>
														<th>Last name</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php
													while ($show_it = mysqli_fetch_array($show_students)) {
														$class = $show_it['class'];
														$fname = $show_it['fname'];
														$lname = $show_it['lname'];
														$admin = $show_it['admission_no'];
													?>
														<tr>
															<td><?php echo $admin ?></td>
															<td><?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>
															<td><?php echo $fname ?></td>
															<td><?php echo $lname ?></td>
															<td><a href='rs.php?is=<?php echo $admin ?>' class='btn btn-sm btn-danger'>Result & Performance</a>
																<a href='bulk_result.php?student=<?php echo $admin ?>' class='btn btn-info'>Result</a>
																<a href='mid_term_report.php?student=<?php echo $admin ?>' class='btn btn-warning'>Mid-Term Report</a>
															</td>
														</tr>
												<?php
													}
												}
												?>
												</tbody>
											</table>
										</div>



								</div>
							<?php } ?>




							<?php
							if ($has_arm == 1) {
							?>
								<div class="panel-body">
									<?php
									$check_query = mysqli_query($con, "SELECT * FROM class_arm where teacher = '$employee'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['class_id'];
										$class_name = $data['class'];
										$arm = $data['arm'];
										echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
					                    	<p class='text-center'><a href='attendance.php' class='btn btn-danger'>Attendance & daily report</a>";

									?>
										<a class="btn btn-danger" href="broad_sheet.php?class=<?php echo $class ?>&arm=<?php echo $arm ?>">Broad Sheet</a>
										<a href='class_position.php?class=<?php echo $class ?>&arm=<?php echo $arm ?>' class='btn btn-danger' onclick="return confirm('This Action Should be carried out at the end of the term when all results have been recorded\nAre you sure you want to proceed?')">Compute Position</a>

										<?php
										$show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class =  '$class'");
										$num = mysqli_num_rows($show_students);
										echo "<p class='text-center'>STUDENTS in $class_name $arm <br>$num students in total</p>";
										?>
										<div class="table-responsive">
											<br>
											<table id="attendance_data" class="datatable_tag table table-bordered table-body">
												<thead>
													<tr>
														<th>Admission no</th>
														<th>Class</th>
														<th>Arm</th>
														<th>First name</th>
														<th>Last name</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<?php
													while ($show_it = mysqli_fetch_array($show_students)) {
														$class = $show_it['class'];
														$fname = $show_it['fname'];
														$lname = $show_it['lname'];
														$admin = $show_it['admission_no'];
														$arm = $show_it['arm'];
													?>
														<tr>
															<td><?php echo $admin ?></td>
															<td><?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>
															<td><?php echo $arm ?></td>
															<td><?php echo $fname ?></td>
															<td><?php echo $lname ?></td>
															<td><a target="_blank" href='rs.php?is=<?php echo $admin ?>' class='btn btn-sm btn-danger'>Result & Performance</a>
																<a target="_blank" href='bulk_result.php?student=<?php echo $admin ?>' class='btn btn-info'>Result</a>
																<!-- <a href='mid_term_report.php?student=<?php echo $admin ?>' class='btn btn-warning'>Mid-Term Report</a> -->
															</td>
														</tr>
												<?php
													}
												}
												?>
												</tbody>
											</table>
										</div>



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
</body>

</html>