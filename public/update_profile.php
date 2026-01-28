<?php 
require('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$password1 = !empty($_POST['password1']) ? $_POST['password1'] : NULL;
$password2 = !empty($_POST['password2']) ? $_POST['password2'] : NULL;
$linkname = !empty($_POST['link']) ? $_POST['link'] : NULL;
$username = !empty($_POST['username']) ? $_POST['username'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;

if ($password1 === $password2) {
    try {
        // Hash the password
        $password_hashed = password_hash($password1, PASSWORD_DEFAULT);
        
        // Use prepared statements to securely update the password and username
        $update_query = "UPDATE user SET password = :password, username = :username WHERE username = :username";
        $stmt = $db->prepare($update_query);
        $stmt->bindParam(':password', $password_hashed, SQLITE3_TEXT);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->execute();

        // Update theme if necessary (seems redundant, but keeping it based on your original code)
        $theme_update_query = "UPDATE theme SET username = :username WHERE username = :username";
        $stmt = $db->prepare($theme_update_query);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->execute();

        $_SESSION['success'] = 'Password updated successfully!';
    } catch (Exception $e) {
        // Handle any errors (e.g., database issues)
        $_SESSION['error'] = 'An error occurred while updating the password.';
    }
} else {
    $_SESSION['error'] = 'Passwords do not match!';
}

// Redirect with the appropriate link
echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
?>
