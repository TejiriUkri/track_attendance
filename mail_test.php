<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2;                                       
    $mail->isSMTP();                                            
    $mail->Host       = 'smtp.gmail.com';                        
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = 'tonytechonology@gmail.com'; // 👈 Your Gmail
    $mail->Password   = 'rmydwyxeivrokote'; // 👈 App Password (NO SPACES)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            
    $mail->Port       = 587;                                    

    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    $mail->setFrom('tonytechonology@gmail.com', 'Debug Test');
    $mail->addAddress('tonytechonology@gmail.com'); // Send it to yourself

    $mail->isHTML(true);
    $mail->Subject = 'Localhost Isolation Test';
    $mail->Body    = 'If you see this, the PHP environment works fine!';

    $mail->send();
    echo '<h1>SUCCESS! The email sent perfectly!</h1>';
} catch (Exception $e) {
    echo "<h1>FAILED!</h1>";
}