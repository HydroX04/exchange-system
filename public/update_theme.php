<?php 
require('connect.php');

// Fetching inputs
$link2 = !empty($_POST['link2']) ? $_POST['link2'] : NULL;
$link = $_POST['link'];
$theme_type = $_POST['theme_type'];
$username = $_POST['username'];

// Updating theme based on selection
if ($theme_type == "dark") {
    // Set dark theme as active and light theme as inactive
    $db->exec("UPDATE theme SET status='0' WHERE type='dark'");
    $db->exec("UPDATE theme SET status='1' WHERE type='light'");
} else {
    // Set light theme as active and dark theme as inactive
    $db->exec("UPDATE theme SET status='1' WHERE type='dark'");
    $db->exec("UPDATE theme SET status='0' WHERE type='light'");
}

// Function to generate random string
function generateRandomString($length = 500) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!_@=';
    $charactersLength = strlen($characters);
    $randomString = '';

    // Generate random string
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }

    return $randomString;
}

// Generate random strings
$randomString1 = generateRandomString(500);
$randomString2 = generateRandomString(500);
$randomString3 = generateRandomString(500);
$randomString4 = generateRandomString(500);

// Generate unique ids
$unicode1 = uniqid();
$unicode2 = uniqid();
$unicode3 = uniqid();
$unicode4 = uniqid();

// Convert random strings to hex
$codex1 = bin2hex($randomString1);
$codex2 = bin2hex($randomString2);
$codex3 = bin2hex($randomString3);
$codex4 = bin2hex($randomString4);

// Convert username to hex
$codexuser = bin2hex("username");
$codexUsername = bin2hex($username);

// Redirect to the intended page with hidden form values
echo "
    <form id='loginform' action='" . $link . ".php' method='post'>
        <input type='hidden' name='unicode2' value='$codex2'>
        <input type='hidden' name='unicode3' value='$codex3'>
        <input type='hidden' name='unicode4' value='$codex4'>
        <input type='hidden' name='codexuser' value='$codexUsername'>
    </form>
    <script type='text/javascript'>
        document.getElementById('loginform').submit();
    </script>
";
?>
