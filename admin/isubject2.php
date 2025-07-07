<?php include("../class.php"); ?>
<?php

$error = $success = [];
$total_imported = 0;
if (!empty($_FILES["employee_file"]["name"])) {
	$output = '';
	$date = date('d-m-y');
	$allowed_ext = array("csv");
	$extension = "csv"; //end(explode(".", $_FILES["employee_file"]["name"]));  
	if (in_array($extension, $allowed_ext)) {
		$file_data = fopen($_FILES["employee_file"]["tmp_name"], 'r');
		$header = fgetcsv($file_data);
		$headers = count($header);
		if ($headers < 5) {
			array_push($error, "Invalid file format, must be in csv format (Comma delimited) or incomplete headers(at least 5 rows of data required total: $headers)");
		} else {
			while ($row = fgetcsv($file_data)) {
				$title = mysqli_real_escape_string($conn, $row[0]);
				$title = strtoupper($title);

				$code = trim(mysqli_real_escape_string($conn, $row[1]));
				$type = mysqli_real_escape_string($conn, $row[2]);
				$class = trim(mysqli_real_escape_string($conn, $row[3]));
				$teacher = trim(mysqli_real_escape_string($conn, $row[4]));


				$sqlstr = "SELECT sn FROM staff WHERE employee ='$teacher' OR email = '$teacher' ORDER BY sn LIMIT 1";
				$stmt = $conn->prepare($sqlstr);
				$stmt->execute();
				$result = $stmt->get_result();
				$dfound = $result->num_rows;
				if ($dfound > 0) {
					$drow = $result->fetch_assoc();
					$teacher = $drow['sn'];
				} else {
					$teacher = 0;
				}

				// if ($auth->countall3('class', 'class', $class) == 0) {

				// 	$sqlstr = "SELECT sn FROM class WHERE class LIKE '%$class%'";
				// 	$stmt = $conn->prepare($sqlstr);
				// 	$stmt->execute();
				// 	$result = $stmt->get_result();
				// 	$dfound = $result->num_rows;
				// 	if ($dfound ==1) {
				// 		$drow = $result->fetch_assoc();
				// 		$class = $drow['sn'];
				// 	}else{
				// 		$class = 0;
				// 	}
				// }





				$dsn = 0;
				if ($auth->countall3('class', 'class', $class) == 1) {
					$dsn = $auth->select14('sn', 'class', 'class', $class);
				} else {
					$sqlstr = "SELECT sn FROM class WHERE class LIKE '%$class%' ORDER BY CASE WHEN class LIKE '$class' THEN 1 WHEN class LIKE '$class%' THEN 2 WHEN class LIKE '%$class' THEN 4 ELSE 3 END LIMIT 1";
					$stmt = $conn->prepare($sqlstr);
					$stmt->execute();
					$result = $stmt->get_result();
					$d_count = $result->num_rows;
					if ($d_count > 0) {
						$row_x = $result->fetch_assoc();
						$dsn = $row_x['sn'];
					}
				}
				$class = $dsn;



				$participant = $auth->select14('type', 'class', 'sn', $class);



				$query3 = "SELECT sn FROM subject where code = '$code'";
				$retval = mysqli_query($conn, $query3);
				$num = mysqli_num_rows($retval);
				if ($num > 0) {
					array_push($error, "Subject code: $code already exist");
				} else {
					$query2 = "INSERT INTO subject (title,code,class,participant,teacher,type) VALUES (?,?,?,?,?,?)";
					$stmt = $conn->prepare($query2);
					$stmt->bind_param("ssisss", $title, $code, $class, $participant, $teacher, $type);
					if ($stmt->execute()) {
						$staff_id = $conn->insert_id;
						$total_imported++;
						$ss_msg = "Subject with code $code and title $title has been added successfully";
						array_push($success, $ss_msg);
					} else {
						array_push($error, "Subject with code $code and title $title couldn't be added, please try again");
					}
				}
			}
			$uid = $_SESSION['users'];
			$details = "$uid uploaded $total_imported subjects(s)";
			$auth->Log($uid, 'admin', 'upload_subject', $details);
		}
	} else {
		array_push($error, "Invalid file");
	}
} else {
	array_push($error, "No file selected");
}





if (count($error) > 0) {
	foreach ($error as $err) {
		?>
		<div class="alert alert-danger ">
			<a href="#" class="close" data-dismiss="alert">
				&times;
			</a>
			<?= $err ?>
		</div>

	<?php }
} ?>


<?php
if (count($success) > 0) {
	foreach ($success as $succ) {
		?>
		<div class="alert alert-success ">
			<a href="#" class="close" data-dismiss="alert">
				&times;
			</a>
			<span class="glyphicon glyphicon-ok"></span> <?= $succ ?>
		</div>

	<?php }
} ?>
