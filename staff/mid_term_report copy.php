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
		th.vertical-header {
			writing-mode: vertical-lr;
			text-orientation: upright;
		}

		.container_center {
			display: flex;
			justify-content: center;
			align-items: center;
			/* Adjust the height as needed */
		}

		/* Content inside the centered div */
		.centered-div {
			text-align: center;
			/* Align text vertically in the center */
		}
	</style>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
	<fieldset class="container_center dontprint">
		<div class="centered-div">
			<legend>View past result</legend>
			<form method=" get">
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
							<p style="text-align: center;"><button style="width:200px;" class="btn btn-info" name="view">VIEW</button> </p>
							<p style="text-align: center;"><button style="width:200px;" type="button" onclick="SendResult()" class="btn btn-success">Send Result to Parent</button> </p>
						</td>
					</tr>
				</table>
			</form>
		</div>


	</fieldset>













	<div class="container mt-4">
		<div class="row">
			<div class="col-md-3">
				<!-- Logo -->
				<img src="<?= $auth->SiteLogo() ?>" alt="School Logo" class="img-fluid">
			</div>
			<div class="col-md-9">
				<!-- Header Text -->
				<h1 class="mb-0"><?= $auth->Web('name') ?></h1>
				<p class="mb-0"><?= $auth->Web('address') ?></p>
				<p class="mb-0">MID-TERM REPORT SHEET FOR <?php echo $class_cat ?></p>
			</div>
		</div>
	</div>
	<div class="container mt-4">
		<div class="table-responsive">
			<table class="table table-bordered table-striped">
				<thead>
					<tr>
						<th class="vertical-header"></th>
						<th class="vertical-header">Mark Obtainable</th>
						<?php
						$ich = substr($class, 0, 3);
						$run2 = mysqli_query($con, "SELECT subject FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by subject ");
						$total_mark_score = 0;
						while ($result2 = mysqli_fetch_array($run2)) :
							$subject = $result2['subject'];
						?>

							<th class="vertical-header"><?= $auth->select14('title', 'subject', 'sn', $subject) ?></th>
						<?php endwhile; ?>
					</tr>
				</thead>
				<tbody>
					<!-- Rows -->
					<?php
					$total_max = 0;
					$cas = array("first_periodic_test_mid_term", "assignment_mid_term", "note_attendance_mid_term");
					foreach ($cas as $ca_code) {
						$ca = $auth->select14('ca', 'ca', 'code', $ca_code);
						$max = $auth->select14('max', 'ca', 'code', $ca_code);
						$ca = str_replace("(Mid-Term)", "", $ca);
						$total_max += $max;
					?>
						<tr>
							<td><?= $ca ?></td>
							<td><?= $max ?></td>
							<?php
							$run2 = mysqli_query($con, "SELECT subject FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by subject ");
							$total_mark_score = 0;
							while ($result2 = mysqli_fetch_array($run2)) :
								$subject = $result2['subject'];
							?>
								<td><?= $auth->CA($subject, $admission, $return2, $return1, $ca_code) ?></td>
							<?php endwhile; ?>
						</tr>
					<?php } ?>
					<tr>
						<td>Total</td>
						<td><?= $total_max ?></td>
						<?php
						$total_subject = $overall_score = 0;
						$run2 = mysqli_query($con, "SELECT subject FROM result where student = '$admission' and session = '$return2' and term = '$return1' group by subject ");
						while ($result2 = mysqli_fetch_array($run2)) :
							$subject = $result2['subject'];
							$tt = 0;
							$total_subject++;
							foreach ($cas as $ca_code) {
								$ca_score = $auth->CA($subject, $admission, $return2, $return1, $ca_code);
								$tt += $ca_score;
								$overall_score += $ca_score;
							}
						?>
							<td><?= $tt ?></td>
						<?php endwhile; ?>
					</tr>
				</tbody>
			</table>
			<?php
			$score = $overall_score / $total_subject;
			?>
			<p>Remark</p>
			<p style="text-decoration: underline;">________________<?= $auth->Grade($score, $class, "total")['remark'] ?>_______________________________________________________________________</p>
			<br>

			<style>
				/* Container for text and image */
				.container_sign {
					position: relative;
					width: 300px;
					/* Adjust the width as needed */
				}

				/* Styling for the text */
				.text_sign {
					font-size: 18px;
					/* Adjust the font size as needed */
					line-height: 1.5;
					margin-bottom: 60px;
					/* Adjust the margin as needed */
				}

				/* Styling for the image */
				.overlay-image {
					position: absolute;
					top: 0;
					width: 100%;
					/* height: 100%; */
					object-fit: cover;
					/* Maintain image aspect ratio */
					opacity: 0.7;
					margin-top: -80px;
					/* Adjust the opacity as needed */
				}
			</style>
			<div style="float:left" class="container_sign">
				<!-- Text content -->
				<p class="text_sign">Principal Signature_____________</p>

				<!-- Image placed over the text -->
				<img class="overlay-image" src="../img/stamp.png" alt="Overlay Image">
			</div>
			<div style="float:right" class="container_sign">
				<!-- Text content -->
				<p class="text_sign">Date <c style="text-decoration: underline;">_____<?= date("d-m-Y") ?>______</c>
				</p>
			</div>
		</div>
	</div>




























</body>
<p style="text-align: center;" class="print_button dontprint">
	<button class="pbtn pdf_button btn btn-danger" onclick="generatePDF()">Save as PDF</button>
	<button class="pbtn print_button btn btn-success" onclick="Print()">Print</button>
</p>

<script type="text/javascript">
	function Print() {
		$(".dontprint").hide();
		window.print();
		setTimeout(() => {
			$(".dontprint").show();
		}, 1000);
	}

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