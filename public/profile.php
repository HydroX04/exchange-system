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

        <!-- Sidebar -->
        <?php 
        // Display sidebar based on the expiration date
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
            <div id="content" style="background-color:<?php echo "$theme_main"; ?>;">

                <!-- Topbar -->
                <?php include "top-bar.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <?php
                // Display container based on the expiration date
                if ($expiration <= $date_now) {
                    echo "<div class='container-fluid disable' id='disable' style='background-color:$theme_main'>";
                } else {
                    echo "<div class='container-fluid enable' id='enable' style='background-color:$theme_main'>";
                }
                ?>
                <br>

                <!-- Theme Toggle Form -->
                <?php
                // Check if the theme is set to dark or light and set the checkbox accordingly
                $checked = ($theme_type == "dark") ? "checked" : "";
                echo "
                <form id='themeForm' action='update_theme.php' enctype='multipart/form-data' accept-charset='utf-8' method='post'>
                    <div class='mb-3' style='width:100%;text-align:right;'>
                        <label class='switch'>
                            <input type='hidden' name='link' value='profile'>
                            <input type='hidden' name='theme_type' value='$theme_type'>
                            <input type='hidden' name='username' value='$username'>
                            <input type='checkbox' value='1' $checked id='themeCheckbox'> 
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

                <!-- Update Profile Section -->
                <div class="row justify-content-center text-center mt-5" style="background-color:<?php echo "$theme_main"; ?>;">
                    <div class="col-xxl-6 col-xl-6 col-lg-6 col-m-12 col-sm-12 col-12">
                        <div class="card shadow mb-4">
                            <div class="card-body">
                                <label class="text-primary" style="font-size:25px;font-weight:600;">Update Profile</label><br><br>
                                <form action="update_profile.php" enctype="multipart/form-data" accept-charset="utf-8" method="post">
                                    <div class="row">
                                        <!-- Hidden Inputs -->
                                        <input type="hidden" name="link" value="profile">
                                        <input type="hidden" name="codexuser" value="<?php echo $codexuser; ?>">

                                        <!-- Username Input (Read-Only) -->
                                        <div class="form-input mb-4 col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="background-color:#fff;">
                                            <label style="position:relative;top:10px;width:90%;text-align:left;">Update Password</label><br>
                                            <input readonly name="username" value="<?php echo $username; ?>" 
                                                   style="border-radius:5px;color:#555;outline:none;height:55px;text-align:center;border:1px solid #444;width:90%;text-transform:none;" 
                                                   type="text">
                                        </div>

                                        <!-- New Password Input -->
                                        <div style="background-color:#fff;" class="mb-4 col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <input required name="password1" id="myInput" placeholder="New Password" 
                                                   style="border-radius:5px;color:#555;outline:none;height:55px;text-align:center;border:1px solid #444;width:90%;text-transform:none;" 
                                                   type="password">
                                        </div>

                                        <!-- Confirm Password Input -->
                                        <div style="background-color:#fff;" class="mb-4 col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <input required name="password2" id="myInput2" placeholder="Confirm Password" 
                                                   style="border-radius:5px;color:#555;outline:none;height:55px;text-align:center;border:1px solid #444;width:90%;text-transform:none;" 
                                                   type="password">
                                        </div>

                                        <!-- Show Password Checkbox -->
                                        <div style="background-color:#fff;" class="mb-4 col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <input type="checkbox" onclick="myFunction()" style="left:30px;float:left;outline:none;position:relative;width:30px;height:30px;border:0px solid;">
                                            <font style="position:relative;float:left;left:35px;">Show password</font>
                                        </div>

                                        <!-- Submit Button -->
                                        <div style="background-color:#fff;" class="mb-4 col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                            <?php echo "<center><button id='submit_button' type='submit' class='btn btn-lg bg-primary text-light' style='width:90%;'>Update Profile</button></center>"; ?>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Password Visibility Toggle Function -->
                    <script>
                        function myFunction() {
                            var x = document.getElementById("myInput");
                            if (x.type === "password") {
                                x.type = "text";
                            } else {
                                x.type = "password";
                            }

                            var y = document.getElementById("myInput2");
                            if (y.type === "password") {
                                y.type = "text";
                            } else {
                                y.type = "password";
                            }
                        }
                    </script>

                    <!-- Form Validation for Alphabets Only -->
                    <script>
                        function alphaOnly1(event) {
                            var value = String.fromCharCode(event.which);
                            var pattern = new RegExp(/^[0-9]+$/i);
                            return pattern.test(value);
                        }
                        $('#number').bind('keypress', alphaOnly1);    
                        $('#number2').bind('keypress', alphaOnly1);    

                        function alphaOnly4(event) {
                            var value = String.fromCharCode(event.which);
                            var pattern = new RegExp(/^[A-Z-0-9- -]+$/i);
                            return pattern.test(value);
                        }
                        $('#name').bind('keypress', alphaOnly4);
                        $('#name2').bind('keypress', alphaOnly4);
                    </script>
                </div> 
				
				<!-- End of Page Content -->

				<br>
				<br>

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
