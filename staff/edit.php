<?php
$title = "Edit Profile";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<?php
			$users = $_SESSION['users'];
			$s1  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
			$sh1 = mysqli_fetch_array($s1);
			$name1 = $sh1['fname'] . " " . $sh1['lname'];
			$img = $sh1['picture'];
			$department = $sh1['department'];

			if ($img == "") {
				$img2 = "passport/default.png";
			} else {
				$img2 = $img;
			}
			?>
			<?php
			if (isset($_POST['update'])) {
				$is = $_GET['is'];
				$mname2 = mysqli_real_escape_string($con, $_POST['mname']);
				$dob2 = mysqli_real_escape_string($con, $_POST['dob']);
				$phone2 = mysqli_real_escape_string($con, $_POST['phone']);
				$gender2 = mysqli_real_escape_string($con, $_POST['gender']);
				$religion2 = mysqli_real_escape_string($con, $_POST['religion']);
				$marital_status2 = mysqli_real_escape_string($con, $_POST['marital']);
				$address2 = mysqli_real_escape_string($con, $_POST['address']);
				$lga2 = mysqli_real_escape_string($con, $_POST['lga']);
				$state2 = mysqli_real_escape_string($con, $_POST['state']);
				$bank2 = mysqli_real_escape_string($con, $_POST['bank']);
				$nok2 = mysqli_real_escape_string($con, $_POST['nok']);
				$rnok2 = mysqli_real_escape_string($con, $_POST['rnok']);
				$pnok2 = mysqli_real_escape_string($con, $_POST['pnok']);
				$account = mysqli_real_escape_string($con, $_POST['acc']);


				$genotype = mysqli_real_escape_string($con, $_POST['genotype']);
				$blood_group = mysqli_real_escape_string($con, $_POST['blood_group']);
				// $othname = mysqli_real_escape_string($con, $_POST['mname']);
				// $email2 = mysqli_real_escape_string($con, $_POST['email']);
				// $level2 = mysqli_real_escape_string($con, $_POST['level']);
				// $qualification2 = mysqli_real_escape_string($con, $_POST['qualification']);
				// $department2 = mysqli_real_escape_string($con, $_POST['department']);
				// $job_description2 = mysqli_real_escape_string($con, $_POST['job']);
				// $country2 = mysqli_real_escape_string($con, $_POST['country']);
				// $salary_status2 = mysqli_real_escape_string($con, $_POST['salary']);
				$date = date('d-m-y');
				if ($_FILES['file']['name'] == "") {
					$fdir = $img;
				} else {
					$temp = $_FILES["file"]["tmp_name"];
					$name = $_FILES["file"]["name"];
					$ext = pathinfo($name, PATHINFO_EXTENSION);
					if ($_FILES["file"]["size"] > 200000) {
						$fdir = "";

						echo "<div class='alert alert-danger '> 
                                <a href='#'' class='close' data-dismiss='alert'> 
                                &times; 
                                </a> 
                            <strong class='glyphicon glyphicon-alert'> </strong> <br>
                            image too large should not be more than 200kb
                            </div>";
					} else {
						$random = uniqid(md5(rand(123456789, 234567891)));
						$newname = $random . "." . $ext;
						move_uploaded_file($_FILES["file"]["tmp_name"], "passport/" . $newname);
						$fdir = "passport/" . $newname;
					}
				}
				$slm = mysqli_query($con, "UPDATE staff set 
				mname = '$mname2',
				dob = '$dob2',
				genotype = '$genotype',
				blood_group = '$blood_group',
				phone = '$phone2',
				gender = '$gender2',
				religion = '$religion2',
				 marital_status = '$marital_status2', 
				 address = '$address2', 
				 lga = '$lga2',
				 state = '$state2',
				   bank = '$bank2',
				    nok = '$nok2',
					rnok = '$rnok2',
					 pnok = '$pnok2',
					  acc= '$account',
					  last_update = '$date',
					   picture = '$fdir' where username = '$users' ");
				if (!$slm) {
					die(mysqli_error($con));
				} else {
					$_SESSION['success_msg'] = "Profile updated successfully";
				}
			}
			?>



			<?php
			if (isset($_SESSION['success_msg'])) {
				$msg = $_SESSION['success_msg'];
			?>
				<div class='alert alert-success'>
					<a href='#' class=' close' data-dismiss='alert'>
						&times;
					</a>
					<center>
						<b><?= $msg ?></b>
					</center>
				</div>
			<?php } ?>


			<?php
			unset($_SESSION['success_msg']);
			?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<table class="table table-bordered">
									<?php
									$user = $_SESSION['users'];
									$s2 = mysqli_query($con, "SELECT * FROM  staff where username = '$users'");
									$sh2 = mysqli_fetch_array($s2);
									$fname = $sh2['fname'];
									$lname = $sh2['lname'];
									$mname = $sh2['mname'];
									$email = $sh2['email'];
									$phone = $sh2['phone'];
									$gender = $sh2['gender'];
									$picture = $sh2['picture'];
									$employee = $sh2['employee'];
									$address = $sh2['address'];
									$religion = $sh2['religion'];
									$lga = $sh2['lga'];
									$state = $sh2['state'];
									$country = $sh2['country'];
									$level = $sh2['level'];
									$qualification = $sh2['qualification'];
									$job = $sh2['job_description'];
									$bank = $sh2['bank'];
									$acc = $sh2['acc'];
									$nok = $sh2['nok'];
									$rnok = $sh2['rnok'];
									$pnok = $sh2['pnok'];
									$salary = $sh2['salary_status'];
									$datee = $sh2['date_employed'];
									$marital = $sh2['marital_status'];
									$last = $sh2['last_update'];
									$birthday = $sh2['dob'];
									$blood_group = $sh2['blood_group'];
									$genotype = $sh2['genotype'];
									$dob_read = "readonly";
									if ($birthday == "" || $birthday == "0000-00-00") {
										$dob_read = "";
									}
									?>
									<tr>
										<form method="POST" enctype="multipart/form-data">
											<th>passport</th>
											<th>
												<div id="image-preview">
													<label for="image-upload" id="image-label">Select</label>
													<input type="file" name="file" class="form-control" id="image-upload" />
												</div>
											</th>
									</tr>
									<tr>
										<th>First name</th>
										<th><input type="" name="fname" id="name" class="form-control" value="<?php echo $fname ?>" disabled></th>
									</tr>
									<tr>
										<th>Last name</th>
										<th><input type="" name="lname" class="form-control" value="<?php echo $lname ?>" disabled></th>
									</tr>
									<tr>
										<th>Other name</th>
										<th><input type="" name="mname" class="form-control" value="<?php echo $mname  ?>"></th>
									</tr>
									<tr>
										<th>date of birth</th>
										<th><input type="date" name="dob" class="form-control" value="<?php echo $birthday ?>" <?= $dob_read ?>></th>
									</tr>
									<tr>
										<th>Phone</th>
										<th><input type="" name="phone" class="form-control" value="<?php echo $phone ?>"></th>
									</tr>
									<tr>
										<th>gender</th>
										<th><select name="gender" class="form-control">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $gender ?>" selected=$con,"selected"><?php echo $gender ?></option>
												<option value="Male">Male</option>
												<option value="Female">Female</option>
											</select></th>
									</tr>
									<tr>
										<th>Religion</th>
										<th><select class="form-control" name="religion" required="">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $religion ?>" selected="selected"><?php echo $religion ?></option>
												<option value="christainity">Christianity</option>
												<option value="islam">Islam</option>
												<option value="others">Others</option>
											</select></th>
									</tr>
									<tr>
										<th>Marital status</th>
										<th><select name="marital" class="form-control" required>
												<option value="">select</option>
												<option style="display: none;" value="<?php echo $marital ?>" selected="selected"><?php echo $marital ?></option>
												<option value="single">Single</option>
												<option value="Married">Married</option>
											</select></th>
									</tr>
									<tr>
										<th>Address</th>
										<th><input type="" name="address" class="form-control" value="<?php echo $address ?>"></th>
									</tr>
									<tr>
										<th>State</th>
										<th>
											<select onchange="LoadLGA(this.value)" name="state" class="search_select form-control" style="width:100%">
												<option value="">Select state</option>
												<?php
												$sql = mysqli_query($conn, "SELECT state FROM states");
												while ($row = mysqli_fetch_array($sql)) :
													$sta = $row['state'];
												?>
													<option <?= $sta == $state ? 'selected' : '' ?> value="<?= $sta ?>"><?= $sta ?></option>
												<?php
												endwhile;
												?>
											</select>
										</th>
									</tr>
									<tr>
										<th>lga</th>
										<th>
											<select name="lga" class="search_select form-control load_lga" style="width:100%">
												<option value="">Select state first</option>
											</select>
										</th>
									</tr>
									<tr>
										<th>Genotype</th>
										<th>
											<select class="form-control" name="genotype" required>
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $genotype ?>" selected="selected"><?php echo $genotype ?></option>
												<option value="AA">AA</option>
												<option value="AS">AS</option>
												<option value="SS">SS</option>
												<option value="AC">AC</option>
											</select>
										</th>
									</tr>
									<tr>
										<th>Blood Group</th>
										<th>
											<select class="form-control" name="blood_group" required>
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $blood_group ?>" selected="selected"><?php echo $blood_group ?></option>
												<option value="A RhD positive (A+)">A RhD positive (A+)</option>
												<option value="A RhD negative (A-)">A RhD negative (A-)</option>
												<option value="B RhD positive (B+)">B RhD positive (B+)</option>
												<option value="B RhD negative (B-)">B RhD negative (B-)</option>
												<option value="O RhD positive (O+)">O RhD positive (O+)</option>
												<option value="O RhD negative (O-)">O RhD negative (O-)</option>
												<option value="AB RhD positive (AB+)">AB RhD positive (AB+)</option>
												<option value="AB RhD negative (AB-)">AB RhD negative (AB-)</option>
											</select>
										</th>
									</tr>
									<tr>
										<th>Bank name</th>
										<th><input type="" name="bank" class="form-control" value="<?php echo $bank ?>"></th>
									</tr>
									<tr>
										<th>Next of Kin</th>
										<th><input type="" name="nok" class="form-control" value="<?php echo $nok ?>"></th>
									</tr>
									<tr>
										<th>Relationship of Next of kin</th>
										<th><input type="" name="rnok" class="form-control" value="<?php echo $rnok ?>"></th>
									</tr>
									<tr>
										<th>Next of Kin Phone</th>
										<th><input type="" name="pnok" class="form-control" value="<?php echo $pnok ?>"></th>
									</tr>
									<tr>
										<th>Account no</th>
										<th><input type="" name="acc" class="form-control" value="<?php echo $acc ?>"></th>
									</tr>
									<tr>
										<th>
											update
										</th>
										<th>
											<button type="submit" name="update" class="btn btn-success">update</button>
										</th>
									</tr>
								</table>
								</form>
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

	<script>
		function LoadLGA(state, lga = "") {
			var formData = "key=LoadLGA&state=" + state + "&my_lga=" + lga;
			console.log(formData);
			$.get("load.php", formData, function(data) {
				$(".load_lga").html(data);
			})
		}
		LoadLGA('<?= $state ?>', '<?= $lga ?>');
	</script>

	</html>