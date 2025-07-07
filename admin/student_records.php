<?php
// error_reporting(0);
$title = "Student Record";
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
								include "includes/mstudent.php";
								?>
							</div>

							<div class="panel-body">
								<div class="table-responsive">
									<table class="table table-bordered table-striped">
										<tr>
											<th>Class</th>
											<th>Boys <i class="fa fa-male"></i></th>
											<th>Girls <i class="fa fa-female"></i></th>
											<th>Undefined <i class="fa fa-ban"></i></th>
											<th>Total</th>
										</tr>
										<?php
										$n37 = $n38 = $n39 = 0;
										$class_check = mysqli_query($con, "SELECT * FROM class");
										while ($class_result = mysqli_fetch_array($class_check)) {
											$class_name = $class_result['class'];
											$class = $class_result['sn'];
											$q1 = mysqli_query($con, "SELECT * FROM students Where class  = '$class' AND gender = 'male'");
											$n1 = mysqli_num_rows($q1);
											$q2 = mysqli_query($con, "SELECT * FROM students Where class  = '$class' AND gender = 'female'");
											$n2 = mysqli_num_rows($q2);
											$q3 = mysqli_query($con, "SELECT * FROM students Where class  = '$class' AND gender = ''");
											$n3 = mysqli_num_rows($q3);
											$total1 = $n1 + $n2 + $n3;
											$n37 += $n1;
											$n38 += $n2;
											$n39 += $n3;
											$total13 = $n37 + $n38 + $n39;
											// $per_boy = ($n1 / $total1) * 100;
											// $per_girls = ($n2 / $total1) * 100;
											// $per_un = ($n3 / $total1) * 100;
											//total
											if ($total13 > 0) {
												$per_boy_t = ($n37 / $total13) * 100;
												$per_girls_t = ($n38 / $total13) * 100;
												$per_un_t = ($n39 / $total13) * 100;
											} else {
												$per_boy_t = $per_un_t = $per_girls_t = 0;
											}
											echo "<tr>
                                            <th>$class_name</th>
                                            <th>$n1</th>
                                            <th>$n2</th>
                                            <th>$n3</th>
                                            <th>$total1</th>
                                            </tr>";
										}
										?>
										<tr>
											<th>overall total</th>
											<th><?php echo $n37 ?></th>
											<th><?php echo $n38 ?></th>
											<th><?php echo $n39 ?></th>
											<th><?php echo $total13 ?></th>
										</tr>
									</table>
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
</body>

</html>