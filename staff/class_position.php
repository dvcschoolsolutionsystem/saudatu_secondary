<?php
include("../class.php");
error_reporting(0);
ob_start();
if (isset($_GET['class'])) {
	$class2 = $_GET['class'];
	$arm = $_GET['arm'];

	$s2  = mysqli_query($con, "SELECT * FROM  calender ");
	$sh2 = mysqli_fetch_array($s2);
	$sn = $sh2['sn'];
	$return2 = $sh2['session'];
	$return1 = $sh2['current_term'];
	$has_arm = $auth->Web('has_arm');

	// Step 1: Calculate overall class positions
	if ($has_arm == 0) {
		$cla = $class = mysqli_query($con, "SELECT * FROM students where class = '$class2'");
	} else {
		$cla = $class = mysqli_query($con, "SELECT * FROM students where class = '$class2' AND arm = '$arm'");
	}

	while ($new_class = mysqli_fetch_array($class)) {
		$admission = $new_class['admission_no'];
		$cla = $new_class['class'];
		$class1 = $auth->select14('type', 'class', 'sn', $cla);
		$total_mark_score = 0;

		$run2 = mysqli_query($con, "SELECT SUM(score) AS ca1total FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'CA1' ");
		$result2 = mysqli_fetch_array($run2);
		$ca1t1 = $result2['ca1total'];

		$run3 = mysqli_query($con, "SELECT SUM(score) AS ca2total FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'CA2' ");
		$result3 = mysqli_fetch_array($run3);
		$ca2t2 = $result3['ca2total'];

		//echo $ca2t2."<br>";

		$run4 = mysqli_query($con, "SELECT SUM(score) AS etttotal FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'ett' ");
		$result4 = mysqli_fetch_array($run4);
		$ett = $result4['etttotal'];

		//echo $admission."-".$ett."<br>";

		// $run5 = mysqli_query($con, "SELECT SUM(score) AS lasttotal FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'last' ");
		// $result5 = mysqli_fetch_array($run5);
		// $last = $result5['lasttotal'];

		//echo $admission."-".$ett."-".$last."<br>";
		$last = 0;
		$net_total = $last + $ett + $ca2t2 + $ca1t1;
		if ($last == 0) {
			$final_total = $net_total;
		} else {
			$final_total = $net_total / 2;
		}

		//echo $admission."-".$final_total."<br>";

		$total_mark_score = $final_total;
		$sub = mysqli_query($con, "SELECT * from subject where participant = '$class1' and type = 'compulsory'");
		$number_of_c_subjects = mysqli_num_rows($sub);
		//echo $number_of_c_subjects ;
		$el_show = mysqli_query($con, "SELECT * FROM elective_subject where student_id = '$admission' and session = '$return2'");
		$number_of_e_subjects = mysqli_num_rows($el_show);
		//echo $number_of_e_subjects ;
		$total_subjects = $number_of_e_subjects + $number_of_c_subjects;
		$total_mark = $total_subjects * 100;
		//echo $total_mark."<br>";
		$percentage = ($total_mark_score / $total_mark) * 100;
		//echo $total_mark_score." - ".$admission." - ".$percentage."%"."<br>";
		$pos_check = mysqli_query($con, "SELECT sn FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1'");
		if (!$pos_check) {
			die(mysqli_error($con));
		}
		if (mysqli_num_rows($pos_check) > 0) {
			//echo "record already exist";
			$update_query = mysqli_query($con, "UPDATE per set per = '$percentage',arm = '$arm' where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
		} else {
			$cls = mysqli_query($con, "INSERT into per (per,admission_no,session,term,class,arm) VALUES ('$percentage','$admission','$return2','$return1','$cla','$arm' ) ");
		}
	}

	// Step 2: Calculate overall class ranking
	function ordinal($number)
	{
		$ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
		if ((($number % 100) >= 11) && (($number % 100) <= 13))
			return $number . 'th';
		else
			return $number . $ends[$number % 10];
	}

	$rank  =  mysqli_query($con, "SELECT admission_no,per, FIND_IN_SET( per, (SELECT GROUP_CONCAT( per  ORDER BY per DESC ) FROM per   where class = '$cla' and session = '$return2' and term = '$return1'  ) ) AS position FROM per where class = '$cla' and session = '$return2' and term = '$return1'");
	if (!$rank) {
		die(mysqli_error($con));
	}

	while ($rank2 = mysqli_fetch_array($rank)) {
		$rank3 = $rank2['position'];
		$ml_score = $rank2['per'];
		$sd = $rank2['admission_no'];
		$or = ordinal($rank3);
		// echo $ml_score . "-" . $rank3 . "-" . $or . "<br>";
		$add = mysqli_query($con, "UPDATE per set position = '$or'  where admission_no = '$sd' and class = '$cla' and session = '$return2' and term = '$return1'");
		if (!$add) {
			die(mysqli_error($con));
		}
	}

	// Step 3: Calculate subject positions
	$class_type = $auth->select14('type', 'class', 'sn', $class2);
	$subjects_query = mysqli_query($con, "SELECT * FROM subject WHERE participant = '$class_type'");

	while ($subject_row = mysqli_fetch_array($subjects_query)) {
		$subject_id = $subject_row['sn'];
		$subject_type = $subject_row['type'];

		// Clear existing positions for this subject
		mysqli_query($con, "DELETE FROM subject_pos WHERE code = '$subject_id' AND session = '$return2' AND term = '$return1' AND class = '$class2' AND arm = '$arm'");

		// Get all students in this class/arm
		if ($has_arm == 0) {
			$students_query = mysqli_query($con, "SELECT * FROM students WHERE class = '$class2'");
		} else {
			$students_query = mysqli_query($con, "SELECT * FROM students WHERE class = '$class2' AND arm = '$arm'");
		}

		$student_scores = array();

		while ($student_row = mysqli_fetch_array($students_query)) {
			$admission = $student_row['admission_no'];

			// Check if student is taking this subject (for elective subjects)
			if ($subject_type == "elective") {
				$elective_check = mysqli_query($con, "SELECT sn FROM elective_subject WHERE student_id = '$admission' AND subject_id = '$subject_id' AND session = '$return2'");
				if (mysqli_num_rows($elective_check) < 1) {
					continue; // Skip if student is not taking this elective
				}
			}

			// Calculate student's total score for this subject
			$ca1 = $auth->CA($subject_id, $admission, $return2, $return1, 'CA1');
			$ca2 = $auth->CA($subject_id, $admission, $return2, $return1, 'CA2');
			$ca3 = $auth->CA($subject_id, $admission, $return2, $return1, 'CA3');
			$exam_score = $auth->CA($subject_id, $admission, $return2, $return1, 'ett');

			$total_cas = $ca1 + $ca2 + $ca3;
			$avg_ca = round($total_cas / 3, 2);
			$final_score = round(($avg_ca + $exam_score) / 2, 2);

			// Store student score
			$student_scores[] = array(
				'admission' => $admission,
				'score' => $final_score,
				'class' => $class2,
				'arm' => $arm
			);
		}

		// Sort students by score (descending)
		usort($student_scores, function ($a, $b) {
			return $b['score'] <=> $a['score'];
		});

		// Assign positions
		$position = 1;
		$previous_score = null;
		$actual_position = 1;

		foreach ($student_scores as $index => $student) {
			if ($previous_score !== null && $student['score'] < $previous_score) {
				$position = $actual_position;
			}

			// Format position with ordinal suffix (1st, 2nd, 3rd, etc.)
			$formatted_position = ordinal($position);

			// Insert into subject_pos table
			$insert_query = mysqli_query($con, "INSERT INTO subject_pos (student, code, session, term, class, arm, score, pos, status) 
                                      VALUES ('{$student['admission']}', '$subject_id', '$return2', '$return1', '{$student['class']}', '{$student['arm']}', '{$student['score']}', '$formatted_position', '1')");

			$previous_score = $student['score'];
			$actual_position++;
		}
	}

	ob_end_clean();
	header("Location: broad_sheet.php?class=$class2&arm=$arm");
	exit;
}
