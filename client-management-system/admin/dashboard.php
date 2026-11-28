<?php
$page_title = "Dashboard";
include('../includes/header.php');
include('../includes/dbconnection.php');

// Get counts
$client_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM clients"))['count'];
$project_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM projects"))['count'];
$invoice_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM invoices"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_amount) as total FROM invoices WHERE status='paid'"))['total'] ?? 0;

// Get recent activities
$recent_clients = mysqli_query($conn, "SELECT * FROM clients ORDER BY created_at DESC LIMIT 5");
$recent_projects = mysqli_query($conn, "SELECT p.*, c.client_name FROM projects p 
                                       LEFT JOIN clients c ON p.client_id = c.id 
                                       ORDER BY p.created_at DESC LIMIT 5");
?>

<div class="row g-3">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Clients</h6>
                        <h2 class="mb-0"><?php echo $client_count; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Projects</h6>
                        <h2 class="mb-0"><?php echo $project_count; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-project-diagram fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Invoices</h6>
                        <h2 class="mb-0"><?php echo $invoice_count; ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-file-invoice fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Revenue</h6>
                        <h2 class="mb-0">$<?php echo number_format($total_revenue, 2); ?></h2>
                    </div>
                    <div>
                        <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-3">
    <!-- Recent Clients -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Clients</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            while ($client = mysqli_fetch_assoc($recent_clients)):
                            ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($client['client_name']); ?></td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td><?php echo htmlspecialchars($client['phone']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="manage-clients.php" class="btn btn-primary btn-sm">View All Clients</a>
            </div>
        </div>
    </div>
    
    <!-- Recent Projects -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Recent Projects</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Project Name</th>
                                <th>Client</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            while ($project = mysqli_fetch_assoc($recent_projects)):
                                $status_class = '';
                                switch($project['status']) {
                                    case 'completed': $status_class = 'badge bg-success'; break;
                                    case 'in_progress': $status_class = 'badge bg-primary'; break;
                                    case 'on_hold': $status_class = 'badge bg-warning'; break;
                                    default: $status_class = 'badge bg-secondary';
                                }
                            ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo htmlspecialchars($project['project_name']); ?></td>
                                <td><?php echo htmlspecialchars($project['client_name']); ?></td>
                                <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <a href="manage-projects.php" class="btn btn-primary btn-sm">View All Projects</a>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>