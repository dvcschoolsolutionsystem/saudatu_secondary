<?php
$title = "Lock Result";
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

						<div class="panel-body">
							<table class="table table-bordered">
								<tr>
									<th>Result</th>
									<th>Action</th>
								</tr>
								<?php
								$sql = mysqli_query($conn, "SELECT * FROM result_query");
								while ($row = mysqli_fetch_array($sql)) :
									$result = $row['result'];
									$status = $row['status'];
									if ($auth->countall3('ca', 'code', $result) == 0) {
										continue;
									}
								?>
									<tr>

										<td style="font-size:20px"><?= $auth->select14('ca', 'ca', 'code', $result) ?></td>
										<td>
											<?php
											if ($status == 1) {
												echo "
												<a href='lock_result2.php?is=$result&&it=lock' class='btn'><span class='glyphicon glyphicon-lock'></span> LOCK</a>";
											} else {
												echo "
												<a href='lock_result2.php?is=$result&&it=unlock' class='btn'><span class='glyphicon glyphicon-open-lock'></span> UNLOCK</a>";
											}
											?>
										</td>
									</tr>
								<?php endwhile; ?>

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