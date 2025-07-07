<?php
$title = "Vet Result";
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
				<style type="text/css">
					@media print {
						body * {
							visibility: hidden;
						}

						#contentx * {
							visibility: visible;
						}

						#contentx {
							position: absolute;
							top: 40px;
							left: 30px;
						}
					}
				</style>
				<div class="col-lg-12 panel-container">
					<div class="panel panel-default">
						<div class="panel-heading">
						</div>
						<div class="panel-body">

							<table class="table  table-bordered table-striped">
								<tr>
									<th>Student</th>
									<th>Score</th>
									<th>Position</th>
								</tr>
								<?php
								$id = $_GET['sbj'];
								$class = $_GET['class'];
								function ordinal($number)
								{
									$ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
									if ((($number % 100) >= 11) && (($number % 100) <= 13))
										return $number . 'th';
									else
										return $number . $ends[$number % 10];
								}
								//Example Usage
								//echo ordinal(100);
								$qx = mysqli_query($con, "SELECT * FROM calender ");
								$sh3 = mysqli_fetch_array($qx);
								$return2 = $sh3['session'];
								$return1 = $sh3['current_term'];
								$im = mysqli_query($con, "SELECT * FROM result where code = '$id' and session = '$return2' and term = '$return1'");
								while ($it = mysqli_fetch_array($im)) {
									$st = $it['student'];
									$code = $it['code'];
									$msquery2 = mysqli_query($con, "SELECT * FROM result   where student = '$st' and code = '$code'    and session = '$return2' and term = '$return1' and exam_type ='CA1'  ");

									$sh5 = mysqli_fetch_array($msquery2);
									$admno = $sh5['student'];
									$ca1 = $sh5['score'];
									// ca2
									$msquery2 = mysqli_query($con, "SELECT * FROM result   where student = '$st' and code = '$code'   and session = '$return2' and term = '$return1' and exam_type ='CA2'  ");

									$sh5 = mysqli_fetch_array($msquery2);
									$admno = $sh5['student'];
									$ca2 = $sh5['score'];
									$catotal = $ca1 + $ca2;
									// exam
									$msquery2 = mysqli_query($con, "SELECT * FROM result   where student = '$st' and code = '$code'  and session = '$return2' and term = '$return1' and exam_type ='ett'  ");

									$sh5 = mysqli_fetch_array($msquery2);
									$admno = $sh5['student'];
									$ett = $sh5['score'];
									$total1 = $ett + $catotal;
									//last term cumul

									$msquery2 = mysqli_query($con, "SELECT * FROM result   where student = '$st' and code = '$code'   and session = '$return2' and term = '$return1' and exam_type ='last'  ");

									$sh5 = mysqli_fetch_array($msquery2);
									$admno = $sh5['student'];
									$last = $sh5['score'];
									$total_sub  = $ca1 + $ca2 + $ett;
									if ($last == "") {
										$total  = $total_sub;
									} else {
										$total_s = $total_sub + $last;

										$total = $total_s / 2;
									}
									//echo $total."<br>";
									$status_check = mysqli_query($con, "SELECT * from subject_pos where student = '$st' and code = '$code' AND code = '$id' and session = '$return2' and term  = '$return1'");
									if (mysqli_num_rows($status_check) > 0) {
										//echo("This Record aleady exist");

										$update_pos = mysqli_query($con, "UPDATE subject_pos set score = '$total' where student = '$st' and session = '$return2' and term = '$return1' ");
									} else {
										$insert_pos = mysqli_query($con, "INSERT INTO subject_pos (student,code,class,score,session,term)VALUES ('$st','$id','$class','$total','$return2','$return1') ");
									}
								}
								$rank  =  mysqli_query($con, " SELECT student,score, FIND_IN_SET( score, (SELECT GROUP_CONCAT( score  ORDER BY score DESC ) FROM subject_pos   where code = '$id' and session = '$return2' and term = '$return1' and class = '$class' ) ) AS pos FROM subject_pos where code = '$id' and session = '$return2' and term = '$return1' and class = '$class'");
								if (!$rank) {
									die(mysqli_error($con));
								}

								while ($rank2 = mysqli_fetch_array($rank)) {
									$rank3 = ordinal($rank2['pos']);
									$ml_score = $rank2['score'];
									$sd = $rank2['student'];
								?>

									<tr>
										<th><?php echo $sd ?></th>
										<th><?php echo $ml_score ?></th>
										<th><?php echo $rank3 ?></th>

									</tr>

								<?php

									//echo$ml_score."-".$rank3."<br>";
									$ADD = mysqli_query($con, "UPDATE subject_pos set pos = '$rank3' where student = '$sd' and code = '$id' and session = '$return2' and term = '$return1'");
									//header('location:'.$_SERVER["HTTP_REFERER"]);
								}



								?>

							</table>
						</div>
					</div>
				</div>
			</div>
		</section>

	</main>


	<?php
	include 'includes/footer.php';
	?>
</body>

</html>