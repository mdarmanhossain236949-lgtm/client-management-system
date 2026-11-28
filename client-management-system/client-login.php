<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/dbconnection.php');

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Email and Password are required!";
    } else {
    
        $sql = "SELECT * FROM clients WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 1) {
            $client = mysqli_fetch_assoc($result);
            
            
            if ($password == $client['password']) {
                
                $_SESSION['client_id'] = $client['id'];
                $_SESSION['client_name'] = $client['client_name'];
                $_SESSION['client_email'] = $client['email'];
                $_SESSION['client_phone'] = $client['phone'];
                $_SESSION['client_company'] = $client['company'];
                $_SESSION['client_address'] = $client['address'];
                $_SESSION['client_logged_in'] = true;
                
                
                echo "<script>
                    alert('Login successful! Welcome " . addslashes($client['client_name']) . "');
                    window.location='client/dashboard.php';
                </script>";
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "Email not found! Please register first.";
        }
    }
    
    if (!empty($error)) {
        echo "<script>alert('" . addslashes($error) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login - Client Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .login-header p {
            color: #666;
            font-size: 16px;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 32px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        .form-control {
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        .input-group {
            position: relative;
        }
        .show-password-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #667eea;
            cursor: pointer;
            z-index: 10;
            font-size: 18px;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .links-container {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .links-container a {
            color: #667eea;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .links-container a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        .demo-info {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin-top: 25px;
        }
        .demo-info h6 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
            display: none;
        }
        .password-strength {
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
        .password-strength.weak { color: #dc3545; }
        .password-strength.medium { color: #ffc107; }
        .password-strength.strong { color: #28a745; }
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .remember-me input {
            margin-right: 8px;
        }
        .form-check-label {
            color: #555;
        }
        .floating-label {
            position: relative;
            margin-bottom: 25px;
        }
        .floating-label input {
            padding: 20px 15px 10px 15px;
        }
        .floating-label label {
            position: absolute;
            left: 15px;
            top: 15px;
            color: #999;
            transition: all 0.3s;
            pointer-events: none;
        }
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            top: 5px;
            font-size: 12px;
            color: #667eea;
        }
    </style>
</head>
<body>

<div class="login-container">
    
    <div class="logo">
        <i class="fas fa-users"></i>
    </div>
    
    
    <div class="login-header">
        <h2>CLIENT LOGIN</h2>
        <p>Access your dashboard</p>
    </div>
    
    
    <?php if(!empty($error)): ?>
    <div class="error-message" id="errorMessage">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
    <script>
        document.getElementById('errorMessage').style.display = 'block';
    </script>
    <?php endif; ?>
    
    <form method="post" id="loginForm">
        <div class="form-group floating-label">
            <input type="email" 
                   name="email" 
                   id="email" 
                   class="form-control" 
                   required
                   placeholder=" "
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            <label for="email"><i class="fas fa-envelope"></i> Email</label>
        </div>
        
        <div class="form-group floating-label">
            <div class="input-group">
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control" 
                       required
                       placeholder=" "
                       onkeyup="checkPasswordStrength(this.value)">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <button type="button" class="show-password-btn" onclick="togglePassword()">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div id="passwordStrength" class="password-strength"></div>
        </div>
        
        <button type="submit" name="login" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
        </button>
    </form>
    
    <div class="links-container">
        <a href="register.php">
            <i class="fas fa-user-plus"></i> Register Now
        </a>
        <span>|</span>
        <a href="index.php">
            <i class="fas fa-home"></i> Homepage
        </a>
    </div>
    
    
</div>

<script>

function togglePassword() {
    const passwordField = document.getElementById('password');
    const eyeIcon = document.querySelector('.show-password-btn i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.className = 'fas fa-eye-slash';
    } else {
        passwordField.type = 'password';
        eyeIcon.className = 'fas fa-eye';
    }
}



document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const errorDiv = document.getElementById('errorMessage');
    
    
    if (errorDiv) {
        errorDiv.style.display = 'none';
    }
    
  
    if (!email) {
        e.preventDefault();
        showError('Please enter your email address.');
        return false;
    }
    
    if (!validateEmail(email)) {
        e.preventDefault();
        showError('Please enter a valid email address.');
        return false;
    }
    
   
    if (!password) {
        e.preventDefault();
        showError('Please enter your password.');
        return false;
    }
    
    return true;
});

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showError(message) {
    let errorDiv = document.getElementById('errorMessage');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.id = 'errorMessage';
        errorDiv.className = 'error-message';
        document.querySelector('.login-header').after(errorDiv);
    }
    errorDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
    errorDiv.style.display = 'block';
    
    
    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
}
document.getElementById('email').focus();


if (localStorage.getItem('rememberEmail')) {
    document.getElementById('email').value = localStorage.getItem('rememberEmail');
    document.getElementById('remember').checked = true;
}

document.getElementById('loginForm').addEventListener('submit', function() {
    if (document.getElementById('remember').checked) {
        localStorage.setItem('rememberEmail', document.getElementById('email').value);
    } else {
        localStorage.removeItem('rememberEmail');
    }
});


document.getElementById('password').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        document.getElementById('loginForm').submit();
    }
});
</script>

</body>
</html>