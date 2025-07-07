<?php
$title = "View Student Profile";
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
						$user = $_GET['is'];
						$s2 = mysqli_query($con, "SELECT * FROM  students where username = '$user'");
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
						// $house = $sh2['house'];
						// $sport = $sh2['sport'];
						// $day_board = $sh2['day_board'];
						// $new_returning = $sh2['new_returning'];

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
							<div id="contentx">
								<div class="thumbnail">
									<h5><span class="glyphicon glyphicon-user"></span> Bio</h5>

									<table class="table table-striped">
										<tr>
											<td class="td-style">Full Name</td>
											<td class="td-style"><?php echo $lname . ' ' . $mname . ' ' . $fname ?></td>
											<td>
												<img src="../student/<?php echo $student_passport ?>" class="thumbnail img-responsive" alt="passport" style="height: 120px; width: 120px;">
												<div class="thumbnail img-responsive" alt="qrcode" id="qrcode" style="height: 120px; width: 120px;"></div>
											</td>
											<td>
											</td>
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
											<td>Email</td>
											<td><?php echo $email ?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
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
											<td>Email</td>
											<td><?php echo $pemail ?></td>
										</tr>
										<tr>
											<td>Phone Number</td>
											<td><?php echo $parentsp1 ?></td>
										</tr>
										<tr>
											<td>Alternative Phone Number</td>
											<td><?php echo $parentsp2 ?></td>
										</tr>
									</table>
								</div>
								<div class="thumbnail">
									<h5><span class=" fa fa-book"></span> Accademic Details</h5>
									<table class="table table-striped">
										<tr>
											<td>Admission Number</td>
											<td><?php echo $admission ?></td>
										</tr>
										<tr>
											<td>Class</td>
											<td><?php echo $auth->select14('class', 'class', 'sn', $class); ?></td>
										</tr>
										<tr style="display: none">
											<td>Post Held</td>
											<td><?php
												$post = mysqli_query($con, "SELECT * FROM student_post where holder = '$admission'");
												if (mysqli_num_rows($post) == 0) {
													echo "NILL";
												} else {
													$pst = mysqli_fetch_array($post);
													echo $pst['post'];
												}
												?>
											</td>
										</tr>

										<?php
										if ($has_arm == 1) {
										?>
											<tr>
												<td>Arm</td>
												<td><?php echo $arm ?></td>
											</tr>
										<?php } ?>


										<!-- <tr>
											<td>Sport</td>
											<td><?= $sport == 0 ? "N/A" : $auth->select14('sport', 'sports', 'sn', $sport) ?></td>
										</tr>
										<tr>
											<td>Student Type</td>
											<td><?php echo ucwords($new_returning) ?> student</td>
										</tr>
										<tr>
											<td>Boarding or Day</td>
											<td><?php echo ucwords($day_board) ?> student</td>
										</tr> -->
									</table>
								</div>
								<div class="thumbnail">
									<h5><span class="fa fa-money"></span> Financial Details</h5>
									<table class="table table-striped">
										<tr>
											<td>FEES</td>
											<td>Amount</td>
											<td>Status</td>
											<td>Confirm Payment</td>
										</tr>
										<?php
										$my_fees = $auth->GetFees($admission);
										foreach ($my_fees as $code1) {
											$sl2 = mysqli_query($con, "SELECT * FROM fees where code = '$code1'");
											while ($sh2 = mysqli_fetch_array($sl2)) {
												$sn1 = $sh2['sn'];
												$title = $sh2['title'];
												$amount = $sh2['amount'];
												$mis3 = mysqli_query($con, "SELECT * FROM paid_fees where fees_id = '$sn1' and student = '$admission' ");
												$num1 = mysqli_num_rows($mis3);
												if ($num1 != 0) {
													$action = $action2 = "Paid";
												} else {
													$action = "Pending";
													$action2 = "";
												}
										?>
												<tr>
													<td><?php echo $title ?></td>
													<td><?php echo $amount ?></td>
													<td><?php echo $action ?></td>
													<td>
														<?php
														if ($action2 == "") {
														?>
															<button onclick="ConfirmPayment('<?= $admission ?>','<?= $code1 ?>')" class='btn btn-success btn-sm' type='button'>Confirm</button>
														<?php } else { ?>
															<?= $action2 ?>
														<?php } ?>
													</td>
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
							</div>
							<div class="thumbnail">
								<h5><span class="fa fa-wrench"></span> Admin Actions</h5>
								<a href="edit2.php?is=<?php echo $user ?>" class=" btn btn-default btn-sm" title="edit student"><span class="glyphicon glyphicon-pencil"></span> Edit student's details</a>
								<a href="mss.php?is=<?php echo $user ?>" class=" btn btn-default btn-sm" title="Manage subject"><span class="glyphicon glyphicon-pencil"></span> Manage Subject</a>
								<a href="reset.php?is=<?php echo $user ?>" class=" btn btn-default btn-sm" title='reset password'><span class="glyphicon glyphicon-edit"></span> Reset Password</a>
							</div>
						</div>
						<div class="panel-body">
							<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
						</div>
					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>
	<script>
		$(document).ready(function() {
			// Your QR code content
			var qrCodeContent = "<?= $admission ?>";

			// Generate the QR code
			var qrcode = new QRCode(document.getElementById("qrcode"), {
				text: qrCodeContent,
				width: 128,
				height: 128,
			});
		});

		function ConfirmPayment(student, fee) {
			var pin = prompt("Please enter PIN:", "");

			if (pin == "") {
				alert("PIN is required");
			} else {
				var formData = "key=ConfirmPayment&student=" + student + "&fee=" + fee + "&pin=" + pin;
				$.get("load.php", formData, function(data) {
					alert(data);
					location.reload();
				})
			}

		}
	</script>
</body>

</html>