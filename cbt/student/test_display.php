<?php
include "../class.php";
$current_id = '';
$user = $_SESSION['etest2'];
// $class = $auth->select14('class', 'students', 'admission_no', $user);
if (isset($_POST['select'])) {

	$select = $_POST['select'];
	if ($select == 'ongoing') {
		// $s3 = mysqli_query($con, "SELECT * FROM exam_details where class = '$class' AND NOW()  BETWEEN start and ends");
		$s3 = mysqli_query($con, "SELECT * FROM exam_details where class = '$class'");
		$status = "<span class='label label-success'>ON GOING</span>";
	} else {
		$s3 = mysqli_query($con, "SELECT * FROM exam_details where class = '$class'");
		$status = "";
	}
} else {
	$s3 = mysqli_query($con, "SELECT * FROM exam_details where class = '$class' AND NOW()  BETWEEN start and ends");
	$status = "<span class='label label-success'>ON GOING</span>";
}
$total_on = 0;
if (mysqli_num_rows($s3) == 0) {
	echo "<h4 class='text-center' style='color:#777;'>No Available Exam at the moment</h4>";
	exit;
} else {
	while ($s4 = mysqli_fetch_array($s3)) {
		$exam_code = $s4['exam_code'];
		$subject_code = $s4['subject_code'];
		$start = $s4['start'];
		$ends = $s4['ends'];

		$start2 = date("ymdHis", strtotime($start));
		$end2 = date("ymdHis", strtotime($end));
		$now = date("ymdHis");

		if ($start2 > $now) {
			continue;
		} elseif ($end2 < $now) {
			continue;
		}
		$total_on++;
		$name = $s4['name'];
		$start_day = $s4['start'];
		$end_day = $s4['ends'];
		$duration = $s4['duration'];
		$rsd = date("d-m-Y", strtotime($start_day));
		$red = date("d-m-Y", strtotime($end_day));
		$rst = date("g:i a", strtotime($start_day));
		$ret = date("g:i a", strtotime($end_day));
?>
		<div class="col-lg-4">
			<div class="thumbnail">
				<img src="ill/<?php echo rand(1, 10); ?>.jpeg" alt="image" style="height: 170px;">
				<div class="caption">
					<h5>Subject: <?php echo $auth->select14('title', 'subject', 'sn', $subject_code) ?> <br>Exam Name:<?php echo $name ?></h5>

					<p class="text-right" style="font-size: 17px; border-radius: 0px;"><?php echo $status ?></p>
					<p><span class="glyphicon glyphicon-time"></span> starts at <?php echo $rsd . " at " . $rst ?> , ends at <?php echo $red . " at " . $ret ?> </p>
					<p> <span class="glyphicon glyphicon-time"></span> Duration: <?php echo $duration ?> mins</p>

					<p class="text-center"><?php echo "<a href='confirmpage.php?is=$exam_code' class='btn btn-sm btn-info'> Take the test</a>" ?></p>

				</div>
			</div>
		</div>
<?php
	}
}
if ($total_on == 0) {
	echo "<h4 class='text-center' style='color:#777;'>No Available Exam at the moment</h4>";
}
?>