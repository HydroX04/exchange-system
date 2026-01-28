<?php
require('connect.php');

// Clean up POST data
$username = $_POST['username'] ?? null;
$codexuser = $_POST['codexuser'] ?? null;
$currency = $_POST['currency'] ?? null;
$linkname = $_POST['link'] ?? null;

// Generate random string
function generateRandomString($length = 200) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!_@=';
    return substr(str_shuffle(str_repeat($characters, ceil($length / strlen($characters)))), 0, $length);
}

// Generate random strings and their hex codex
$randomStrings = [];
$codex = [];
for ($i = 1; $i <= 4; $i++) {
    $randomStrings[$i] = generateRandomString(200);
    $codex[$i] = bin2hex($randomStrings[$i]);
}

$unicode = uniqid(); // For any general purpose

// Form HTML structure as a reusable string
$formHtml = "
    <form id='loginform' action='{$linkname}.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
        <input type='hidden' name='unicode1' value='{$codex[1]}'>
        <input type='hidden' name='unicode2' value='{$codex[2]}'>
        <input type='hidden' name='unicode3' value='{$codex[3]}'>
        <input type='hidden' name='unicode4' value='{$codex[4]}'>
        <input type='hidden' name='codexuser' value='{$codexuser}'>
    </form>
    <script type='text/javascript'>
        document.getElementById('loginform').submit();
    </script>
";

// Ensure both $codexuser and $currency are set before updating
if ($codexuser && $currency) {
    $update_employee = "UPDATE cash_settings SET type = :currency WHERE username='$username'";
    $stmt = $db->prepare($update_employee);
    $stmt->bindParam(':currency', $currency);

    // Execute the query and display the form regardless of success
    $stmt->execute();
}

echo $formHtml;
?>
