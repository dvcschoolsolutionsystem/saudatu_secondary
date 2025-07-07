<?php
$title = "Curriculum";
include 'includes/head.php';
if (isset($_GET['is'])) {
} else {
	header('Location:subject.php');
	exit;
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
								<?php
								//form submit will take place here
								if (isset($_POST['submit'])) {
									$week  = $_POST['week'];
									$topic = mysqli_real_escape_string($con, $_POST['topic']);
									$description = mysqli_real_escape_string($con, $_POST['description']);
									$session = $_POST['session'];
									$term = $_POST['term'];
									$is = $_POST['subject'];
									$date = date("d-m-Y");
									$insert = mysqli_query($con, "INSERT INTO curriculum (subject_id, topic, description,week,date,session,term) VALUES ('$is','$topic','$description','$week','$date','$session','$term') ");
									if (!$insert) {
										die(mysqli_error($con));
									}
								}
								//siv - subject in view 
								$siv = $_GET['is'];
								// calendar 
								$calendar  = mysqli_query($con, "SELECT * FROM  calender ");
								$calender_s = mysqli_fetch_array($calendar);
								$return2 = $calender_s['session'];
								$return1 = $calender_s['current_term'];

								//ubject detailing 
								$s2  = mysqli_query($con, "SELECT * FROM subject where sn = '$siv'");
								$siv2 = mysqli_fetch_array($s2);
								$sn1 = $siv2['sn'];
								$title = $siv2['title'];
								$code = $siv2['code'];
								// curriculum detailing
								$cur = mysqli_query($con, "SELECT * FROM curriculum where subject_id = '$sn1' and session = '$return2' and term = '$return1' order by week asc");

								?>
								<h4>Curriculum for <?php echo $title ?></h4>
							</div>
							<div class="panel-body">
								<p class="text-right"><a href="#" data-toggle="modal" data-target=".bs-example-modal-sms" class="btn btn-success"><span class="glyphicon glyphicon-plus"></span> Add Activity</a></p>
								<div class="table-responsive" id="contentx" style="padding: 5px;">
									<h4 class="text-center">Weekly Activities For <?php echo $title . " ($code)" ?></h4>
									<table class="table-bordered table-striped">
										<?php
										while ($cur2 = mysqli_fetch_array($cur)) {
											$topic = $cur2['topic'];
											$week = $cur2['week'];
											$description = $cur2['description'];
											$curriculumid = $cur2['sn'];
										?>
											<tr>
												<th style="padding: 10px;">
													<p><span class="glyphicon glyphicon-calendar"></span> WEEK <?php echo $week ?> <a href="delete_curriculum.php?curriculumid=<?php echo $curriculumid ?>&&sbjid=<?php echo $sn1 ?>" style="float: right;"><span class="glyphicon glyphicon-trash"></span></a>
														<!--<a href="#" data-toggle="modal" data-target=".bs-example-modal-sms"><span class="glyphicon glyphicon-edit" style="float: right;"></span></a>-->
													</p>
													<p><b>Topic</b>: <?php echo $topic ?> </p>
													<p style="font-weight: lighter;"><b>Description</b>:<?php echo $description ?>.</p>
												</th>
											</tr>
										<?php
										}
										?>
									</table>
								</div>
								<div class="col-lg-12"><br>
									<p class="text-center"><button class="btn" onclick="generatePDF()"><span class="glyphicon glyphicon-print"></span> Print</button></p>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- modal for create -->
				<div class="modal fade bs-example-modal-sms" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel">
					<div class="modal-dialog modal-lg" role="document">
						<div class="modal-content" style="padding: 10px; color: #666;">
							<div class="modal-header">
								<h5 class="text-center">Create New Activity</h5>
							</div>
							<form method="post" id="add_schedule">
								<input type="hidden" name="subject" value="<?php echo $siv ?>">
								<input type="hidden" name="session" value="<?php echo $return2 ?>">
								<input type="hidden" name="term" value="<?php echo $return1 ?>">
								<label>Week</label>
								<select name="week" class="form-control" required>
									<option value="">Select Week</option>
									<?php
									for ($i = 1; $i < 14; $i++) {
										echo "<option value='$i'>Week $i</option>";
									}

									?>
								</select>
								<label>Topic</label>
								<input type="" name="topic" class="form-control" placeholder="Topic">
								<br>
								<label>Description</label>
								<textarea name="description" class="form-control" placeholder="Description"></textarea>
								<p class="text-center"><input type="submit" name="submit" class="btn btn-success add" value="Add"></p>
							</form>

						</div>
					</div>
				</div>
			</div>
		</section>
	</main>
	<?php
	include 'includes/footer.php';
	if (isset($_GET['sm'])) {

	?>
		<script>
			function ShowModal() {
				$('#addModal').modal('show')
			}
			ShowModal();
		</script>
	<?php } ?>
	<script>
		$(document).ready(function() {
			$('#subject_data').DataTable();
		});
	</script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>

	</html>