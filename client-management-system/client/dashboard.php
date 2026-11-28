<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/dbconnection.php');

if (!isset($_SESSION['client_id']) || !$_SESSION['client_logged_in']) {
    header("Location: ../client-login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .welcome-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px;
            margin-top: 30px;
            animation: slideUp 0.5s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .profile-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            margin: 0 auto 25px;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .info-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            padding: 25px;
            margin-bottom: 25px;
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .info-card h5 {
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 12px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .btn-logout:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        .btn-edit {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .btn-edit:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .client-info p {
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .client-info strong {
            color: #555;
            min-width: 120px;
            display: inline-block;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .welcome-text {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
        }
        .login-time {
            background: #f8f9fa;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-users me-2"></i>
            Client Management System
        </a>
        <div class="navbar-nav ms-auto">
            <span class="nav-item nav-link text-white">
                <i class="fas fa-user-circle me-1"></i>
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['client_name']); ?></strong>
            </span>
            <a class="nav-item nav-link" href="logout.php">
                <button class="btn btn-sm btn-logout">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </button>
            </a>
        </div>
    </div>
</nav>

<div class="container">

    <div class="welcome-card">
        <div class="profile-icon">
            <?php echo strtoupper(substr($_SESSION['client_name'], 0, 1)); ?>
        </div>
        
        <h1 class="text-center mb-3">Welcome to Your Dashboard</h1>
        
        <div class="text-center mb-4">
            <span class="login-time">
                <i class="fas fa-clock me-1"></i>
                Logged in: <?php echo date('F j, Y, g:i a'); ?>
            </span>
        </div>
        
        <div class="text-center">
            <a href="#" class="btn btn-edit me-3">
                <i class="fas fa-edit me-1"></i> Edit Profile
            </a>
            <a href="#" class="btn btn-primary me-3">
                <i class="fas fa-key me-1"></i> Change Password
            </a>
            <a href="#" class="btn btn-info">
                <i class="fas fa-eye me-1"></i> View Profile
            </a>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-user me-2"></i> Personal Information</h5>
                <div class="client-info">
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['client_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['client_email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($_SESSION['client_phone'] ?: 'Not provided'); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-building me-2"></i> Company Information</h5>
                <div class="client-info">
                    <p><strong>Company:</strong> <?php echo htmlspecialchars($_SESSION['client_company'] ?: 'Not provided'); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($_SESSION['client_address'] ?: 'Not provided'); ?></p>
                    <p><strong>Client ID:</strong> CMS-<?php echo str_pad($_SESSION['client_id'], 4, '0', STR_PAD_LEFT); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">1</div>
                <div class="stat-label">Active Account</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number" id="currentDate"><?php echo date('M d'); ?></div>
                <div class="stat-label">Today's Date</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number" id="currentTime"><?php echo date('H:i'); ?></div>
                <div class="stat-label">Current Time</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-number">Professional</div>
                <div class="stat-label">Account Type</div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="info-card">
                <h5><i class="fas fa-history me-2"></i> Recent Activity</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Activity</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo date('Y-m-d H:i:s'); ?></td>
                                <td>Logged into dashboard</td>
                                <td><span class="badge bg-success">Success</span></td>
                            </tr>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime('-1 day')) . ' 10:30:00'; ?></td>
                                <td>Profile viewed</td>
                                <td><span class="badge bg-info">Info</span></td>
                            </tr>
                            <tr>
                                <td><?php echo date('Y-m-d', strtotime('-2 days')) . ' 14:15:00'; ?></td>
                                <td>Account created</td>
                                <td><span class="badge bg-primary">New</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateTime() {
    const now = new Date();
    
    const dateOptions = { month: 'short', day: 'numeric' };
    const dateString = now.toLocaleDateString('en-US', dateOptions);
    document.getElementById('currentDate').textContent = dateString;
    
    const timeString = now.toLocaleTimeString('en-US', { 
        hour12: false,
        hour: '2-digit',
        minute: '2-digit'
    });
    document.getElementById('currentTime').textContent = timeString;
}

updateTime();
setInterval(updateTime, 1000);
document.querySelectorAll('.stat-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
    });
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>

</body>
</html>