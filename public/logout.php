<?php
require_once('connect.php');
$codexUsername = isset($_GET['codexuser']) ? htmlspecialchars($_GET['codexuser']) : ''; // Sanitize input
$username = hex2bin($codexUsername);

$check_if_active_user = "SELECT COUNT(*) id FROM user_log_active WHERE username='$username'";
$check_if_active_user_result=$db->query($check_if_active_user);
while($row = $check_if_active_user_result->fetcharray(SQLITE3_ASSOC)){
$check_user_active=$row['id'];
}


	if($check_user_active >= 1){
		$sql = "DELETE FROM user_log_active WHERE username='$username'";
		$db->exec($sql);
		  header("Location: index.php");
	}else{
		  header("Location: index.php");
	}
?>