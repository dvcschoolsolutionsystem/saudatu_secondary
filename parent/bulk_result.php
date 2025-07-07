<?php
include("../class.php");
error_reporting(0);
// Get the current protocol (http or https)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';

// Get the current domain and port
$host = $_SERVER['HTTP_HOST'];

// Get the current page path
$path = $_SERVER['REQUEST_URI'];
// Combine the components to form the full URL
$fullURL = $protocol . $host . $path;
$server_url = $protocol . $host . "seconadry/results";
?>
<!DOCTYPE html>
<html>

<head>
	<title>Result Format</title>
	<style type="text/css">
		.modal {
			display: none;
			position: fixed;
			z-index: 9999;
			left: 0;
			top: 0;
			width: 100%;
			height: 100%;
			overflow: auto;
			background-color: rgba(0, 0, 0, 0.5);
		}

		.modal-content {
			background-color: #fefefe;
			margin: 15% auto;
			padding: 20px;
			border: 1px solid #888;
			width: 80%;
			max-width: 600px;
		}

		.close {
			color: #aaa;
			float: right;
			font-size: 28px;
			font-weight: bold;
			cursor: pointer;
		}

		.close:hover,
		.close:focus {
			color: black;
			text-decoration: none;
			cursor: pointer;
		}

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
			max-width: 35px;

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
			max-width: 35px;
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

		.vpr {
			border: 0px;
		}

		.vpr td {
			text-align: center;
			vertical-align: middle;
		}
	</style>
	<script type="text/javascript" src="../jquery.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
</head>

<body>

	<?php
	//c for choosen
	$admission = $student_ad_no = $_GET['student'];
	//details of the student in view
	$s1  = mysqli_query($con, "SELECT * FROM students where admission_no = '$admission'");
	$sh1 = mysqli_fetch_array($s1);
	$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];
	$dobs = $sh1['dob'];
	$gender  = $sh1['gender'];
	$pass_port = $sh1['picture'];
	$p_email = $sh1['p_email'];
	function ageProcessor($bday = '')
	{
		$broken_pieces = explode('-', $bday);
		$dob = date_create(date('d-m-Y H:i:s', strtotime($bday)));
		$now = date_create(date('Y-m-d H:i:s'));
		return date_diff($dob, $now)->format('%y');
	}
	if ($dobs == "") {
		$age = "N/A";
	} else {
		$ageget =  ageProcessor($dobs);
		$age = $ageget;
	}
	$class = $sh1['class'];
	$class_type = $auth->select14('type', 'class', 'sn', $class);
	$class_name = $auth->select14('class', 'class', 'sn', $class);
	if ($class_type == "junior") {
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
	if (isset($_GET['c_sess'])) {
		$return2 = $_GET['c_sess'];
		$return1 = $_GET['c_term'];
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
	$att_abs = mysqli_num_rows($att_get);
	$day_pre  = $ttdays - $att_abs;

	//no of students in class
	$st_no = mysqli_query($con, "SELECT * FROM  students where class = '$class' and arm  = '$arm'");
	$no = mysqli_num_rows($st_no);

	$pos = mysqli_query($con, "SELECT * FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
	$position = mysqli_fetch_array($pos);
	$post = $position['position'];

	?>

	<br>
	<fieldset class="dontprint">
		<legend>View past result</legend>
		<form method="get">
			<table height="80" class="vpr" border="0">
				<tr>
					<td>
						<select style="width:200px;" class="form-control" name="c_sess" required>
							<option value="">Session</option>
							<?php
							$old_res = mysqli_query($con, "SELECT * FROM  result where student = '$admission'  GROUP BY session ");
							while ($old_res2 = mysqli_fetch_array($old_res)) {
								$ses = $old_res2['session'];
								echo "<option  value='$ses'>$ses</option>";
							}
							?>
						</select>
					</td>
					<input type="hidden" name="student" value="<?= $admission ?>">
					<td>
						<select style="width:200px;" class="form-control" name="c_term" required>
							<option value="">Term</option>
							<?php
							$old_res = mysqli_query($con, "SELECT * FROM term");
							while ($old_res2 = mysqli_fetch_array($old_res)) {
								$t = $old_res2['sn'];
								$termmm = $old_res2['term'];
								echo "<option  value='$t'>$termmm</option>";
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<td colspan="2">
						<p style="text-align: center;"><button style="width:200px;" class="btn" name="view">VIEW</button> </p>
						<!-- <p style="text-align: center;"><button style="width:200px;" type="button" onclick="SendResult()" class="btn">Send Result to Parent</button> </p> -->
					</td>
				</tr>
			</table>
		</form>

	</fieldset>
	<div id="myModal" class="modal">
		<div class="modal-content">
			<span onclick="CloseModal()" class="close">&times;</span>
			<h2>Modal Content</h2>
			<form id="emailForm" action="results/index.php" method="post" enctype="multipart/form-data">
				<label>Parent Email</label>
				<input type="email" name="to" value="<?= $p_email ?>" required placeholder="Recipient Email"><br><br>
				<label>Email Subject</label>
				<input type="text" value="PDF Attachment" name="subject" placeholder="Email Subject" required><br><br>
				<label>Upload just downloaded result</label><br>
				<input type="file" name="pdfFile" id="pdfFile" required><br><br>
				<input type="submit" value="Send Email">
			</form>
		</div>
	</div>
	<div id="body">
		<table border="1">
			<tr>
				<th><img src="logo.png" class="top_img"></th>
				<th class="label_col">
					<h3><?= $auth->Web('name') ?></h3>
					<h4> <?= $auth->Web('address') ?></h4>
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
					<th class="data_col"><?php echo $auth->select14('class', 'class', 'sn', $class) . $arm ?></th>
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
					<th class="data_col">
						<?php
						if ($class_type == "junior") {
							echo $post . " out of " . $no;
						} else {
							echo "-";
						}
						?>
					</th>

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
					$run2 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by subject ");
					$total_mark_score = 0;
					while ($result2 = mysqli_fetch_array($run2)) {
						$subject = $result2['subject'];
						//last
						// $last1 = mysqli_query($con, "SELECT * FROM result where student = '$admission' and session = '$return2' and term = '$return1' and subject = '$subject' and exam_type = 'last'  ");
						// $last2 = mysqli_fetch_array($last1);
						// $ltc = $last2['score'];
						$ltc = "";


						$ca1 = $auth->CA($subject, $admission, $return2, $return1, 'CA1');
						$ca2 = $auth->CA($subject, $admission, $return2, $return1, 'CA2');
						$ett = $auth->CA($subject, $admission, $return2, $return1, 'ett');
						$total1 = $ca1 + $ca2;
						$total3 = $total1 + $ett;
						$final = mysqli_query($con, "SELECT * FROM subject_pos where student= '$admission' and code ='$subject' and session = '$return2' and term = '$return1' ");
						if (!$final) {
							die(mysqli_error($con));
						}
						$pos_x = mysqli_fetch_array($final);

						$pox_y = $pos_x['pos'];
						$highest = mysqli_query($con, "SELECT MAX(score) as max FROM subject_pos where  code ='$subject' and session = '$return2' and term = '$return1' ");
						$row = mysqli_fetch_array($highest);
						$highest_no = $row['max'];

						$lowest = mysqli_query($con, "SELECT MIN(score) as min FROM subject_pos where  code ='$subject' and session = '$return2' and term = '$return1' ");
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
							<td class="td_data" style="font-size:10px; text-align: left;"><?php echo $auth->select14('title', 'subject', 'sn', $subject) ?></td>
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
					$sub = mysqli_query($con, "SELECT * from subject where participant = '$class_type' and type = 'compulsory'");
					$number_of_c_subjects = mysqli_num_rows($sub);
					$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission' and session = '$return2'");
					$number_of_e_subjects = mysqli_num_rows($el_show);
					$total_subjects = $number_of_e_subjects + $number_of_c_subjects;
					$total_mark = $total_subjects * 100;
					// $total_mark_score;
					// $total_mark_score;
					$percentage = round(($total_mark_score / $total_mark) * 100, 2);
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
						<th colspan="2">PSYCHOMOTOR &nbsp;DOMAIN REPORT</th>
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

					<img src="<?= $auth->Web('principal_sign') ?>" style="height: 30px;">
				</td>

			</tr>
		</table>
		<p style="text-align: right;">Stamp & signature</p>
	</div>
	<br>

</body>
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
		// var modal = document.getElementById('myModal');
		// modal.style.display = 'block';
	}

	function convertToPDF() {
		const pdfContent = document.getElementById('body');
		html2canvas(pdfContent).then(function(canvas) {
			const pdfDataUri = canvas.toDataURL('image/png');
			document.getElementById('pdfFile').value = pdfDataUri;
			document.getElementById('emailForm').submit();
		});
	}

	function SendResult() {

		var link = "<?= $fullURL ?>";
		var admission_number = "<?= $student_ad_no ?>";
		var student_name = "<?= $name1 ?>";
		var p_email = "<?= $p_email ?>";
		var formData = "key=SendResult&admission_number=" + admission_number + "&link=" + link;
		// alert(formData);
		// return;
		var resultContent = $('#body').html(); // Get the content of the div
		$.ajax({
			type: 'POST',
			url: '../class.php', // Your PHP script to generate PDF and send email
			data: {
				key: "SendResult",
				content: resultContent,
				p_email: p_email,
				admission_number: admission_number
			},
			success: function(response) {
				alert(response); // Show response from the server
			}
		});
	}







	function CloseModal() {
		var modal = document.getElementById('myModal');
		modal.style.display = 'none';
	}
</script>

</html>