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
          if ($headers < 9) {
               array_push($error, "Invalid file format, must be in csv format (Comma delimited) or incomplete headers(at least 9 rows of data required total: $headers)");
          } else {
               while ($row = fgetcsv($file_data)) {
                    $sid = mysqli_real_escape_string($conn, $row[0]);
                    $fname = mysqli_real_escape_string($conn, $row[1]);
                    $lname = mysqli_real_escape_string($conn, $row[2]);
                    $oname = mysqli_real_escape_string($conn, $row[3]);
                    $email = mysqli_real_escape_string($conn, $row[4]);
                    $gender = mysqli_real_escape_string($conn, $row[5]);
                    $job_description = mysqli_real_escape_string($conn, $row[6]);
                    $password = mysqli_real_escape_string($conn, $row[7]);
                    $dept = mysqli_real_escape_string($conn, $row[8]);

                    if ($sid == "") {
                         $y = substr($fname, 0, 1);
                         $code = $auth->Web('code');
                         $userid = "$y.$lname@$code.com";
                    } else {
                         $userid = $sid;
                    }
                    if($password==""){
                         $password = "Password12345";
                    }
                    $password2 = password_hash($password, PASSWORD_DEFAULT);
                    $userid2 = md5($userid);
                    if (strpos(strtolower($job_description), "teaching") !== false) {
                         $job_description = "Teaching";
                    }
                    $department = 0;
                    $sqlstr = "SELECT sn FROM department WHERE department LIKE '%$dept%'";
                    $stmt = $conn->prepare($sqlstr);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $dfound = $result->num_rows;
                    if ($dfound > 0) {
                         $drow = $result->fetch_assoc();
                         $department = $drow['sn'];
                    }

                    $query3 = "SELECT sn FROM users where userid = '$userid'";
                    $retval = mysqli_query($conn, $query3);
                    $num = mysqli_num_rows($retval);
                    if ($num > 0) {
                         array_push($error, "$userid already exist");
                    } else {
                         $query2 = "INSERT INTO staff (mname,fname,lname,employee,job_description,department,username) VALUES (?,?,?,?,?,?,?)";
                         $stmt = $conn->prepare( $query2 );
                         $stmt->bind_param("sssssss", $oname, $fname, $lname, $userid, $job_description, $department, $userid2);
                         if($stmt->execute()) {
                              $staff_id = $conn->insert_id;
                              $query = "INSERT INTO users (userid,password2,userid2,type,dates,staff_id) VALUES ('$userid','$password2', '$userid2','staff','$date','$staff_id')";
                              mysqli_query($conn, $query);


                              $total_imported++;
                              $ss_msg = "$fname $lname has been added successfully with staff ID: $userid";
                              array_push($success, $ss_msg);
                         }else{
                              array_push($error, "$userid couldn't be added, please try again");
                         }
                    }
               }
               $uid = $_SESSION['users'];
               $details = "$uid uploaded $total_imported staff(s)";
               $auth->Log($uid, 'admin', 'upload_staff', $details);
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
