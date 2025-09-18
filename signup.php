<?php
// Load Composer's autoloader
require __DIR__ . '/vendor/autoload.php';
require_once 'conf.php'; // DB config

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Only run if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die(" Invalid email format.");
    }

    // Hash password before saving
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $mail = new PHPMailer(true);

    try {
        // ========== SERVER SETTINGS ==========
        $mail->SMTPDebug = SMTP::DEBUG_OFF; // Change to DEBUG_SERVER for logs
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'rosemary.wainaina@strathmore.edu';   // your Gmail / school email
        $mail->Password   = 'gjmg enti ttjw vdyr';                 // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // ========== RECIPIENTS ==========
        $mail->setFrom('rosemary.wainaina@strathmore.edu', 'BBIT 2.2 System');
        $mail->addAddress($email, $name);

        // ========== EMAIL CONTENT ==========
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to BBIT 2.2! Account Verification';
        $mail->Body    = "
            <html>
            <body>
                <p>Hello <b>" . htmlspecialchars($name) . "</b>,</p>
                <p>Welcome to <b>BBIT 2.2 TaskApp</b>! We’re excited to have you onboard.</p>
                <p>Please <a href='http://localhost/TaskApp/verify.php?email=" . urlencode($email) . "'>click here</a> 
                to verify your account.</p>
                <p>Regards,<br>Systems Admin<br>ICS 2.2</p>
            </body>
            </html>
        ";
        $mail->AltBody = "Hello $name,\n\nWelcome to BBIT 2.2 TaskApp! Verify your account: http://localhost/TaskApp/verify.php?email=" . urlencode($email);

        // Send email
        $mail->send();

        // ========== SAVE USER TO DATABASE ==========
        $mysqli = new mysqli(
            $conf['db_host'],
            $conf['db_user'],
            $conf['db_pass'],
            $conf['db_name']
        );

        if ($mysqli->connect_error) {
            die("DB connection failed: " . $mysqli->connect_error);
        }

        $stmt = $mysqli->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            echo " Verification email sent to $email and user saved in DB.";
            echo "<br><a href='users.php'>View Registered Users</a>";
        } else {
            echo " Email sent but failed to save user: " . $mysqli->error;
        }

        $stmt->close();
        $mysqli->close();

    } catch (Exception $e) {
        echo " Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo " Please submit the form from <a href='index.php'>here</a>.";
}
