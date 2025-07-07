<?php
$title = "Result";
include 'includes/head.php';
error_reporting(0);
?>

<body>

	<main id="super-box">
		<section class="viewbox">
			<?php include("includes/nav.php") ?>



			<style>
				.form-label {
					text-transform: lowercase;
				}

				.form-label:first-letter {
					text-transform: uppercase;
				}

				th {
					color: #555 !important;
				}
			</style>
			<div class="container-fluid main-container">

				<div class="row main">
					<div class="col-lg-12 panel-container">
						<div class="panel panel-default">
							<div class="panel-heading" id="p_heading">
								<?php
								$users = $_SESSION['users'];
								$s1  = mysqli_query($con, "SELECT * FROM students where username = '$users'");
								$sh1 = mysqli_fetch_array($s1);
								$img = $sh1['picture'];
								$admission = $sh1['admission_no'];
								$session = $term = "";
								if (isset($_GET['session'])) {
									$session = $_GET['session'];
								}
								if (isset($_GET['term'])) {
									$term = $_GET['term'];
								}
								?>
							</div>
							<div class="panel-body top_body">
								<h4 class="text-center">View result</h4>
								<div class="row">
									<form method="GET">
										<div class="col-lg-6">

											<br>
											<label>Session</label>
											<select class="form-control" name="session" required>
												<option value="">Session</option>
												<?php
												$old_res = mysqli_query($conn, "SELECT session FROM  result where student = '$admission'  GROUP BY session ");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$ses = $old_res2['session'];
													$x = '';
													if ($ses == $session) {
														$x = 'selected';
													}
													echo "<option $x value='$ses'>$ses</option>";
												}
												?>
											</select>
										</div>
										<br>
										<div class="col-lg-6 col-sm-12">
											<label>Term</label>
											<select class="form-control" name="term" required>
												<option value="">Term</option>
												<?php
												$old_res = mysqli_query($conn, "SELECT term FROM  result where student = '$admission'  GROUP BY term ");
												while ($old_res2 = mysqli_fetch_array($old_res)) {
													$tt = $old_res2['term'];
													$t_name = $auth->select14('term', 'term', 'sn', $tt);
													$x = '';
													if ($tt == $term) {
														$x = 'selected';
													}
													echo "<option $x value='$tt'>$t_name</option>";
												}
												?>
											</select>
											<br>
										</div>

										<p class="text-center"><button class="btn btn-success" name="view">VIEW</button></p>
									</form>
								</div>

							</div>
							<div class="panel-body bottom_body" id="contentx">
								<br>
								<?php
								if ($session != "" && $term != "") {
								?>
									<iframe src="../compute_result/result.php?admission_number=<?= $admission ?>&session=<?= $session ?>&term=<?= $term ?>&student=<?= $admission ?>" frameborder="0" style="width:100%;height:1000px"></iframe>



									<p style="text-align: center;" class="print_button dontprint">
										<button class="pbtn pdf_button" onclick="PrintRes()">Save or Print</button>
										<!-- <button class="pbtn pdf_button" onclick="generatePDF()">Save as PDF</button> -->
										<!-- <button class="pbtn print_button" onclick="window.print()">Save or Print</button> -->
									</p>
								<?php } ?>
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
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.3/html2pdf.bundle.min.js"></script>
	<script type="text/javascript" src="print.js"></script>
	<script type="text/javascript">
		function PrintRes(std) {
			var c_sess = $("#c_sess").val();
			var c_term = $("#c_term").val();
			var link = "bulk_result.php?student=" + std + "&c_term=" + c_term + "&c_sess=" + c_sess;
			location.href = link;
		}

		function generatePDF() {
			const element = document.getElementById("contentx");
			var opt = {
				margin: 0.5,
				filename: "<?php echo $name1 . ' ' . $return2 . ' ' . $return1 ?>",
				image: {
					type: 'jpeg',
					quality: 100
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