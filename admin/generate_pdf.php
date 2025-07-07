<?php
require_once '../class.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = $_POST['content'];
    $p_email = $_POST['p_email'];
    $p_email = "japhetsoj53@gmail.com";
    $admission_number = $_POST['admission_number'];




    // Generate PDF using Dompdf
    $dompdf = new Dompdf();
    $dompdf->loadHtml($content);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $pdfOutput = $dompdf->output();





    $mpdf = new Mpdf();
    $mpdf->WriteHTML($content);
    $pdfOutput = $mpdf->Output('', 'S'); // Get PDF content as a string

    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'result@sss.mmc.org.ng';
    $mail->Password = "'R3sultmail'";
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
