<?php 
session_start(); 
include "header.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "header_links.php"; ?>
    <!-- Include SweetAlert2 library for alert pop-ups -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.all.min.js"></script>
</head>
<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Success or Error Message using SweetAlert -->
        <?php if (isset($_SESSION['success'])): ?>
            <script>
                Swal.fire({
                    title: 'Success!',
                    text: '<?php echo $_SESSION['success']; ?>',
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            </script>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <script>
                Swal.fire({
                    title: 'Error!',
                    text: '<?php echo $_SESSION['error']; ?>',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            </script>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <style>
            /* Custom placeholder style */
            input::placeholder {
                color: #111; /* Change this to the desired color */
            }
        </style>

        <!-- Sidebar -->
        <?php 
        // Check if the subscription has expired and adjust sidebar visibility
        if ($expiration <= $date_now) {
            echo "<div class='disable' id='disable'>";
            require "sidebar.php";
            echo "</div>";
        } else {
            echo "<div class='enable' id='enable'>";
            require "sidebar.php";
            echo "</div>";
        }
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column bg-gray-300">

            <!-- Main Content -->
            <div id="content" <?php echo "style='background-color:$theme_main'"; ?>>

                <!-- Topbar -->
                <?php include "top-bar.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <?php
                // Check if the subscription has expired and adjust page content styling
                if ($expiration <= $date_now) {
                    echo "<div class='container-fluid disable' id='disable' style='background-color:$theme_main'>";
                } else {
                    echo "<div class='container-fluid enable' id='enable' style='background-color:$theme_main'>";
                }
                ?>

                    <!-- Page Heading -->
                    <br>
                    <?php
                    // Check if the theme is set to dark or light and set the checkbox accordingly
                    $checked = ($theme_type == "dark") ? "checked" : "";

                    // Output the HTML with the checkbox set based on the theme
                    echo "
                    <form id='themeForm' action='update_theme.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
                        <div class='mb-3' style='width:100%;text-align:right;'>
                            <label class='switch'>
                                <input type='hidden' name='link' value='exchanger'>
                                <input type='hidden' name='theme_type' value='$theme_type'>
                                <input type='hidden' name='username' value='$username'>
                                <input type='checkbox' value='1' $checked id='themeCheckbox'> <!-- Set the 'checked' attribute based on the theme -->
                                <span class='slider'></span>
                            </label>
                        </div>
                    </form>
                    ";
                    ?>
                    <script>
                    document.getElementById('themeCheckbox').addEventListener('change', function() {
                        document.getElementById('themeForm').submit(); // Submit the form when the checkbox is clicked
                    });
                    </script>

                    <?php 
                    // Fetch the currency type from database
                    $currency_type = "SELECT * FROM cash_settings WHERE username='$username'";
                    $currency_type_result = $db->query($currency_type);
                    while ($row = $currency_type_result->fetchArray(SQLITE3_ASSOC)) {
                        $currency = $row['type'];
                    }

                    // Fetch the currency name from database
                    $c_name = "SELECT * FROM currency_types WHERE type='$currency' AND username='$username'";
                    $c_name_result = $db->query($c_name);
                    while ($row = $c_name_result->fetchArray(SQLITE3_ASSOC)) {
                        $currency_name = $row['name'];
                        $currency_type = $row['type'];
                    }

                    // Collect the POST data
                    $codexuser = !empty($_POST['codexuser']) ? $_POST['codexuser'] : NULL;
                    $from = !empty($_POST['from']) ? $_POST['from'] : NULL;
                    $to = !empty($_POST['to']) ? $_POST['to'] : NULL;
                    $amount = !empty($_POST['amount']) ? $_POST['amount'] : 0;
                    ?>

                    <!-- Currency Converter Form -->
                    <form id='exchanger' action='exchanger.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
                        <input type='hidden' name='codexuser' value='<?php echo "$codexuser"; ?>'>
                        <div id='dashboard' class='row mb-5'>
                            <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'></div>
                            <div class='col-xxl-10 col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12'>
                                <div class='row'>
                                    <div class='col-xxl-2 col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12'></div>
                                    <div class='col-xxl-8 col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12'>
                                        <!-- Amount Input -->
                                        <label>Amount</label>
                                        <input required name='amount' 
                                            <?php echo "style='height:60px;text-align:center;color:#111;font-size:30px;width:100%;outline:none;background-color:#fff;border:none;border-bottom:0px solid $theme_font;border-radius:5px;'"; ?> 
                                            autocomplete='off' 
                                            <?php if($amount == NULL) { echo "placeholder='Amount'"; } else { echo "value='$amount'"; } ?>
                                            maxlength='10' type="text" 
                                            pattern="^\d+(\.\d{1,2})?$" 
                                            title="Only numbers and up to two decimal places are allowed."
                                            oninput="this.value = this.value.replace(/[^0-9\.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/(\.\d{2})\d+/g, '$1')">
                                        <br><br>

                                        <!-- From Currency Dropdown -->
                                        <label>From</label>
                                        <select required name='from' 
                                            <?php echo "style='height:60px;text-align:center;color:#111;font-size:30px;width:100%;outline:none;background-color:#fff;border:none;border-bottom:0px solid $theme_font;border-radius:5px;'"; ?>>
                                            <?php 
                                            if ($from == NULL) {
                                                echo "<option value='' style='color:#111;'>Select From Currency</option>";
                                            } else {
                                                echo "<option value='' style='color:#111;'>$from</option>";
                                            }
                                            $c_name = "SELECT * FROM currency_types";
                                            $c_name_result = $db->query($c_name);
                                            while ($row = $c_name_result->fetchArray(SQLITE3_ASSOC)) {
                                                $currency_name = $row['name'];
                                                $currency_type = $row['type'];
                                                echo "<option value='$currency_type' style='color:#111;'>$currency_type - $currency_name</option>";
                                            }
                                            ?>
                                        </select>
                                        <br><br>

                                        <!-- To Currency Dropdown -->
                                        <label>To</label>
                                        <select required name='to' 
                                            <?php echo "style='height:60px;text-align:center;color:#111;font-size:30px;width:100%;outline:none;background-color:#fff;border:none;border-bottom:0px solid $theme_font;border-radius:5px;'"; ?>>
                                            <?php 
                                            if ($to == NULL) {
                                                echo "<option value='' style='color:#111;'>Select To Currency</option>";
                                            } else {
                                                echo "<option value='' style='color:#111;'>$to</option>";
                                            }
                                            echo "<option value='' style='color:#111;'>Select To Currency</option>";
                                            $c_name = "SELECT * FROM currency_types";
                                            $c_name_result = $db->query($c_name);
                                            while ($row = $c_name_result->fetchArray(SQLITE3_ASSOC)) {
                                                $currency_name = $row['name'];
                                                $currency_type = $row['type'];
                                                echo "<option value='$currency_type' style='color:#111;'>$currency_type - $currency_name</option>";
                                            }
                                            ?>
                                        </select>
                                        <br><br><br>

                                        <!-- Submit Button -->
                                        <button type='submit' class='btn btn-lg text-light bg-primary' style='height:65px;width:100%;font-size:30px;'>Convert Now</button>

                                        <?php
                                        // Perform currency conversion if 'from' and 'to' currencies are selected
                                        if ($to != NULL && $from != NULL) {
                                            function convertCurrency($from, $to, $amount) {
                                                $apiKey = '43e7423fd61fded69bdc2fce'; // Replace with your actual API key
                                                $url = "https://v6.exchangerate-api.com/v6/{$apiKey}/latest/{$from}";
                                                $response = file_get_contents($url);

                                                if ($response === FALSE) {
                                                    return "Error: Could not fetch conversion rate.";
                                                }

                                                $data = json_decode($response, true);

                                                if (isset($data['conversion_rates'][$to])) {
                                                    $rate = $data['conversion_rates'][$to];
                                                    $total = $rate * $amount;
                                                    return round($total, 2);
                                                } else {
                                                    return "Error: Conversion rate for {$to} not found.";
                                                }
                                            }

                                            $convertedAmount = convertCurrency($from, $to, $amount);
											
                                            if ($convertedAmount > 0) {
												$convertedAmount_2 = number_format($convertedAmount, 2, ".", ",");
                                                echo "
												<br>
												<span style='font-size:2.5vw;color:$theme_font;'>Converted amount: $to $convertedAmount_2</span>
												";
                                            }
                                        }
                                        ?>
                                    </div>
                                    <div class='col-xxl-2 col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12'></div>
                                </div>
                            </div>
                            <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'></div>
                        </div>
                    </form>
                </div>
                <!-- End of Main Content -->
				<br>
				<br>
                <!-- Footer -->
                <?php include('footer.php'); ?>
                <!-- End of Footer -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- End of Page Wrapper -->
		
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Logout Modal-->
        <?php include "log_form.php"; ?>
    </div>

    <?php include "footer_links.php"; ?>
</body>
</html>
