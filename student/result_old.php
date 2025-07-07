<?php
include("conn/conn.php");
error_reporting(0);
?>
<!DOCTYPE html>
<html>

<head>
	<title>Result Format</title>
	<style type="text/css">
		body,
		html {
			margin: 1px;
			padding: 0px;
			outline: none;
			font-size: 13px;
			font-family: Arial, verdana, Helvetica, sans-serif;
			background-image: url(bg_logo4.png);
			background-repeat: no-repeat;
			background-attachment: fixed;
			background-position: center;
			background-size: cover;
		}

		.top_img {
			width: 100px;
			height: 100px;
		}

		table {
			border: 1px solid #000;
			border-collapse: collapse;
			width: 100%;
			margin-left: auto;
			margin-right: auto;
		}

		.label_col {
			line-height: 4px;
		}

		.data-id {
			padding: 10px;
			text-align: left;
			background-color: #eee;
			] max-width: 35px;

		}

		.data_col {
			border-bottom: 1px solid #444;
			text-align: left;
			height: 20px;
		}

		.main_record {
			width: 100%;
			margin-left: auto;
			margin-right: auto;
		}

		.td_data {
			text-align: center;
			padding: 3px;
		}

		.td-level {
			font-style: 10px;
		}

		.bio_data {
			width: 100%;
			margin-left: auto;
			margin-right: auto;
		}

		.write th {
			padding: 3px;
			text-align: left;
			line-height: 25px;
			max-width: 100px;
			border-bottom: 0px;
		}

		.write td {
			border-bottom: 1px solid #000;
			text-align: left;
		}

		.lol th {
			padding: 3px;
			text-align: left;
			line-height: 25px;
			width: 150px;
			border-bottom: 0px;
			vertical-align: bottom;
		}

		.pib {
			border-bottom: 0px solid #000;
			text-align: left;
		}

		.s-record th {
			vertical-align: bottom;
		}

		@media print {
			@page {
				size: A4;
				margin: 5mm;
			}


			.dontprint {
				display: none;
			}



		}

		.pbtn {
			width: 100px;
			height: 30px;
		}

		.lol {
			border: 0px;
		}
	</style>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
</head>

<body>
	<div id="body">
		<?php
		//this is to get the details of the staff protal
		$users = $_SESSION['users'];
		$s3  = mysqli_query($con, "SELECT * FROM staff where username = '$users'");
		$sh3 = mysqli_fetch_array($s3);
		$name2 = $sh3['lname'] . " " . $sh3['fname'] . " " . $sh3['mname'];
		$img = $sh3['picture'];
		if ($img == '') {
			$img1 = 'passport/default.png';
		} else {
			$img1 = $img;
		}
		$employee = $sh3['employee'];
		$department = $sh3['department'];
		//c for choosen
		$admission = $_GET['student'];
		//details of the student in view
		$s1  = mysqli_query($con, "SELECT * FROM students where admission_no = '$admission'");
		$sh1 = mysqli_fetch_array($s1);
		$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
		$dobs = $sh1['dob'];
		$gender  = $sh1['gender'];
		$pass_port = $sh1['picture'];
		function ageProcessor($bday = '')
		{
			$broken_pieces = explode('-', $bday);
			$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
			$now = date_create(date('Y-m-d H:i:s'));
			return date_diff($dob, $now)->format('%y');
		}
		$ageget =  ageProcessor($dobs);
		if ($dobs == "") {
			$age = "";
		} else {
			$age = $ageget;
		}
		$class = $sh1['class'];
		$class_detect = substr($class, 0, 3);
		if ($class_detect == "JSS") {
			$class_cat = "JUNIOR SECONDARY SCHOOL";
			$xt = "20";
			$et = "60";
		} else {
			$class_cat = "SENIOR SECONDARY SCHOOL";
			$xt = "15";
			$et = "70";
		}
		$admission = $sh1['admission_no'];
		$s2  = mysqli_query($con, "SELECT * FROM  calender ");
		$sh2 = mysqli_fetch_array($s2);
		$sn = $sh2['sn'];
		$nterm = $sh2['nterm'];
		$term_begins = $sh2['t_start'];
		$term_ends = $sh2['t_stop'];
		$ttdays = $sh2['ttdays'];
		$arm = $sh1['arm'];

		//either the current term or selected term is determined here
		if (isset($_POST['c_sess'])) {
			$return2 = $_POST['c_sess'];
			$return1 = $_POST['c_term'];
		} else {
			$return2 = $sh2['session'];
			$return1 = $sh2['current_term'];
		}
		if ($return1 == "1") {
			$sur = "st";
		} elseif ($return1 == "2") {
			$sur = "nd";
		} else {
			$sur = "rd";
		}
		//attendance
		$att_get = mysqli_query($con, "SELECT * FROM daily_report where session = '$return2' AND term = '$return1' and admission_no = '$admission' ");
		$att_num = mysqli_fetch_array($att_get);
		$att_abs = $att_num['report'];
		$day_pre  = $ttdays - $att_abs;

		//no of students in class
		$st_no = mysqli_query($con, "SELECT * FROM  students where class = '$class' and arm  = '$arm'");
		$no = mysqli_num_rows($st_no);

		$pos = mysqli_query($con, "SELECT * FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
		$position = mysqli_fetch_array($pos);
		$post = $position['position'];

		?>

		<br>
		<table border="1">
			<tr>
				<th><img src="logo.png" class="top_img"></th>
				<th class="label_col">
					<h3>EXCEL MODEL SECONDARY SCHOOL</h3>
					<h4> WUKARI, TARABA STATE</h4>
					<h4>REPORT CARD FOR <?php echo $class_cat ?></h4>
					<h4>TERMLY REPORT</h4>
				</th>
				<th><img src="../student/<?php echo $pass_port ?>" alt="passport" class="top_img"></th>
			</tr>
		</table>
		<div class="bio_data">
			<br>
			<table border=1 class="bio-table">
				<tr>
					<th class='data-id'>Name</th>
					<th class="data_col"><?php echo $name1 ?></th>
					<th class='data-id'>Admission</th>
					<th class="data_col"><?php echo $admission ?></th>

				</tr>
				<tr>
					<th class='data-id'>Age</th>
					<th class="data_col"><?php echo $age ?></th>
					<th class='data-id'>Term</th>
					<th class="data_col"><?php echo $return1 . $sur; ?></th>
				</tr>
				<tr>
					<th class='data-id'>Class</th>
					<th class="data_col"><?php echo $class ?></th>
					<th class='data-id'>Session</th>
					<th class="data_col"><?php echo $return2 ?></th>
				</tr>
				<tr>
					<th class='data-id'>Gender</th>
					<th class="data_col"><?php echo $gender ?></th>
					<th class='data-id'>Next term</th>
					<th class="data_col"><?php echo $nterm ?></th>

				</tr>
				<tr>
					<th class='data-id'>House</th>
					<th class="data_col"></th>
					<th class='data-id'>Position</th>
					<th class="data_col"><?php
											if ($class_detect == "JSS") {
												echo $post . " out of " . $no;
											} else {
												echo "-";
											}
											?></th>

				</tr>
			</table>
		</div>
		<br>
		<div class="main_record">
			<div style="width: 69%; float: left;">
				<table border="1" class="s-record" style="border-top:0px !important; ">
					<tr class="score_header">
						<th>Subjects</th>
						<th>1st Test<br><?php echo $xt ?></th>
						<th>2nd Test<br><?php echo $xt ?></th>
						<th>Exam <br><?php echo $et ?></th>
						<th>Overall<br>100</th>
						<th>Postn</th>
						<th>class<br>Highest</th>
						<th>class <br>Lowest</th>
						<th>Grade</th>
						<th>Teachers<br> Comment</th>
					</tr>
					<?php
					$ich = substr($class, 0, 3);
					$run2 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by code  ");

					while ($result2 = mysqli_fetch_array($run2)) {
						$codec = $result2['code'];
						$subject = $result2['subject'];
						$m1 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' and code = '$codec' and exam_type = 'CA1'  ");
						$ms1 = mysqli_fetch_array($m1);
						$ca1 = $ms1['score'];

						// ca2

						$m2 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' and code = '$codec' and exam_type = 'CA2'  ");
						$ms2 = mysqli_fetch_array($m2);
						$ca2 = $ms2['score'];

						//exam

						$e1 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' and code = '$codec' and exam_type = 'ett'  ");
						$e2 = mysqli_fetch_array($e1);
						$ett = $e2['score'];

						//last
						$last1 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' and code = '$codec' and exam_type = 'last'  ");
						$last2 = mysqli_fetch_array($last1);
						$ltc = $last2['score'];
						$total1 = $ca1 + $ca2;
						$total3 = $total1 + $ett;
						$final = mysqli_query($con, "SELECT * FROM subject_pos where student= '$admission' and code ='$codec' and session = '$return2' and term = '$return1' ");
						if (!$final) {
							die(mysqli_error($con));
						}
						$pos_x = mysqli_fetch_array($final);

						$pox_y = $pos_x['pos'];
						$highest = mysqli_query($con, "SELECT MAX(score) as max FROM subject_pos where  code ='$codec' and session = '$return2' and term = '$return1' ");
						$row = mysqli_fetch_array($highest);
						$highest_no = $row['max'];

						$lowest = mysqli_query($con, "SELECT MIN(score) as min FROM subject_pos where  code ='$codec' and session = '$return2' and term = '$return1' ");
						$row = mysqli_fetch_array($lowest);
						$lowest_no = $row['min'];
						if ($ltc == "") {
							$total2 = $total3;
						} else {
							$total2 = ceil(($total3 + $ltc) / 2);
						}
						$total_mark_score += $total2;
						if ($total2 >= 70) {
							$grade = "A";
						} elseif ($total2 >= 60) {
							$grade = "B";
						} elseif ($total2 >= 50) {
							$grade = "C";
						} elseif ($total2 >= 45) {
							$grade = "D";
						} elseif ($total2 >= 40) {
							$grade = "E";
						} else {
							$grade = "F";
						}
						if ($total2 >= 70) {
							$pre = "EXCELLENT";
						} elseif ($total2 >= 60) {
							$pre = "V GOOD";
						} elseif ($total2 >= 50) {
							$pre = "CREDIT";
						} elseif ($total2 >= 45) {
							$pre = "PASS ";
						} elseif ($total2 >= 40) {
							$pre = "FAIR ";
						} else {
							$pre = "FAIL";
						}
					?>

						<tr>
							<td class="td_data" style="font-size:10px; text-align: left;"><?php echo $subject ?></td>
							<td class="td_data"><?php echo $ca1 ?></td>
							<td class="td_data"><?php echo $ca2 ?></td>
							<td class="td_data"><?php echo $ett ?></td>
							<td class="td_data"><?php echo $total3 ?></td>
							<td><?php echo $pox_y ?></td>
							<td><?php echo $highest_no ?> </td>
							<td><?php echo $lowest_no ?></td>
							<td class="td_data"><?php echo $grade ?></td>
							<td><?php echo $pre ?></td>
						</tr>
					<?php
					}
					$sub = mysqli_query($con, "SELECT * from subject where participant = '$class' and type = 'compulsory'");
					$number_of_c_subjects = mysqli_num_rows($sub);
					$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission'");
					$number_of_e_subjects = mysqli_num_rows($el_show);
					$total_subjects = $number_of_e_subjects + $number_of_c_subjects;
					$total_mark = $total_subjects * 100;
					$total_mark_score;
					$total_mark_score;
					$percentage = round(($total_mark_score / $total_mark) * 100, 1);
					$pos = mysqli_query($con, "SELECT * FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
					$position = mysqli_fetch_array($pos);
					$post = $position['position'];
					$st_no = mysqli_query($con, "SELECT * FROM  students where class = '$class'");
					$no = mysqli_num_rows($st_no);

					if ($return1 == 3) {
						$xs = mysqli_query($con, "SELECT * From status where student = '$admission' and session = '$return2' and term = '$return1' ");
						$it = mysqli_num_rows($xs);
						if ($it == 0) {
							echo "";
						} else {
							$ir = mysqli_fetch_array($xs);
							$promotion_status = $ir['status'];
						}
					} else {
					}
					if ($percentage >= 70) {
						$pr = "An excellent performance, keep it up. We believe in you for a bright future.";
					} elseif ($percentage >= 60) {
						$pr = "A very good performance, you can do better next term. The sky is just the beginning";
					} elseif ($percentage >= 50) {
						$pr = "A good performance, you need to read more for a better performance. We believe in you";
					} elseif ($percentage >= 45) {
						$pr = " A fair performance. You need to get more text books and study them extensively to complement your teachers'efforts. The sky is just the beginning.";
					} elseif ($percentage >= 40) {
						$pr = "This result is below average. See your class teacher for guidance. We believe you can do better than this next term";
					} else {
						$pr = "This result is far from our expectations but we believe that you will surely be among the best sooner or later";
					}
					?>
					<tr>
						<th colspan="10" style="height: 10px;"></th>
					</tr>
					<tr>
						<th colspan="3">Total</th>
						<th colspan="3"><?php echo $total_mark_score ?></th>
						<th colspan="2">Average</th>
						<th colspan="2"><?php echo $percentage ?></th>
					</tr>
				</table>
				<div style="width: 20%; float: right;">
					<br>
					<table border="1" style="border: 0px;">
						<tr>
							<th colspan="2">KEY</th>
						</tr>
						<tr>
							<td>Excellent</td>
							<td>5</td>
						</tr>
						<tr>
							<td>Very Good</td>
							<td>4</td>
						</tr>
						<tr>
							<td>Good</td>
							<td>3</td>
						</tr>
						<tr>
							<td>Fair</td>
							<td>2</td>
						</tr>
						<tr>
							<td>Poor</td>
							<td>1</td>
						</tr>
					</table>
					<br>
				</div>
			</div>
			<div style="width: 1%;float: left;"></div>
			<div style="width: 30%; float: right;">
				<table border="1" style="border-top:0px !important; ">
					<tr>
						<th colspan="2">AFFECTIVE DOMAIN REPORT</th>
					</tr>
					<?php
					$extral = mysqli_query($con, "SELECT * FROM extral_score where student_id = '$admission' and session = '$return2' and term = '$return1' and  activity != 'class teachers remarks' and  activity != 'Principals Remark' and type = 'AFFECTIVE DOMAIN' ");
					while ($extral_show = mysqli_fetch_array($extral)) {
						$activity = $extral_show['activity'];
						$ex_score = $extral_show['score'];
					?>

						<tr>
							<td style="padding: 3px;"><?php echo $activity ?></td>
							<td style="padding: 3px; text-align: center;"><?php echo $ex_score ?></td>
						</tr>
					<?php
					}
					?>
					<tr>
						<th colspan="2">PSYCHOMOTOR DOMAIN REPORT</th>
					</tr>
					<?php
					$extral = mysqli_query($con, "SELECT * FROM extral_score where student_id = '$admission' and session = '$return2' and term = '$return1' and  activity != 'class teachers remarks' and  activity != 'Principals Remark' and type = 'PSYCHOMOTOR DOMAIN' ");
					while ($extral_show = mysqli_fetch_array($extral)) {
						$activity = $extral_show['activity'];
						$ex_score = $extral_show['score'];
					?>

						<tr>
							<td style="padding: 3px;"><?php echo $activity ?></td>
							<td style="padding: 3px; text-align: center;"><?php echo $ex_score ?></td>
						</tr>
					<?php
					}
					?>
				</table>
				<br>
			</div>
		</div>
		<table class="write" style="border:0px;">
			<tr>
				<th class="write-th">ATTENDANCE SCORE</th>
				<td class="write_data"><?php echo $day_pre . " out of " . $ttdays ?> days</td>
			</tr>

			<tr>
				<th class="write-th">FORM TEACHER’S SUMMARY</th>
				<td class="write_data"><?php

										$extral2 = mysqli_query($con, "SELECT * FROM extral_score where student_id = '$admission' and session = '$return2' and term = '$return1' and  activity = 'class teachers remarks' ");
										$extral_show = mysqli_fetch_array($extral2);

										$activity = $extral_show['activity'];
										$score = $extral_show['score'];
										echo $score;
										?>
				</td>

			</tr>
		</table>
		<table class="lol">
			<tr>
				<th class="pih" style="vertical-align: bottom;">PRINCIPAL’S COMMENT</th>

				<td class="pib" style="height:30px; border-bottom:1px solid #000;  width:400px; vertical-align: bottom; "><?php echo $pr ?></td>
				<td style="width: 150px; vertical-align: bottom;text-align: right;">

					<img src="img/Principal's signature_prev_ui.png" style="height: 30px;">
				</td>

			</tr>
		</table>
		<p style="text-align: right;">Stamp & signature</p>
	</div>
	<br>

	<p style="text-align: center;" class="print_button dontprint"><button class="pbtn pdf_button" onclick="generatePDF()">Save as PDF</button> <button class="pbtn print_button" onclick="window.print()">Print</button></p>
	<script type="text/javascript">
		function generatePDF() {
			const element = document.getElementById("body");
			var opt = {
				margin: 2,
				filename: "<?php echo $name1 . ' ' . $return2 . ' ' . $return1 ?>",
				image: {
					type: 'jpeg',
					quality: 0.5
				},
				html2canvas: {
					scale: 4
				},
			}

			html2pdf()
				.set(opt)
				.from(element)
				.save();
		}
	</script>
</body>

</html>