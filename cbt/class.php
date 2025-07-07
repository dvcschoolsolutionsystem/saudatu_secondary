<?php
session_start();
include 'conn.php';
//	 check connection
if (mysqli_connect_errno()) {
    printf("Connect failed: %s\n", mysqli_connect_error());
    exit();
}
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
if (isset($_SESSION['etestx'])) {
    $users = $_SESSION['etestx'];
    $type = $_SESSION['type'];

    if ($type == "staff") {
        $users = $_SESSION['etestx'];
        $s1  = mysqli_query($con, "SELECT fname,lname,department FROM staff where username = '$users'");
        $sh1 = mysqli_fetch_array($s1);
        $name1 = $sh1['fname'] . " " . $sh1['lname'];
        $department = $sh1['department'];
    } elseif ($type == "student") {
        $users = $_SESSION['etestx'];
        $s1  = mysqli_query($con, "SELECT * FROM students where username = '$users'");
        $sh1 = mysqli_fetch_array($s1);
        $name1 = $sh1['fname'] . " " . $sh1['lname'];
        $img = $sh1['picture'];
        $class = $sh1['class'];
        $adno = $sh1['admission_no'];
    } elseif ($type == "applicant") {
        $users2 = $_SESSION['etest2'];
        $s2  = mysqli_query($con, "SELECT fname,lname,userid FROM applications where userid = '$users2'");
        $sh2 = mysqli_fetch_array($s2);
        $name1 = $sh2['fname'] . " " . $sh2['lname'];
        $class = $sh2['class'];
        $adno = $sh2['userid'];
    }
} else {
    header("location: ../index.php");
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
            }
        }
    }
    function number_to_word($num = '')
    {
        $num    = (string) ((int) $num);

        if ((int) ($num) && ctype_digit($num)) {
            $words  = array();

            $num    = str_replace(array(',', ' '), '', trim($num));

            $list1  = array(
                '', 'one', 'two', 'three', 'four', 'five', 'six', 'seven',
                'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen',
                'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
            );

            $list2  = array(
                '', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty',
                'seventy', 'eighty', 'ninety', 'hundred'
            );

            $list3  = array(
                '', 'thousand', 'million', 'billion', 'trillion',
                'quadrillion', 'quintillion', 'sextillion', 'septillion',
                'octillion', 'nonillion', 'decillion', 'undecillion',
                'duodecillion', 'tredecillion', 'quattuordecillion',
                'quindecillion', 'sexdecillion', 'septendecillion',
                'octodecillion', 'novemdecillion', 'vigintillion'
            );

            $num_length = strlen($num);
            $levels = (int) (($num_length + 2) / 3);
            $max_length = $levels * 3;
            $num    = substr('00' . $num, -$max_length);
            $num_levels = str_split($num, 3);

            foreach ($num_levels as $num_part) {
                $levels--;
                $hundreds   = (int) ($num_part / 100);
                $hundreds   = ($hundreds ? ' ' . $list1[$hundreds] . ' Hundred' . ($hundreds == 1 ? '' : '') . ' ' : '');
                $tens       = (int) ($num_part % 100);
                $singles    = '';

                if ($tens < 20) {
                    $tens   = ($tens ? ' ' . $list1[$tens] . ' ' : '');
                } else {
                    $tens   = (int) ($tens / 10);
                    $tens   = ' ' . $list2[$tens] . ' ';
                    $singles    = (int) ($num_part % 10);
                    $singles    = ' ' . $list1[$singles] . ' ';
                }
                $words[]    = $hundreds . $tens . $singles . (($levels && (int) ($num_part)) ? ' ' . $list3[$levels] . ' ' : '');
            }

            $commas = count($words);

            if ($commas > 1) {
                $commas = $commas - 1;
            }

            $words  = implode(', ', $words);

            //Some Finishing Touch
            //Replacing multiples of spaces with one space
            $words  = trim(str_replace(' ,', ' ,', trim(ucwords($words))), ', ');
            if ($commas) {
                $words  = str_replace(',', ' ', $words);
            }

            return $words;
        } else if (!((int) $num)) {
            return 'Zero';
        }
        return '';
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
        $client  = @$_SERVER['HTTP_CLIENT_IP'];
        $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
        $remote  = $_SERVER['REMOTE_ADDR'];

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
