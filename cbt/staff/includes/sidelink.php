<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
	<div class="panel panel-info">
		<div class="panel-heading">
			<?php 
				$users = $_SESSION['etestx'];
				$s1  = mysqli_query($con,"SELECT * FROM staff where username = '$users'");
				$sh1 = mysqli_fetch_array($s1);
				$name1 = $sh1['fname']." ".$sh1['lname'];
				$img = $sh1['picture'];
				$department= $sh1['department'];
				?>
				<img src="passport/default.png" style="width: 120px; height: 120px; border-radius: 75px; border:2px solid #FFF;" ><h4><?php echo $name1 ?></h4>
					<i><?php echo $department ?></i>
		</div>
		<div class="panel-body">
			<ul class="list-group">
			<?php
				$user = $_SESSION['etest2'];
			$sql = mysqli_query($con,"SELECT * FROM  exam_details where set_by = '$user' ");
			$num = mysqli_num_rows($sql);
			$cal = $num/10;
			$cal2 = $cal*100; 
			?>
			<li class="list-group-item">total no of test created<span style="float: right;" class="badge"><?php echo $num ?></span></li>
		    
		    <a href="home.php" style="color: #30f;" class="list-group-item"><span class="glyphicon glyphicon-home"></span> Home</a>

		    <a href="logout.php" style="color: #30f;" class="list-group-item"><span class="glyphicon glyphicon-log-out"></span> logout</a>

			</ul>
		</div>
	</div>
	</div>