<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

$id = !empty($_GET['id']) ? $_GET['id'] : NULL;
$codexuser = !empty($_GET['codexuser']) ? $_GET['codexuser'] : NULL;
$linkname = !empty($_GET['linkname']) ? $_GET['linkname'] : NULL;

if ($id) {
    $sql = "DELETE FROM currency_types WHERE id='$id'";
    $result = $db->exec($sql);

    if ($result) {
        $_SESSION['success'] = 'Currency type deleted successfully!';
    } else {
        $_SESSION['error'] = 'There was an issue deleting the currency type. Please try again.';
    }
} else {
    $_SESSION['error'] = 'Invalid request. No ID provided.';
}

echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
?>
