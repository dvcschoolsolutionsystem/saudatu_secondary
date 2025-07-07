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
class Auth
{
    function __construct()
    {
        if (array_key_exists('key', $_POST)) {
            extract($_POST);
            if ($key == "SendResult") {
                $this->SendResult($admission_number);
            } elseif ($key == "UpdateAttendance") {
                $this->UpdateAttendance();
            }
        }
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
    function LogPayment($trx_type, $data, $status, $amount, $user, $paid_sn)
    {
        global $conn, $dateTime;
        mysqli_query($conn, "INSERT INTO pay_log (status,amount,trx_type,data,dateTime,user,paid_sn) VALUES ('$status','$amount','$trx_type','$data','$dateTime','$user','$paid_sn')");
    }
    function UpdateAttendance()
    {
        global $conn, $dateTime;
        extract($_POST);
        $total_updated = 0;
        $status = $message = "error";
        if (isset($hash) && isset($sch) && isset($data)) {
            if ($sch == "HMJ" && $hash == "1234321232121") {
                $data = json_decode($data, true);
                foreach ($data as $arr) {
                    $student = $arr['student'];
                    $marked_time = $arr['date'];
                    $name = $arr['name'];
                    $ymd = trim($arr['ymd']);
                    $class = trim($arr['class']);
                    if ($this->countall5('external_attendance', 'student', $student, 'ymd', $ymd) == 0) {
                        $x = mysqli_query($conn, "INSERT INTO external_attendance (ymd,dateTime,student,class,name,upload_time) VALUES ('$ymd','$marked_time','$student','$class','$name','$dateTime')");
                        if ($x) {
                            $total_updated++;
                            $status = "success";
                        } else {
                            $message = "An error occurred. Please try again";
                        }
                    } else {
                        $message = "Exists";
                    }
                }
                $status = "success";
                $message = "$total_updated data updated";
            } else {
                $message = "Unauthorized access";
            }
        } else {
            $message = "Incomplete data";
        }

        echo json_encode(array("status" => $status, "message" => $message));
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
    function SendMail($subject, $body, $email)
    {
        $emailFromName = $this->Web('name');
        $emailFrom = $this->Web('email');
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


    function select16_sn($val, $table, $col, $val2, $col2, $val3)
    {
        global $conn;
        $sqlstr = "SELECT $val FROM $table WHERE $col = '$val2' && $col2 = '$val3' ORDER BY sn DESC LIMIT 1";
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
