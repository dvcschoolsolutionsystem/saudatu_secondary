<?php
include "class2.php";
// only a post with paystack signature header gets our attention
if ((strtoupper($_SERVER['REQUEST_METHOD']) != 'POST') || !array_key_exists('HTTP_X_PAYSTACK_SIGNATURE', $_SERVER))
  exit();

// Retrieve the request's body
$input = @file_get_contents("php://input");
define('PAYSTACK_SECRET_KEY', 'sk_test_b782282ce1f25b401cffc0d25988a819fc70002a');

// validate event do all at once to avoid timing attack
if ($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] !== hash_hmac('sha512', $input, PAYSTACK_SECRET_KEY))
  exit();

http_response_code(200);

// parse event (which is json string) as object
// Do something - that will not take long - with $event
$event = json_decode($input, true);
$trx_type = $event['event'];
$data = $event['data'];
$status = $data['status'];
$amount = $data['amount'];
$currency = $data['currency'];
$customer = $data['customer'];
$email = $customer['email'];
$paid_sn = 0;
if ($auth->countall5('applications', 'email', $email, 'status', 0) > 1) {
  $paid_sn = $auth->select16_sn('sn', 'applications', 'email', $email, 'status', 0);

  $fname = $auth->select14('fname', 'applications', 'sn', $paid_sn);
  $lname = $auth->select14('lname', 'applications', 'sn', $paid_sn);
  $mail_name = "$lname $fname";
  $y = substr($fname, 0, 1);
  $userid = "$y$lname";
  $userid2 = md5($userid);
  $pass = strtoupper(uniqid());
  $password2 = password_hash($pass, PASSWORD_DEFAULT);
  $type = "applicant";
  $dates = date("Y-m-d H:i:s");
  $auth->update5('applications', 'userid', $userid, 'sn', $paid_sn);
  $mysqli_query($conn, "INSERT INTO users (userid,userid2,password2,type,dates,status,staff_id) VALUES ('$userid','$userid2','$password2','$type','$dates','1','$paid_sn')");

  $amt = $currency . number_format($amount, 2);
  $sch = $auth->Web('name');
  $data = array(
    "We have received your payment of $amt being paid for application into $sch",
    "You ward has been scheduled for a Computer Based entrance Examination (CBE), which is a prerequisite admission consideration.",
    "Here are your credentials to access the the CBE portal:",
    "Username: $userid",
    "Password: $pass",
    "Please keep them safe"
  );
  $body = $auth->MailBody($mail_name, $data, "an applicant");
  $auth->SendMail("Payment Received", $body, $email);
}
$auth->LogPayment($trx_type, $input, $status, $amount, $email, $paid_sn);

exit();
