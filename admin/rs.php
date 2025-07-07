<?php
$title = "Result & Performance";
include 'includes/head.php';
if (isset($_POST['update_remarks'])) {
	extract($_POST);
	$sqlstr = "UPDATE result SET counsellor_remark = ?, house_master_remark=?, class_teacher_remark=? WHERE session = '$session' AND term = '$term' AND student = '$student_id'";
	$stmt = $conn->prepare($sqlstr);
	$stmt->bind_param("sss", $counsellor_remark, $house_master_remark, $class_teacher_remark);
	$stmt->execute();
	// header("Location :rs.php?is=$student_id");
	// exit;
	$_SESSION['saved_success'] = "Saved successfully";
}
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>
			<div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-body">
								<h4 class="text-center">Extracurricular Scores For <?php echo $_GET['is']; ?> </h4>
								<?php
								$student_id = $_GET['is'];
								$qx = mysqli_query($con, "SELECT * FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$session = $sh3['session'];
								$term = $sh3['current_term'];

								?>
								<!-- <p class='text-center'><a href='rs_edit.php?is=<?php echo $student_id ?>'
										class='btn btn-danger btn-sm'>Edit</a></p> -->




								<form method="POST">
									<table class="datatable_tag table table-bordered">
										<tr>
											<th>Skill </th>
											<?php
											foreach($conduct_data_array as $ck=>$cn){
											?>
											<th class="text-center"><?=$ck?></th>
											<?php }?>
										</tr>
										<?php
										$student_id = $_GET['is'];
										$qx = mysqli_query($con, "SELECT * FROM calender ");
										$sh3 = mysqli_fetch_array($qx);
										$session = $sh3['session'];
										$term = $sh3['current_term'];
										$sl_get = mysqli_query($con, "SELECT * FROM extra_activity ");
										while ($sl_show = mysqli_fetch_array($sl_get)) {
											$skill = $sl_show['name'];
											$skill_sn = $sl_show['sn'];
											$skill_type = $sl_show['type'];


											if (isset($_POST['submit'])) {
												$student_id = $_GET['is'];
												// print_r(json_encode($_POST));
												// exit;
												$input = mysqli_real_escape_string($con, $_POST[$skill_sn]);
												$check = mysqli_query($conn, "SELECT * From extral_score where student_id = '$student_id' and session = '$session' and term = '$term' and ac_sn = '$skill_sn' ");
												if (mysqli_num_rows($check) != 0) {
													$xx = mysqli_fetch_array($check);
													$sn = $xx['sn'];
													$auth->update5('extral_score', 'score', $input, 'sn', $sn);
													echo "
													<script>$('#score_$skill_sn').val('$input')</script>
													";
												} else {
													$sql = mysqli_query($conn, "INSERT INTO extral_score (
							                        ac_sn,student_id,activity,score,session,term,type) VALUES ('$skill_sn','$student_id','$skill','$input','$session','$term','$skill_type') ");
													echo "
													<script>$('#score_$skill_sn').val('$input')</script>
													";
												}
											}




											$scr = "";
											$check1 = mysqli_query($con, "SELECT * From extral_score where student_id = '$student_id' and session = '$session' and term = '$term' and ac_sn = '$skill_sn'  ");
											if (mysqli_num_rows($check1) != 0) {
												$xx1 = mysqli_fetch_array($check1);
												$scr = $xx1['score'];
											}
											?>
											<tr>
												<th><?php echo $skill ?>
													<c class="saved_<?= $skill_sn ?> text-success"
														style="display:none;float:right">Saved!</c>
												</th>

												<?php
												for ($i = 1; $i <= count($conduct_data_array); $i++) {
													?>
													<td width="6%" align="center" style="padding-right:4px;"><input
															type="hidden" value="<?= $scr ?>" id="score_<?= $skill_sn ?>"
															class="form-control" name="<?php echo $skill_sn ?>">
														<input type="checkbox" class="<?= "c$skill_sn" ?>"
															id="<?= "c$skill_sn$i" ?>" name="<?= "c$skill_sn$i" ?>"
															value="<?= $i ?>"
															onchange="Conduct(this.value,<?= $skill_sn ?>,<?= $i ?>)"
															<?= $scr == $i ? 'checked' : '' ?> />
													</td>
												<?php } ?>
											</tr>

											<?php
										}

										?>

									</table>
									<!-- <p class="text-center"><input type="submit" name="submit" value="submit"
											class="btn btn-success"></p> -->

								</form>


















							</div>
							<form method="POST">
								<?php
								$class_teacher_remark = $house_master_remark = $counsellor_remark = "";
								$run2 = mysqli_query($con, "SELECT class_teacher_remark,house_master_remark,counsellor_remark FROM result where student = '$student_id' and session = '$session' and term = '$term' LIMIT 1 ");
								if (mysqli_num_rows($run2) > 0) {
									$result2 = mysqli_fetch_array($run2);
									$class_teacher_remark = $result2['class_teacher_remark'];
									$house_master_remark = $result2['house_master_remark'];
									$counsellor_remark = $result2['counsellor_remark'];
								}
								?>
								<input type="hidden" name="session" value="<?= $session ?>">
								<input type="hidden" name="term" value="<?= $term ?>">
								<input type="hidden" name="student_id" value="<?= $student_id ?>">

								<label>CLASS TEACHER'S COMMENT</label>
								<?php
								if(isset($_SESSION['saved_success'])){
									echo $auth->success($_SESSION['saved_success']);
								}
								?>
								<textarea class='form-control'
									name='class_teacher_remark'><?= $class_teacher_remark ?></textarea>
								<!-- <input type='hidden' name='house_master_remark' value='<?= $house_master_remark ?>'> -->
								<input type='hidden' name='counsellor_remark' value='<?= $counsellor_remark ?>'>
								<!-- <label>HOUSE MASTER'S COMMENT</label>
								<textarea class='form-control' name='house_master_remark'><?= $house_master_remark ?></textarea>
								<label>GUADANCE COUNSELLORS COMMENT</label>
								<textarea class='form-control' name='counsellor_remark'><?= $counsellor_remark ?></textarea> -->
								<br>
								<button class='btn btn-success' name="update_remarks">Update</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>
	<?php
	unset($_SESSION['saved_success']);
	include 'includes/footer.php';
	?>
	
	<script>
		function Conduct(value, conduct_id, score_id) {
			$(".remark_container").show();
			$(".c" + conduct_id).prop('checked', false);
			$("#c" + conduct_id + score_id).prop('checked', true);
			$("#score_" + conduct_id).val(value);
			var student_id = "<?= $student_id ?>";
			var session = "<?= $session ?>";
			var term = "<?= $term ?>";

			var formData = "key=UpdateConduct&student_id=" + student_id + "&skill_sn=" + conduct_id + "&session=" + session + "&term=" + term + "&score=" + value
			$.post("../class.php/", formData, function (data) {
				console.log(data);

				if (data == 1) {
					$(".saved_" + conduct_id).show();
					setTimeout(() => {
						$(".saved_" + conduct_id).hide();
					}, 1000);
				} else {
					alert(data);
				}
			})
		}
	</script>
</body>

</html>