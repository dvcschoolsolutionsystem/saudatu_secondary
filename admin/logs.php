<?php
$title = "Activity Log";
include 'includes/head.php';
$users = $_SESSION['users'];
$s1  = mysqli_query($con, "SELECT * FROM admin where username = '$users'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $sh1['fname'] . " " . $sh1['lname'];
$img = $sh1['picture'];
$position = $sh1['position'];
if ($img == "") {
	$img2 = "passport/default.png";
} else {
	$img2 = $img;
}

?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			?>
			<div class="viewbox-content">
				<div class="content">
					<div class="col-sm-10 mb-5">
						<div class="content">
							<div class="panel-body report">
								<div class="panel-body">
									<a href="c_admin.php" class="btn btn-pink mb-3"><span class="glyphicon glyphicon-plus"></span> Create
										new admin</a>
								</div>

								<div class="panel-body">
									<div class="table-responsive">
										<table id="data" class="datatable_tag table table-bordered table-striped">
											<thead>
												<tr>
													<th>SN</th>
													<th>Admin</th>
													<th>Admin Type</th>
													<th>Action</th>
													<th>Date</th>
													<th> Details</th>
												</tr>
											</thead>
											<tbody id="record">
												<?php
												$serial = 0;
												$s2  = mysqli_query($con, "SELECT * FROM logs");
												while ($sh2 = mysqli_fetch_array($s2)) {
													extract($sh2);
													$serial++;
													if ($type == "admin") {
														$fname = $auth->select14('fname', 'admin', 'username', $user);
														$lname = $auth->select14('lname', 'admin', 'username', $user);
														$name = "$lname $fname";
													} elseif ($type == "staff") {
														$fname = $auth->select14('fname', 'staff', 'username', $user);
														$lname = $auth->select14('lname', 'staff', 'username', $user);
														$name = "$lname $fname";
													}
													$details = str_replace($user, '', $details);

													if ($fname == 0 || $fname == "") {
														$name = ucwords($type);
													}
												?>
													<tr>
														<td><?php echo $serial ?></td>
														<td><?php echo $name ?></td>
														<td><?php echo $type ?></td>
														<td><?php echo $action ?></td>
														<td><?php echo $date ?></td>
														<td><?php echo $details ?></td>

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