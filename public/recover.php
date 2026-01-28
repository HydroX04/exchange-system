<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages
$email = $_POST['email'];

$check_email_if_active = "SELECT COUNT(*) id FROM user WHERE email='$email'";
$check_email_if_active_result = $db->query($check_email_if_active);
while ($row = $check_email_if_active_result->fetchArray(SQLITE3_ASSOC)) {
    $check_email = $row['id'];
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

if ($check_email >= 1) {
	$unicode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    $notify = "Email Found";
    // Update the database with the recovery code
    $inser_coder = "UPDATE user SET recovery='$unicode' WHERE email='$email'";
    $db->exec($inser_coder);  
	
    echo "
        <form id='loginform' action='reset_password.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
            <input type='hidden' name='unicode' value='$unicode'>
            <input type='hidden' name='email' value='$email'>
        </form>
        <script type='text/javascript'>
            document.getElementById('loginform').submit();
        </script>
    ";
    // Generate a 6-digit Unicode (activation code)


    // Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                        //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                    //Enable SMTP authentication
        $mail->Username   = 'tk.mailer.notice@gmail.com';             //SMTP username
        $mail->Password   = 'evpfivaggxrafndl';                      //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;             //Enable implicit TLS encryption
        $mail->Port       = 465;                                     //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('tk.mailer.notice@gmail.com', 'tk.mailer.notice@gmail.com');
        $mail->addAddress($email, $email);  //Corrected this line to use $mail variable properly

        //Content
        $mail->isHTML(true);                                             //Set email format to HTML
        $mail->Subject = "Account Recovery {$email}";                     //Corrected variable interpolation
        $mail->Body    = "Activation Code : {$unicode}";                  //Corrected variable interpolation

        $mail->send();

} else {
    $_SESSION['error'] = 'Email not found in records. Please check and try again.';
    header("Location: forgot_password.php?error=EmailNotFound");
    exit();
}

?>
