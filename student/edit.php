<?php
$title = "Edit Profile";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>

			<?php
			$user0 = $_SESSION['users'];
			$s0 = mysqli_query($con, "SELECT * FROM  students where username = '$user0'");

			$sh0 = mysqli_fetch_array($s0);
			$image = $sh0['picture'];
			?>
			<?php
			if (isset($_POST['update'])) {
				$is = $_GET['is'];
				$othname = mysqli_real_escape_string($con, $_POST['mname']);
				$phone2 = mysqli_real_escape_string($con, $_POST['phone']);
				$religion2 = mysqli_real_escape_string($con, $_POST['religion']);
				$address2 = mysqli_real_escape_string($con, $_POST['address']);
				$lga2 = mysqli_real_escape_string($con, $_POST['lga']);
				$state2 = mysqli_real_escape_string($con, $_POST['state']);
				$email2 = mysqli_real_escape_string($con, $_POST['email']);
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
						$fdir = "";
					} else {
						$random = uniqid(md5(rand(123456789, 234567891)));
						$newname = $random . "." . $ext;
						move_uploaded_file($_FILES["file"]["tmp_name"], "passport/" . $newname);
						$fdir = "passport/" . $newname;
					}
				}
				$slm = mysqli_query($con, "UPDATE students set  mname = '$othname',email = '$email2', phone = '$phone2', religion = '$religion2',address = '$address2', lga = '$lga2', state = '$state2', last_update = '$date', picture = '$fdir' where username = '$user0' ");
				if (!$slm) {
					die(mysqli_error($con));
				} else {
					echo $auth->success("Profile updated successfully");
				}
			}
			?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-heading" id="p_heading">
								<?php
								$users = $_SESSION['users'];
								$s1  = mysqli_query($con, "SELECT * FROM students where username = '$users'");
								$sh1 = mysqli_fetch_array($s1);
								$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
								$img = $sh1['picture'];
								$class = $sh1['class'];
								$admission = $sh1['admission_no'];
								if ($img == "") {
									$img2 = "passport/default.png";
								} else {
									$img2 = $img;
								}
								?>
							</div>
							<div class="panel-body">
								<table class="table table-bordered">
									<?php
									$user = $_SESSION['users'];
									$s2 = mysqli_query($con, "SELECT * FROM  students where username = '$users'");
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
									$picture =  $sh2['picture'];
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
									<tr>
										<form method="POST" enctype="multipart/form-data">
											<th>Passport</th>
											<th>
												<div id="image-preview">
													<label for="image-upload" id="image-label">Select</label>
													<input type="file" name="file" class="form-control" id="image-upload" />
												</div>
											</th>
									</tr>

									<tr>
										<th>Last name</th>
										<th><input type="" name="lname" class="form-control" value="<?php echo $lname ?>" disabled></th>
									</tr>
									<tr>
										<th>First name</th>
										<th><input type="" name="fname" id="name" class="form-control" value="<?php echo $fname ?>" disabled></th>
									</tr>
									<tr>
										<th>Other name</th>
										<th><input type="" name="mname" class="form-control" value="<?php echo $mname  ?>" <?= $mname == '' ? '' : 'readonly' ?>></th>
									</tr>
									<tr>
										<th>Phone</th>
										<th><input type="" name="phone" class="form-control" value="<?php echo $phone ?>" required></th>
									</tr>
									<tr>
										<th>E-Mail</th>
										<th><input type="" name="email" class="form-control" value="<?php echo $email ?>" <?= $email == '' ? '' : 'readonly' ?> required></th>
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
										<th>Address</th>
										<th><input type="" name="address" class="form-control" value="<?php echo $address ?>" required></th>
									</tr>
									<tr>
										<th>lga</th>
										<th><input type="" name="lga" class="form-control" value="<?php echo $lga ?>" required></th>
									</tr>
									<tr>
										<th>state</th>
										<th><input type="" name="state" class="form-control" value="<?php echo $state ?>" required></th>
									</tr>
								</table>
								<p class="text-center"><button type="submit" name="update" class="btn btn-success">update</button>
								</p>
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


	<script type="text/javascript" src='jquery.js'></script>
	<script src="bootstrap/js/bootstrap.js"></script>
	<script type="text/javascript" src="../img-.js"></script>
	<script type="text/javascript" src="select.js"></script>

	<script type="text/javascript" src="bootstrap-datepicker.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
			$("#date").datepicker({
				format: "dd-mm-yyyy",
				autoclose: true
			});
		});
	</script>
</body>

</html>