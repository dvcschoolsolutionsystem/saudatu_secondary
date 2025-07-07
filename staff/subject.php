<?php
$title = "Manage Subjects";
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
									<div class="table-responsive table-box">
										<table id="subject_data" class="datatable_tag table table-bordered">
											<thead>
												<tr>
													<th>Title</th>
													<th>Code</th>
													<th>Students</th>
													<th>Result</th>
													<th>Uploaded result <?= $total_disc_result > 0 ? "<span class='badge badge-danger'>$total_disc_result omitted scores</span>" : "" ?></th>
													<th>Print Report Sheet</th>
													<th>Assignment</th>
													<th>Time Table</th>
													<th>curriculum</th>
												</tr>
											</thead>
											<?php
											$user = $_SESSION['users'];
											$my_sn = $auth->select14('sn', 'staff', 'username', $user);
											$s2  = mysqli_query($con, "SELECT * FROM subject where teacher = '$my_sn'");
											while ($sh2 = mysqli_fetch_array($s2)) {
												$sn1 = $sh2['sn'];
												$title = $sh2['title'];
												$code = $sh2['code'];
												$disc_result  = mysqli_query($conn, "SELECT sn FROM result where set_by = '$my_employee' AND score ='' AND subject = '$sn1'");
												// $disc_result  = mysqli_query($conn, "SELECT sn FROM result where score ='' AND subject = '$sn1'");
												$total_disc_result_sub = mysqli_num_rows($disc_result);
											?>
												<tr>
													<th><?php echo $title ?></th>
													<td><?php echo $code ?></td>
													<th><a href="viewstudents.php?is=<?php echo $sn1 ?>" class="btn btn-default">View students</a></th>
													<th><a href="passresult.php?is=<?php echo $sn1 ?>" class=" btn btn-default">Upload result</a></th>
													<th><a href="uploaded.php?is=<?php echo $sn1 ?>" class=" btn btn-default"> Uploaded result <?= $total_disc_result_sub > 0 ? "<span class='badge badge-danger'>$total_disc_result_sub omitted scores</span>" : "" ?></a></th>
													<th><a href="printdmx.php?is=<?php echo $sn1 ?>" class=" btn btn-default">View/Print</a></th>
													<th>
														<a href="assignment.php?is=<?php echo $sn1 ?>" class=" btn btn-default">Assignment</a>
														<!-- <a href="pro_arm5.php?is=<?php echo $sn1 ?>" class=" btn btn-default">Assignment</a> -->
													<th>
														<a href="time_table.php?is=<?php echo $sn1 ?>" class=" btn btn-default">Time Table</a>
													</th>
													<th><a href="curriculum.php?is=<?php echo $sn1 ?>" class="btn btn-default">Curriculum</a></th>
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
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>

	</html>