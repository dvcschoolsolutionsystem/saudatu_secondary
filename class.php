<?php
session_start();
include 'conn.php';
//	 check connection
if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'dompdf/autoload.inc.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Mpdf\Mpdf;


date_default_timezone_set("Africa/Lagos");
$dateTime = date("M d, Y, H:i:s");
$ymd = date('ymd');
$ym = date('ym');
$date = date("Y-m-d");
$date2 = new DateTime($date);
$week = date('y') . $date2->format("W");
if (isset($_SESSION['users'])) {
    $aid = $_SESSION['users'];
}
if (isset($_SESSION['users2'])) {
    $admin_id = $_SESSION['users2'];
} else {
    header("location:../");
    exit;
}
class Auth
{
    function __construct()
    {
        if (array_key_exists('key', $_POST)) {
            extract($_POST);
            if ($key == "SendResult") {
                $this->SendResult($admission_number);
            } elseif ($key == "LockStdResult") {
                $this->LockStdResult($sn);
            } elseif ($key == "ComputePosition") {
                $this->ComputePosition();
            } elseif ($key == "ComputePromotion") {
                $this->ComputePromotion();
            } elseif ($key == "UpdatePromotion") {
                $this->UpdatePromotion();
            } elseif ($key == "Promotion") {
                $this->Promotion();
            } elseif ($key == "GraduateSeniors") {
                $this->GraduateSeniors();
            } elseif ($key == "UpdateConduct") {
                $this->UpdateConduct();
            } elseif ($key == "MarkAttendance") {
                $this->MarkAttendance();
            }
        }
    }


    function ClassAvrg($subject, $session, $term, $class)
    {
        global $conn;

        $sql = "SELECT student, exam_type, score FROM result WHERE subject='$subject' AND session = '$session' AND term = '$term' AND class = '$class'";
        $result = $conn->query($sql);
        $scores = [];
        while ($row = $result->fetch_assoc()) {
            $student_id = $row['student'];
            $type = strtolower($row['exam_type']);
            $scores[$student_id][$type] = $row['score'];
        }

        // Step 2: Calculate total score for each student and the class average
        $totalScores = [];
        foreach ($scores as $student_id => $types) {
            $ca1 = isset($types['CA1']) ? $types['CA1'] : 0;
            $ca2 = isset($types['CA2']) ? $types['CA2'] : 0;
            $ca3 = isset($types['CA3']) ? $types['CA3'] : 0;
            $ett = isset($types['ett']) ? $types['ett'] : 0;

            $total = (((($ca1 + $ca2 + $ca3) / 3) + $ett) / 2);
            $totalScores[] = $total;
        }

        $classAverage = count($totalScores) > 0 ? array_sum($totalScores) / count($totalScores) : 0;
        return round($classAverage,2);





        // $sql = mysqli_query($conn, "SELECT SUM(score) AS total_scores FROM result WHERE subject='$subject' AND session = '$session' AND term = '$term' ");
        // $row = mysqli_fetch_array($sql);
        // $total_scores = floatval($row['total_scores']);
        // $sql2 = mysqli_query($conn, "SELECT student FROM result WHERE subject='$subject' AND session = '$session' AND term = '$term' GROUP BY student ");
        // $total_students = intval(mysqli_num_rows($sql2));
        // return round($total_scores / $total_students, 2);

    }
    function MarkAttendance()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = [];
        error_reporting(1);

        $sn = 0;
        $report_check = mysqli_query($conn, "SELECT sn FROM daily_report where admission_no = '$admission_no ' and date = '$date'");
        if (mysqli_num_rows($report_check) > 0) {
            $rrow = mysqli_fetch_array($report_check);
            $sn = $rrow['sn'];
            $this->update5('daily_report', $day, $sta, 'sn', $sn);
        } else {

            $s2 = mysqli_query($conn, "SELECT session,current_term FROM calender");
            $sh2 = mysqli_fetch_array($s2);
            $session = $sh2['session'];
            $term = $sh2['current_term'];


            $date_day = date('l', strtotime($date));
            $month = date('F', strtotime($date));
            $year = date('Y', strtotime($date));

            $class = $this->select14('class', 'students', 'admission_no', $admission_no);
            $arm = $this->select14('arm', 'students', 'admission_no', $admission_no);
            $sql = mysqli_query($conn, "INSERT INTO daily_report ($day,admission_no,class,arm,date,day,month,year,session,term) VALUES('$sta','$admission_no','$class','$arm','$date','$date_day','$month','$year','$session','$term')");
            if ($sql) {
                $sn = $conn->insert_id;
            }
        }

    }


    function UpdateConduct()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = [];
        error_reporting(1);

        $check = mysqli_query($conn, "SELECT * From extral_score where student_id = '$student_id' and session = '$session' and term = '$term' and ac_sn = '$skill_sn' ");
        if (mysqli_num_rows($check) > 0) {
            $xx = mysqli_fetch_array($check);
            $sn = $xx['sn'];
            $this->update5('extral_score', 'score', $score, 'sn', $sn);
            echo 1;
        } else {
            $skill = $this->select14('name', 'extra_activity', 'sn', $skill_sn);
            $skill_type = $this->select14('type', 'extra_activity', 'sn', $skill_sn);
            mysqli_query($conn, "INSERT INTO extral_score (ac_sn,student_id,activity,score,session,term,type) 
            VALUES ('$skill_sn','$student_id','$skill','$score','$session','$term','$skill_type') ");
            echo 1;
        }


    }




    function PositionSuffix($number)
    {
        $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
        if ((($number % 100) >= 11) && (($number % 100) <= 13))
            return $number . 'th';
        else
            return $number . $ends[$number % 10];
    }
    function GraduateSeniors()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = array();
        $computed = 0;

        $sql = mysqli_query($conn, "SELECT sn,class FROM class ORDER BY sn DESC LIMIT 1");
        $last_class = mysqli_fetch_array($sql);
        $senior_class = $last_class['sn'];
        $senior_class_name = $last_class['class'];



        $request1 = mysqli_query($conn, "SELECT sn,admission_no FROM students where class = '$senior_class'");
        if (mysqli_num_rows($request1) > 0) {
            while ($request2 = mysqli_fetch_array($request1)) {
                $sn = $request2['sn'];
                $admission_no = $request2['admission_no'];


                if ($this->countall7('result', 'session', $session, 'class', $senior_class, 'student', $admission_no) > 0) {
                    mysqli_query($conn, "INSERT into  graduated SELECT * from students  where  sn = '$sn' ");
                    mysqli_query($conn, "DELETE FROM students where sn = '$sn' ");
                    $computed++;
                }
            }
            $status = "success";
            $message = "Operation successful, $computed $senior_class_name students has been marked as graduated";
            $data_arr['location'] = "reload";
        } else {
            $message = "No $senior_class_name student found";
        }

        echo json_encode(array(
            "status" => $status,
            "message" => $message,
            "data" => $data_arr,
        ));
    }
    function Promotion()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = array();
        if (empty($session)) {
            $message = "session is required";
        } else {
            $computed = 0;
            $request1 = mysqli_query($conn, "SELECT student,class,sn FROM status where status = 'promoted' AND session = '$session' AND moved = 0");
            if (mysqli_num_rows($request1) > 0) {
                while ($request2 = mysqli_fetch_array($request1)) {
                    $student = $request2['student'];
                    $old_class = $request2['class'];
                    $sn = $request2['sn'];
                    $sql = mysqli_query($conn, "SELECT sn FROM class WHERE sn > $old_class AND type !='special' ORDER BY sn LIMIT 1");
                    if (mysqli_num_rows($sql) > 0) {
                        $row = mysqli_fetch_array($sql);
                        $to = $row["sn"];
                        mysqli_query($conn, "UPDATE students SET class = '$to' where admission_no = '$student' ");
                        mysqli_query($conn, "UPDATE status SET moved = 1 where sn = '$sn' ");
                        $computed++;
                    }
                }
                $status = "success";
                $message = "Operation successful, $computed students promoted to next class";
                $data_arr['location'] = "reload";
            } else {
                $message = "All students eligible for promotion has been promoted to next class already.";
            }
        }

        echo json_encode(array(
            "status" => $status,
            "message" => $message,
            "data" => $data_arr,
        ));
    }
    function UpdatePromotion()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = array();
        if (empty($sn)) {
            $message = "Student is required";
        } elseif (empty($new_status)) {
            $message = "Student is required";
        } else {
            $this->update5('status', 'status', $new_status, 'sn', $sn);
            $status = "success";
            $message = "Operation successful";
            $data_arr['location'] = "reload";
        }

        echo json_encode(array(
            "status" => $status,
            "message" => $message,
            "data" => $data_arr,
        ));
    }
    function ComputePromotion()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = array();
        if (empty($session)) {
            $message = "Session is required";
        } elseif (empty($class)) {
            $message = "class is required";
        } else {
            if (isset($_POST['arm'])) {
                $arm = $_POST['arm'];
            } else {
                $arm = '';
            }
            if ($arm == '') {
                $sql = mysqli_query($conn, "SELECT admission_no,class FROM students where class = '$class'");
            } else {
                $sql = mysqli_query($conn, "SELECT admission_no,class FROM students where class = '$class' AND arm = '$arm'");
            }
            $total = mysqli_num_rows($sql);
            if ($total > 0) {
                $computed = $promote = $repeat = 0;
                while ($new_class = mysqli_fetch_array($sql)) {
                    $admission = $new_class['admission_no'];
                    $class = $new_class['class'];
                    $terms = $this->countall5('per', 'admission_no', $admission, 'session', $session);
                    $type = $this->select14('type', 'class', 'sn', $class);
                    if ($terms == 0) {
                        continue;
                    }
                    if ($type == 'special') {
                        continue;
                    }


                    $run2 = mysqli_query($conn, "SELECT SUM(per) AS percent FROM per where admission_no = '$admission' and session = '$session'");
                    $result2 = mysqli_fetch_array($run2);
                    $overall = $result2['percent'];
                    $total_score = $overall / $terms;
                    $total_score = round($total_score, 2);
                    if ($total_score > 40) {
                        $promotion_status = "promoted";
                        $promote++;
                    } else {
                        $promotion_status = "to repeat";
                        $repeat++;
                    }

                    $prom = $this->countall5('status', 'student', $admission, 'session', $session);
                    if ($prom == 0) {
                        mysqli_query($conn, "INSERT INTO status (student,status,class,session,overall)VALUES('$admission','$promotion_status','$class','$session','$total_score')");
                    } else {
                        mysqli_query($conn, "UPDATE status SET status='$promotion_status', class='$class', overall='$total_score' WHERE student = '$admission' AND session = '$session'");
                    }
                    $computed++;
                }
                $status = "success";
                $message = "Operation successful, $computed student(s) promotion computed, $promote to promote, $repeat to repeat";
                $data_arr['location'] = "reload";
            } else {
                $message = "No student found in the selected class";
                if ($arm != '') {
                    $message .= " and arm";
                }
            }
        }

        echo json_encode(array(
            "status" => $status,
            "message" => $message,
            "data" => $data_arr,
        ));
    }
    function ComputePosition()
    {
        global $conn;
        extract($_POST);
        $status = $message = "error";
        $data_arr = array();
        if (empty($session)) {
            $message = "Session is required";
        } elseif (empty($term)) {
            $message = "term is required";
        } elseif (empty($class)) {
            $message = "class is required";
        } else {
            $return2 = $session;
            $return1 = $term;
            if (isset($_POST['arm'])) {
                $arm = $_POST['arm'];
            } else {
                $arm = '';
            }
            if ($arm == '') {
                $sql = mysqli_query($conn, "SELECT admission_no,class FROM students where class = '$class'");
            } else {
                $sql = mysqli_query($conn, "SELECT admission_no,class FROM students where class = '$class' AND arm = '$arm'");
            }
            $total = mysqli_num_rows($sql);
            if ($total > 0) {
                while ($new_class = mysqli_fetch_array($sql)) {
                    $admission = $new_class['admission_no'];
                    $cla = $new_class['class'];
                    $class1 = $this->select14('type', 'class', 'sn', $cla);
                    $total_mark_score = 0;
                    $run2 = mysqli_query($conn, "SELECT SUM(score) AS ca1total FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'CA1' ");
                    $result2 = mysqli_fetch_array($run2);
                    $ca1t1 = $result2['ca1total'];

                    $run3 = mysqli_query($conn, "SELECT SUM(score) AS ca2total FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'CA2' ");
                    $result3 = mysqli_fetch_array($run3);
                    $ca2t2 = $result3['ca2total'];

                    $run4 = mysqli_query($conn, "SELECT SUM(score) AS etttotal FROM result where student = '$admission' and session = '$return2' and term = '$return1' and exam_type = 'ett' ");
                    $result4 = mysqli_fetch_array($run4);
                    $ett = $result4['etttotal'];

                    $last = 0;
                    $net_total = $last + $ett + $ca2t2 + $ca1t1;
                    if ($last == 0) {
                        $final_total = $net_total;
                    } else {
                        $final_total = $net_total / 2;
                    }

                    $total_mark_score = $final_total;
                    $sub = mysqli_query($conn, "SELECT participant from subject where participant = '$class1' and type = 'compulsory'");
                    $number_of_c_subjects = mysqli_num_rows($sub);

                    $el_show = mysqli_query($conn, "SELECT student_id FROM elective_subject where student_id = '$admission' and session = '$return2' ");
                    $number_of_e_subjects = mysqli_num_rows($el_show);

                    $total_subjects = $number_of_e_subjects + $number_of_c_subjects;
                    $total_mark = $total_subjects * 100;
                    $percentage = ($total_mark_score / $total_mark) * 100;

                    $pos_check = mysqli_query($conn, "SELECT sn FROM per where admission_no = '$admission' and session = '$return2' and term = '$return1'");
                    if (mysqli_num_rows($pos_check) > 0) {
                        //echo "record already exist";
                        mysqli_query($conn, "UPDATE per set per = '$percentage',arm = '$arm' where admission_no = '$admission' and session = '$return2' and term = '$return1' ");
                    } else {
                        mysqli_query($conn, "INSERT into per (per,admission_no,session,term,class,arm) VALUES ('$percentage','$admission','$return2','$return1','$cla','$arm' ) ");
                    }
                }
                $computed = 0;
                $rank = mysqli_query($conn, "SELECT admission_no,per, FIND_IN_SET( per, (SELECT GROUP_CONCAT( per  ORDER BY per DESC ) FROM per   where class = '$cla' and session = '$return2' and term = '$return1'  ) ) AS position FROM per where class = '$cla' and session = '$return2' and term = '$return1'");
                if (mysqli_num_rows($rank) > 0) {
                    while ($rank2 = mysqli_fetch_array($rank)) {
                        $computed++;
                        $rank3 = $rank2['position'];
                        $sd = $rank2['admission_no'];
                        $or = $this->PositionSuffix($rank3);
                        mysqli_query($conn, "UPDATE per set position = '$or'  where admission_no = '$sd' and class = '$cla' and session = '$return2' and term = '$return1'");
                        // ob_end_clean();
                    }
                }
                $status = "success";
                $message = "Operation successful, $computed student(s) position computed";
                $data_arr['location'] = "reload";
            } else {
                $message = "No student found in the selected class ";
                if ($arm != '') {
                    $message .= " and arm";
                }
            }
        }

        echo json_encode(array(
            "status" => $status,
            "message" => $message,
            "data" => $data_arr,
        ));
    }
    function LockStdResult($sn)
    {
        global $conn;
        $old = $this->select14('locked', 'result', 'sn', $sn);
        $student = $this->select14('student', 'result', 'sn', $sn);
        $session = $this->select14('session', 'result', 'sn', $sn);
        $term = $this->select14('term', 'result', 'sn', $sn);
        $exam_type = $this->select14('exam_type', 'result', 'sn', $sn);

        $old = $this->select14('locked', 'result', 'sn', $sn);
        $new_locked = 1;
        if ($old == 1) {
            $new_locked = 0;
        }

        $s2 = "UPDATE result SET locked = '$new_locked' WHERE student = '$student' AND session = '$session' AND term = '$term' ";
        if ($exam_type == 'assignment_mid_term' || $exam_type == 'note_attendance_mid_term' || $exam_type == 'first_periodic_test_mid_term') {
            $s2 .= " AND (exam_type = 'assignment_mid_term' OR exam_type = 'note_attendance_mid_term' OR exam_type = 'first_periodic_test_mid_term')";
        } else {
            $s2 .= " AND (exam_type = 'CA1' OR exam_type = 'CA2' OR exam_type = 'CA3' OR exam_type = 'ett')";
        }
        mysqli_query($conn, $s2);
    }
    function DP($user, $type)
    {
        global $site_link;
        if ($type == "student") {
            $pic = $this->select14('picture', 'students', 'admission_no', $user);
            if ($pic == "") {
                return "$site_link/student/passport/default.png";
            } else {
                return "$site_link/student/$pic";
            }
        }
    }
    function GetFees($admission_number, $session = "", $term = "")
    {
        global $con;
        if ($session == "") {
            $session = $this->Calender('session');
        }
        if ($term == "") {
            $term = $this->Calender('term');
        }
        $total = $total_paid = 0;
        $class = $this->select14('class', 'students', 'admission_no', $admission_number);

        $fees = array();
        $query = mysqli_query($con, "SELECT * FROM fees");
        while ($fetch2 = mysqli_fetch_array($query)) {
            $type = $fetch2['type'];
            $part = $fetch2['participant'];
            $code = $fetch2['code'];
            $fee_session = $fetch2['session'];
            $fee_term = $fetch2['term'];
            $list = explode(',', $part);
            $hay = array('all', $class, $admission_number);
            if (count(array_intersect($hay, $list)) > 0) {
                $fee_duration = $fetch2['fee_duration'];
                $student_type = $fetch2['student_type'];
                $fee_type = $fetch2['fee_type'];
                $go = 0;
                if ($fee_duration == "onetime" && $fee_session == $session && $fee_term == $term) {
                    $go = 1;
                }
                if ($fee_duration == "session" && $fee_session == $session) {
                    $go = 1;
                }
                if ($fee_duration == "term" && $fee_term == $term) {
                    $go = 1;
                }

                if ($go == 1) {
                    if ($part == $admission_number or $part == "all") {
                        array_push($fees, $code);
                    }
                }
            }
        }
        return $fees;
    }

    // School with boarding
    // function GetFees2($admission_number, $session = "", $term = "")
    // {
    //     global $con;
    //     if ($session == "") {
    //         $session = $this->Calender('session');
    //     }
    //     if ($term == "") {
    //         $term = $this->Calender('term');
    //     }
    //     $total = $total_paid = 0;
    //     $class = $this->select14('class', 'students', 'admission_no', $admission_number);
    //     $day_board = $this->select14('day_board', 'students', 'admission_no', $admission_number);
    //     $new_returning = $this->select14('new_returning', 'students', 'admission_no', $admission_number);

    //     $fees = array();
    //     $query = mysqli_query($con, "SELECT * FROM fees");
    //     while ($fetch2 = mysqli_fetch_array($query)) {
    //         $type = $fetch2['type'];
    //         $part = $fetch2['participant'];
    //         $code = $fetch2['code'];
    //         $fee_session = $fetch2['session'];
    //         $fee_term = $fetch2['term'];
    //         $list = explode(',', $part);
    //         $hay = array('all', $class, $admission_number, $day_board);
    //         if (count(array_intersect($hay, $list)) > 0) {
    //             $fee_duration = $fetch2['fee_duration'];
    //             $student_type = $fetch2['student_type'];
    //             $fee_type = $fetch2['fee_type'];
    //             $go = 0;
    //             if ($fee_duration == "onetime" && $fee_session == $session && $fee_term == $term) {
    //                 $go = 1;
    //             }
    //             if ($fee_duration == "session" && $fee_session == $session) {
    //                 $go = 1;
    //             }
    //             if ($fee_duration == "term" && $fee_term == $term) {
    //                 $go = 1;
    //             }

    //             if ($go == 1) {
    //                 if ($part == $admission_number or $part == "all") {
    //                     array_push($fees, $code);
    //                 } else {
    //                     if ($type == "class" && $student_type == $new_returning) {
    //                         array_push($fees, $code);
    //                     } elseif ($type == $day_board && $student_type == $new_returning) {
    //                         array_push($fees, $code);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    //     return $fees;
    // }
    function states()
    {
        global $conn;
        $all = array(
            "Abia" => array(
                "Aba North",
                "Aba South",
                "Arochukwu",
                "Bende",
                "Ikwuano",
                "Isiala-Ngwa North",
                "Isiala-Ngwa South",
                "Isuikwato",
                "Obingwa",
                "Ohafia",
                "Osisioma",
                "Ugwunagbo",
                "Ukwa East",
                "Ukwa West",
                "Umuahia North",
                "Umuahia South",
                "Umu-Nnochi"
            ),
            "Adamawa" => array(
                "Demsa",
                "Fufore",
                "Ganaye",
                "Gireri",
                "Gombi",
                "Guyuk",
                "Hong",
                "Jada",
                "Lamurde",
                "Madagali",
                "Maiha",
                "Mayo-Belwa",
                "Michika",
                "Mubi North",
                "Mubi South",
                "Numan",
                "Shelleng",
                "Song",
                "Toungo",
                "Yola North",
                "Yola South"
            ),
            "Akwa-Ibom" => array(
                "Abak",
                "Eastern Obolo",
                "Eket",
                "Esit Eket",
                "Essien Udim",
                "Etim Ekpo",
                "Etinan",
                "Ibeno",
                "Ibesikpo Asutan",
                "Ibiono Ibom",
                "Ika",
                "Ikono",
                "Ikot Abasi",
                "Ikot Ekpene",
                "Ini",
                "Itu",
                "Mbo",
                "Mkpat Enin",
                "Nsit Atai",
                "Nsit Ibom",
                "Nsit Ubium",
                "Obot Akara",
                "Okobo",
                "Onna",
                "Oron",
                "Oruk Anam",
                "Udung Uko",
                "Ukanafun",
                "Uruan",
                "Urue-Offong/Oruko",
                "Uyo"
            ),
            "Anambra" => array(
                "Aguata",
                "Anambra East",
                "Anambra West",
                "Anaocha",
                "Awka North",
                "Awka South",
                "Ayamelum",
                "Dunukofia",
                "Ekwusigo",
                "Idemili North",
                "Idemili south",
                "Ihiala",
                "Njikoka",
                "Nnewi North",
                "Nnewi South",
                "Ogbaru",
                "Onitsha North",
                "Onitsha South",
                "Orumba North",
                "Orumba South",
                "Oyi"
            ),
            "Bauchi" => array(
                "Alkaleri",
                "Bauchi",
                "Bogoro",
                "Damban",
                "Darazo",
                "Dass",
                "Ganjuwa",
                "Giade",
                "Itas/Gadau",
                "Jamaare",
                "Katagum",
                "Kirfi",
                "Misau",
                "Ningi",
                "Shira",
                "Tafawa-Balewa",
                "Toro",
                "Warji",
                "Zaki"
            ),
            "Bayelsa" => array(
                "Brass",
                "Ekeremor",
                "Kolokuma/Opokuma",
                "Nembe\tOgbia",
                "Sagbama",
                "Southern Jaw",
                "Yenegoa"
            ),
            "Benue" => array(
                "Ado",
                "Agatu",
                "Apa",
                "Buruku",
                "Gboko",
                "Guma",
                "Gwer East",
                "Gwer West",
                "Katsina-Ala",
                "Konshisha",
                "Kwande",
                "Logo",
                "Makurdi",
                "Obi",
                "Ogbadibo",
                "Oju",
                "Okpokwu",
                "Ohimini",
                "Oturkpo",
                "Tarka",
                "Ukum",
                "Ushongo",
                "Vandeikya"
            ),
            "Borno" => array(
                "Abadam",
                "Askira/Uba",
                "Bama",
                "Bayo",
                "Biu",
                "Chibok",
                "Damboa",
                "Dikwa",
                "Gubio",
                "Guzamala",
                "Gwoza",
                "Hawul",
                "Jere",
                "Kaga",
                "Kala/Balge",
                "Konduga",
                "Kukawa",
                "Kwaya Kusar",
                "Mafa",
                "Magumeri",
                "Maiduguri",
                "Marte",
                "Mobbar",
                "Monguno",
                "Ngala",
                "Nganzai",
                "Shani"
            ),
            "Cross-River" => array(
                "Akpabuyo",
                "Odukpani",
                "Akamkpa",
                "Biase",
                "Abi",
                "Ikom",
                "Yarkur",
                "Odubra",
                "Boki",
                "Ogoja",
                "Yala",
                "Obanliku",
                "Obudu",
                "Calabar South",
                "Etung",
                "Bekwara",
                "Bakassi",
                "Calabar Municipality"
            ),
            "Delta" => array(
                "Oshimili",
                "Aniocha",
                "Aniocha South",
                "Ika South",
                "Ika North-East",
                "Ndokwa West",
                "Ndokwa East",
                "Isoko south",
                "Isoko North",
                "Bomadi",
                "Burutu",
                "Ughelli South",
                "Ughelli North",
                "Ethiope West",
                "Ethiope East",
                "Sapele",
                "Okpe",
                "Warri North",
                "Warri South",
                "Uvwie",
                "Udu",
                "Warri Central",
                "Ukwani",
                "Oshimili North",
                "Patani"
            ),
            "Ebonyi" => array(
                "Abakaliki",
                "Afikpo South",
                "Afikpo North",
                "Onicha",
                "Ohaozara",
                "Ishielu",
                "lkwo",
                "Ezza",
                "Ezza South",
                "Ohaukwu",
                "Ebonyi",
                "Ivo"
            ),
            "Edo" => array(
                "Esan North-East",
                "Esan Central",
                "Esan West",
                "Egor",
                "Ukpoba Central",
                "Etsako Central",
                "Igueben",
                "Oredo",
                "Ovia SouthWest",
                "Ovia South-East",
                "Orhionwon",
                "Uhunmwonde",
                "Etsako East",
                "Esan South-East"
            ),
            "Ekiti" => array(
                "Ado",
                "Ekiti-East",
                "Ekiti-West",
                "Emure/Ise/Orun",
                "Ekiti South-West",
                "Ikare",
                "Irepodun",
                "Ijero",
                "Ido/Osi",
                "Oye",
                "Ikole",
                "Moba",
                "Gbonyin",
                "Efon",
                "Ise/Orun",
                "Ilejemeje"
            ),
            "Enugu" => array(
                "Enugu South",
                "Igbo-Eze South",
                "Enugu North",
                "Nkanu",
                "Udi Agwu",
                "Oji-River",
                "Ezeagu",
                "IgboEze North",
                "Isi-Uzo",
                "Nsukka",
                "Igbo-Ekiti",
                "Uzo-Uwani",
                "Enugu East",
                "Aninri",
                "Nkanu East",
                "Udenu"
            ),
            "Gombe" => array(
                "Akko",
                "Balanga",
                "Billiri",
                "Dukku",
                "Kaltungo",
                "Kwami",
                "Shomgom",
                "Funakaye",
                "Gombe",
                "Nafada/Bajoga",
                "Yamaltu/Delta"
            ),
            "Imo" => array(
                "Aboh-Mbaise",
                "Ahiazu-Mbaise",
                "Ehime-Mbano",
                "Ezinihitte",
                "Ideato North",
                "Ideato South",
                "Ihitte/Uboma",
                "Ikeduru",
                "Isiala Mbano",
                "Isu",
                "Mbaitoli",
                "Ngor-Okpala",
                "Njaba",
                "Nwangele",
                "Nkwerre",
                "Obowo",
                "Oguta",
                "Ohaji/Egbema",
                "Okigwe",
                "Orlu",
                "Orsu",
                "Oru East",
                "Oru West",
                "Owerri-Municipal",
                "Owerri North",
                "Owerri West"
            ),
            "Jigawa" => array(
                "Auyo",
                "Babura",
                "Birni Kudu",
                "Biriniwa",
                "Buji",
                "Dutse",
                "Gagarawa",
                "Garki",
                "Gumel",
                "Guri",
                "Gwaram",
                "Gwiwa",
                "Hadejia",
                "Jahun",
                "Kafin Hausa",
                "Kaugama Kazaure",
                "Kiri Kasamma",
                "Kiyawa",
                "Maigatari",
                "Malam Madori",
                "Miga",
                "Ringim",
                "Roni",
                "Sule-Tankarkar",
                "Taura",
                "Yankwashi"
            ),
            "Kaduna" => array(
                "Birni-Gwari",
                "Chikun",
                "Giwa",
                "Igabi",
                "Ikara",
                "Jaba",
                "Jemaa",
                "Kachia",
                "Kaduna North",
                "Kaduna South",
                "Kagarko",
                "Kajuru",
                "Kaura",
                "Kauru",
                "Kubau",
                "Kudan",
                "Lere",
                "Makarfi",
                "Sabon-Gari",
                "Sanga",
                "Soba",
                "Zango-Kataf",
                "Zaria"
            ),
            "Kano" => array(
                "Ajingi",
                "Albasu",
                "Bagwai",
                "Bebeji",
                "Bichi",
                "Bunkure",
                "Dala",
                "Dambatta",
                "Dawakin Kudu",
                "Dawakin Tofa",
                "Doguwa",
                "Fagge",
                "Gabasawa",
                "Garko",
                "Garum",
                "Mallam",
                "Gaya",
                "Gezawa",
                "Gwale",
                "Gwarzo",
                "Kabo",
                "Kano Municipal",
                "Karaye",
                "Kibiya",
                "Kiru",
                "kumbotso",
                "Kunchi",
                "Kura",
                "Madobi",
                "Makoda",
                "Minjibir",
                "Nasarawa",
                "Rano",
                "Rimin Gado",
                "Rogo",
                "Shanono",
                "Sumaila",
                "Takali",
                "Tarauni",
                "Tofa",
                "Tsanyawa",
                "Tudun Wada",
                "Ungogo",
                "Warawa",
                "Wudil"
            ),
            "Katsina" => array(
                "Bakori",
                "Batagarawa",
                "Batsari",
                "Baure",
                "Bindawa",
                "Charanchi",
                "Dandume",
                "Danja",
                "Dan Musa",
                "Daura",
                "Dutsi",
                "Dutsin-Ma",
                "Faskari",
                "Funtua",
                "Ingawa",
                "Jibia",
                "Kafur",
                "Kaita",
                "Kankara",
                "Kankia",
                "Katsina",
                "Kurfi",
                "Kusada",
                "MaiAdua",
                "Malumfashi",
                "Mani",
                "Mashi",
                "Matazuu",
                "Musawa",
                "Rimi",
                "Sabuwa",
                "Safana",
                "Sandamu",
                "Zango"
            ),
            "Kebbi" => array(
                "Aleiro",
                "Arewa-Dandi",
                "Argungu",
                "Augie",
                "Bagudo",
                "Birnin Kebbi",
                "Bunza",
                "Dandi",
                "Fakai",
                "Gwandu",
                "Jega",
                "Kalgo",
                "Koko/Besse",
                "Maiyama",
                "Ngaski",
                "Sakaba",
                "Shanga",
                "Suru",
                "Wasagu/Danko",
                "Yauri",
                "Zuru"
            ),
            "Kogi" => array(
                "Adavi",
                "Ajaokuta",
                "Ankpa",
                "Bassa",
                "Dekina",
                "Ibaji",
                "Idah",
                "Igalamela-Odolu",
                "Ijumu",
                "Kabba/Bunu",
                "Kogi",
                "Lokoja",
                "Mopa-Muro",
                "Ofu",
                "Ogori/Mangongo",
                "Okehi",
                "Okene",
                "Olamabolo",
                "Omala",
                "Yagba East",
                "Yagba West"
            ),
            "Kwara" => array(
                "Asa",
                "Baruten",
                "Edu",
                "Ekiti",
                "Ifelodun",
                "Ilorin East",
                "Ilorin West",
                "Irepodun",
                "Isin",
                "Kaiama",
                "Moro",
                "Offa",
                "Oke-Ero",
                "Oyun",
                "Pategi"
            ),
            "Lagos" => array(
                "Agege",
                "Ajeromi-Ifelodun",
                "Alimosho",
                "Amuwo-Odofin",
                "Apapa",
                "Badagry",
                "Epe",
                "Eti-Osa",
                "Ibeju/Lekki",
                "Ifako-Ijaye",
                "Ikeja",
                "Ikorodu",
                "Kosofe",
                "Lagos Island",
                "Lagos Mainland",
                "Mushin",
                "Ojo",
                "Oshodi-Isolo",
                "Shomolu",
                "Surulere"
            ),
            "Nasarawa" => array(
                "Akwanga",
                "Awe",
                "Doma",
                "Karu",
                "Keana",
                "Keffi",
                "Kokona",
                "Lafia",
                "Nasarawa",
                "Nasarawa-Eggon",
                "Obi",
                "Toto",
                "Wamba"
            ),
            "Niger" => array(
                "Agaie",
                "Agwara",
                "Bida",
                "Borgu",
                "Bosso",
                "Chanchaga",
                "Edati",
                "Gbako",
                "Gurara",
                "Katcha",
                "Kontagora",
                "Lapai",
                "Lavun",
                "Magama",
                "Mariga",
                "Mashegu",
                "Mokwa",
                "Muya",
                "Pailoro",
                "Rafi",
                "Rijau",
                "Shiroro",
                "Suleja",
                "Tafa",
                "Wushishi"
            ),
            "Ogun" => array(
                "Abeokuta North",
                "Abeokuta South",
                "Ado-Odo/Ota",
                "Egbado North",
                "Egbado South",
                "Ewekoro",
                "Ifo",
                "Ijebu East",
                "Ijebu North",
                "Ijebu North East",
                "Ijebu Ode",
                "Ikenne",
                "Imeko-Afon",
                "Ipokia",
                "Obafemi-Owode",
                "Ogun Waterside",
                "Odeda",
                "Odogbolu",
                "Remo North",
                "Shagamu"
            ),
            "Ondo" => array(
                "Akoko North East",
                "Akoko North West",
                "Akoko South Akure East",
                "Akoko South West",
                "Akure North",
                "Akure South",
                "Ese-Odo",
                "Idanre",
                "Ifedore",
                "Ilaje",
                "Ile-Oluji",
                "Okeigbo",
                "Irele",
                "Odigbo",
                "Okitipupa",
                "Ondo East",
                "Ondo West",
                "Ose",
                "Owo"
            ),
            "Osun" => array(
                "Aiyedade",
                "Aiyedire",
                "Atakumosa East",
                "Atakumosa West",
                "Boluwaduro",
                "Boripe",
                "Ede North",
                "Ede South",
                "Egbedore",
                "Ejigbo",
                "Ife Central",
                "Ife East",
                "Ife North",
                "Ife South",
                "Ifedayo",
                "Ifelodun",
                "Ila",
                "Ilesha East",
                "Ilesha West",
                "Irepodun",
                "Irewole",
                "Isokan",
                "Iwo",
                "Obokun",
                "Odo-Otin",
                "Ola-Oluwa",
                "Olorunda",
                "Oriade",
                "Orolu",
                "Osogbo"
            ),
            "Oyo" => array(
                "Afijio",
                "Akinyele",
                "Atiba",
                "Atigbo",
                "Egbeda",
                "IbadanCentral",
                "Ibadan North",
                "Ibadan North West",
                "Ibadan South East",
                "Ibadan South West",
                "Ibarapa Central",
                "Ibarapa East",
                "Ibarapa North",
                "Ido",
                "Irepo",
                "Iseyin",
                "Itesiwaju",
                "Iwajowa",
                "Kajola",
                "Lagelu Ogbomosho North",
                "Ogbmosho South",
                "Ogo Oluwa",
                "Olorunsogo",
                "Oluyole",
                "Ona-Ara",
                "Orelope",
                "Ori Ire",
                "Oyo East",
                "Oyo West",
                "Saki East",
                "Saki West",
                "Surulere"
            ),
            "Plateau" => array(
                "Barikin Ladi",
                "Bassa",
                "Bokkos",
                "Jos East",
                "Jos North",
                "Jos South",
                "Kanam",
                "Kanke",
                "Langtang North",
                "Langtang South",
                "Mangu",
                "Mikang",
                "Pankshin",
                "Quaan Pan",
                "Riyom",
                "Shendam",
                "Wase"
            ),
            "Rivers" => array(
                "Abua/Odual",
                "Ahoada East",
                "Ahoada West",
                "Akuku Toru",
                "Andoni",
                "Asari-Toru",
                "Bonny",
                "Degema",
                "Emohua",
                "Eleme",
                "Etche",
                "Gokana",
                "Ikwerre",
                "Khana",
                "Obia/Akpor",
                "Ogba/Egbema/Ndoni",
                "Ogu/Bolo",
                "Okrika",
                "Omumma",
                "Opobo/Nkoro",
                "Oyigbo",
                "Port-Harcourt",
                "Tai"
            ),
            "Sokoto" => array(
                "Binji",
                "Bodinga",
                "Dange-shnsi",
                "Gada",
                "Goronyo",
                "Gudu",
                "Gawabawa",
                "Illela",
                "Isa",
                "Kware",
                "kebbe",
                "Rabah",
                "Sabon birni",
                "Shagari",
                "Silame",
                "Sokoto North",
                "Sokoto South",
                "Tambuwal",
                "Tungaza",
                "Tureta",
                "Wamako",
                "Wurno",
                "Yabo"
            ),
            "Taraba" => array(
                "Ardo-kola",
                "Bali",
                "Donga",
                "Gashaka",
                "Cassol",
                "Ibi",
                "Jalingo",
                "Karin-Lamido",
                "Kurmi",
                "Lau",
                "Sardauna",
                "Takum",
                "Ussa",
                "Wukari",
                "Yorro",
                "Zing"
            ),
            "Yobe" => array(
                "Bade",
                "Bursari",
                "Damaturu",
                "Fika",
                "Fune",
                "Geidam",
                "Gujba",
                "Gulani",
                "Jakusko",
                "Karasuwa",
                "Karawa",
                "Machina",
                "Nangere",
                "Nguru Potiskum",
                "Tarmua",
                "Yunusari",
                "Yusufari"
            ),
            "Zamfara" => array(
                "Anka",
                "Bakura",
                "Birnin Magaji",
                "Bukkuyum",
                "Bungudu",
                "Gummi",
                "Gusau",
                "Kaura",
                "Namoda",
                "Maradun",
                "Maru",
                "Shinkafi",
                "Talata Mafara",
                "Tsafe",
                "Zurmi"
            ),
        );
        foreach ($all as $state => $lga) {
            if ($this->countall3('states', 'state', $state) == 0) {
                $lga = json_encode($lga);
                mysqli_query($conn, "INSERT INTO states (state,lga) VALUES ('$state','$lga')");
            }
        }
    }
    function number_to_word($num = '')
    {
        $num = (string) ((int) $num);

        if ((int) ($num) && ctype_digit($num)) {
            $words = array();

            $num = str_replace(array(',', ' '), '', trim($num));

            $list1 = array(
                '',
                'one',
                'two',
                'three',
                'four',
                'five',
                'six',
                'seven',
                'eight',
                'nine',
                'ten',
                'eleven',
                'twelve',
                'thirteen',
                'fourteen',
                'fifteen',
                'sixteen',
                'seventeen',
                'eighteen',
                'nineteen'
            );

            $list2 = array(
                '',
                'ten',
                'twenty',
                'thirty',
                'forty',
                'fifty',
                'sixty',
                'seventy',
                'eighty',
                'ninety',
                'hundred'
            );

            $list3 = array(
                '',
                'thousand',
                'million',
                'billion',
                'trillion',
                'quadrillion',
                'quintillion',
                'sextillion',
                'septillion',
                'octillion',
                'nonillion',
                'decillion',
                'undecillion',
                'duodecillion',
                'tredecillion',
                'quattuordecillion',
                'quindecillion',
                'sexdecillion',
                'septendecillion',
                'octodecillion',
                'novemdecillion',
                'vigintillion'
            );

            $num_length = strlen($num);
            $levels = (int) (($num_length + 2) / 3);
            $max_length = $levels * 3;
            $num = substr('00' . $num, -$max_length);
            $num_levels = str_split($num, 3);

            foreach ($num_levels as $num_part) {
                $levels--;
                $hundreds = (int) ($num_part / 100);
                $hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ($hundreds == 1 ? '' : '') . ' ' : '');
                $tens = (int) ($num_part % 100);
                $singles = '';

                if ($tens < 20) {
                    $tens = ($tens ? ' ' . $list1[$tens] . ' ' : '');
                } else {
                    $tens = (int) ($tens / 10);
                    $tens = ' ' . $list2[$tens] . ' ';
                    $singles = (int) ($num_part % 10);
                    $singles = ' ' . $list1[$singles] . ' ';
                }
                $words[] = $hundreds . $tens . $singles . (($levels && (int) ($num_part)) ? ' ' . $list3[$levels] . ' ' : '');
            }

            $commas = count($words);

            if ($commas > 1) {
                $commas = $commas - 1;
            }

            $words = implode(', ', $words);

            //Some Finishing Touch
            //Replacing multiples of spaces with one space
            $words = trim(str_replace(' ,', ' ,', trim(ucwords($words))), ', ');
            if ($commas) {
                $words = str_replace(',', ' ', $words);
            }

            return $words;
        } else if (!((int) $num)) {
            return 'Zero';
        }
        return '';
    }
    function CA($sub, $std, $session, $term, $type)
    {
        global $con;

        $msquery2 = mysqli_query($con, "SELECT score FROM result where student = '$std' and subject = '$sub'  and session = '$session' and term = '$term' and exam_type ='$type'");
        if (mysqli_num_rows($msquery2) > 0) {
            $sh5 = mysqli_fetch_array($msquery2);
            $x = $sh5['score'];
            if ($x == "") {
                $x = 0;
            }
        } else {
            $x = 0;
        }
        return $x;
    }
    function Grade($score, $class, $exam_type)
    {
        $type = $this->select14('type', 'class', 'sn', $class);
        $color = "#03f";
        if ($exam_type == "total") {
            if ($type == "senior") {
                if ($score >= 90) {
                    $grade = "A1";
                    $grade = "A";
                    $remark = "Outstanding";
                    $remark1 = "A brilliant performance, keep it up.";
                    $remark2 = "An excellent result, keep it up.";
                    $remark3 = "An outstanding performance, keep it up.";
                    $principal_remark = "Exceptional achievement! Your hard work and discipline are commendable. Keep soaring high. Dear parent, thank you for your support—it clearly reflects in this outstanding performance.";
                } elseif ($score >= 80) {
                    $grade = "B2";
                    $grade = "A";
                    $remark = "Excellent";
                    $remark1 = "Good result, you can do better.";
                    $remark2 = "Good result, work harder next time.";
                    $remark3 = "Good result, you can still improve.";
                    $principal_remark = "Fantastic performance! You’re on the right track. With continued effort, even greater success awaits. Parents, let’s continue to encourage and inspire this positive momentum at home.";
                } elseif ($score >= 70) {
                    $grade = "B3";
                    $grade = "B";
                    $remark = "Very Good";
                    $remark1 = "Good result, you can do better.";
                    $remark2 = "Good result, work harder next time.";
                    $remark3 = "Good result, you can still improve.";
                    $principal_remark = "Great job! There’s clear potential here. With a bit more focus, excellence is within reach. Parental support at this stage will go a long way in helping to unlock even greater achievement.";
                } elseif ($score >= 60) {
                    $grade = "C4";
                    $grade = "C";
                    $remark = "Good";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "Good effort! A solid foundation is being laid. Let’s work together—with some extra push from home and school, we can aim higher next term.";
                } elseif ($score >= 50) {
                    $grade = "C5";
                    $grade = "D";
                    $remark = "Pass";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "Room for improvement. This is a critical time to engage more intentionally. Parents, your partnership is key—together, we can identify the gaps and guide your child to better outcomes.";
                } elseif ($score >= 40) {
                    $grade = "C6";
                    $grade = "E";
                    $remark = "Low Pass";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "A wake-up call. Academic progress is below expectations. We strongly encourage the parent’s involvement at this point to help redirect energy, build confidence, and renew commitment to learning.";
                }
                //  elseif ($score >= 45) {
                //     $grade = "D7";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // } elseif ($score >= 40) {
                //     $grade = "E8";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // }
                else {
                    $grade = "F9";
                    $grade = "F";
                    $remark = "Fail/Ungraded";
                    $remark1 = "Poor result, you need to sit up.";
                    $remark2 = "This result is not encouraging, you need to sit up.";
                    $remark3 = "Poor, you need to sit up.";
                    $principal_remark = "Serious concern. The performance calls for urgent intervention. Dear parent, your child needs focused support and encouragement. Let us work together to create a recovery plan and reignite their academic journey.";
                }
            } else {
                // if ($score >= 70) {
                //     $grade = "A";
                //     $remark1 = "A brilliant performance, keep it up.";
                //     $remark2 = "An excellent result, keep it up.";
                //     $remark3 = "An outstanding performance, keep it up.";
                // } elseif ($score >= 60) {
                //     $grade = "B";
                //     $remark1 = "Good result, you can do better.";
                //     $remark2 = "Good result, work harder next time.";
                //     $remark3 = "Good result, you can still improve.";
                // } elseif ($score >= 50) {
                //     $grade = "C";
                //     $remark1 = "A fairly good result, work harder next term.";
                //     $remark2 = "Just fair, try more next term.";
                //     $remark3 = "Fair result, work harder next term.";
                // } elseif ($score >= 40) {
                //     $grade = "D";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // } else {
                //     $grade = "E";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // }


                if ($score >= 90) {
                    $grade = "A1";
                    $grade = "A";
                    $remark = "Outstanding";
                    $remark1 = "A brilliant performance, keep it up.";
                    $remark2 = "An excellent result, keep it up.";
                    $remark3 = "An outstanding performance, keep it up.";
                    $principal_remark = "Exceptional achievement! Your hard work and discipline are commendable. Keep soaring high. Dear parent, thank you for your support—it clearly reflects in this outstanding performance.";
                } elseif ($score >= 80) {
                    $grade = "B2";
                    $grade = "A";
                    $remark = "Excellent";
                    $remark1 = "Good result, you can do better.";
                    $remark2 = "Good result, work harder next time.";
                    $remark3 = "Good result, you can still improve.";
                    $principal_remark = "Fantastic performance! You’re on the right track. With continued effort, even greater success awaits. Parents, let’s continue to encourage and inspire this positive momentum at home.";
                } elseif ($score >= 70) {
                    $grade = "B3";
                    $grade = "B";
                    $remark = "Very Good";
                    $remark1 = "Good result, you can do better.";
                    $remark2 = "Good result, work harder next time.";
                    $remark3 = "Good result, you can still improve.";
                    $principal_remark = "Great job! There’s clear potential here. With a bit more focus, excellence is within reach. Parental support at this stage will go a long way in helping to unlock even greater achievement.";
                } elseif ($score >= 60) {
                    $grade = "C4";
                    $grade = "C";
                    $remark = "Good";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "Good effort! A solid foundation is being laid. Let’s work together—with some extra push from home and school, we can aim higher next term.";
                } elseif ($score >= 50) {
                    $grade = "C5";
                    $grade = "D";
                    $remark = "Pass";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "Room for improvement. This is a critical time to engage more intentionally. Parents, your partnership is key—together, we can identify the gaps and guide your child to better outcomes.";
                } elseif ($score >= 40) {
                    $grade = "C6";
                    $grade = "E";
                    $remark = "Low Pass";
                    $remark1 = "A fairly good result, work harder next term.";
                    $remark2 = "Just fair, try more next term.";
                    $remark3 = "Fair result, work harder next term.";
                    $principal_remark = "A wake-up call. Academic progress is below expectations. We strongly encourage the parent’s involvement at this point to help redirect energy, build confidence, and renew commitment to learning.";
                }
                //  elseif ($score >= 45) {
                //     $grade = "D7";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // } elseif ($score >= 40) {
                //     $grade = "E8";
                //     $remark1 = "Fair result, you need to sit up.";
                //     $remark2 = "Just fair, you need to improve on your performance.";
                //     $remark3 = "Fair, you need to sit up and work harder.";
                // }
                else {
                    $grade = "F9";
                    $grade = "F";
                    $remark = "Fail/Ungraded";
                    $remark1 = "Poor result, you need to sit up.";
                    $remark2 = "This result is not encouraging, you need to sit up.";
                    $remark3 = "Poor, you need to sit up.";
                    $principal_remark = "Serious concern. The performance calls for urgent intervention. Dear parent, your child needs focused support and encouragement. Let us work together to create a recovery plan and reignite their academic journey.";
                }
            }
            $color = "#F5FFEC";
            if ($score >= 70) {
                $color = "#F5FFEC";
            } elseif ($score >= 50) {
                $color = "#FFFAEA";
            } else {
                $color = "#FFF1EC";
            }
        } else {
            $max = $this->select14('max', 'ca', 'code', $exam_type);
            $percentage = ($score / $max) * 100;
            $color = "#F5FFEC";
            $grade = "A";
            $remark1 = "A brilliant performance, keep it up.";
            $remark2 = "An excellent result, keep it up.";
            $remark3 = "An outstanding performance, keep it up.";
            if ($percentage >= 70) {
                $color = "#F5FFEC";
            } elseif ($percentage >= 50) {
                $color = "#FFFAEA";
            } else {
                $color = "#FFF1EC";
                $grade = "F";
                $remark1 = "Poor result, you need to sit up.";
                $remark2 = "This result is not encouraging, you need to sit up.";
                $remark3 = "Poor, you need to sit up.";
            }
            // $half = $max / 2;
            // $grade = "A";
            // $remark1 = "A brilliant performance, keep it up.";
            // $remark2 = "An excellent result, keep it up.";
            // $remark3 = "An outstanding performance, keep it up.";
            // if ($score < $half) {
            //     $color = "#f30";
            //     $grade = "F";
            //     $remark1 = "Poor result, you need to sit up.";
            //     $remark2 = "This result is not encouraging, you need to sit up.";
            //     $remark3 = "Poor, you need to sit up.";
            // }
        }
        // $random_number = rand(1, 3);
        // $x = "remark$random_number";
        // $remark = $$x;
        return [
            "grade" => $grade,
            "color" => $color,
            "remark" => $remark,
            "principal_remark" => $principal_remark,
        ];
    }
    function error($msg)
    {
        return "
        <div class='alert alert-danger'>
			<a href='#' class='close' data-dismiss='alert'>&times;</a>
			$msg
		</div>
        ";
    }
    function success($msg)
    {
        return "
        <div class='alert alert-success'>
			<a href='#' class='close' data-dismiss='alert'>&times;</a>
			$msg
		</div>
        ";
    }

    function SiteLogo()
    {
        global $site_link;
        $logo = $this->Web('logo');
        return "$site_link/$logo";
    }
    function MailBody($mail_name, $data, $type)
    {
        global $site_link;
        $year = date('Y');
        $logo = $this->SiteLogo();
        $name = $this->Web('name');
        $line1 = "<p style='margin-left:15px;'>Dear $mail_name,</p>";
        $msg = "";
        foreach ($data as $det) {
            $msg .= "<p style='margin-left:15px;'>$det</p>";
        }
        // $fb = $this->Web('fb');
        // $twitter = $this->Web('twitter');
        // $linkd = $this->Web('linkd');
        // $instagram = $this->Web('instagram');
        // $socials = "
        // <div style='display: flex;width: 30%;justify-content: space-between;align-items: center;margin-left:13px'>
        //     <a style='width:30%' href='$fb'><img style='width:70%;height:auto;margin:0' src='$site_link/assets/011.png' alt='facebook icon'></a>
        //     <a style='width:30%' href='$twitter'><img style='width:70%;height:auto;margin:0' src='$site_link/assets/012.png' alt='Twitter icon'></a>
        //     <a style='width:30%' href='$linkd'><img style='width:70%;height:auto;margin:0' src='$site_link/assets/013.png' alt='linkedln icon'></a>
        //     <a style='width:30%' href='$instagram'><img style='width:70%;height:auto;margin:0' src='$site_link/assets/051.png' alt='linkedln icon'></a>
        // </div>
        // ";
        $socials = "";
        $body = "
                <style>
                    html,
                    body {
                        margin: 0 auto !important;
                        padding: 0 !important;
                        height: 100% !important;
                        width: 100% !important;
                        font-family: 'Roboto', sans-serif !important;
                        font-size: 14px;
                        margin-bottom: 10px;
                        line-height: 24px;
                        color: #8094ae;
                        font-weight: 400;
                    }

                    * {
                        -ms-text-size-adjust: 100%;
                        -webkit-text-size-adjust: 100%;
                        margin: 0;
                        padding: 0;
                    }

                    a {
                        text-decoration: none;
                    }

                    img {
                        -ms-interpolation-mode: bicubic;
                    }
                </style>
                <div style='width: 100%; background-color: #f5f6fa'>
                    <center>
                        <br><br>
                        <b style='padding: 30px 30px 15px 35px'>
                            <a href='$site_link' target='_blank'><img style='height: 100px'
                                    src='$logo' alt='logo' /></a><br /><br />
                        </b>

                        $line1
                        <p style='margin-left:15px;'>$msg</p>
                        <table style='width:100%;max-width:620px;margin:0 auto;'>
                            <tbody>
                                <tr>
                                    <td style='text-align: center; padding:25px 20px 0;'>
                                        <p style='font-size: 13px;'>Copyright ©$year $name. All rights reserved. <br> </p>

                                        <p style='padding-top: 15px; font-size: 12px;'>This email was sent to you as $type at <a
                                                style='color: #DE1922; text-decoration:none;' href='$site_link'>$name</a>.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                         $socials
                        <br><br>
                    </center>
                </div>
        ";
        return $body;
    }
    function SendResult($admission_number)
    {

        $content = $_POST['content'];
        // $p_email = $_POST['p_email'];
        $p_email = "japhetsoj53@gmail.com";
        $admission_number = $_POST['admission_number'];
        // Generate PDF using Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($content);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdfOutput = $dompdf->output();

        $mail = new PHPMailer;
        $mail->isSMTP();
        $mail->Host = 'mail.sss.mmc.org.ng';
        $mail->SMTPAuth = true;
        $mail->Username = 'result@sss.mmc.org.ng';
        $mail->Password = "'R3sultmail'";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;
        $mail->setFrom('result@sss.mmc.org.ng', 'EXCEL MODEL SECONDARY SCHOOL');
        $mail->addAddress($p_email);
        $mail->Subject = $admission_number . '  Result Sheet';
        $mail->Body = 'Please find attached the student result sheet.';
        $mail->AddStringAttachment($pdfOutput, $admission_number . '.pdf', 'base64', 'application/pdf');

        if ($mail->send()) {
            echo 'Email sent with PDF attachment.';
        } else {
            echo 'Email could not be sent. Error: ' . $mail->ErrorInfo;
        }
    }
    function SendMail($subject, $body, $email)
    {
        $emailFromName = $this->Calender('school_name');
        $emailFrom = $this->Calender('school_email');
        $mail2 = new PHPMailer;
        $mail2->setFrom($emailFrom, $emailFromName);
        $mail2->addAddress($email);
        $mail2->Subject = "$subject";
        $mail2->msgHTML($body);
        $mail2->AltBody = $body;
        if (!$mail2->send()) {
            return "For $email, Mailer Error: " . $mail2->ErrorInfo . "<br>";
        } else {
            return "Message sent! for $email" . "<br>";
        }
        // $mail = new PHPMailer();
        // $mail->isSMTP();
        // $mail->Host = "";
        // $mail->SMTPAuth = true;
        // $mail->SMTPSecure = "tls";
        // $mail->Port = "587";
        // $mail->Username = "";
        // $mail->Password = "";
        // $mail->Subject = $subject;
        // $mail->setFrom('');
        // $mail->FromName = "";
        // $mail->AddReplyTo('');
        // $mail->isHTML(true);

        // $mail->Body = $body;
        // $mail->addAddress("$email");
        // $mail->send();
    }
    function Calender($val)
    {
        global $conn;
        if ($val == "term") {
            $val = "current_term";
        }
        $sqlstr = "SELECT $val FROM calender LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }



    function Calendar($val)
    {
        global $conn;
        if ($val == "term") {
            $val = "current_term";
        }
        $sqlstr = "SELECT $val FROM calender LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }
    function select16($val, $table, $col, $val2, $col2, $val3)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table WHERE $col = '$val2' && $col2 = '$val3' LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }
    function select18($val, $table, $col, $val2, $col2, $val3, $col3, $val4)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table WHERE $col = '$val2' && $col2 = '$val3' && $col3 = '$val4' LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }
    function countall9($table, $col, $val, $col2, $val2, $col3, $val3, $col4, $val4)
    {
        global $conn;
        $sqlstr = "SELECT * FROM $table WHERE $col = '$val' && $col2 = '$val2'&& $col3 = '$val3'&& $col4 = '$val4'";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows;
    }
    function Log($user, $user_type, $action, $details)
    {
        global $conn;
        $ip = $this->getUserIP();
        $date = date("Y-m-d H:i:s");
        $sqlstr = "INSERT INTO logs (user,type,action,details,date,ip) VALUES ('$user','$user_type','$action','$details','$date','$ip')";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
    }

    function getUserIP()
    {
        // Get real visitor IP behind CloudFlare network
        if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
            $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
            $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        }
        $client = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote = $_SERVER['REMOTE_ADDR'];

        if (filter_var($client, FILTER_VALIDATE_IP)) {
            $ip = $client;
        } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
            $ip = $forward;
        } else {
            $ip = $remote;
        }

        return $ip;
    }
    function If_image_exist($src)
    {
        $res = 0;
        if (@getimagesize($src)) {
            $res = 1;
        }
        return $res;
    }

    function getFirstWord($string)
    {
        global $conn, $mid;
        $arr = explode(' ', trim($string));
        return isset($arr[0]) ? $arr[0] : $string;
    }

    function Sms($phone, $message)
    {
        $email = "";
        $password = "";
        $sender_name = "";
        $recipients = $phone;
        $forcednd = "1";
        $data = array("email" => $email, "password" => $password, "message" => $message, "sender_name" => $sender_name, "recipients" => $recipients, "forcednd" => $forcednd);
        $data_string = json_encode($data);
        $ch = curl_init('https://api.bulksmslive.com/v2/app/sms');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Content-Length: ' . strlen($data_string)));
        $result = curl_exec($ch);
        return json_decode($result);
    }


    function countall1($table)
    {
        global $conn;
        $sqlstr = "SELECT * FROM $table";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows;
    }

    function countall3($table, $col, $val)
    {
        global $conn;
        $sqlstr = "SELECT * FROM $table WHERE $col = '$val'";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows;
    }


    function countall5($table, $col, $val, $col2, $val2)
    {
        global $conn;
        $sqlstr = "SELECT * FROM $table WHERE $col = '$val' && $col2 = '$val2'";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows;
    }

    function countall7($table, $col, $val, $col2, $val2, $col3, $val3)
    {
        global $conn;
        $sqlstr = "SELECT * FROM $table WHERE $col = '$val' && $col2 = '$val2'&& $col3 = '$val3'";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows;
    }
    function user($val, $table, $col, $val2)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table WHERE $col = ? ORDER BY id DESC LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->bind_param("s", $val2);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }

    function update5($table, $col, $val, $con, $val2)
    {
        global $conn;
        $sqlstr = "UPDATE $table SET $col = '$val' WHERE $con = '$val2'";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
    }

    function select14($val, $table, $col, $val2)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table WHERE $col = ? LIMIT 1";
        $stmt = $conn->prepare($sqlstr);
        $stmt->bind_param("s", $val2);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }
    function select12($val, $table)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }


    function Web($val)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM det";
        $stmt = $conn->prepare($sqlstr);
        $stmt->execute();
        $result = $stmt->get_result();
        $x = $result->num_rows;
        if ($x > 0) {
            while ($row = $result->fetch_assoc()) {
                $res = $row[$val];
            }
        } else {
            $res = 0;
        }
        return $res;
    }
}
$auth = new Auth;

$day_board_array = array(
    'boarding' => 'Boarding Student',
    'day' => 'Day Student',
);
$new_returning_array = array(
    'returning' => 'Returning Student',
    'new' => 'New Student',
);

$conduct_data_array = [
    "E" => "Excellent",
    "VG" => "Very Good",
    "G" => "Good",
    "AVG" => "Average",
    "BA" => "Below Average",
    "P" => "Poor",
];

$conduct_data_array2 = [
    1 => "E",
    2 => "VG",
    3 => "G",
    4 => "AVG",
    5 => "BA",
    6 => "P",
];