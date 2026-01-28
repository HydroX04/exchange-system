<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$type = !empty($_POST['type']) ? $_POST['type'] : NULL;
$name = !empty($_POST['name']) ? $_POST['name'] : NULL;
$username = !empty($_POST['username']) ? $_POST['username'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;
$linkname = !empty($_POST['link']) ? $_POST['link'] : NULL;

// Check if the currency type already exists for the user
$check_name = "SELECT COUNT(*) id FROM currency_types WHERE name = :name AND type = :type AND username = :username";
$stmt = $db->prepare($check_name);
$stmt->bindParam(':name', $name, SQLITE3_TEXT);
$stmt->bindParam(':type', $type, SQLITE3_TEXT);
$stmt->bindParam(':username', $username, SQLITE3_TEXT);
$stmt->execute();
$row = $stmt->fetchArray(SQLITE3_ASSOC);
$name_active = $row ? $row['id'] : 0; // Default to 0 if no row is found

if ($name_active >= 1) {
    // If the currency type already exists, set an error message
    $_SESSION['error'] = 'Currency type already exists!';
    echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
} else {
    // Insert the new currency type into the database
    $add_currency = "INSERT INTO currency_types (type, name, username) VALUES (:type, :name, :username)";
    $stmt = $db->prepare($add_currency);
    $stmt->bindParam(':type', $type, SQLITE3_TEXT);
    $stmt->bindParam(':name', $name, SQLITE3_TEXT);
    $stmt->bindParam(':username', $username, SQLITE3_TEXT);
    $stmt->execute();

    // Set a success message and redirect
    $_SESSION['success'] = 'Currency type added successfully!';
    echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
}
?>
