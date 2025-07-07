<?php
include("../class.php");
?>
<?php
$error = $success = array();
if (!empty($_FILES["employee_file"]["name"])) {
     $output = '';
     $date = date('d-m-y');
     $allowed_ext = array("csv");
     $extension = "csv";
     $total_imported = 0;
     if (in_array($extension, $allowed_ext)) {
          $file_data = fopen($_FILES["employee_file"]["tmp_name"], 'r');
          $header = fgetcsv($file_data);
          $headers = count($header);
          if ($headers < 8) {
               array_push($error, "Invalid file format, must be in csv format (Comma delimited) or incomplete headers(at least 20 rows of data required total: $headers)");
          } else {
               while ($row = fgetcsv($file_data)) {
                    $userid = $admission_no = $matric_no = mysqli_real_escape_string($con, $row[0]);
                    $lname = mysqli_real_escape_string($con, $row[1]);
                    $fname = mysqli_real_escape_string($con, $row[2]);
                    $mname = mysqli_real_escape_string($con, $row[3]);
                    $gender = mysqli_real_escape_string($con, $row[4]);
                    $dob = mysqli_real_escape_string($con, $row[5]);
                    $g_x = strtoupper($gender);
                    if ($g_x == "M") {
                         $gender = "male";
                    } elseif ($g_x == "F") {
                         $gender = "female";
                    } else {
                         $gender = strtolower($gender);
                    }
                    $class = trim(mysqli_real_escape_string($con, $row[6]));
                    $arm = mysqli_real_escape_string($con, $row[7]);



                    // if ($auth->countall3('class', 'class', $class) == 1) {
                    //      $class = $auth->select14('sn', 'class', 'class', $class);
                    // } else {
                    //      $sqlstr = "SELECT sn FROM class WHERE class LIKE '%$class%' LIMIT 1";
                    //      $stmt = $conn->prepare($sqlstr);
                    //      $stmt->execute();
                    //      $result = $stmt->get_result();
                    //      $dfound = $result->num_rows;
                    //      if ($dfound == 1) {
                    //           $drow = $result->fetch_assoc();
                    //           $class = $drow['sn'];
                    //      } else {
                    //           $class = 0;
                    //      }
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




                    $batch = mysqli_real_escape_string($con, $row[8]);
                    // $password = strtoupper($lname);
                    $password = 'password12345';
                    $password2 = password_hash($password, PASSWORD_DEFAULT);
                    $userid2 = md5($userid);
                    $admission = $admission_no;
                    $type = "student";
                    $date = date("d-m-y");
                    $verify = mysqli_query($con, "SELECT sn FROM students where admission_no = '$admission'");
                    $num = mysqli_num_rows($verify);
                    if ($num > 0) {
                         array_push($error, "$admission already exist");
                    } else {
                         $sql2 = mysqli_query(
                              $con,
                              "INSERT INTO students(
												fname,
												lname,
												mname,
												admission_no,
												gender,
												class,
												arm,
												dob,
												dates,
												batch
												)
						               		 	VALUES(
												'$fname',
												'$lname',
												'$mname',
												'$admission',
												'$gender',
												'$class',
												'$arm',
												'$dob',
												'$date',
												'$batch'
												)"
                         );
                         if (!$sql2) {
                              $err_msg = "An error occured: " . $con->error;
                              array_push($error, $err_msg);
                         } else {
                              $last_id = $con->insert_id;

                              $username2 = md5($last_id);
                              $auth->update5('students', 'username', $username2, 'sn', $last_id);
                              mysqli_query($con, "DELETE FROM users WHERE userid ='$admission'");
                              $sql = mysqli_query($con, "INSERT INTO users(userid,userid2,password2,type,dates)VALUES('$admission','$username2','$password2','$type','$date')");
                              if (!$sql) {
                                   $err_msg = "An error occured: " . $con->error;
                                   array_push($error, $err_msg);
                                   $sql2 = mysqli_query($con, "DELETE FROM students WHERE sn = '$last_id'");
                              } else {
                                   $total_imported++;
                                   $ss_msg = "The student has been added successfully with admission number: $admission";
                                   array_push($success, $ss_msg);
                              }
                         }
                    }
               }
               $details = "$admin_id imported $total_imported students";
               $auth->Log($admin_id, 'admin', 'import_student', $details);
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
