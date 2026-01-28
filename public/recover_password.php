<?php 
require('connect.php');
session_start();  // Start the session to store flash messages

$email = $_POST['email'];
$passcode = $_POST['passcode'];
$recovery = $_POST['recovery'];
$username = $_POST['username'];
$password = $_POST['password1'];
		
$check_if_active_user = "SELECT * FROM user WHERE email='$email' AND recovery='$passcode'";
$check_if_active_user_result = $db->query($check_if_active_user);
while ($row = $check_if_active_user_result->fetchArray(SQLITE3_ASSOC)) {
    $recovery_code = $row['recovery'];
}

if($passcode == $recovery_code){
    // Hash the new password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Update the password in the database
    $update_password = "UPDATE user SET password='$password_hashed', email='$email', username='$username' WHERE email='$email' AND recovery='$passcode'";
    $db->exec($update_password);

    $_SESSION['success'] = 'Password reset successfully! You can now log in.';
    header("Location: index.php");
} else {
    $_SESSION['error'] = 'Invalid passcode. Please try again.';
    // Redirect to the reset password page to show the error
    echo "
        <form id='loginform' action='reset_password.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
            <input type='hidden' name='email' value='$email'>
            <input type='hidden' name='unicode' value='$recovery'>
        </form>
        <script type='text/javascript'>
            document.getElementById('loginform').submit();
        </script>
    ";
}
?>
