<?php
$title = "Cleared Students";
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
				<div class="col-sm-12 mb-5">
					<div class="content">

						<div class="report">
							<div class="panel-body">
								<?php
								include "includes/fee_nav.php"
								?>
							</div>
							<div class="panel-body">
								<div class="form-group col-lg-12">
									<label>Class</label>
									<select class="form-control class_student" name="class" required>
										<option class="">Select Class</option>
										<?php
										$get_colleges = mysqli_query($con, "SELECT * FROM class");
										while ($show_college = mysqli_fetch_array($get_colleges)) {
											$class = $show_college['class'];
											$class_id = $show_college['sn'];

											echo  "<option value='$class_id'>$class</option>";
										}

										?>
									</select><br>
								</div>
								<!-- <div class="col-lg-12">
									<p class="text-center"><button class="btn btn-pink">Submit</button></p>
								</div> -->
								<div id="contentx">
								</div>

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
	<script src="print.js"></script>





	<script type="text/javascript">
		$(document).ready(function() {
			$(".college").change(function() {
				var college = $(".college").val();
				$.ajax({
					method: "POST",
					url: "ajaxData.php",
					data: {
						college: college
					},
					success: function(data) {
						$('.department').html(data);
					}
				})
			})
		})
	</script>
	<script type="text/javascript">
		$(document).ready(function() {
			$('.class_student').change(function() {
				$('#contentx').empty();
				var clas = $(".class_student").val();
				if (clas != '') {
					$.ajax({
						url: "q_students.php",
						method: "POST",
						data: {
							clas: clas,
						},
						success: function(data) {
							$('#contentx').html(data);
						}
					});
				}
			});
		});
	</script>
</body>

</html>