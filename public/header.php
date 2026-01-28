<?php
require('connect.php');
require('dataflow.php');
$codex1 = !empty($_POST['unicode1']) ? $_POST['unicode1'] : NULL;
$codex2 = !empty($_POST['unicode2']) ? $_POST['unicode2'] : NULL;
$codex3 = !empty($_POST['unicode3']) ? $_POST['unicode3'] : NULL;
$codex4 = !empty($_POST['unicode4']) ? $_POST['unicode4'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;

$username = hex2bin($codexuser);


// Set the timezone to Philippines
date_default_timezone_set('Asia/Manila');
// Get the current date
$date_now = date('Y-m-d');
// Echo the date
$date_now;
// Use filter_input to sanitize the GET parameter
// Prepare the SQL statement to check login
$stmt = $db->prepare('SELECT COUNT(*) AS count FROM user_log_active WHERE username = :username');
$stmt->bindValue(':username', $username, SQLITE3_TEXT);
// Execute the statement
$result = $stmt->execute();
$row = $result->fetchArray(SQLITE3_ASSOC);
$checklogin = $row['count'];

// Check if the user exists
if ($checklogin == 1) {
    // Prepare the SQL statement to fetch user details
    $user_checked = $db->prepare('SELECT * FROM user WHERE username = :username');
    $user_checked->bindValue(':username', $username, SQLITE3_TEXT);
    // Execute the statement
    $user_checked_result = $user_checked->execute();
    $row = $user_checked_result->fetchArray(SQLITE3_ASSOC);
    if ($row) {
        $expiration = $row['date'];
        // Compare the dates
if ($expiration <= $date_now) {
	$price = 1;
    echo"
	<div class='bg-dark text-light' style='text-align:left;width:100%;background-color:#555;font-weight:200;font-size:20px;'>&nbsp;Welcome : $username -
	<a class='text-light' href='par_tek_process_payment.php?$urlchecker&username=$username&price=$price'>
	<span class='text-info' style='font-weight:600;'>Click Here to Subscribe</span>
	</a>
	</div>
	";
} else { }
} else { echo "<meta http-equiv='refresh' content='0;URL=index.php'/>"; }
} else { echo "<meta http-equiv='refresh' content='0;URL=index.php'/>"; }
$theme = "SELECT * FROM theme where username='$username' AND status='1'";
$theme_result=$db->query($theme);
while($row = $theme_result->fetcharray(SQLITE3_ASSOC)){
$theme_type=$row['type'];
$theme_main=$row['main'];
$theme_box=$row['box'];
$theme_top=$row['top'];
$theme_footer=$row['footer'];
$theme_graph=$row['graph'];
$theme_text=$row['text'];
$theme_border=$row['border'];
$theme_sidebar=$row['sidebar'];
$theme_box_top=$row['box_top'];
$theme_font=$row['font'];
$theme_icon=$row['icon'];
$theme_button=$row['button'];
}
$unicode = uniqid(); 
?>