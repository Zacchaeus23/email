<?php
$name = $_POST["name"];
$email = $_POST["email"];
$subject = $_POST["subject"];
$message = $_POST["message"];

require "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->SMTPAuth = true;

// $mail-> SMTPDebug = SMTP::DEBUG_SERVER; //Just for debugging

$mail->Host = "smtp.gmail.com";
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->Username = "zacchaeusm873@gmail.com";
$mail->Password = "ztahvfjecmwchced";


$mail->setFrom($email, $name);
$mail->addAddress("raintech23@gmail.com", "Rain");

$mail->Subject = $subject;
$mail->Body = $message;

$mail->send();
header("Location: sent.html");

?>