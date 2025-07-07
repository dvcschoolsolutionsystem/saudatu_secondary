<div class="col-lg-12">
	<div class="panel panel-info">
		<div class="panel-body">
			<?php 
				$users = $_SESSION['etestx'];
				$s1  = mysqli_query($con,"SELECT * FROM students where username = '$users'");
				$sh1 = mysqli_fetch_array($s1);
				$name1 = $sh1['fname']." ".$sh1['lname'];
				$img = $sh1['picture'];
				$class= $sh1['class'];
				$adno = $sh1['admission_no']
				?>
				<img src="passport/default.png" style="width: 120px; height: 120px; border-radius: 75px; border:2px solid #FFF;" ><h4><?php echo $name1 ?></h4>
					<i><?php echo $class ?></i>
		</div>
	</div>
	</div>