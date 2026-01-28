<?php
require('connect.php');

	function generateRandomString($length = 200) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!_@=';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    // Generate random strings
    $randomString1 = generateRandomString(200);
    $randomString2 = generateRandomString(200);
    $randomString3 = generateRandomString(200);
    $randomString4 = generateRandomString(200);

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
	
	$codexUsername = isset($_GET['codexuser']) ? htmlspecialchars($_GET['codexuser']) : ''; // Sanitize input

	$linkname = isset($_GET['linkname']) ? htmlspecialchars($_GET['linkname']) : ''; // Sanitize input

	echo "
		<form id='loginform' action='". $linkname .".php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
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

?>