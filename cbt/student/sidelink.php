<div class="col-lg-3 col-md-3 hidden-sm hidden-xs" style="height:70px;">
	<div class="panel panel-danger">
		<div class="panel-heading">
			<?php
			$users = $_SESSION['etestx'];
			$s1  = mysqli_query($con, "SELECT * FROM students where username = '$users'");
			$sh1 = mysqli_fetch_array($s1);
			$name1 = $sh1['fname'] . " " . $sh1['lname'];
			$img = $sh1['picture'];
			$class = $sh1['class'];
			$adno = $sh1['admission_no']
			?>
			<img src="passport/default.png" style="width: 120px; height: 120px; border-radius: 75px; border:2px solid #FFF;">
			<h4><?php echo $name1 ?></h4>
			<i><?php echo $class ?></i>
		</div>
		<div class="panel-body">
			<ul class="list-group">
				<?php
				$sql = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno'");
				$total  = mysqli_num_rows($sql);
				$sql2 = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and attempt = '2' ");
				$total2  = mysqli_num_rows($sql2);
				$sql3 = mysqli_query($con, "SELECT * FROM exam_access where student = '$adno' and attempt != '2' ");
				$total3  = mysqli_num_rows($sql3);
				?>
				<li class="list-group-item">pending test<span style="float: right;" class="badge"><?php echo $total3 ?></span></li>
				<li class="list-group-item">completed test<span style="float: right;" class="badge"><?php echo $total2 ?></span></li>
				<li class="list-group-item">total test<span style="float: right;" class="badge"><?php echo $total ?></span></li>
				<a href="home.php" style="color: #03f">
					<li class="list-group-item"><span class="glyphicon glyphicon-home"> Home</span></li>
				</a>
				<a href="logout.php" style="color: #03f">
					<li class="list-group-item"><span class="glyphicon glyphicon-log-out"></span> logout</li>
				</a>


			</ul>
		</div>
	</div>
</div>