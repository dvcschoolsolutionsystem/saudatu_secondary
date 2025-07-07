<?php
$title = "Manage Staff";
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
						<?php
						if (isset($_POST['Priviledge'])) {
							$username = $_POST['username'];
							$staff_id = $auth->select14('sn', 'staff', 'username', $username);

							$roles = array();
							if (!empty($_POST['function'])) {
								foreach ($_POST['function'] as $role) {
									array_push($roles, $role);
								}
							}
							$role = json_encode($roles);


							$auth->update5('staff', 'role', $role, 'sn', $staff_id);
							echo "<div class='alert alert-success'>This staff has been granted the specified priviledges.</div>";
						}
						?>
						<div class="report">
							<div class="panel-body">
								<a href="cstaff.php" class="btn btn-pink"><span class="glyphicon glyphicon-plus"></span> Create new staff member</a>
								<a href="import_staff.php" class="btn btn-pink"><span class="glyphicon glyphicon-import"></span> Import Staff</a>
								<a href="staff_records.php" class="btn btn-pink"><span class="glyphicon glyphicon-import"></span> Staff Population</a>
							</div>
							<style>
								th {
									font-size: 20px;
								}
							</style>
							<div class="panel-body">
								<div class="table-responsive">
									<table id="staff_data" class="datatable_tag table table-bordered table-striped">
										<thead>
											<tr>
												<th style="font-size:13px">SN</th>
												<th style="font-size:13px">Staff ID</th>
												<th style="font-size:13px">First name</th>
												<th style="font-size:13px">Last name</th>
												<th style="font-size:13px">Department</th>
												<th style="font-size:13px">View</th>
												<!-- <th style="font-size:13px">Make Admin</th> -->
												<th style="font-size:13px">Delete</th>
											</tr>
										</thead>
										<tbody id="record">
											<?php
											$serial = 0;
											$s2  = mysqli_query($con, "SELECT * FROM staff ");
											while ($sh2 = mysqli_fetch_array($s2)) {
												$employee = $sh2['employee'];
												$fname = $sh2['fname'];
												$lname = $sh2['lname'];
												$department = $sh2['department'];
												$username = $sh2['username'];
												$staff_roles = $sh2['role'];
												if ($staff_roles != "") {
													$staff_roles = json_decode($staff_roles, true);
												} else {
													$staff_roles = array();
												}
												$serial++;
												$sn = $sh2['sn'];
												if ($position != 'admin') {
													$admin_action = "";
												} else {
													$admin_action = "<a href='#' data='$username' data-toggle='modal'data-target='.bs-example-modal-smsadmin' class='btn btn-default cadmin'><span class='glyphicon glyphicon-user'></span></a>";
												}
												$admin_action2 = "<a href='#' data='$username' data-toggle='modal'data-target='#role_myModal$sn' class='btn btn-default cadmin2'><span class='glyphicon glyphicon-user'></span></a>";
												$dept = "None";
												if($auth->countall3('department','sn',$department)>0){
													$dept = $auth->select14('department', 'department', 'sn', $department);
												}
											?>
												<tr>
													<td style="font-size:11px"><?php echo $serial ?></td>
													<td style="font-size:11px"><?php echo $employee ?></td>
													<td style="font-size:11px"><?php echo $fname ?></td>
													<td style="font-size:11px"><?php echo $lname ?></td>
													<td style="font-size:11px"><?php echo $dept ?></td>
													<td>
														<a href="view_staff.php?is=<?php echo $username ?>" class=" btn btn-default"><span class="glyphicon glyphicon-eye-open"></span></a>
													</td>
													<!-- <td>
														<?php echo $admin_action ?>
													</td> -->
													<td>
														<a href="" data="delete_staff.php?is=<?php echo $username ?>" type="button" onclick="DeleteStaff('delete_staff.php?is=<?php echo $username ?>')" class="btn show-modal remove" data-toggle="modal" data-target="#myModal"><span class="glyphicon glyphicon-trash"></span></a>
													</td>

												</tr>





												<div class="modal-box">
													<div class="modal fade" id="role_myModal<?= $sn ?>" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
														<div class="modal-dialog" role="document">
															<div class="modal-content">

																<button type="button" class="close" data-dismiss="modal" aria-label="Close">
																	<span aria-hidden="true">×</span>
																</button>
																<form class="" method="POST" action="">
																	<div class="modal-body">
																		<input type="hidden" name="username" value="<?= $username ?>">
																		<br>
																		<h4 class='modal-title title'>Select the Task you want this staff to perform</h4>
																		<hr>
																		<div class="form-check form-check-inline" style="font-size: 14px; text-align: justify;">
																			<?php
																			$get_function = mysqli_query($con, "SELECT * FROM admin_function");
																			while ($show_function = mysqli_fetch_array($get_function)) {
																				$sn = $show_function['sn'];
																				if ($sn == 1 || $sn == 13) {
																					continue;
																				}
																				$function = $show_function['function'];
																				$function_id = $show_function['sn'];
																				$x = "";
																				if (in_array($function_id, $staff_roles)) {
																					$x = "checked";
																				}
																			?>
																				<p><input class='form-check-input' <?= $x ?> type='checkbox' name='function[]' value='<?= $function_id ?>'><?= $function ?></p>
																			<?php } ?>
																		</div>
																	</div>
																	<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
																	<button class="btn btn-success" name="Priviledge" data="">Proceed</button>
																</form>
															</div>
														</div>
													</div>
												</div>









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

			<!-- modal -->

			<div class="container">
				<div class="row">
					<div class="col-md-4">
						<div class="modal-box">
							<div class="modal fade" id="myModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">×</span>
										</button>
										<div class="modal-body">

											<h4 class="modal-title text-center title"><span class="glyphicon glyphicon-trash"></span> Delete Staff Confirmation</h4>
											<p class="text-center"><br> Are you sure you want to delete this
												Staff?<br><small>NB:
													this action cannot be reversed</small> </p>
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

			<!-- admin -->
			<div class="modal fade bs-example-modal-smsadmin" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
				<div class="modal-dialog modal-md " role="document">
					<div class="modal-content" style="color: #777;">
						<form class="modal-header" method="POST" action="c_admin.php">
							<div class="modal-body">
								<center>
									<h4 class="modal-title text-center">Add Staff as an Administrator</h4>
								</center>
								<input type="hidden" name="username" value="" class="ids">
								<h4>Select the Task you want this admin to perform</h4>
								<div class="form-check form-check-inline" style="font-size: 14px; text-align: justify;">
									<?php
									$get_function = mysqli_query($con, "SELECT * FROM admin_function ");
									while ($show_function = mysqli_fetch_array($get_function)) {
										$link = $show_function['link'];
										$function = $show_function['function'];
										$sn = $show_function['sn'];

									?>
										<p><input class='form-check-input' type='checkbox' name='function[]' value='<?= $sn ?>'>
											<?= $function ?>
										</p>
									<?php } ?>
								</div>
								<center>
									<br>
									<button class="btn btn-success" data-dismiss="modal">Cancel</button>
									<button name="submit" class="btn btn-pink" type="submit">Proceed</a>
								</center>
							</div>
						</form>
					</div>
				</div>
			</div>

			<div class="container">
				<div class="row">
					<div class="col-md-4">
					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>
	<script type="text/javascript">
		function DeleteStaff(dat) {
			console.log(dat);
			$('.remove1').attr("href", dat);
		}
		// $(document).ready(function() {
		// 	$('.remove').click(function() {
		// 		var dat = $(this).attr("data");
		// 		console.log(dat);
		// 		$('.remove1').attr("href", dat);
		// 	})
		// })
		$(document).ready(function() {
			$('.cadmin').click(function() {
				var imd = $(this).attr("data");
				$('.ids').val(imd)
			})
		})

		$(document).ready(function() {
			$('.cadmin2').click(function() {
				var imd = $(this).attr("data");
				$('.ids2').val(imd)
			})
		})
	</script>
</body>

</html>