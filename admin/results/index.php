<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the file was uploaded without errors
    if (isset($_FILES['pdfFile']) && $_FILES['pdfFile']['error'] === UPLOAD_ERR_OK) {
        $pdfFilePath = $_FILES['pdfFile']['tmp_name']; // Temporary file path

        // Read the PDF file content
        $pdfContent = file_get_contents($pdfFilePath);

        // Encode the PDF content using base64
        $encodedPdfContent = base64_encode($pdfContent);

        // Generate a unique boundary string
        $boundary = md5(time());

        // Set the email headers
        $to = $_POST['to'];
        $subject = $_POST['subject'];
        $from = 'sender@example.com'; // Sender's email address
        $subject = 'PDF Attachment'; // Email subject
        $message = 'Please find the attached PDF file.'; // Email message
        $headers = "From: $from\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";

        // Build the email body
        $body = "--$boundary\r\n";
        $body .= "Content-Type: text/plain; charset=ISO-8859-1\r\n";
        $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
        $body .= "$message\r\n\r\n";
        $body .= "--$boundary\r\n";
        $body .= "Content-Type: application/pdf; name=\"file.pdf\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"file.pdf\"\r\n\r\n";
        $body .= "$encodedPdfContent\r\n\r\n";
        $body .= "--$boundary--";

        // Send the email
        if (mail($to, $subject, $body, $headers)) {
            echo "Email sent successfully.";
        } else {
            echo "Failed to send the email.";
        }
    } else {
        echo "Error uploading the PDF file.";
    }
}
