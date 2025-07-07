<?php
$title = "Announcement";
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

						<div class="panel-body report">
							<!-- <h4>Add an Announcement</h4> -->

							<div class="panel-body">
								<?php
								if (isset($_POST['create'])) {
									$title = mysqli_real_escape_string($con, $_POST['title']);
									$content = mysqli_real_escape_string($con, $_POST['content']);
									$viewers = mysqli_real_escape_string($con, $_POST['viewers']);
									$date = date("d-m-y");
									$sql = mysqli_query($con, "INSERT INTO anoucement(title,content,viewers,dates,added_by)VALUES('$title','$content','$viewers','$date','$admin_id')");
									if (!$sql) {
										die(mysqli_error($con));
									} else {
										$details = "$admin_id created an announcement with title $title";
										$auth->Log($admin_id, 'admin', 'create_announcement', $details);
								?>
										<div class="alert alert-success ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											Announcement has been added successfully
										</div>
								<?php
									}
								}
								?>
								<h4>Create an announcement</h4>
								<form method="POST">
									<input type="" name="title" class="form-control" placeholder="title" required><br>
									<select name="viewers" class="form-control" required>
										<option value="">Viewers</option>
										<option value="all">All</option>
										<option value="staff">staff</option>
										<option value="student">student</option>
									</select><br>
									<textarea name="content" class="form-control" placeholder="content"></textarea><br>
									<p class="text-center"><button class="btn btn-pink" style="color:#fff;" name="create">Create</button></p>
								</form>
							</div>
						</div>




						<h4>Announcements</h4>
						<?php
						if (isset($_GET['action']) && $_GET['action'] == 'del') {
							$is = $_GET['is'];
							if ($auth->countall3('anoucement', 'sn', $is) > 0) {
								$title = $auth->select14('title', 'anoucement', 'sn', $is);
								mysqli_query($con, "DELETE from anoucement where sn = '$is'");
								echo "<div class='alert alert-success'>Deleted successfully.</div>";
								$details = "$admin_id deleted an announcement with title $title";
								$auth->Log($admin_id, 'admin', 'create_announcement', $details);
							}
						}
						?>
						<div class="table-responsive">
							<table id="staff_data" class="datatable_tag table table-bordered table-striped">
								<thead>
									<tr>
										<th>SN</th>
										<th>Title</th>
										<th>Content</th>
										<th>Date</th>
										<th>Added By</th>
										<th>Delete</th>
									</tr>
								</thead>
								<tbody id="record">
									<?php
									$serial = 0;
									$s2  = mysqli_query($con, "SELECT * FROM anoucement ORDER BY sn DESC LIMIT 50 ");
									while ($sh2 = mysqli_fetch_array($s2)) {
										extract($sh2);
										$serial++;
									?>
										<tr>
											<td><?php echo $serial ?></td>
											<td><?php echo $title ?></td>
											<td><?php echo $content ?></td>
											<td><?php echo $dates ?></td>
											<td><?php echo $added_by ?></td>
											<td>
												<a href="" data="canoucement.php?action=del&is=<?php echo $sn ?>" type="button" class="btn show-modal remove" data-toggle="modal" data-target="#myModal"><span class="glyphicon glyphicon-trash"></span></a>
											</td>

										</tr>
									<?php
									}
									?>
								</tbody>
							</table>
							<div class="modal-box">
								<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">×</span>
											</button>
											<div class="modal-body">

												<h4 class="modal-title text-center title"><span class="glyphicon glyphicon-stop"></span> Delete Announcement</h4>
												<p class="text-center"><br> Are you sure you want to delete this announcement?</p>
												<br>
												<center>
													<button class="btn btn-success" data-dismiss="modal">Cancel</button>
													<a href="" class="btn btn-danger remove1" data="">Delete</a>
												</center>
											</div>
										</div>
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
	<script type="text/javascript">
		$(document).ready(function() {
			$('.remove').click(function() {
				var dat = $(this).attr("data");
				$('.remove1').attr("href", dat);
			})
		})
	</script>
</body>

</html>