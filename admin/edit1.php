<?php
$title = "Edit Staff Profile";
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
					<div class="panel-body">
						<?php
						$user = $_GET['is'];
						$staff_picture = $auth->select14('picture', 'staff', 'username', $user);
						if (isset($_POST['update'])) {
							$is = $_GET['is'];
							$old_email = $auth->select14('email', 'staff', 'username', $is);

							$fname2 = mysqli_real_escape_string($con, $_POST['fname']);
							$lname2 = mysqli_real_escape_string($con, $_POST['lname']);
							$othname = mysqli_real_escape_string($con, $_POST['mname']);
							$dob2 = mysqli_real_escape_string($con, $_POST['dob']);
							$email2 = mysqli_real_escape_string($con, $_POST['email']);
							$counter = mysqli_query($con, "SELECT email FROM staff WHERE email = '$email2' && username != '$is'");
							if (mysqli_num_rows($counter) > 0) {
								$error_msg = $email2 . " already exist";
								echo $auth->error($error_msg);
							} else {
								$phone2 = mysqli_real_escape_string($con, $_POST['phone']);
								$gender2 = mysqli_real_escape_string($con, $_POST['gender']);
								$level2 = mysqli_real_escape_string($con, $_POST['level']);
								$qualification2 = mysqli_real_escape_string($con, $_POST['qualification']);
								$department2 = mysqli_real_escape_string($con, $_POST['department']);
								$job_description2 = mysqli_real_escape_string($con, $_POST['job']);
								$religion2 = mysqli_real_escape_string($con, $_POST['religion']);
								$marital_status2 = mysqli_real_escape_string($con, $_POST['marital']);
								$address2 = mysqli_real_escape_string($con, $_POST['address']);
								$lga2 = mysqli_real_escape_string($con, $_POST['lga']);
								$state2 = mysqli_real_escape_string($con, $_POST['state']);
								$country2 = mysqli_real_escape_string($con, $_POST['country']);
								$bank2 = mysqli_real_escape_string($con, $_POST['bank']);
								$nok2 = mysqli_real_escape_string($con, $_POST['nok']);
								$rnok2 = mysqli_real_escape_string($con, $_POST['rnok']);
								$pnok2 = mysqli_real_escape_string($con, $_POST['pnok']);
								$salary_status2 = mysqli_real_escape_string($con, $_POST['salary']);
								$account = mysqli_real_escape_string($con, $_POST['acc']);
								$date = date('d-m-y');
								$height = mysqli_escape_string($con, $_POST['height']);
								$weight = mysqli_escape_string($con, $_POST['weight']);
								$genotype = mysqli_escape_string($con, $_POST['genotype']);
								$blood_group = mysqli_real_escape_string($con, $_POST['blood_group']);
								$anok = mysqli_escape_string($con, $_POST['anok']);
								$slm = mysqli_query($con, "UPDATE staff set fname = '$fname2', lname= '$lname2', mname = '$othname', dob ='$dob2', email = '$email2', phone = '$phone2',gender = '$gender2', level = '$level2', qualification = '$qualification2', department = '$department2', job_description = '$job_description2', religion = '$religion2', marital_status = '$marital_status2', address = '$address2', lga = '$lga2', state = '$state2', country = '$country2', bank = '$bank2', nok = '$nok2',  rnok = '$rnok2', pnok = '$pnok2', salary_status = '$salary_status2', acc= '$account',last_update = '$date',height = '$height', weight = '$weight',blood_group = '$blood_group', genotype = '$genotype', anok = '$anok' where username = '$is' ");
								if (!$slm) {
									echo $auth->error("An error occured");
								} else {
									if ($old_email != $email2) {
										$auth->update5('users', 'userid', $email2, 'userid2', $is);
										$auth->update5('staff', 'employee', $email2, 'username', $is);
									}
									echo $auth->success("Profile info updated successfully");
									if ($_FILES['file']['name'] == "") {
										$fdir = $staff_picture;
									} else {
										$temp = $_FILES["file"]["tmp_name"];
										$name = $_FILES["file"]["name"];
										$ext = pathinfo($name, PATHINFO_EXTENSION);
										if ($_FILES["file"]["size"] > 200000) {
											$fdir = $staff_picture;
											echo $auth->error("Profile picture too large, should not be more than 200kb");
										} else {
											$random = uniqid(md5(rand(123456789, 234567891)));
											$newname = $random . "." . $ext;
											move_uploaded_file($_FILES["file"]["tmp_name"], "../staff/passport/" . $newname);
											$fdir = "passport/" . $newname;
											echo $auth->success("Profile picture updated successfully");
										}
									}
									$auth->update5('staff', 'picture', $fdir, 'username', $is);
								}
							}
						}
						?>
						<table class="table table-bordered">
							<?php
							$user = $_GET['is'];
							$s2 = mysqli_query($con, "SELECT * FROM  staff where username = '$user'");
							$sh2 = mysqli_fetch_array($s2);
							$fname = $sh2['fname'];
							$lname = $sh2['lname'];
							$mname = $sh2['mname'];
							$email = $sh2['email'];
							$phone = $sh2['phone'];
							$gender = $sh2['gender'];
							$picture = $sh2['picture'];
							$department = $sh2['department'];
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
							$anok = $sh2['anok'];
							$salary = $sh2['salary_status'];
							$datee = $sh2['date_employed'];
							$marital = $sh2['marital_status'];
							$last = $sh2['last_update'];
							$salary = $sh2['salary_status'];
							$datee = $sh2['date_employed'];
							$marital = $sh2['marital_status'];
							$blood_group = $sh2['blood_group'];
							$birthday = $sh2['dob'];
							$height = $sh2['height'];
							$weight = $sh2['weight'];
							$genotype = $sh2['genotype'];
							$blood_group = $sh2['blood_group'];

							function ageProcessor($bday = '')
							{
								$broken_pieces = explode('-', $bday);
								$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
								$now = date_create(date('Y-m-d H:i:s'));
								return date_diff($dob, $now)->format('%y');
							}
							$age = 0;
							if ($birthday != "") {
								$ageget =  ageProcessor($birthday);
								$age =  $ageget;
							}
							?>
							<form method="POST" enctype="multipart/form-data">
								<tr>
									<th>Passport</th>
									<th><img style="height: 120px; width: 100px;" src="../staff/<?php echo $picture ?>" class="img-responsive thumbnail"></th>
								</tr>
								<tr>
									<th>Change passport</th>
									<th>
										<div id="image-preview">
											<label for="image-upload" id="image-label">Select</label>
											<input type="file" name="file" accept="image/*" class="form-control" id="image-upload" />
										</div>
									</th>
								</tr>
								<tr>
									<th>First name</th>
									<th><input type="" name="fname" id="name" class="form-control" value="<?php echo $fname ?>" required></th>
								</tr>
								<tr>
									<th>Last name</th>
									<th><input type="" name="lname" class="form-control" value="<?php echo $lname ?>" required></th>
								</tr>
								<tr>
									<th>Other name (Optional)</th>
									<th><input type="" name="mname" class="form-control" value="<?php echo $mname  ?>"></th>
								</tr>
								<tr>
									<th>Date of birth</th>
									<th><input type="date" name="dob" class="form-control" value="<?php echo $birthday ?>"></th>
								</tr>
								<tr>
									<th>email </th>
									<th><input type="" name="email" class="form-control" value="<?php echo $email ?>" required></th>
								</tr>
								<tr>
									<th>Phone</th>
									<th><input type="" name="phone" class="form-control" value="<?php echo $phone ?>"></th>
								</tr>
								<tr>
									<th>gender</th>
									<th>
										<select name="gender" class="form-control" required>
											<option value="">Select</option>
											<option style="display: none;" value="<?php echo $gender ?>" selected><?php echo $gender ?></option>
											<option value="Male">Male</option>
											<option value="Female">Female</option>
										</select>
									</th>
								</tr>
								<tr>
									<!-- <th>Rank/Step</th> -->
									<th><input type="hidden" name="level" class="form-control" value="<?php echo $level ?>"></th>
								</tr>
								<tr>
									<th>Qualification</th>
									<th><input type="" name="qualification" class="form-control" value="<?php echo $qualification ?>"></th>
								</tr>
								<tr>
									<th>Department</th>
									<th><select name="department" class="form-control" required>
											<option value="">Select Department</option>
											<?php
											$get_department = mysqli_query($con, "SELECT * FROM department");
											while ($show_department = mysqli_fetch_array($get_department)) {
												$department_name = $show_department['department'];
												$dept_code = $show_department['sn'];
												if ($dept_code == $department) {
													$x = 'selected';
												} else {
													$x = '';
												}
												echo  "<option $x value='$dept_code'>$department_name</option>";
											}

											?>

										</select>
									</th>
								</tr>
								<tr>
									<th>Job discription</th>
									<th><input type="" name="job" class="form-control" value="<?php echo $job ?>" required></th>
								</tr>
								<tr>
									<th>Religion</th>
									<th><select class="form-control" name="religion" required="">
											<option value="">Select</option>
											<option style="display: none;" value="<?php echo $religion ?>" selected><?php echo $religion ?></option>
											<option value="christainity">Christianity</option>
											<option value="islam">Islam</option>
											<option value="others">Others</option>
										</select></th>
								</tr>
								<tr>
									<th>Marital status</th>
									<th><select name="marital" class="form-control" required>
											<option value="">select</option>
											<option style="display: none;" value="<?php echo $marital ?>" selected=$con,"selected"><?php echo $marital ?></option>
											<option value="single">Single</option>
											<option value="Married">Married</option>
											<option value="Other">Other</option>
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
									<th>Country</th>
									<th><input type="" name="country" class="form-control" value="<?php echo $country ?>" required></th>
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
									<th>Next Of Kin Phone</th>
									<th><input type="" name="pnok" class="form-control" value="<?php echo $pnok ?>"></th>
								</tr>
								<tr>
									<th>Address Next of Kin</th>
									<th><input type="" name="anok" class="form-control" value="<?php echo $anok ?>"></th>
								</tr>
								<tr>
									<th>salary status</th>
									<th><input type="" name="salary" class="form-control" value="<?php echo $salary ?>"></th>
								</tr>
								<tr>
									<th>Account no</th>
									<th><input type="" name="acc" class="form-control" value="<?php echo $acc ?>"></th>
								</tr>
								<tr>
									<th>Genotype</th>
									<th>
										<select class="form-control" name="genotype">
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
										<select class="form-control" name="blood_group">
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
									<th>Height (cm)</th>
									<th><input type="" name="height" class="form-control" value="<?php echo $height ?>"></th>
								</tr>
								<tr>
									<th>Weight (kg)</th>
									<th><input type="" name="weight" class="form-control" value="<?php echo $weight ?>"></th>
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
</body>

</html>