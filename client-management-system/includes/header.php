<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Management System</title>
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
  
    <link rel="stylesheet" href="../css/style.css">
    
 
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>
<body>
    <div class="d-flex" id="wrapper">
       
        <div class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4">
                <h3><i class="fas fa-users me-2"></i>CMS</h3>
                <p class="mb-0">Client Management System</p>
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="add-client.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-user-plus me-2"></i>Add Client
                </a>
                <a href="manage-clients.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-users me-2"></i>Manage Clients
                </a>
                <a href="add-project.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-project-diagram me-2"></i>Add Project
                </a>
                <a href="manage-projects.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-tasks me-2"></i>Manage Projects
                </a>
                <a href="add-invoice.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-file-invoice me-2"></i>Add Invoice
                </a>
                <a href="manage-invoices.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-receipt me-2"></i>Manage Invoices
                </a>
                <a href="logout.php" class="list-group-item list-group-item-action bg-dark text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>
        
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle me-1"></i> Admin
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="logout.php">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            
            <!-- Main Content -->
            <div class="container-fluid px-4">
                <div class="row my-4">
                    <div class="col">
                        <h2 class="border-bottom pb-2"><?php echo $page_title ?? 'Dashboard'; ?></h2>
                    </div>
                </div>