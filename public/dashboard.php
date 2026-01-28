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
        <div id="content-wrapper" class="d-flex flex-column">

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
                                <input type='hidden' name='link' value='dashboard'>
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
                    // Fetch current currency type from the database
                    $currency_type = "SELECT * FROM cash_settings WHERE username='$username'";
                    $currency_type_result = $db->query($currency_type);
                    while ($row = $currency_type_result->fetchArray(SQLITE3_ASSOC)) {
                        $currency = $row['type'];
                    }

                    // Fetch currency name based on the current currency type
                    $c_name = "SELECT * FROM currency_types WHERE type='$currency'";
                    $c_name_result = $db->query($c_name);
                    while ($row = $c_name_result->fetchArray(SQLITE3_ASSOC)) {
                        $currency_name = $row['name'];
                        $currency_type = $row['type'];
                    }
                    ?>

                    <!-- Dashboard Section -->
                    <div id='dashboard' class='row mb-5'>
                        <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'>
                        </div>
                        <div class='col-xxl-10 col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12'>
                            <form id="currency-form" action='update_currecny_type.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
                                <!-- Hidden fields for user data -->
                                <input type='hidden' name='codexuser' value='<?php echo "$codexuser"; ?>'>
                                <input type='hidden' name='username' value='<?php echo "$username"; ?>'>
                                <input type='hidden' name='link' value='dashboard'>
                                
                                <!-- Currency Dropdown -->
                                <select name="currency" id="currency" 
                                    <?php echo "style='text-transform:uppercase;font-weight:600;font-size:30px;color:$theme_font;outline:none;border:none;border-bottom:0px solid $theme_font;background-color:$theme_main;' "; ?> 
                                    onchange="document.getElementById('currency-form').submit();">
                                    <?php
                                    echo "<option value=''>$currency_type - $currency_name</option>";
                                    // Fetch other available currencies
                                    $currency_check = "SELECT * FROM currency_types WHERE type NOT LIKE '$currency' AND username='$username'";
                                    $currency_check_result = $db->query($currency_check);
                                    while ($row = $currency_check_result->fetchArray(SQLITE3_ASSOC)) {
                                        $currency_c = $row['type'];
                                        $currency_n = $row['name'];
                                        echo "<option style='text-transform:uppercase;' value='$currency_c'>$currency_c - $currency_n</option>";
                                    }
                                    ?>
                                </select>
                            </form>

                            <?php 
                            // Fetch income data for the selected currency
                            $income = "SELECT * FROM income WHERE currency='$currency' AND username='$username' LIMIT 20";
                            $income_result = $db->query($income);
                            $m_income = array(); // Initialize the array outside the loop

                            while ($row = $income_result->fetchArray(SQLITE3_ASSOC)) {
                                $revenue_show = $row['amount'];
                                $rev_date = $row['date'];
                                $type = $row['type']; // Get the type from the income row

                                // Append to the array in each iteration with 'type' included
                                $m_income[] = array(
                                    "label" => $rev_date,
                                    "y" => $revenue_show,
                                    "type" => $type // Include type here
                                );
                            }

                            // Fetch expense data for the selected currency
                            $expense = "SELECT * FROM expense WHERE currency='$currency' AND username='$username' LIMIT 20";
                            $expense_result = $db->query($expense);
                            $m_expense = array(); // Initialize the array outside the loop

                            while ($row = $expense_result->fetchArray(SQLITE3_ASSOC)) {
                                $expense_show = $row['amount'];
                                $ex_date = $row['date'];
                                $type = $row['type'];

                                // Append to the array in each iteration with 'type' included
                                $m_expense[] = array(
                                    "label" => $ex_date,
                                    "y" => $expense_show,
                                    "type" => $type // Include type here
                                );
                            }
                            ?>

                            <!-- Graph Display -->
                            <script>
                            window.onload = function () {
                                var chart = new CanvasJS.Chart("chartContainer", {
                                    animationEnabled: true,
                                    title: {
                                        text: "Income & Expenses Graph - <?php echo "$currency"; ?>"
                                    },
                                    axisX: {
                                        valueFormatString: "DD MMM,YY"
                                    },
                                    axisY: {
                                        title: "Currency Exchanger App",
                                        suffix: " <?php echo "$currency_type"; ?>"
                                    },
                                    legend: {
                                        cursor: "pointer",
                                        fontSize: 16,
                                        itemclick: toggleDataSeries
                                    },
                                    toolTip: {
                                        shared: true,
                                        content: function(e) {
                                            var content = "<strong>" + e.entries[0].dataPoint.label + "</strong><br/>";
                                            e.entries.forEach(function(entry) {
                                                content += entry.dataSeries.name + ": " + entry.dataPoint.y + " " + "<?php echo "$currency_type"; ?>" + "<br/>";
                                                content += "Type: " + entry.dataPoint.type + "<br/>"; // Display the type here
                                            });
                                            return content;
                                        }
                                    },
                                    theme: "<?php echo "{$theme_graph}" ?>",
                                    data: [{
                                        name: "Income",
                                        type: "column",
                                        color: "#16ab48",
                                        yValueFormatString: "<?php echo "$currency_type"; ?> #0.##",
                                        showInLegend: true,
                                        dataPoints: <?php echo json_encode($m_income, JSON_NUMERIC_CHECK); ?>
                                    },
                                    {
                                        name: "Expenses",
                                        type: "column",
                                        yValueFormatString: "<?php echo "$currency_type"; ?> #0.##",
                                        showInLegend: true,
                                        dataPoints: <?php echo json_encode($m_expense, JSON_NUMERIC_CHECK); ?>
                                    }]
                                });
                                chart.render();

                                function toggleDataSeries(e) {
                                    if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
                                        e.dataSeries.visible = false;
                                    } else {
                                        e.dataSeries.visible = true;
                                    }
                                    chart.render();
                                }
                            }
                            </script>

                            <!-- Chart Container -->
                            <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                            <br><br>

                            <?php
                            // Fetch exchange rates using an external API
                            $apiKey = '43e7423fd61fded69bdc2fce';
                            $baseCurrency = $currency;
                            $url = "https://v6.exchangerate-api.com/v6/$apiKey/latest/$baseCurrency";

                            // Initialize cURL session
                            $ch = curl_init();
                            curl_setopt($ch, CURLOPT_URL, $url);
                            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                            // Execute API request
                            $response = curl_exec($ch);

                            // Check for errors
                            if (curl_errno($ch)) {
                                echo 'Error:' . curl_error($ch);
                                curl_close($ch);
                                exit;
                            }

                            // Close cURL session
                            curl_close($ch);

                            // Decode JSON response
                            $data = json_decode($response, true);

                            // Check if data is available
                            if (isset($data['conversion_rates'])) {
                                $rates = $data['conversion_rates'];
                                echo "<h2 style='color:$theme_font;'>Exchange Rates (Base: $baseCurrency)</h2>";
                                echo "<table border='1' style='width:100%;'>
                                        <tr style='border:2px solid $theme_font;color:$theme_font;'>
                                            <th>Currency</th>
                                            <th>Rate</th>
                                        </tr>";

                                // Loop through rates and display them in a table
                                $specificCurrencies = [];
                                $c_name = "SELECT * FROM currency_types WHERE type!='$currency' ORDER BY id";
                                $c_name_result = $db->query($c_name);
                                while ($row = $c_name_result->fetchArray(SQLITE3_ASSOC)) {
                                    $currency_type = $row['type'];
                                    $specificCurrencies[] = $currency_type; // Add currency to the array
                                }

                                // Display exchange rates for specific currencies
                                foreach ($rates as $currency => $rate) {
                                    if (in_array($currency, $specificCurrencies)) {
                                        echo "<tr style='border:2px solid $theme_font;color:$theme_font;'>
                                                <td>$currency</td>
                                                <td>$rate</td>
                                              </tr>";
                                    }
                                }
                                echo "</table>";
                            } else {
                                echo "Failed to retrieve exchange rates.";
                            }
                            ?>
                        </div>
                        <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'>
                        </div>
                    </div>
                </div>
                <!-- End of Main Content -->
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
