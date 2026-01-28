<?php session_start(); ?>
<!DOCTYPE html>
<!-- Coding By CodingNepal - codingnepalweb.com -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ===== Iconscout CSS ===== -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

    <!-- ===== CSS ===== -->
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/icon.ico">
    <title>Convert MO'TO</title> 
</head>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.all.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<style>
/* ===== Google Font Import - Poppins ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body{
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #212020;
}

.container{
    position: relative;
    max-width: 470px;
    width: 100%;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    margin: 0 20px;
}

.container .forms{
    display: flex;
    align-items: center;
    height: 440px;
    width: 200%;
    transition: height 0.2s ease;
}

.container .form{
    width: 50%;
    padding: 30px;
    background-color: #fcfcfc;
    transition: margin-left 0.18s ease;
}

.container.active .login{
    margin-left: -50%;
    opacity: 0;
    transition: margin-left 0.18s ease, opacity 0.15s ease;
}

.container .signup{
    opacity: 0;
    transition: opacity 0.09s ease;
}
.container.active .signup{
    opacity: 1;
    transition: opacity 0.2s ease;
}

.container.active .forms{
    height: 650px;
}
.container .form .title{
    position: relative;
    font-size: 27px;
    font-weight: 600;
}

.form .title::before{
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    height: 3px;
    width: 30px;
    background-color: red;
    border-radius: 25px;
}

.form .input-field{
    position: relative;
    height: 50px;
    width: 100%;
    margin-top: 30px;
}

.input-field input{
    position: absolute;
    height: 100%;
    width: 100%;
    padding: 0 35px;
    border: none;
    outline: none;
    font-size: 16px;
    border-bottom: 2px solid #ccc;
    border-top: 2px solid transparent;
    transition: all 0.2s ease;
}

.input-field input:is(:focus, :valid){
    border-bottom-color: #4070f4;
}

.input-field i{
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    font-size: 23px;
    transition: all 0.2s ease;
}

.input-field input:is(:focus, :valid) ~ i{
    color: #4070f4;
}

.input-field i.icon{
    left: 0;
}
.input-field i.showHidePw{
    right: 0;
    cursor: pointer;
    padding: 10px;
}

.form .checkbox-text{
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 20px;
}

.checkbox-text .checkbox-content{
    display: flex;
    align-items: center;
}

.checkbox-content input{
    margin-right: 10px;
    accent-color: #4070f4;
}

.form .text{
    color: #333;
    font-size: 14px;
}

.form a.text{
    color: #4070f4;
    text-decoration: none;
}
.form a:hover{
    text-decoration: underline;
}

.form .button{
    margin-top: 35px;
}

.form .button input{
    border: none;
    color: #fff;
    font-size: 17px;
    font-weight: 500;
    letter-spacing: 1px;
    border-radius: 6px;
    background-color: #4070f4;
    cursor: pointer;
    transition: all 0.3s ease;
}

.button input:hover{
    background-color: #265df2;
}

.form .login-signup{
    margin-top: 30px;
    text-align: center;
}
</style>
<body>
    <?php $error = !empty($_GET['notification']) ? $_GET['notification'] : NULL; ?>
    <div class="container p-4">
        <div class="forms">
            <div class="form login">
                <center><span class="title">Convert MO'TO</span></center>

               <form action='login.php' enctype='multipart/form-data' accept-charset="utf-8" method="post">
                    <div class="input-field">
                        <input autocomplete='off' type="text" placeholder="Enter your Username" required name='username'>
                        <i class="uil uil-envelope icon"></i>
                    </div>
                    <div class="input-field">
                        <input autocomplete='off' type="password" class="password" placeholder="Enter your password" required name='password'>
                        <i class="uil uil-lock icon"></i>
                        <i class="uil uil-eye-slash showHidePw"></i>
                    </div>

                    <div class="checkbox-text">
                        <div class="checkbox-content">
                            <input type="checkbox" id="logCheck">
                            <label for="logCheck" class="text">Remember me</label>
                        </div>
                    </div>

                    <div class="input-field button">
                        <input type="submit" value="Login">
                    </div>
					<div style='width:100%;text-align:center;'>
					<a href='forgot_password.php' style='text-decoration: none;' class='text-primary'>Forgot Password
					</a>
					</div>
                </form>
				
                <div class="login-signup">
                    <span class="text">Not a member?
                        <a href="#" class="text signup-link">Signup Now</a>
                    </span>
                </div>
			
            </div>
			
            <!-- Registration Form -->
            <div class="form signup">
                <span class="title">Registration</span>

                <form action='register.php' enctype='multipart/form-data' accept-charset="utf-8" method="post" class="signup-form">
                    <div class="input-field">
                        <input autocomplete='off' type="text" maxlength='25' name='username' placeholder="Enter your name" required>
                        <i class="uil uil-user"></i>
                    </div>
                    <div class="input-field">
                        <input  autocomplete='off'  maxlength='50' name='email' type="email" placeholder="Enter your email" required id='email2'>
                        <i class="uil uil-envelope icon"></i>
                    </div>
					<div class="input-field">
						<input  autocomplete='off'  maxlength='11' name='contact' type="text" placeholder="Enter your Contact" required id="contact">
						<i class="uil uil-phone"></i>
					</div>
					<div class="input-field">
						<input type="password" name="password1" class="password" placeholder="Create a password" required>
						<i class="uil uil-lock icon"></i>
					</div>
					<div class="password-strength">
						<div class="strength-text">Password Strength: <span id="password-strength-text"></span></div>
						<div class="strength-meter">
							<div id="password-strength-meter"></div>
						</div>
					</div>
					<div class="input-field">
						<input type="password" name="password2" class="password" placeholder="Confirm a password" required>
						<i class="uil uil-lock icon"></i>
						<i class="uil uil-eye-slash showHidePw"></i>
					</div>

                    <div class="checkbox-text">
                        <div class="checkbox-content">
                            <input type="checkbox" id="termCon">
                            <label for="termCon" class="text">I accepted all terms and conditions</label>
                        </div>
                    </div>

                    <div class="input-field button">
                        <input type="submit" value="Signup">
                    </div>
                </form>

                <div class="login-signup mb-2">
                    <span class="text">Already a member?
                        <a href="#" class="text login-link">Login Now</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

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
<script>
// Function to calculate password strength
function calculatePasswordStrength(password) {
    let strength = 0;

    if (password.length >= 8) strength += 1;
    if (/[A-Z]/.test(password)) strength += 1;
    if (/[a-z]/.test(password)) strength += 1;
    if (/[0-9]/.test(password)) strength += 1;
    if (/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) strength += 1;

    return strength;
}

// Function to update password strength meter
function updatePasswordStrengthMeter(strength) {
    const passwordStrengthText = document.getElementById('password-strength-text');
    const passwordStrengthMeter = document.getElementById('password-strength-meter');

    switch (strength) {
        case 0:
            passwordStrengthText.textContent = "Very Weak";
            passwordStrengthMeter.style.width = "20%";
            passwordStrengthMeter.style.backgroundColor = "#ff6961";
            break;
        case 1:
            passwordStrengthText.textContent = "Weak";
            passwordStrengthMeter.style.width = "40%";
            passwordStrengthMeter.style.backgroundColor = "#ffcc5c";
            break;
        case 2:
            passwordStrengthText.textContent = "Moderate";
            passwordStrengthMeter.style.width = "60%";
            passwordStrengthMeter.style.backgroundColor = "#ffeead";
            break;
        case 3:
            passwordStrengthText.textContent = "Strong";
            passwordStrengthMeter.style.width = "80%";
            passwordStrengthMeter.style.backgroundColor = "#a7e9af";
            break;
        case 4:
            passwordStrengthText.textContent = "Very Strong";
            passwordStrengthMeter.style.width = "100%";
            passwordStrengthMeter.style.backgroundColor = "#70e000";
            break;
        default:
            passwordStrengthText.textContent = "";
            passwordStrengthMeter.style.width = "0%";
            break;
    }
}

// Event listener for password input to dynamically show password strength
const passwordField = document.querySelector("input[name='password1']");
passwordField.addEventListener('input', function() {
    const password = passwordField.value;
    const strength = calculatePasswordStrength(password);
    updatePasswordStrengthMeter(strength);
});

// Password validation function
function validatePasswordStrength(password) {
    const strength = calculatePasswordStrength(password);
    if (strength < 3) {
        alert("Your password is too weak. Please create a stronger password.");
        return false;
    }
    return true;
}

// Event listener to trigger password validation on form submit
const signupForm = document.querySelector('.signup-form');
signupForm.addEventListener('submit', function(event) {
    const password1 = document.querySelector("input[name='password1']").value;
    const termCon = document.getElementById('termCon'); // Get the checkbox element

    // Check if the terms and conditions checkbox is checked
    if (!termCon.checked) {
        alert("You must accept the terms and conditions to proceed.");
        event.preventDefault(); // Prevent form submission
        return; // Stop further execution
    }

    // Password strength validation
    if (!validatePasswordStrength(password1)) {
        event.preventDefault(); // Prevent form submission if password is weak
    }
});

// JS code to show/hide password and change icon
const pwShowHide = document.querySelectorAll(".showHidePw");
const pwFields = document.querySelectorAll(".password");

pwShowHide.forEach(eyeIcon => {
    eyeIcon.addEventListener("click", () => {
        pwFields.forEach(pwField => {
            if (pwField.type === "password") {
                pwField.type = "text";
                pwShowHide.forEach(icon => {
                    icon.classList.replace("uil-eye-slash", "uil-eye");
                });
            } else {
                pwField.type = "password";
                pwShowHide.forEach(icon => {
                    icon.classList.replace("uil-eye", "uil-eye-slash");
                });
            }
        });
    });
});

// JS code to allow only numbers in the contact input field
const contactInput = document.getElementById("contact");
contactInput.addEventListener("input", () => {
    contactInput.value = contactInput.value.replace(/\D/g, "");
});

// Toggle between login and signup forms
document.querySelector('.signup-link').addEventListener('click', () => {
    document.querySelector('.container').classList.add('active');
});
document.querySelector('.login-link').addEventListener('click', () => {
    document.querySelector('.container').classList.remove('active');
});

</script>

</body>
</html>
