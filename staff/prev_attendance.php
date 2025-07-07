<?php
$title = "Previous Attendance";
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
								$s1 = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
								$sh1 = mysqli_fetch_array($s1);
								$my_sn = $sh1['sn'];
								$employee = $sh1['employee'];

								$today = date('d-m-y');

								if ($has_arm == 0) {
									$check_query = mysqli_query($con, "SELECT * FROM class where coordinator = '$my_sn'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['sn'];
										$class_name = $data['class'];
										// $arm = $data['arm'];
										$arm = "";
										echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
						            <p class='text-center'>
									 <a href='attendance.php' class='btn btn-danger'>Today Attendance</a></p><br>";
									}
								} else {
									$check_query = mysqli_query($con, "SELECT * FROM class_arm where teacher = '$employee'");
									$mon = mysqli_num_rows($check_query);
									if ($mon == 0) {
										echo "<h4 class='text-center'>You do not currently administer any class</h4>";
										exit;
									} else {
										$data = mysqli_fetch_array($check_query);
										$class = $data['class_id'];
										$class_name = $data['class'];
										$arm = $data['arm'];
										echo "<h4 class='text-center'>You Currently Administer $class_name $arm</h4><br>
						           		 <p class='text-center'>
									 <a href='attendance.php' class='btn btn-danger'>Today Attendance</a></p><br>";
									}
								}
								$my_date = "";
								if (isset($_GET['for_date'])) {
									$my_date = $_GET['for_date'];
								}
								?>
								<form method="GET">
									<input type="date" name="for_date" class="form-control" value="<?= $my_date ?>"
										required>
									<p class="text-center"><br><button type="submit"
											class="btn btn-success">View</button></p>
								</form>
								<?php
								if (isset($_GET['for_date'])) {
									$my_date = $_GET['for_date'];
									$our_date = date('d-m-y', strtotime($my_date));
									$show_students = mysqli_query($con, "SELECT * FROM students where arm =  '$arm' and class = '$class'");
									$num = mysqli_num_rows($show_students);
									echo "<p class='text-center'>STUDENTS in $class_name $arm<br> $num students in total</p>";
									?>
									<h4 class="text-center"> Attendance Sheet for
										<?php echo date('l, d F, Y', strtotime($my_date)) ?></h4>

									<div class="table-responsive">
										<br>
										<table id="prev_data" class="datatable_tag table table-bordered table-striped">
											<thead>
												<tr>
													<th>Admission no</th>
													<th>First name</th>
													<th>Last name</th>
													<th>Morning</th>
													<th>Evening</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$my_date = date("Y-m-d", strtotime($my_date));
												while ($show_it = mysqli_fetch_array($show_students)) {
													$fname = $show_it['fname'];
													$lname = $show_it['lname'];
													$admin = $show_it['admission_no'];


													$report_check = mysqli_query($conn, "SELECT morning,evening FROM daily_report where admission_no = '$admin' and date = '$my_date'");
													if (mysqli_num_rows($report_check) > 0) {
														$rrow = mysqli_fetch_array($report_check);

														$m = "Present";
														if ($rrow['morning'] == 0) {
															$m = "Absent";
														}


														$e = "Present";
														if ($rrow['evening'] == 0) {
															$e = "Absent";
														}
													} else {
														$m = $e = "Not marked";
													}


													?>
													<tr>
														<td><?php echo $admin ?></td>
														<td><?php echo $fname ?></td>
														<td><?php echo $lname ?></td>

														<td><?= $m ?></td>
														<td><?= $e ?></td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>


								</div>
								<?php
								}
								?>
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