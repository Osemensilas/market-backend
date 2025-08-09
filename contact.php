<?php
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

$data = json_decode(file_get_contents("php://input"), true);

if (
    !isset($data['name']) || 
    !isset($data['email']) || 
    !isset($data['message']) ||
    empty(trim($data['name'])) ||
    empty(trim($data['email'])) ||
    empty(trim($data['message']))
) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$mail = new PHPMailer(true);

try {
    // SMTP Configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com'; // Replace with your SMTP server
    $mail->SMTPAuth = true;
    $mail->Username = 'you@example.com'; // SMTP username
    $mail->Password = 'yourpassword';    // SMTP password
    $mail->SMTPSecure = 'tls';           // or 'ssl'
    $mail->Port = 587;                   // or 465 for ssl

    // Email content
    $mail->setFrom($data['email'], $data['name']);
    $mail->addAddress('your_email@example.com'); // Replace with your email
    $mail->Subject = 'New Contact Form Message';
    $mail->Body = "Name: {$data['name']}\nEmail: {$data['email']}\n\nMessage:\n{$data['message']}";

    $mail->send();
    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Mailer Error: ' . $mail->ErrorInfo
    ]);
}
