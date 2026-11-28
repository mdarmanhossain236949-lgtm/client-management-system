<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $client_name = mysqli_real_escape_string($conn, trim($_POST['client_name']));
    $email       = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password    = $_POST['password'];
    $cpassword   = $_POST['cpassword'];
    $phone       = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $company     = mysqli_real_escape_string($conn, trim($_POST['company']));
    $address     = mysqli_real_escape_string($conn, trim($_POST['address']));

    $errors = [];

    if (empty($client_name)) {
        $errors[] = "Client name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    $check_email_sql = "SELECT id FROM clients WHERE email = '$email'";
    $check_email_result = mysqli_query($conn, $check_email_sql);
    
    if (mysqli_num_rows($check_email_result) > 0) {
        $errors[] = "Email already exists!";
    }

    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif ($password !== $cpassword) {
        $errors[] = "Password and Confirm Password do not match";
    } 
    
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
    }

    if (!empty($errors)) {
        $error_message = implode("\\n", $errors);
        echo "<script>alert('" . addslashes($error_message) . "');</script>";
    } else {
        
        $hashed_password = $password; 
        
        $sql = "INSERT INTO clients (client_name, email, password, phone, company, address, created_at) 
                VALUES ('$client_name', '$email', '$hashed_password', '$phone', '$company', '$address', NOW())";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration successful! You can now login.');</script>";
            echo "<script>window.location='register.php';</script>";
            exit();
        } else {
            $error_msg = "Error: " . mysqli_error($conn);
            error_log($error_msg);
            echo "<script>alert('Registration failed. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Client Registration</title>
<link rel="stylesheet" href="css/reg-bootstrap.css">
<link rel="stylesheet" href="css/reg-style.css?ver=<?=time()?>">
<style>
    .password-wrapper {
        position: relative;
    }
    .show-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
    }
    #password-rules {
        list-style: none;
        padding-left: 0;
        margin-top: 5px;
        font-size: 14px;
    }
    #password-rules li {
        margin: 2px 0;
    }
    .valid {
        color: green;
    }
    .invalid {
        color: red;
    }
</style>
</head>

<body>

<div class="container" style="max-width:600px;margin-top:50px;">
<h2 class="text-center">CLIENT REGISTRATION</h2>

<?php if(isset($conn) && mysqli_ping($conn)): ?>
<div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:5px;">
</div>
<?php endif; ?>

<form method="post" id="regForm" onsubmit="return validateForm()">

<div class="form-group">
<label>Name *</label>
<input type="text" name="client_name" class="form-control" required minlength="2" maxlength="100">
</div>

<div class="form-group">
<label>Email *</label>
<input type="email" name="email" class="form-control" required pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$">
</div>

<div class="form-group">
<label>Phone</label>
<input type="tel" name="phone" class="form-control" maxlength="20">
</div>

<div class="form-group">
<label>Company</label>
<input type="text" name="company" class="form-control" maxlength="100">
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" class="form-control" rows="3" maxlength="500"></textarea>
</div>

<div class="form-group">
<label>Password *</label>
<div class="password-wrapper">
<input type="password" id="password" name="password" class="form-control" 
       placeholder="Enter a password" required minlength="8"
       onkeyup="validatePassword()">
<button type="button" class="show-btn" onclick="togglePassword('password')">👁</button>
</div>

<ul id="password-rules">
  <li id="rule-length" class="invalid">✓ At least 8 characters</li>
  <li id="rule-uppercase" class="invalid">✓ At least 1 uppercase letter (A–Z)</li>
  <li id="rule-number" class="invalid">✓ At least 1 number</li>
</ul>
</div>

<div class="form-group">
<label>Confirm Password *</label>
<div class="password-wrapper">
<input type="password" id="cpassword" name="cpassword" class="form-control" 
       placeholder="Re-enter password" required minlength="8"
       onkeyup="checkPasswordMatch()">
<button type="button" class="show-btn" onclick="togglePassword('cpassword')">👁</button>
</div>
<small id="password-match" style="display:none; color:red;">Passwords do not match!</small>
<small id="password-match-success" style="display:none; color:green;">Passwords match!</small>
</div>

<button type="submit" name="submit" class="btn btn-primary btn-block">
Register
</button>

</form>

<p style="margin-top:20px;">
    Already have an account? <a href="client-login.php">Login here</a><br>
    <a href="index.php">Back to Homepage</a>
</p>

</div>

<script>
function togglePassword(id) {
    var x = document.getElementById(id);
    var btn = x.nextElementSibling;
    if (x.type === "password") {
        x.type = "text";
        btn.textContent = "🙈";
    } else {
        x.type = "password";
        btn.textContent = "👁";
    }
}

function validatePassword() {
    var password = document.getElementById('password').value;
    
    // Length check
    if (password.length >= 8) {
        document.getElementById('rule-length').className = 'valid';
    } else {
        document.getElementById('rule-length').className = 'invalid';
    }
    
    // Uppercase check
    if (/[A-Z]/.test(password)) {
        document.getElementById('rule-uppercase').className = 'valid';
    } else {
        document.getElementById('rule-uppercase').className = 'invalid';
    }
    
    // Number check
    if (/[0-9]/.test(password)) {
        document.getElementById('rule-number').className = 'valid';
    } else {
        document.getElementById('rule-number').className = 'invalid';
    }
}

function checkPasswordMatch() {
    var password = document.getElementById('password').value;
    var cpassword = document.getElementById('cpassword').value;
    var matchError = document.getElementById('password-match');
    var matchSuccess = document.getElementById('password-match-success');
    
    if (cpassword === '') {
        matchError.style.display = 'none';
        matchSuccess.style.display = 'none';
        return;
    }
    
    if (password !== cpassword) {
        matchError.style.display = 'block';
        matchSuccess.style.display = 'none';
    } else {
        matchError.style.display = 'none';
        matchSuccess.style.display = 'block';
    }
}

function validateForm() {
    var password = document.getElementById('password').value;
    var cpassword = document.getElementById('cpassword').value;
    
    // Basic validation
    if (password.length < 8) {
        alert('Password must be at least 8 characters long');
        return false;
    }
    
    if (!/[A-Z]/.test(password)) {
        alert('Password must contain at least one uppercase letter');
        return false;
    }
    
    if (!/[0-9]/.test(password)) {
        alert('Password must contain at least one number');
        return false;
    }
    
    if (password !== cpassword) {
        alert('Passwords do not match');
        return false;
    }
    
    return true;
}
</script>

</body>
</html>