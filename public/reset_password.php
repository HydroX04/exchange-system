<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/icon.ico">
    <title>Convert MO'TO</title> 
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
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
    height:650px;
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
    <?php 
		require_once('connect.php');
		$email = $_POST['email'];
		$unicode = $_POST['unicode'];
		
		$check_if_active_user = "SELECT * FROM user WHERE email='$email' AND recovery='$unicode'";
		$check_if_active_user_result = $db->query($check_if_active_user);
		while ($row = $check_if_active_user_result->fetchArray(SQLITE3_ASSOC)) {
		$recovery = $row['recovery'];
		$username = $row['username'];
		}	
	?>
    <div class="container p-4">
        <div class="forms">
            <div class="form login">
                <center><span class="title">Recover Account</span></center>
					<form action='recover_password.php' enctype='multipart/form-data' accept-charset="utf-8" method="post">
					<input type='hidden' name='recovery' value='<?php echo"$unicode"; ?>'>
						<div class="input-field">
							<input readonly autocomplete='off' type="text" name='email' value='<?php echo"$email"; ?>'>
							<i class="fa fa-envelope" aria-hidden="true"></i>
						</div>
						<div class="input-field">
							<input autocomplete='off' type="text" placeholder="Activation Code" required name='passcode'>
							<i class="fa fa-cogs" aria-hidden="true"></i>
						</div>
						<div class="input-field">
							<input autocomplete='off' type="text" value='<?php echo"$username"; ?>' required name='username'>
							<i class="fa fa-user" aria-hidden="true"></i>
						</div>
						<div class="input-field">
							<input id="password1" autocomplete='off' type="password" placeholder="New Password" required name='password1'>
							<i class="fa fa-key" aria-hidden="true"></i>
						</div>
						<div class="input-field">
							<input id="password2" autocomplete='off' type="password" placeholder="Repeat Password" required name='password2'>
							<i class="fa fa-key" aria-hidden="true"></i>
						</div>
						<div class="input-field">
							<input type='checkbox' onclick="myFunction()" style='left:30px;float:left;outline:none;position:relative;width:20px;height:20px;border:0px solid;'>
							<span style='position:relative;float:left;left:55px;'>Show password</span>
						</div>
						<div class="input-field button">
							<input id="submitButton" type="submit" value="Recover Account" disabled>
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
    // Function to check if passwords match
    function checkPasswords() {
        const password1 = document.getElementById('password1').value;
        const password2 = document.getElementById('password2').value;
        const submitButton = document.getElementById('submitButton');

        if (password1 === password2) {
            submitButton.disabled = false; // Enable submit if passwords match
        } else {
            submitButton.disabled = true; // Disable submit if passwords don't match
        }
    }

    // Event listeners for the password fields
    document.getElementById('password1').addEventListener('input', checkPasswords);
    document.getElementById('password2').addEventListener('input', checkPasswords);

    // Ensure the submit button is disabled initially until passwords match
    document.addEventListener('DOMContentLoaded', function() {
        checkPasswords();  // Initial check when the page loads
    });
</script>

<script>
function myFunction() {
  var x = document.getElementById("password1");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }

  var x = document.getElementById("password2");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>

</body>
</html>
