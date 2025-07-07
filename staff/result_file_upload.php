<?php
include "../class.php";
?>
<?php
$error = $success = array();
if (!empty($_FILES["file_result"]["name"])) {
	$output = '';
	$date = date('d-m-y');
	$allowed_ext = array("csv");
	$extension = "csv";
	$total_imported = 0;
	if (in_array($extension, $allowed_ext)) {
		$file_data = fopen($_FILES["file_result"]["tmp_name"], 'r');
		$header = fgetcsv($file_data);
		$headers = count($header);
		if ($headers < 3) {
			array_push($error, "Invalid file format, must be in csv format (Comma delimited) or incomplete headers(at least 3 rows of data required total: $headers)");
		} else {
			$is = $resultid = $_POST['is'];
			if ($auth->countall3('result_record', 'sn', $resultid) < 1) {
				array_push($error, 'Result not found');
			} else {
				$record_date = date('d-m-Y');
				$run5 = mysqli_query($conn, "SELECT * FROM result_record where sn = '$resultid'");
				$return5 = mysqli_fetch_array($run5);
				$xsubject = $return5['subject'];
				$xuniq = $return5['uniq'];
				$session = $return5['session'];
				$term = $return5['term'];
				$total_added = 0;

				$class = $auth->select14('class', 'subject', 'sn', $xsubject);
				$arm = $auth->select14('arm', 'students', 'admission_no', $student);
				$subject_title = $auth->select14('title', 'subject', 'sn', $xsubject);
				$subject_title = str_replace("'", "", $subject_title);

				while ($row = fgetcsv($file_data)) {
					$ca1 = $ca2 = $ca3 = 0;
					$student = mysqli_real_escape_string($conn, $row[0]);
					$exam = mysqli_real_escape_string($conn, $row[1]);
					$ca1 = mysqli_real_escape_string($conn, $row[2]);
					if (isset($row[3])) {
						$ca2 = mysqli_real_escape_string($conn, $row[3]);
					}

					if (isset($row[4])) {
						$ca3 = mysqli_real_escape_string($conn, $row[4]);
					}

					// Exam
					$xtype = "ett";
					$score = $exam;
					if ($auth->countall5('ca', 'code', $xtype, 'status', 1) > 0) {
						$aval = mysqli_query($conn, "SELECT sn from result where student  = '$student' and resultid = '$resultid' and exam_type = '$xtype'");
						$num_record_check = mysqli_num_rows($aval);
						if ($num_record_check > 0) {
							$c_x = mysqli_fetch_array($aval);
							$sn = $c_x['sn'];
							$auth->update5('result', 'score', $score, 'sn', $sn);
							$total_added++;
						} else {
							$max = $auth->select14('max', 'ca', 'code', $xtype);
							$exam_type_name = $auth->select14('ca', 'ca', 'code', $xtype);
							$msql = mysqli_query($conn, "INSERT INTO  result (subject_title,max,resultid,exam_type,exam_type_name,score,date_created,subject,student,class,arm,set_by,term,session,uniqid) VALUES('$subject_title','$max','$resultid','$xtype','$exam_type_name','$score','$record_date','$xsubject','$student','$class','$arm','$admin_id','$term','$session','$xuniq')");
							if (!$msql) {
								array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
							} else {
								$total_added++;
							}
						}
					}



					// CA1
					$xtype = "CA1";
					$score = $ca1;
					if ($auth->countall5('ca', 'code', $xtype, 'status', 1) > 0) {
						$aval = mysqli_query($conn, "SELECT sn from result where student  = '$student' and resultid = '$resultid' and exam_type = '$xtype'");
						$num_record_check = mysqli_num_rows($aval);
						if ($num_record_check > 0) {
							$c_x = mysqli_fetch_array($aval);
							$sn = $c_x['sn'];
							$auth->update5('result', 'score', $score, 'sn', $sn);
							$total_added++;
						} else {
							$max = $auth->select14('max', 'ca', 'code', $xtype);
							$exam_type_name = $auth->select14('ca', 'ca', 'code', $xtype);
							$msql = mysqli_query($conn, "INSERT INTO  result (subject_title,max,resultid,exam_type,exam_type_name,score,date_created,subject,student,class,arm,set_by,term,session,uniqid) VALUES('$subject_title','$max','$resultid','$xtype','$exam_type_name','$score','$record_date','$xsubject','$student','$class','$arm','$admin_id','$term','$session','$xuniq')");
							if (!$msql) {
								array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
							} else {
								$total_added++;
							}
						}
					}


					// CA2
					$xtype = "CA2";
					$score = $ca2;
					if ($auth->countall5('ca', 'code', $xtype, 'status', 1) > 0) {

						if (isset($row[3])) {
							$aval = mysqli_query($conn, "SELECT sn from result where student  = '$student' and resultid = '$resultid' and exam_type = '$xtype'");
							$num_record_check = mysqli_num_rows($aval);
							if ($num_record_check > 0) {
								$c_x = mysqli_fetch_array($aval);
								$sn = $c_x['sn'];
								$auth->update5('result', 'score', $score, 'sn', $sn);
								$total_added++;
							} else {
								$max = $auth->select14('max', 'ca', 'code', $xtype);
								$exam_type_name = $auth->select14('ca', 'ca', 'code', $xtype);
								$msql = mysqli_query($conn, "INSERT INTO  result (subject_title,max,resultid,exam_type,exam_type_name,score,date_created,subject,student,class,arm,set_by,term,session,uniqid) VALUES('$subject_title','$max','$resultid','$xtype','$exam_type_name','$score','$record_date','$xsubject','$student','$class','$arm','$admin_id','$term','$session','$xuniq')");
								if (!$msql) {
									array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
								} else {
									$total_added++;
								}
							}
						} else {
							array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
						}
					}


					// CA3
					$xtype = "CA3";
					$score = $ca3;
					if ($auth->countall5('ca', 'code', $xtype, 'status', 1) > 0) {

						if (isset($row[4])) {
							$aval = mysqli_query($conn, "SELECT sn from result where student  = '$student' and resultid = '$resultid' and exam_type = '$xtype'");
							$num_record_check = mysqli_num_rows($aval);
							if ($num_record_check > 0) {
								$c_x = mysqli_fetch_array($aval);
								$sn = $c_x['sn'];
								$auth->update5('result', 'score', $score, 'sn', $sn);
								$total_added++;
							} else {
								$max = $auth->select14('max', 'ca', 'code', $xtype);
								$exam_type_name = $auth->select14('ca', 'ca', 'code', $xtype);
								$msql = mysqli_query($conn, "INSERT INTO  result (subject_title,max,resultid,exam_type,exam_type_name,score,date_created,subject,student,class,arm,set_by,term,session,uniqid) VALUES('$subject_title','$max','$resultid','$xtype','$exam_type_name','$score','$record_date','$xsubject','$student','$class','$arm','$admin_id','$term','$session','$xuniq')");
								if (!$msql) {
									array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
								} else {
									$total_added++;
								}
							}
						} else {
							array_push($error, "$exam_type_name score not uploaded for $student, ERR: " . mysqli_error($conn));
						}
					}



				}
				if($total_added>0){
					array_push($success, "Uploaded successfully, please refresh the page");
				}else{
					array_push($error, "No result was uploaded.");
				}
				// $details = "$admin_id imported $total_imported results";
				// $auth->Log($admin_id, 'admin', 'import_resu', $details);
			}
		}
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
