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
	<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.6.0/dist/sweetalert2.all.min.js"></script>
</head>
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
    height: 360px;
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
    height: 350px;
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
    <?php $error = !empty($_GET['error']) ? $_GET['error'] : NULL; ?>
    <div class="container p-4">
        <div class="forms">
            <div class="form login">
                <center><span class="title">Recover Account</span></center>

               <form action='recover.php' enctype='multipart/form-data' accept-charset="utf-8" method="post">
                    <div class="input-field">
                        <input autocomplete='off' type="email" placeholder="Enter your Email" required name='email'>
                        <i class="uil uil-envelope icon"></i>
                    </div>
                    <div class="input-field button">
                        <input type="submit" value="Recover Account">
                    </div>
                </form>
				<div class="login-signup">
                    <span class="text">Back to Login
                        <a href="index.php" class="text signup-link">Login Now</a>
                    </span>
                </div>
			
            </div>
			
        </div>
    </div>
												   <?php
													// Display success or error SweetAlert if session messages exist
													if (isset($_SESSION['success'])): ?>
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
const container = document.querySelector(".container"),
      pwShowHide = document.querySelectorAll(".showHidePw"),
      pwFields = document.querySelectorAll(".password"),
      signUp = document.querySelector(".signup-link"),
      login = document.querySelector(".login-link"),
      contactInput = document.getElementById("contact"),
      emailInput1 = document.getElementById("email1"),
      emailInput2 = document.getElementById("email2"),
      loginForm = document.querySelector('.login form'),
      signupForm = document.querySelector('.signup form');

let formEnabled = true; // Flag to track if form is enabled

// Function to disable form
function disableForm() {
    pwFields.forEach(pwField => pwField.disabled = true);
    contactInput.disabled = true;
    emailInput1.disabled = true;
    emailInput2.disabled = true;
    formEnabled = false;
}

// Function to enable form
function enableForm() {
    pwFields.forEach(pwField => pwField.disabled = false);
    contactInput.disabled = false;
    emailInput1.disabled = false;
    emailInput2.disabled = false;
    formEnabled = true;
}

// Event listener for ESC key
document.addEventListener("keydown", event => {
    if (event.key === "Escape" && formEnabled) {
        disableForm();
    }
});

// JS code to show/hide password and change icon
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

// Password strength indicator
const passwordStrengthText = document.getElementById('password-strength-text');
const passwordStrengthMeter = document.getElementById('password-strength-meter');

pwFields.forEach(pwField => {
    pwField.addEventListener('input', () => {
        const password = pwField.value;
        const strength = calculatePasswordStrength(password);
        updatePasswordStrengthMeter(strength);
    });
});

function calculatePasswordStrength(password) {
    let strength = 0;

    // Criteria example: Minimum length
    if (password.length >= 8) {
        strength += 1;
    }

    // Criteria: Contains uppercase letters
    if (/[A-Z]/.test(password)) {
        strength += 1;
    }

    // Criteria: Contains lowercase letters
    if (/[a-z]/.test(password)) {
        strength += 1;
    }

    // Criteria: Contains numbers
    if (/[0-9]/.test(password)) {
        strength += 1;
    }

    // Criteria: Contains special characters
    if (/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {
        strength += 1;
    }

    return strength;
}

function updatePasswordStrengthMeter(strength) {
    // Update text based on strength level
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



// JS code to appear signup and login form
signUp.addEventListener("click", () => {
    container.classList.add("active");
    enableForm(); // Ensure form is enabled when switching
});
login.addEventListener("click", () => {
    container.classList.remove("active");
    enableForm(); // Ensure form is enabled when switching
});

// JS code to allow only numbers in the contact input field
contactInput.addEventListener("input", () => {
    contactInput.value = contactInput.value.replace(/\D/g, "");
});

// JS code to validate email format
emailInput1.addEventListener("change", () => {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailInput1.value)) {
        alert("Please enter a valid email address.");
        emailInput1.value = "";
    }
});

emailInput2.addEventListener("change", () => {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailInput2.value)) {
        alert("Please enter a valid email address.");
        emailInput2.value = "";
    }
});

// Initially enable the form
enableForm();
</script>



</body>
</html>