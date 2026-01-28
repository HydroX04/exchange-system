<?php 
require('connect.php');
session_start();  // Start the session for flash messages

// Fetch input values from POST
$username = $_POST['username'];
$contact = $_POST['contact'];
$email = $_POST['email'];
$password1 = $_POST['password1'];
$password2 = $_POST['password2'];

if ($password1 === $password2) {

    // Check if the email and username already exist in the database
    $check_username = "SELECT COUNT(*) id FROM user WHERE email='$email' AND username='$username'";
    $check_username_result = $db->query($check_username);
    $row = $check_username_result->fetcharray(SQLITE3_ASSOC);
    $check_user_log = $row['id'];

    if ($check_user_log >= 1) {
        $_SESSION['error'] = "Email Already Registered";
        echo "<meta http-equiv='refresh' content='0;URL=index.php?notification=EmailAlreadyRegistered'/>";
    } else {
        // Hash the password and insert user data into the database
        $password_hashed = password_hash($password1, PASSWORD_DEFAULT);
        $unicode1 = uniqid();
        $add_user = "INSERT INTO user (email, username, password, date, contact, unid) VALUES ('$email', '$username', '$password_hashed', '2025-12-31', '$contact', '$unicode1')";
        $db->exec($add_user);

        // Add default currency settings
        $add_default_currency = "INSERT INTO cash_settings (type, username) VALUES ('PHP', '$username')";
        $db->exec($add_default_currency);

        // Add default currencies
        $currency_data = [
            ['PHP', 'Philippine Peso'],
            ['USD', 'US Dollar'],
            ['KRW', 'South Korean Won'],
            ['AED', 'United Arab Emirates Dirham'],
            ['GBP', 'British Pound Sterling'],
            ['EUR', 'Euro (European Union)'],
            ['JPY', 'Japanese Yen'],
            ['AUD', 'Australian Dollar'],
            ['CAD', 'Canadian Dollar'],
            ['CHF', 'Swiss Franc'],
            ['CNY', 'Chinese Yuan'],
            ['INR', 'Indian Rupee'],
            ['MXN', 'Mexican Peso'],
            ['BRL', 'Brazilian Real'],
            ['RUB', 'Russian Ruble'],
            ['ZAR', 'South African Rand'],
            ['SGD', 'Singapore Dollar'],
            ['NZD', 'New Zealand Dollar'],
            ['TRY', 'Turkish Lira'],
            ['SEK', 'Swedish Krona'],
            ['NOK', 'Norwegian Krone'],
            ['HKD', 'Hong Kong Dollar'],
            ['SAR', 'Saudi Riyal'],
        ];

        foreach ($currency_data as $currency) {
            $add_currency_types = "INSERT INTO currency_types (type, name, username) VALUES ('{$currency[0]}', '{$currency[1]}', '$username')";
            $db->exec($add_currency_types);
        }

        // Query for light theme
        $theme_light = "SELECT * FROM theme WHERE username='default' AND type='light'";
        $theme_light_result = $db->query($theme_light);
        
        if ($theme_light_result) {
            // Fetch the result
            while ($row = $theme_light_result->fetchArray(SQLITE3_ASSOC)) {
                $theme_type_light = $row['type'];
                $theme_main_light = $row['main'];
                $theme_box_light = $row['box'];
                $theme_top_light = $row['top'];
                $theme_footer_light = $row['footer'];
                $theme_graph_light = $row['graph'];
                $theme_text_light = $row['text'];
                $theme_border_light = $row['border'];
                $theme_sidebar_light = $row['sidebar'];
                $theme_box_top_light = $row['box_top'];
                $theme_font_light = $row['font'];
                $theme_icon_light = $row['icon'];
                $theme_button_light = $row['button'];
            }

            // Insert light theme
            $add_theme_light = "INSERT INTO theme (type, main, box, top, footer, graph, text, border, sidebar, box_top, font, icon, button, status, username, input) 
                                VALUES ('light', '$theme_main_light', '$theme_box_light', '$theme_top_light', '$theme_footer_light', '$theme_graph_light', '$theme_text_light', '$theme_border_light', '$theme_sidebar_light', '$theme_box_top_light', '$theme_font_light', '$theme_icon_light', '$theme_button_light', '0', '$username' ,'light')";
            $db->exec($add_theme_light);
        }

        // Query for dark theme
        $theme_dark = "SELECT * FROM theme WHERE username='default' AND type='dark'";
        $theme_dark_result = $db->query($theme_dark);

        if ($theme_dark_result) {
            // Fetch the result
            while ($row = $theme_dark_result->fetchArray(SQLITE3_ASSOC)) {
                $theme_type_dark = $row['type'];
                $theme_main_dark = $row['main'];
                $theme_box_dark = $row['box'];
                $theme_top_dark = $row['top'];
                $theme_footer_dark = $row['footer'];
                $theme_graph_dark = $row['graph'];
                $theme_text_dark = $row['text'];
                $theme_border_dark = $row['border'];
                $theme_sidebar_dark = $row['sidebar'];
                $theme_box_top_dark = $row['box_top'];
                $theme_font_dark = $row['font'];
                $theme_icon_dark = $row['icon'];
                $theme_button_dark = $row['button'];
            }

            // Insert dark theme
            $add_theme_dark = "INSERT INTO theme (type, main, box, top, footer, graph, text, border, sidebar, box_top, font, icon, button, status, username, input) 
                               VALUES ('dark', '$theme_main_dark', '$theme_box_dark', '$theme_top_dark', '$theme_footer_dark', '$theme_graph_dark', '$theme_text_dark', '$theme_border_dark', '$theme_sidebar_dark', '$theme_box_top_dark', '$theme_font_dark', '$theme_icon_dark', '$theme_button_dark', '1', '$username' ,'dark')";
            $db->exec($add_theme_dark);
        }

        // Insert user into log and generate random string
        $login = "SELECT COUNT(*) as id FROM user WHERE username = :username AND password = :password";
        $stmt = $db->prepare($login);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->bindParam(':password', $password_hashed, SQLITE3_TEXT);
        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);
        $checklogin = $row['id'];

        if ($checklogin == 1) {
            function generateRandomString($length = 200) {
                $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!_@=';
                $charactersLength = strlen($characters);
                $randomString = '';
                for ($i = 0; $i < $length; $i++) {
                    $randomString .= $characters[rand(0, $charactersLength - 1)];
                }
                return $randomString;
            }

            $randomString1 = generateRandomString(200);
            $randomString2 = generateRandomString(200);
            $randomString3 = generateRandomString(200);
            $randomString4 = generateRandomString(200);

            $unicode1 = uniqid();
            $unicode2 = uniqid();
            $unicode3 = uniqid();
            $unicode4 = uniqid();
            $unicode = uniqid();

            $codex1 = bin2hex($randomString1);
            $codex2 = bin2hex($randomString2);
            $codex3 = bin2hex($randomString3);
            $codex4 = bin2hex($randomString4);

            $codexuser = bin2hex("username");
            $codexUsername = bin2hex($username);

            $check_if_active_user = "SELECT COUNT(*) id FROM user_log_active WHERE username='$username'";
            $check_if_active_user_result = $db->query($check_if_active_user);
            while ($row = $check_if_active_user_result->fetchArray(SQLITE3_ASSOC)) {
                $check_user_active = $row['id'];
            }

            if ($check_user_active < 1) {
                $date = date('Y-m-d');
                $sql = "INSERT INTO user_log_active (username, unicode, date) VALUES (:username, :unicode, :date)";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':username', $username, SQLITE3_TEXT);
                $stmt->bindParam(':unicode', $unicode, SQLITE3_TEXT);
                $stmt->bindParam(':date', $date, SQLITE3_TEXT);
                $stmt->execute();
            }

            $_SESSION['success'] = 'Registration successful! Welcome New User';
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
        }
    }
} else {
    $_SESSION['error'] = 'Passwords do not match!';
    echo "<meta http-equiv='refresh' content='0;URL=index.php?notification=PasswordMismatch'/>";
}
?>
