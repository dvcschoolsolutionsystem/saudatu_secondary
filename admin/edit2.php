<?php
$title = "Edit Student Profile";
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
						<div class="panel-body">
							<?php
							$user = $_GET['is'];
							$s2 = mysqli_query($con, "SELECT * FROM  students where username = '$user'");
							$sh2 = mysqli_fetch_array($s2);
							$image = $sh2['picture']; ?>

							<?php
							if (isset($_POST['update'])) {
								$is = $_GET['is'];
								$fname2 = mysqli_real_escape_string($con, $_POST['fname']);
								$lname2 = mysqli_real_escape_string($con, $_POST['lname']);
								$othname = mysqli_real_escape_string($con, $_POST['mname']);
								$dob2 = mysqli_real_escape_string($con, $_POST['dob']);
								$class2 = mysqli_real_escape_string($con, $_POST['class']);
								$email2 = mysqli_real_escape_string($con, $_POST['email']);
								$phone2 = mysqli_real_escape_string($con, $_POST['phone']);
								$gender2 = mysqli_real_escape_string($con, $_POST['gender']);
								$religion2 = mysqli_real_escape_string($con, $_POST['religion']);
								$address2 = mysqli_real_escape_string($con, $_POST['address']);
								$lga2 = mysqli_real_escape_string($con, $_POST['lga']);
								$state2 = mysqli_real_escape_string($con, $_POST['state']);
								$country2 = mysqli_real_escape_string($con, $_POST['country']);
								$parents2 = mysqli_real_escape_string($con, $_POST['parents']);
								$parentsp22 = mysqli_real_escape_string($con, $_POST['parentsp2']);
								$parentsp12 = mysqli_real_escape_string($con, $_POST['parentsp1']);
								$p_email2 = mysqli_real_escape_string($con, $_POST['parentse']);
								$arm3 = mysqli_real_escape_string($con, $_POST['arm']);
								$height = mysqli_escape_string($con, $_POST['height']);
								$weight = mysqli_escape_string($con, $_POST['weight']);
								$genotype = mysqli_escape_string($con, $_POST['genotype']);
								$blood_group = mysqli_real_escape_string($con, $_POST['blood_group']);
								$disability2 = mysqli_real_escape_string($con, $_POST['disability']);
								$department2 = $_POST['department'];
								$house2 = $_POST['house'];
								$sport2 = $_POST['sport'];
								$day_board2 = $_POST['day_board'];
								$new_returning2 = $_POST['new_returning'];
								$date = date('d-m-y');
								if ($_FILES['file']['name'] == "") {
									$fdir = $image;
								} else {
									$temp = $_FILES["file"]["tmp_name"];
									$name = $_FILES["file"]["name"];
									$ext = pathinfo($name, PATHINFO_EXTENSION);
									if ($_FILES["file"]["size"] > 200000) {
										echo "<div class='alert alert-danger '> 
                                        <a href='#'' class='close' data-dismiss='alert'> 
                                        &times; 
                                        </a> 
                                    <strong class='glyphicon glyphicon-alert'> </strong> <br>
                                   image too large should not be more than 200kb
                                    </div>";
										$fdir = $image;
									} else {
										$random = uniqid(md5(rand(123456789, 234567891)));
										$newname = $random . "." . $ext;
										move_uploaded_file($_FILES["file"]["tmp_name"], "../student/passport/" . $newname);
										$fdir = "passport/" . $newname;
									}
								}
								$slm = mysqli_query($con, "UPDATE students set day_board = '$day_board2', new_returning = '$new_returning2', sport = '$sport2',fname = '$fname2', lname= '$lname2', mname = '$othname', dob ='$dob2', email = '$email2', phone = '$phone2',gender = '$gender2',  religion = '$religion2',address = '$address2', lga = '$lga2', state = '$state2', country = '$country2', parents = '$parents2', parents_phone1 = '$parentsp12', parents_phone2  = '$parentsp22', p_email = '$p_email2',   last_update = '$date', class = '$class2',arm = '$arm3',height = '$height', weight = '$weight',blood_group = '$blood_group', genotype = '$genotype', disability = '$disability2', department = '$department2',picture = '$fdir', house = '$house2' where username = '$is' ");
								if (!$slm) {
									die(mysqli_error($con));
								} else {
							?>
									<div class="alert alert-success ">
										<a href="#" class="close" data-dismiss="alert">
											&times;
										</a>
										<span class="glyphicon glyphicon-ok"></span> updated successfully
									</div>
							<?php
								}
							}

							?>

							<table class="table table-bordered">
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
								$birthday = date("Y-m-d", strtotime($sh2['dob']));
								$arm = $sh2['arm'];
								$student_passport = $sh2['picture'];
								$height = $sh2['height'];
								$weight = $sh2['weight'];
								$genotype = $sh2['genotype'];
								$blood_group = $sh2['blood_group'];
								$disability = $sh2['disability'];
								$department = $sh2['department'];
								$day_board = $sh2['day_board'];
								$new_returning = $sh2['new_returning'];
								$house = $sh2['house'];
								$sport = $sh2['sport'];
								function ageProcessor($bday = '')
								{
									$broken_pieces = explode('-', $bday);
									$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
									$now = date_create(date('Y-m-d H:i:s'));
									return date_diff($dob, $now)->format('%y');
								}
								$ageget =  ageProcessor($birthday);
								$age =  $ageget;
								?>
								<form method="POST" enctype="multipart/form-data">
									<tr>
										<th>Passport</th>
										<th>
											<div id="image-preview">
												<label for="image-upload" id="image-label">Select</label>
												<input type="file" name="file" class="form-control" id="image-upload" />
											</div>
										</th>
									<tr>
										<th>Admission Number</th>
										<th><input type="" name="admission" id="name" class="form-control" value="<?php echo $admission ?>" disabled required></th>
									</tr>
									<tr>
										<th>Last name</th>
										<th><input type="" name="lname" class="form-control" value="<?php echo $lname ?>" required></th>
									</tr>
									<tr>
										<th>First name</th>
										<th><input type="" name="fname" id="name" class="form-control" value="<?php echo $fname ?>" required></th>
									</tr>

									<tr>
										<th>Other name</th>
										<th><input type="" name="mname" class="form-control" value="<?php echo $mname  ?>"></th>
									</tr>
									<tr>
										<th>date of birth</th>
										<th><input type="date" name="dob" class="form-control" value="<?php echo $birthday ?>"></th>
									</tr>
									<tr>
										<th>Class</th>
										<th><select class="form-control" name="class" required="">
												<option value="">Select</option>
												<?php
												$sl3 = mysqli_query($con, "SELECT * FROM class");
												while ($sh13 = mysqli_fetch_array($sl3)) {
													$class2 = $sh13['class'];
													$class_sn = $sh13['sn'];
												?>
													<option <?= $class == $class_sn ? 'selected' : '' ?> value="<?php echo $class_sn ?>"><?php echo $class2 ?></option>
												<?php
												}
												?>
											</select></th>
									</tr>
									<tr>
										<th>Religion</th>
										<th><select class="form-control" name="religion">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $religion ?>" selected="selected"><?php echo $religion ?></option>
												<option value="christainity">Christianity</option>
												<option value="islam">Islam</option>
												<option value="others">Others</option>
											</select></th>
									</tr>
									<tr class="loading">
										<th>Student Type:</th>
										<th>
											<select class="form-control" name="new_returning">
												<option value="">Select Student Type</option>
												<?php
												foreach ($new_returning_array as $key => $value) {
												?>
													<option <?= $key == $new_returning ? 'selected' : '' ?> value="<?= $key ?>"><?= $value ?></option>
												<?php } ?>
											</select>
										</th>
									</tr>
									<tr class="loading">
										<th>Boarding or Day:</th>
										<th>
											<select class="form-control" name="day_board">
												<option value="">Select Boarding or Day</option>
												<?php
												foreach ($day_board_array as $key => $value) {
												?>
													<option <?= $key == $day_board ? 'selected' : '' ?> value="<?= $key ?>"><?= $value ?></option>
												<?php } ?>
											</select>
										</th>
									</tr>
									<tr>
										<th>Arm</th>
										<th><select class="form-control" name="arm">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $arm ?>" selected="selected"><?php echo $arm ?></option>
												<?php
												$sl = mysqli_query($con, "SELECT * FROM class_arm where class_id = '$class'");
												if (!$sl) {
													die(mysqli_error($con));
												}
												while ($sh1 = mysqli_fetch_array($sl)) {
													$arm2 = $sh1['arm'];
												?>
													<option value="<?php echo $arm2 ?>"><?php echo $arm2 ?></option>
												<?php
												}
												?>
											</select></th>
									</tr>
									<tr class="loading">
										<th>Department</th>
										<th>
											<select class="form-control" name="department">
												<option style="display: none;" value="<?php echo $department ?>" selected="selected"><?php echo $department ?></option>
												<option value="">Select Department</option>
												<option value="None">None</option>
												<option value="science">Science</option>
												<option value="art">Art</option>
												<option value="commercial">Commercial</option>
											</select>

										</th>
									</tr>
									<tr>
										<th>Sport House </th>
										<th><select class="form-control" name="house">
												<option style="display: none;" value="<?php echo $house ?>" selected="selected"><?php echo $house ?></option>
												<option value="">Select House</option>
												<option value="KUVYON">KUVYON</option>
												<option value="RAFU">RAFU</option>
												<option value="SCHOOL">SCHOOL</option>
												<option value="G. O. D">G. O. D</option>
											</select></th>
									</tr>
									<tr class="loading">
										<th>Sport</th>
										<th><select class="form-control" name="sport">
												<option value="">Select sport</option>
												<?php
												$sl = mysqli_query($con, "SELECT * FROM sports where status = 1");
												if (!$sl) {
													die(mysqli_error($con));
												}
												while ($sh1 = mysqli_fetch_array($sl)) {
													$sport_sn = $sh1['sn'];
													$sport_name = $sh1['sport'];
												?>
													<option <?= $sport == $sport_sn ? "selected" : "" ?> value="<?php echo $sport_sn ?>"><?php echo $sport_name ?></option>
												<?php
												}
												?>
											</select></th>
									</tr>
									<tr>
										<th>email </th>
										<th><input type="" name="email" class="form-control" value="<?php echo $email ?>"></th>
									</tr>
									<tr>
										<th>Phone</th>
										<th><input type="" name="phone" class="form-control" value="<?php echo $phone ?>"></th>
									</tr>
									<tr>
										<th>gender</th>
										<th><select name="gender" class="form-control">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $gender ?>" selected="selected"><?php echo $gender ?></option>
												<option value="Male">Male</option>
												<option value="Female">Female</option>
											</select></th>
									</tr>
									<tr>
										<th>Religion</th>
										<th><select class="form-control" name="religion">
												<option value="">Select</option>
												<option style="display: none;" value="<?php echo $religion ?>" selected="selected"><?php echo $religion ?></option>
												<option value="christainity">Christianity</option>
												<option value="islam">Islam</option>
												<option value="others">Others</option>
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
										<th>country</th>
										<th><input type="" name="country" class="form-control" value="<?php echo $country ?>"></th>
									</tr>
									<tr>
										<th>parents name</th>
										<th><input type="" name="parents" class="form-control" value="<?php echo $parents ?>"></th>
									</tr>
									<tr>
										<th>parents phone</th>
										<th><input type="" name="parentsp1" class="form-control" value="<?php echo $parentsp1 ?>"></th>
									</tr>
									<tr>
										<th>parents phone 2</th>
										<th><input type="" name="parentsp2" class="form-control" value="<?php echo $parentsp2 ?>"></th>
									</tr>
									<tr>
										<th>parents email</th>
										<th><input type="" name="parentse" class="form-control" value="<?php echo $pemail ?>"></th>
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
										<th>Medical conditions/ Disability</th>
										<th><input type="" name="disability" class="form-control" value="<?php echo $disability ?>"></th>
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