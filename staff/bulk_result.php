<?php
include("../class.php");

error_reporting(E_ALL); // Report all errors, warnings, and notices
ini_set('display_errors', 1); // Display errors on the screen
ini_set('display_startup_errors', 1); // Show startup errors
error_reporting(1);
$admission = $student_ad_no = $_GET['student'];


$s1  = mysqli_query($con, "SELECT lname,fname,mname FROM students where admission_no = '$admission'");
$sh1 = mysqli_fetch_array($s1);
$name1 = $sh1['lname'] . " " . $sh1['fname'] . " " . $sh1['mname'];





if (isset($_GET['c_sess'])) {
	$return2 = $_GET['c_sess'];
	$return1 = $_GET['c_term'];
} else {
	$s2 = mysqli_query($con, "SELECT * FROM  calender ");
	$sh2 = mysqli_fetch_array($s2);
	$return2 = $sh2['session'];
	$return1 = $sh2['current_term'];
}
$term_name = $auth->select14('term', 'term', 'sn', $return1);
$pdf_name="$admission-$return2-$term_name";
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
			/* background-image: url(bg_logo4.png); */
			background-repeat: no-repeat;
			background-attachment: fixed;
			background-position: center;
			background-size: cover;
		}

		body,
		html {
			margin: 0;
			padding: 0;
			height: 100%;
			/* overflow: hidden; */
		}

		iframe {
			width: 100%;
			height: 100%;
			border: 0;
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
	<script type="text/javascript"
		src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.3.2/html2canvas.min.js"></script>
</head>

<body>

	<fieldset class="dontprint">
		<legend>View past result</legend>
		<form method="get">
			<table height="80" class="vpr" border="0">
				<tr>
					<td>
						<select style="width:200px;" class="form-control" name="c_sess" required>
							<option value="">Session</option>
							<?php
							$old_res = mysqli_query($con, "SELECT session FROM  result where student = '$admission'  GROUP BY session ");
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
						<p style="text-align: center;"><button style="width:200px;" class="btn"
								name="view">VIEW</button> </p>
						<!-- <p style="text-align: center;"><button style="width:200px;" type="button" onclick="SendResult()" class="btn">Send Result to Parent</button> </p> -->
					</td>
				</tr>
			</table>
		</form>

	</fieldset>

	<iframe id="myIframe"
		src="../compute_result/result.php?student=<?= $admission ?>&session=<?= $return2 ?>&term=<?= $return1 ?>"
		frameborder="0"></iframe>



</body>
<!-- <p style="text-align: center;" class="print_button dontprint"><button class="pbtn pdf_button"
		onclick="downloadIframePDF()">Save as PDF</button>
	<button class="pbtn print_button" onclick="window.print()">Print</button>
</p> -->


<p style="text-align: center;" class="print_button dontprint"><button class="pbtn pdf_button" onclick="generatePDF()">Save as PDF</button> <button class="pbtn print_button" onclick="window.print()">Print</button></p>




<script type="text/javascript">
	function generatePDF() {
		console.log('generate pdf');
		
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




	function CloseModal() {
		var modal = document.getElementById('myModal');
		modal.style.display = 'none';
	}
</script>




<script type="text/javascript">

	function downloadIframePDF() {
		let iframe = document.getElementById("myIframe");
		let iframeDoc = iframe.contentDocument || iframe.contentWindow.document;

		if (!iframeDoc) {
			alert("Error: Unable to access iframe content.");
			return;
		}

		// Clone iframe content
		let contentClone = iframeDoc.documentElement.cloneNode(true);

		// Create a container div to hold the iframe content temporarily
		let container = document.createElement("div");
		container.appendChild(contentClone);

		// Convert to PDF using html2pdf.js
		html2pdf(container, {
			margin: 10,
			filename: "<?=$pdf_name?>.pdf",
			image: { type: "jpeg", quality: 0.98 },
			html2canvas: { scale: 2, useCORS: true },
			jsPDF: { unit: "mm", format: "a4", orientation: "portrait" }
		});
	}




	function convertToPDF() {
		const pdfContent = document.getElementById('body');
		html2canvas(pdfContent).then(function (canvas) {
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
			success: function (response) {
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
