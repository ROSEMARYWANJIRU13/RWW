 <?php
// include autoload or your PHPMailer plugin files
require_once _DIR_ . '/Plugins/PHPMailer/vendor/autoload.php';  // adjust path

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (empty($name) || empty($email)) {
        echo "Name and email required.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    $mail = new PHPMailer(true);
    try {
        // Set up SMTP etc (copy from Plugins/PHPMailer config or existing example)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'yourgmail@gmail.com';
        $mail->Password = 'your_app_password_here';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('yourgmail@gmail.com', 'Your App Name');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Welcome to Your App';
        $mail->Body = "Hello <b>" . htmlspecialchars($name) . "</b>,<br><br>Welcome! Glad you signed up.";
        $mail->AltBody = "Hello $name,\n\nWelcome! Glad you signed up.";

        $mail->send();
        echo "Welcome email sent to $email.";
    } catch (Exception $e) {
        echo "Could not send email. Error: " . $mail->ErrorInfo;
    }
} else {
    echo "Please submit the form.";
}