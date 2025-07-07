<?php
$title = "Import Subjects";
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
								<h4>
									<span class="icon">
										<i data-feather="upload"></i>
									</span>
									<small>*Note the file must be in csv format (Download the CSV format <a target="__blank" href="resources/subject_format.csv">Here</a>)</small>
								</h4>
								<br><br>
								<form id="upload_csv" method="post" enctype="multipart/form-data">
									<input type="file" name="employee_file" style="margin-top:15px;" class="form-control" id="file" />
									<p class="text-center"><button type="submit" name="upload" id="upload" style="margin-top:10px; color:#fff;" class="btn btn-pink"><span class="glyphicon glyphicon-upload"></span> Upload</button> </p>

									<div style="clear:both"></div>
								</form>
								<div id="loaded2"></div>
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

	<script>
		$(document).ready(function() {
			$('#upload_csv').on("submit", function(e) {
				e.preventDefault(); //form will not submitted  
				$('#upload').html("uploading <img src='img/loader.gif' style='width:20px; height:20px;'>");
				$.ajax({
					url: "isubject2.php",
					method: "POST",
					data: new FormData(this),
					contentType: false, // The content type used when sending data to the server.  
					cache: false, // To unable request pages to be cached  
					processData: false, // To send DOMDocument or non processed data file it is set to false  
					success: function(data) {
						if (data == 'Error1') {
							alert("Invalid File");
						} else if (data == "Error2") {
							alert("Please Select File");
						} else {
							$('#upload').html("Upload")
							$('#loaded2').html(data);
							$('#loaded').val("");
						}
					}
				})
			});
		});
	</script>
</body>

</html>