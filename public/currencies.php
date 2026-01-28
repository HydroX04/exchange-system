<?php 
session_start(); 
include "header.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include "header_links.php"; ?>
    <!-- Include SweetAlert2 for notifications -->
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
            input::placeholder {
                color: <?php echo "$theme_main"; ?>; /* Customize placeholder color */
            }
        </style>

        <!-- Sidebar -->
        <?php 
        // Check if the expiration date has passed and display the sidebar accordingly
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
        <div id="content-wrapper" <?php echo "style='background-color:$theme_main'"; ?>>

            <!-- Main Content -->
            <div id="content" <?php echo "style='background-color:$theme_main'"; ?>>

                <!-- Topbar -->
                <?php include "top-bar.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <?php
                // Check if the expiration date has passed and adjust the page content styling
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
                                <input type='hidden' name='link' value='currencies'>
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
                    // Submit the form when the checkbox is toggled
                    document.getElementById('themeCheckbox').addEventListener('change', function() {
                        document.getElementById('themeForm').submit();
                    });
                    </script>

                    <!-- Add New Currency Form -->
                    <div id='dashboard' class='row mb-5'>
                        <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'></div>
                        <div class='col-xxl-10 col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12'>
                            <form id='exchanger' action='add_currency.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
                                <!-- Hidden fields for user data -->
                                <input type='hidden' name='codexuser' value='<?php echo "$codexuser"; ?>'>
                                <input type='hidden' name='username' value='<?php echo "$username"; ?>'>
                                <input type='hidden' name='link' value='currencies'>
                                
                                <!-- Currency Code Input -->
                                <div class='row'>
                                    <div class='col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-3'>
                                        <input 
                                            name="type"
                                            autocomplete="off"
                                            required
                                            maxlength="3"
                                            type="text" 
                                            placeholder="Currency Code"
                                            pattern="[A-Za-z]{1,4}"
                                            <?php echo "style='background-color:#fff;text-align:center;width:100%;height:60px;border-radius:5px;border:none;outline:none;font-size:30px;'"; ?>
                                        >
                                    </div>

                                    <!-- Currency Name Input -->
                                    <div class='col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-3'>
                                        <input 
                                            name='name'
                                            autocomplete='off'
                                            required
                                            maxlength='100'
                                            type="text" 
                                            placeholder='Currency Name'
                                            <?php echo "style='background-color:#fff;text-align:center;width:100%;height:60px;border-radius:5px;border:none;outline:none;font-size:30px;'"; ?>
                                        >
                                    </div>

                                    <!-- Submit Button -->
                                    <div class='col-xxl-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-3'>
                                        <button class='btn btn-lg bg-primary text-light' type='submit' style='width:100%;height:60px;font-size:30px;'>Add New Currency</button>
                                    </div>
                                </div>
                            </form>

                            <!-- Currency List Table -->
                            <div class="card shadow border-0">
                                <div class="card-header py-3" style='background-color:<?php echo "{$theme_box_top}"; ?>;'>
                                    <h6 style='position:relative;font-weight:600;font-size:2vw;top:3px;color:#fff;'>Currency List</h6>
                                </div>
                                <div class="card-body" style='background-color:<?php echo "{$theme_box}"; ?>;'>
                                    <div class="table-responsive" style='background-color:<?php echo "{$theme_box}"; ?>;'>
                                        <table class="table table-bordered delay" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr style='font-size:1vw;color:<?php echo "{$theme_text}"; ?>;background-color:<?php echo "{$theme_box}"; ?>;'>
                                                    <th width='5%' style='text-align:center;border:1px solid <?php echo "{$theme_border}"; ?>;'>#</th>
                                                    <th width='20%' style='text-align:center;border:1px solid <?php echo "{$theme_border}"; ?>;'>Currency Code</th>
                                                    <th width='60%' style='text-align:center;border:1px solid <?php echo "{$theme_border}"; ?>;'>Name</th>
                                                    <th width='15%' style='border:1px solid <?php echo "{$theme_border}"; ?>;'>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody style='text-align:center;color:<?php echo "{$theme_text}"; ?>;font-size:10px;font-weight:200;'>
                                                <?php 
                                                // Fetch and display the currencies from the database
                                                $counter = 1;
                                                $check_user_id = "SELECT * FROM currency_types WHERE username='$username' ORDER BY ID DESC";
                                                $check_user_id_result = $db->query($check_user_id);
                                                while ($row = $check_user_id_result->fetchArray(SQLITE3_ASSOC)) {
                                                    $id = $row['id'];
                                                    $type = $row['type'];
                                                    $name = $row['name'];
                                                    
                                                    echo "
                                                    <tr style='font-size:1vw;text-align:center;'>
                                                        <td style='border:1px solid $theme_border;'>$counter</td>
                                                        <td style='border:1px solid $theme_border;'>$type</td>
                                                        <td style='border:1px solid $theme_border;'>$name</td>
                                                        <td style='border:1px solid $theme_border;'><a href='delete_currencies.php?linkname=currencies&codexuser=$codexuser&id=$id' onclick=\"if(confirm('Confirm To Delete Currency?')){}else{return false;};\" class='btn btn-sm text-light bg-danger'>Delete</a></td>
                                                    </tr>
                                                    ";
                                                    $counter++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='col-xxl-1 col-xl-1 col-lg-1 col-md-12 col-sm-12 col-12'></div>
                    </div>

                </div>
                <!-- End of Main Content -->

                <!-- Footer -->
                <?php include('footer.php'); ?>
                <!-- End of Footer -->

            </div>
        </div>
        <!-- End of Content Wrapper -->
    </div>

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
