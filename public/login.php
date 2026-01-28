<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$username = $_POST['username'];
$password = $_POST['password'];

// Fetch user details from the database
$users = "SELECT * FROM user WHERE username='$username'";
$users_result = $db->query($users);

// Check if the user exists
while ($row = $users_result->fetcharray(SQLITE3_ASSOC)) {
    $hashedpassword = $row['password'];
}

// Check if the entered password matches the hashed password in the database
if (password_verify($password, $hashedpassword)) {

    // Function to generate a random string
    function generateRandomString($length = 200) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!_@=';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    // Generate random strings for codex
    $randomString1 = generateRandomString(200);
    $randomString2 = generateRandomString(200);
    $randomString3 = generateRandomString(200);
    $randomString4 = generateRandomString(200);

    // Generate unique ids for security
    $unicode1 = uniqid();
    $unicode2 = uniqid();
    $unicode3 = uniqid();
    $unicode4 = uniqid();
    $unicode = uniqid();

    // Generate hex codex values from random strings
    $codex1 = bin2hex($randomString1);
    $codex2 = bin2hex($randomString2);
    $codex3 = bin2hex($randomString3);
    $codex4 = bin2hex($randomString4);

    // Convert username to hex codex
    $codexuser = bin2hex("username");
    $codexUsername = bin2hex($username);

    // Check if the user is already active in the session table
    $check_if_active_user = "SELECT COUNT(*) id FROM user_log_active WHERE username='$username'";
    $check_if_active_user_result = $db->query($check_if_active_user);
    while ($row = $check_if_active_user_result->fetchArray(SQLITE3_ASSOC)) {
        $check_user_active = $row['id'];
    }

    // If the user is already active, inform them
    if ($check_user_active >= 1) {
        $_SESSION['success'] = 'User already logged in!';
    } else {
        // Get the current date
        $date = date('Y-m-d');

        // Use a prepared statement to insert into the active user log table
        $sql = "INSERT INTO user_log_active (username, unicode, date) VALUES (:username, :unicode, :date)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->bindParam(':unicode', $unicode, SQLITE3_TEXT);
        $stmt->bindParam(':date', $date, SQLITE3_TEXT);
        $stmt->execute();

        $_SESSION['success'] = 'Login successful!';
    }

    // Redirect to the dashboard with the generated query string
    echo "
        <form id='loginform' action='dashboard.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
            <input type='hidden' name='unicode1' value='$codex1'>
            <input type='hidden' name='unicode2' value='$codex2'>
            <input type='hidden' name='unicode3' value='$codex3'>
            <input type='hidden' name='unicode4' value='$codex4'>
            <input type='hidden' name='codexuser' value='$codexUsername'>
        </form>
        <script type='text/javascript'>
            document.getElementById('loginform').submit();
        </script>
    ";
} else {
    $_SESSION['error'] = 'Invalid username or password. Please try again.';
    header("Location: index.php");
    exit();
}
?>
