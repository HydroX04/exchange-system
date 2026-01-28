<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$username = !empty($_POST['username']) ? $_POST['username'] : NULL;
$type = !empty($_POST['type']) ? $_POST['type'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;
$linkname = !empty($_POST['link']) ? $_POST['link'] : NULL;

// Check if the income type already exists in the database
$check_name = "SELECT COUNT(*) id FROM income_type WHERE type='$type' AND username='$username'";
$check_name_result = $db->query($check_name);
$row = $check_name_result->fetchArray(SQLITE3_ASSOC);
$name_active = $row ? $row['id'] : 0;

if ($name_active >= 1) {
    // If the income type already exists, redirect with an error message
    $_SESSION['error'] = 'Income type already exists!';
    echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
} else {
    // If the income type does not exist, add it to the database
    $add_income = "INSERT INTO income_type (type, username) VALUES (:type, :username)";
    $stmt = $db->prepare($add_income);
    $stmt->bindParam(':type', $type, SQLITE3_TEXT);
    $stmt->bindParam(':username', $username, SQLITE3_TEXT);
    $stmt->execute();

    // Redirect with a success message
    $_SESSION['success'] = 'Income type added successfully!';
    echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
}
?>
