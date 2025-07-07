<?php
$title = "Subjects";
include 'includes/head.php';
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?><div class="container-fluid main-container">
				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel">
							<div class="panel-body">
								<p class="text-center">Summary</p>
								<?php
								$class_type = $auth->select14('type', 'class', 'sn', $class);
								$sub_num = mysqli_query($con, "SELECT * from subject where class = '$class' and type = 'compulsory'");
								$num_sub = mysqli_num_rows($sub_num);
								$el_num = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admin_id'");
								$num_el = mysqli_num_rows($el_num);
								$total  = $num_el + $num_sub

								?>
								<div class="row">
									<div class="col-sm-4">
										<p class="text-center thumbnail">Elective subject <br>(<?php echo $num_el ?>)</p>
									</div>
									<div class="col-sm-4">
										<p class="text-center thumbnail">Compulsory Subject<br>(<?php echo $num_sub ?>)</p>
									</div>
									<div class="col-sm-4">
										<p class="text-center thumbnail">All Subjects <br>(<?php echo $total ?>)</p>
									</div>
								</div>
							</div>
							<div class="panel-body">
								<br>
								<ul class="list-group">
									<li class="list-group-item">
										<h4></span> Compulsory Subjects</h4>
									</li>
									<?php
									$sub = mysqli_query($con, "SELECT * from subject where class = '$class' and type = 'compulsory'");
									while ($subjects = mysqli_fetch_array($sub)) {
										$subject_name = $subjects['title'];
										$subject_code = $subjects['sn'];
										echo "<a href = 'view_subject.php?is=$subject_code' style='color:#5a738e;' class='list-group-item' ><h5>$subject_name</h5></a>";
									}

									?>
								</ul>

								<br>
								<ul class="list-group">
									<li class="list-group-item">
										<h4></span> Elective Subjects</h4>
									</li>
									<?php
									$session = $auth->Calender('session');
									$term = $auth->Calender('term');
									$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission' ");
									if (!$el_show) {
										die(mysqli_error($con));
									}
									while ($el_show2 = mysqli_fetch_array($el_show)) {
										$subject_ids = $el_show2['subject_id'];
										$fetch_sub = mysqli_query($con, "SELECT * FROM subject where sn = '$subject_ids'");
										$sb_name = mysqli_fetch_array($fetch_sub);
										$name = $sb_name['title'];
										$code = $sb_name['sn'];
										$sbjid = $sb_name['title'];
										echo "<a class='list-group-item' href = 'view_subject.php?is=$code' style='color:#5a738e;' ><h5>$name </h5> </a>  ";
									}
									?>
								</ul>

								<h4>Elective subject selection</h4>
								<?php
								$check_leg = mysqli_query($con, "SELECT * FROM elective_window");
								$stat = mysqli_fetch_array($check_leg);
								$stat2 =  $stat['status'];
								if ($stat2 == 1) {
									echo "<h4 class='text-center' style='opacity:0.7;'>Elective subject registration is not opened at the monent</h4>";
								} else {
								?>
									<table class='table table-bordered'>
										<tr>
											<th>Subject</th>
											<th>Action</th>
										</tr>
										<?php
										$sub = mysqli_query($con, "SELECT * from subject where class = '$class' and type = 'elective'");
										if (!$sub) {
											die(mysqli_error($con));
										} else {
											while ($subjects = mysqli_fetch_array($sub)) {
												$subject_name = $subjects['title'];

												$subject_id = $subjects['sn'];
												$mon = mysqli_query($con, "SELECT * FROM elective_subject where subject_id = '$subject_id' and  student_id = '$admission'");
												if (mysqli_num_rows($mon) == 0) {
													$bib = "<button type='button' class='btn btn-select' data='$subject_id'>SELECT</button>";
												} else {
													$bib = "<button type='button' class='btn btn-select' data='$subject_id' disabled>SELECTED</button>";
												}
												echo "
										<tr>
										<td>$subject_name</td>
										<td>$bib</td>
										</tr>
										";
											}
										}
										echo "</table>";
										?>

									<?php
								}
									?>

							</div>
						</div>
					</div>
					<div id="pop"></div>
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	?>
	<script type="text/javascript">
		$(document).ready(function() {
			$(".btn-select").click(function() {
				var subject_id = $(this).attr("data");
				var student = "<?php echo $admission ?>";
				// alert(student);
				// return
				$(this).attr("disabled");
				$.ajax({
					method: "POST",
					url: "register.php",
					data: {
						subject_id: subject_id,
						student: student
					},
					success: function(data) {
						window.location.reload();
					}
				})
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$(".btn-remove").click(function() {
				var sbjid = $(this).attr("data");
				var student = "<?php echo $admission ?>";
				$.ajax({
					method: "POST",
					url: "del_register.php",
					data: {
						sbjid: sbjid,
						student: student
					},
					success: function(data) {
						alert(data);
						//window.location.reload();
					}
				})
			})
		})
	</script>
</body>

</html>