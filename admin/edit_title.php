<?php
$title = "Create New Fee";
include 'includes/head.php';
if (isset($_GET['sn'])) {
	$fid = $_GET['sn'];
	$title = $auth->select14("title", "fee_titles", "sn", $fid);
} else {
	header('Location: cfee_titles.php');
};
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
								<!-- <h4>Create New Fee</h4> -->
								<a href="cfee.php" class="btn btn-pink active">
									<span class="glyphicon glyphicon-plus"></span>Create New fee
								</a>
								<a href="cfee_titles.php" class="btn btn-pink active">
									<span class="glyphicon glyphicon-plus"></span>Manage Fee Titles
								</a>
								<a href="view_pin.php" class="btn btn-pink">Financial Statement</a>
								<a href="cleared_students.php" class="btn btn-pink">Cleared students</a>
								<a href="v_p_f.php" class="btn btn-pink">Paid Fees</a>
							</div>
							<div class="panel-body">


								<?php
								if (isset($_POST['update'])) {
									$fid = $_POST['fid'];
									$old_title = $auth->select14("title", "fee_titles", "sn", $fid);
									$title = $_POST['title'];
									$auth->update5('fee_titles', 'title', $title, 'sn', $fid);
									if (1 == 1) {
										$users = $_SESSION['users'];
										$details = "$users edited a fee title from $old_title to $title";
										$auth->Log($users, 'admin', 'update_fee_title', $details);
								?>
										<div class="alert alert-success ">
											<a href="#" class="close" data-dismiss="alert">
												&times;
											</a>
											Fee title updated successfully
										</div>
								<?php
									}
								}
								?>
								<form method="POST">
									<label>Ttitle</label>
									<input type="hidden" value="<?= $fid ?>" name="fid" class="form-control" required>
									<input type="text" value="<?= $title ?>" name="title" class="form-control" placeholder="Title" required>
									<div class="form-group">
										<p class="text-center"><button class="btn btn-pink" name="update">Update</button></p>
									</div>
								</form>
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


	<script type="text/javascript" src="multi/multi.js"></script>
	<script type="text/javascript">
		$(function() {
			$('.multiselect-ui').multiselect({
				includeSelectAllOption: true,
				enableFiltering: true,
			});
		});
	</script>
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
		$('.title1').change(function() {
			var title1 = $('.title1').val();
			if (title1 == 'others') {
				$('.title2').show();
			} else {
				$('.title2').hide();
			}
		})
	</script>
</body>

</html>