<?php
$title = "Profile";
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
								<?php
								$s2 = mysqli_query($con, "SELECT * FROM  students where admission_no = '$my_admission_no'");
								$sh2 = mysqli_fetch_array($s2);
								$fname = $sh2['fname'];
								$lname = $sh2['lname'];
								$mname = $sh2['mname'];
								$email = $sh2['email'];
								$phone = $sh2['phone'];
								$admission = $sh2['admission_no'];
								$gender = $sh2['gender'];
								$class = $sh2['class'];
								$address = $sh2['address'];
								$parents = $sh2['parents'];
								$parentsp1 = $sh2['parents_phone1'];
								$parentsp2 = $sh2['parents_phone2'];
								$pemail = $sh2['p_email'];
								$religion = $sh2['religion'];
								$state = $sh2['state'];
								$lga = $sh2['lga'];
								$country = $sh2['country'];
								$batch = $sh2['batch'];
								$last = $sh2['last_update'];
								$birthday = $sh2['dob'];
								$arm = $sh2['arm'];
								$height = $sh2['height'];
								$weight = $sh2['weight'];
								$genotype = $sh2['genotype'];
								$blood_group = $sh2['blood_group'];
								$student_passport = $sh2['picture'];
								$disabilities = $sh2['disability'];
								$department = $sh2['department'];
								function ageProcessor($bday = '')
								{
									$broken_pieces = explode('-', $bday);
									$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
									$now = date_create(date('Y-m-d H:i:s'));
									return date_diff($dob, $now)->format('%y');
								}
								if ($birthday == "" || $birthday == "0000-00-00") {
									$age = "";
								} else {
									$ageget =  ageProcessor($birthday);
									$age = $ageget;
								}

								?>



								<div class="panel-body">
									<div class="thumbnail">
										<h5><span class="glyphicon glyphicon-user"></span> Bio</h5>

										<table class="table table-striped">
											<tr>
												<td class="td-style">Full Name</td>
												<td class="td-style"><?php echo $lname . ' ' . $mname . ' ' . $fname ?></td>
												<td><img src="../student/<?php echo $student_passport ?>" class="thumbnail img-responsive" alt="passport" style="height: 120px; width: 120px;"></td>
											</tr>
											<tr>
												<td class="td-style">Date of birth</td>
												<td class="td-style"><?php echo $birthday ?></td>
												<td></td>

											</tr>
											<tr>
												<td class="td-style">Age</td>
												<td class="td-style"><?php echo $age ?></td>
												<td></td>
											</tr>
											<tr>
												<td class="td-style">Gender</td>
												<td class="td-style"><?php echo $gender ?></td>
												<td></td>
											</tr>
											<tr>
												<td class="td-style">LGA</td>
												<td class="td-style"><?php echo $lga ?></td>
												<td></td>
											</tr>
											<tr>
												<td class="td-style">State</td>
												<td class="td-style"><?php echo $state ?></td>
												<td></td>
											</tr>
											<tr>
												<td class="td-style">Country</td>
												<td class="td-style"><?php echo $country ?></td>
												<td></td>
											</tr>
											<tr>
												<td class="td-style">Religion</td>
												<td class="td-style"><?php echo $religion ?></td>
												<td></td>
											</tr>

										</table>
									</div>

									<div class="thumbnail">
										<h5><span class="glyphicon glyphicon-phone-alt"></span> Contact info </h5>
										<table class="table table-striped">
											<tr>
												<td>Address</td>
												<td><?php echo $address ?></td>
											</tr>

											<tr>
												<td>email</td>
												<td><?php echo $email ?></td>
											</tr>
											<tr>
												<td>phone</td>
												<td><?php echo $phone ?></td>
											</tr>
										</table>

									</div>

									<div class="thumbnail">
										<h5><span class=" fa fa-group"></span> parents/guardian info </h5>
										<table class="table table-striped">
											<tr>
												<td>Name</td>
												<td><?php echo $parents ?></td>
											</tr>
											<tr>
												<td>email</td>
												<td><?php echo $pemail ?></td>
											</tr>
											<tr>
												<td>Phone</td>
												<td><?php echo $parentsp1 ?></td>
											</tr>
											<tr>
												<td>Alternative Phone</td>
												<td><?php echo $parentsp2 ?></td>
											</tr>
										</table>
									</div>
									<div class="thumbnail">
										<h5><span class=" fa fa-book"></span> Accademic Details</h5>
										<table class="table table-striped">
											<tr>
												<td>Class</td>
												<td><?php echo $auth->select14('class', 'class', 'sn', $class) ?></td>
											</tr>
											<!-- <tr>
												<td>Arm</td>
												<td><?php echo $arm ?></td>
											</tr> -->
											<tr>
												<td>Admission Number</td>
												<td><?php echo $admission ?></td>
											</tr>
											<!-- <tr>
												<td>Post Held</td>
												<td><?php
													$post = mysqli_query($con, "SELECT * FROM student_post where holder = '$admission'");
													if (mysqli_num_rows($post) == 0) {
														echo "NIL";
													} else {
														$pst = mysqli_fetch_array($post);
														echo $pst['post'];
													}
													?>
												</td>
											</tr> -->
											<tr>
												<td>Department</td>
												<td><?php echo $department ?></td>
											</tr>
										</table>
									</div>
									<div class="thumbnail">
										<h5><span class=" fa fa-money"></span> Financial Details</h5>
										<table class="table table-striped">
											<tr>
												<td>FEES</td>
												<td>Amount</td>
												<td>Status</td>
											</tr>
											<?php
											$cal  = mysqli_query($con, "SELECT * FROM  calender ");
											$sh2 = mysqli_fetch_array($cal);
											$session = $sh2['session'];
											$term = $sh2['current_term'];
											$query = mysqli_query($con, "SELECT * FROM fees");
											while ($fetch2 = mysqli_fetch_array($query)) {
												$part = $fetch2['participant'];
												$code = $fetch2['code'];
												$list = explode(',', $part);
												$hay = array('all', $class, $admission, $department);
												if (count(array_intersect($hay, $list)) > 0) {
													$code1 = $code;
												} else {
													$code1 = '';
												}
												$sl2 = mysqli_query($con, "SELECT * FROM fees where code = '$code1' AND session = '$session' And term = '$term'");
												while ($sh2 = mysqli_fetch_array($sl2)) {
													$sn1 = $sh2['sn'];
													$title = $sh2['title'];
													$amount = $sh2['amount'];
													$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where fees_id = '$sn1' and student = '$admission' ");
													$num1 = mysqli_num_rows($mis3);
													if ($num1 != 0) {
														$action = "Paid";
													} else {
														$action = "Pending";
													}
											?>
													<tr>
														<td><?php echo $title ?></td>
														<td><?php echo $currency . number_format($amount, 2) ?></td>
														<td><?php echo $action ?></td>
													</tr>
											<?php
												}
											}
											?>
										</table>
									</div>
									<div class="thumbnail">
										<h5><span class=" fa fa-medkit"></span> Physical And Health Details</h5>
										<table class="table table-striped">
											<tr>
												<td>Height</td>
												<td><?php echo $height ?> cm</td>
											</tr>
											<tr>
												<td>Weight</td>
												<td><?php echo $weight ?> Kg</td>
											</tr>
											<tr>
												<td>Blood Group</td>
												<td><?php echo $blood_group ?></td>
											</tr>
											<tr>
												<td>Genotype</td>
												<td><?php echo $genotype ?></td>
											</tr>
											<tr>
												<td>Medical Conditions/ Disabilities</td>
												<td><?php echo $disabilities ?></td>
											</tr>
										</table>
									</div>
									<div class="thumbnail">
										<a href="edit.php?is=<?php echo $users ?>" class=" btn btn-default btn-sm" title="edit student"><span class="glyphicon glyphicon-pencil"></span> Edit <?= $fname ?>'s profile</a>
										<?php
										$sql1 = mysqli_query($con, "SELECT * FROM result_access");
										$sql2 = mysqli_fetch_array($sql1);
										$status = $sql2['jss3'];
										if ($status == 1 && $class == "JSS3") {
										?>
											<!-- <a href="#" data-toggle="modal" data-target=".bs-example-modal-sm" class="btn btn-default"><span class=""></span>choose your class</a>
											<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
												<div class="modal-dialog modal-sm" role="document">
													<div class="modal-content" style="padding: 10px;" id="if">
														<div class="modal-header">Choose your class for ss1</div>
														<select class="form-control" id="clas3">
															<option value="">Select</option>
															<option value="SS1_science">SS1_science</option>
															<option value="SS1_art">SS1_art</option>
															<option value="SS1_commericial">SS1_commericial</option>
														</select>
														<div class="modal-footer">
															<button class="btn btn-sm btn-danger" data-dismiss="modal">cancel</button>
															<button class="btn btn-sm btn-success" id="btn2">Save</button>
														</div>
													</div>
												</div>
											</div> -->
										<?php
										}
										?>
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
			$('#btn2').click(function() {
				var clas3 = $('#clas3').val();
				var id = "<?php echo $users ?>";
				$.ajax({
					url: "mon.php",
					method: "POST",
					data: {
						clas3,
						clas3,
						id: id,
					},
					success: function(data) {
						$('.modal-content').html(data);
						setTimeout(function() {
							window.location.reload();
						}, 2000);
					}
				});
			});
		});
	</script>
</body>

</html>