<?php
$title = "Manage Fee Titles";
include 'includes/head.php';
?>

<body>
	<main id="super-box">

		<!-- Main content -->
		<section class="viewbox">
			<?php
			include 'includes/nav.php';
			?>
			<?php
			if (isset($_POST['create'])) {
				$title = mysqli_real_escape_string($con, $_POST['title']);
				$sql = mysqli_query($con, "INSERT INTO fee_titles(title)VALUES('$title')");
				if (!$sql) {
					die(mysqli_error($con));
				} else {
					$users = $_SESSION['users'];
					$details = "$users cretaed a new fee title $title";
					$auth->Log($users, 'admin', 'create_fee_title', $details);
			?>
					<div class="alert alert-success ">
						<a href="#" class="close" data-dismiss="alert">
							&times;
						</a>
						Fees title has been created successfully
					</div>
				<?php
				}
			}




			if (isset($_GET['action']) && $_GET['action'] == 'del') {
				$sn = $_GET['sn'];
				$old_title = $auth->select14("title", "fee_titles", "sn", $sn);
				$sql = mysqli_query($con, "DELETE FROM fee_titles WHERE sn = '$sn'");
				if (!$sql) {
					die(mysqli_error($con));
				} else {
					$users = $_SESSION['users'];
					$details = "$users deleted a fee title $old_title";
					$auth->Log($users, 'admin', 'delete_fee_title', $details);
				?>
					<div class="alert alert-success ">
						<a href="#" class="close" data-dismiss="alert">
							&times;
						</a>
						Fees title has been deleted successfully
					</div>
			<?php
				}
			}
			?>
			<div class="content">
				<div class="col-sm-8 mb-5">
					<div class="content">
						<div class="report">
							<div class="panel-body">
								<?php
								include "includes/fee_nav.php"
								?>
							</div>
							<div class="panel-body">

								<div class="table-responsive ">
									<table id="pf_data" class="table table-bordered table-striped">
										<thead id="data">
											<tr>
												<th>SN</th>
												<th>Title</th>
												<th>Edit</th>
												<th>Delete</th>
											</tr>
										</thead>
										<?php
										$x = 0;
										$sqlstr = "SELECT * FROM fee_titles ORDER BY title";
										$stmt = $conn->prepare($sqlstr);
										$stmt->execute();
										$result = $stmt->get_result();
										while ($row = $result->fetch_assoc()) :
											$x++;
											extract($row);
										?>
											<tr>
												<th><?php echo $x ?></th>
												<th><?php echo $title ?></th>
												<th><a href='edit_title.php?sn=<?php echo $sn ?>' class='btn btn-default'>Edit</a></th>
												<th><a href='cfee_titles.php?sn=<?php echo $sn ?>&action=del' class='btn btn-danger'>Delete</a></th>

											</tr>
										<?php endwhile; ?>

									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-4 mb-10">
					<div class="content">

						<div class="report">
							<div class="panel-body">
								<form method="POST">
									<h3>Create new fee title</h3>
									<label>Ttitle</label>
									<input type="text" name="title" class="form-control" placeholder="Title" required><br>
									<div class="form-group">
										<p class="text-center"><button class="btn btn-pink" name="create">Create</button></p>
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
</body>

</html>