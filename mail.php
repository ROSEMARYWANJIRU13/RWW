<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                       //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'rosemary.wainaina@strathmore.edu';     //SMTP username (your email)
    $mail->Password   = 'gjmg enti ttjw vdyr';                  //App password (not your Gmail password)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to

    //Recipients
    $mail->setFrom('rosemary.wainaina@strathmore.edu', 'BBIT 2.2 System');
    $mail->addAddress('rosemarywanji56@gmail.com', 'Rosemary Wainaina');   //Recipient email + name

    //Content
    $mail->isHTML(true);                                        //Set email format to HTML
    $mail->Subject = 'Welcome to BBIT 2.2!';
    $mail->Body    = 'Hello <b>Rosemary</b>,<br>Welcome to <b>BBIT 2.2 TaskApp</b>! We are excited to have you onboard.';
    $mail->AltBody = 'Hello Rosemary, Welcome to BBIT 2.2 TaskApp! We are excited to have you onboard.';

    $mail->send();
    echo '✅ Message has been sent';
} catch (Exception $e) {
    echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
