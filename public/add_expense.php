<?php
require_once('connect.php');
session_start();  // Start the session to store flash messages

// Sanitize and fetch user inputs
$username = !empty($_POST['username']) ? $_POST['username'] : NULL;
$date = !empty($_POST['date']) ? $_POST['date'] : NULL;
$amount = !empty($_POST['amount']) ? $_POST['amount'] : NULL;
$currency = !empty($_POST['currency']) ? $_POST['currency'] : NULL;
$expense_type = !empty($_POST['expense_type']) ? $_POST['expense_type'] : NULL;
$codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;
$linkname = !empty($_POST['link']) ? $_POST['link'] : NULL;

// Check if the expense already exists for the same date and currency
$check_expense_count = "SELECT COUNT(id) AS count FROM expense WHERE date='$date' AND currency='$currency' AND username='$username'";
$check_expense_count_r = $db->query($check_expense_count);
$row = $check_expense_count_r->fetchArray(SQLITE3_ASSOC);
$id = $row ? $row['count'] : 0;

// If expense exists, check expense type and update
if ($id >= 1) {
    // Check if expense type already exists for the given currency and user
    $check_expense_type = "SELECT COUNT(id) AS count FROM expense WHERE currency='$currency' AND type='$expense_type' AND username='$username'";
    $check_expense_type_result = $db->query($check_expense_type);
    $row = $check_expense_type_result->fetchArray(SQLITE3_ASSOC);
    $expense_type_id = $row ? $row['count'] : 0;

    if ($expense_type_id >= 1) {
        // Fetch current expense amount and update it
        $check_user_id = "SELECT * FROM expense WHERE date='$date' AND type='$expense_type' AND currency='$currency' AND username='$username'";
        $check_user_id_result = $db->query($check_user_id);
        $amount_expense = 0;
        while ($row = $check_user_id_result->fetchArray(SQLITE3_ASSOC)) {
            $amount_expense = $row['amount'];
        }

        // Calculate new expense amount
        $new_amount = $amount_expense + $amount;

        // Update expense with the new amount
        $update_expense = "UPDATE expense SET amount = :amount WHERE date = '$date' AND type='$expense_type' AND currency='$currency' AND username='$username'";
        $stmt = $db->prepare($update_expense);
        $stmt->bindParam(':amount', $new_amount);
        $stmt->execute();

        $_SESSION['success'] = 'Expense updated successfully!';
    } else {
        // Add a new expense entry if expense type does not exist
        $add_expense = "INSERT INTO expense (date, amount, currency, type, username) VALUES (:date, :amount, :currency, :type, :username)";
        $stmt = $db->prepare($add_expense);
        $stmt->bindParam(':username', $username, SQLITE3_TEXT);
        $stmt->bindParam(':date', $date, SQLITE3_TEXT);
        $stmt->bindParam(':type', $expense_type, SQLITE3_TEXT);
        $stmt->bindParam(':amount', $amount, SQLITE3_TEXT);
        $stmt->bindParam(':currency', $currency, SQLITE3_TEXT);
        $stmt->execute();

        $_SESSION['success'] = 'Expense added successfully!';
    }
} else {
    // If no expense found, add a new expense entry
    $add_expense = "INSERT INTO expense (date, amount, currency, type, username) VALUES (:date, :amount, :currency, :type, :username)";
    $stmt = $db->prepare($add_expense);
    $stmt->bindParam(':username', $username, SQLITE3_TEXT);
    $stmt->bindParam(':date', $date, SQLITE3_TEXT);
    $stmt->bindParam(':type', $expense_type, SQLITE3_TEXT);
    $stmt->bindParam(':amount', $amount, SQLITE3_TEXT);
    $stmt->bindParam(':currency', $currency, SQLITE3_TEXT);
    $stmt->execute();

    $_SESSION['success'] = 'Expense added successfully!';
}

// Redirect to the specified page after processing
echo "<meta http-equiv='refresh' content='0;URL=reroute.php?linkname=$linkname&codexuser=$codexuser'/>";
?>
