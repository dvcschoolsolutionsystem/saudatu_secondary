<?php
$title = "Assignment";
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
							<div class="panel-heading" id="p_heading">
								<?php
								$is = $_GET['is'];
								?>
							</div>
							<div class="panel-body">
								<a href="c_assignment.php?is=<?php echo $is ?>" class="btn btn-success">Create Assignment</a>
								<p> </p>
								<div class="table-responsive table-box">
									<table id="assignment_data" class="datatable_tag table table-bordered table-striped">
										<thead>
											<tr>
												<th>Class</th>
												<th>Title</th>
												<th>Description</th>
												<th>Submission deadline</th>
												<th>Submission deadline Time</th>
												<th>Attachment</th>
												<th>Action</th>

											</tr>
										</thead>
										<tbody>
											<?php
											$sel_ass = mysqli_query($con, "SELECT * FROM assignment where sbj_id = '$is' order by sn desc");
											while ($show_ass = mysqli_fetch_array($sel_ass)) {
												$sn = $show_ass['sn'];
												$title = $show_ass['title'];
												$desc = $show_ass['description'];
												$dead = $show_ass['deadline_date'];
												$ass_id = $show_ass['ass_id'];
												$class = $show_ass['class'];
												$deadline_time = $show_ass['deadline_time'];
												$file = $show_ass['file'];
												$att = "N/A";
												if ($file != "") {
													$att = "<a target='_blank' href='$file'>Download Attachment</a>";
												}
											?><tr>
													<td><?= $auth->select14('class', 'class', 'sn', $class) ?></td>
													<td><?= $title ?></td>
													<td><?= $desc ?></td>
													<td><?= $dead ?></td>
													<td><?= $deadline_time ?></td>
													<td><?= $att ?></td>
													<td><a class='btn' href='view_ass.php?ass_id=<?= $ass_id ?>'><span class='glyphicon glyphicon-eye-open'></span></a>
														<a class='btn' href='edit_ass.php?ass_id=<?= $ass_id ?>'><span class='glyphicon glyphicon-pencil'></span></a>

														<a class='btn' onclick="return confirm('Are you sure you want to delete this assignment?')" href='del_ass.php?sn=<?= $sn ?>'><span class='glyphicon glyphicon-trash'></span></a>
													</td>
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

	</html>