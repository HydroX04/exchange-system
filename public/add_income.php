<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$username = !empty($_POST['username']) ? $_POST['username'] : NULL;
$date = !empty($_POST['date']) ? $_POST['date'] : NULL;
$amount = !empty($_POST['amount']) ? $_POST['amount'] : NULL;
$currency = !empty($_POST['currency']) ? $_POST['currency'] : NULL;
$income_type = !empty($_POST['income_type']) ? $_POST['income_type'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;
$linkname = !empty($_POST['link']) ? $_POST['link'] : NULL;

// Check if income already exists for the same date and currency
$check_income_count = "SELECT COUNT(id) AS count FROM income WHERE date='$date' AND currency='$currency' AND username='$username'";
$check_income_count_result = $db->query($check_income_count);
$row = $check_income_count_result->fetchArray(SQLITE3_ASSOC);
$id = $row ? $row['count'] : 0;

// If income already exists, check income type and update
if ($id >= 1) {
    // Check if income type already exists for the given currency and user
    $check_income_type = "SELECT COUNT(id) AS count FROM income WHERE currency='$currency' AND type='$income_type' AND username='$username'";
    $check_income_type_result = $db->query($check_income_type);
    $row = $check_income_type_result->fetchArray(SQLITE3_ASSOC);
    $income_type_id = $row ? $row['count'] : 0;

    if ($income_type_id >= 1) {
        // Fetch current income amount and update it
        $check_user_id = "SELECT * FROM income WHERE date='$date' AND type='$income_type' AND currency='$currency' AND username='$username'";
        $check_user_id_result = $db->query($check_user_id);
        $amount_income = 0;
        while ($row = $check_user_id_result->fetcharray(SQLITE3_ASSOC)) {
            $amount_income = $row['amount'];
        }

        // Calculate new income amount
        $new_amount = $amount_income + $amount;

        // Update income with the new amount
        $update_income = "UPDATE income SET amount = :amount WHERE date = '$date' AND type='$income_type' AND currency='$currency' AND username='$username'";
        $stmt = $db->prepare($update_income);
        $stmt->bindParam(':amount', $new_amount);
        $stmt->execute();

        $_SESSION['success'] = 'Income updated successfully!';
    } else {
        // Add a new income entry if income type does not exist
        $add_income = "INSERT INTO income (date, amount, currency, type, username) VALUES (:date, :amount, :currency, :type, :username)";
        $stmt = $db->prepare($add_income);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->bindParam(':date', $date, SQLITE3_TEXT);
        $stmt->bindParam(':type', $income_type, SQLITE3_TEXT);
        $stmt->bindParam(':amount', $amount, SQLITE3_TEXT);
        $stmt->bindParam(':currency', $currency, SQLITE3_TEXT);
        $stmt->execute();

        $_SESSION['success'] = 'Income added successfully!';
    }
} else {
    // If no income found, add a new income entry
    $add_income = "INSERT INTO income (date, amount, currency, type, username) VALUES (:date, :amount, :currency, :type, :username)";
    $stmt = $db->prepare($add_income);
    $stmt->bindParam(':username', $username, SQLITE3_TEXT);
    $stmt->bindParam(':date', $date, SQLITE3_TEXT);
    $stmt->bindParam(':type', $income_type, SQLITE3_TEXT);
    $stmt->bindParam(':amount', $amount, SQLITE3_TEXT);
    $stmt->bindParam(':currency', $currency, SQLITE3_TEXT);
    $stmt->execute();

    $_SESSION['success'] = 'Income added successfully!';
}

// Redirect to the specified page after processing
echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
?>
