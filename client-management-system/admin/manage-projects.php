<?php
$page_title = "Manage Projects";
include('../includes/header.php');
include('../includes/dbconnection.php');

// Delete project
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM projects WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("Project deleted successfully!"); window.location.href="manage-projects.php";</script>';
    } else {
        echo '<script>alert("Error deleting project!");</script>';
    }
}

// Get all projects with client names
$sql = "SELECT p.*, c.client_name FROM projects p 
        LEFT JOIN clients c ON p.client_id = c.id 
        ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-tasks me-2"></i>Manage Projects</h4>
        <a href="add-project.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Add New
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Project Name</th>
                        <th>Client</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                        $status_class = '';
                        switch($row['status']) {
                            case 'completed': $status_class = 'badge bg-success'; break;
                            case 'in_progress': $status_class = 'badge bg-primary'; break;
                            case 'on_hold': $status_class = 'badge bg-warning'; break;
                            default: $status_class = 'badge bg-secondary';
                        }
                    ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($row['project_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . (strlen($row['description']) > 50 ? '...' : ''); ?></td>
                        <td><?php echo $row['start_date'] ? date('d-m-Y', strtotime($row['start_date'])) : 'N/A'; ?></td>
                        <td><?php echo $row['end_date'] ? date('d-m-Y', strtotime($row['end_date'])) : 'N/A'; ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?></span></td>
                        <td>
                            <a href="edit-project.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="manage-projects.php?delete_id=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this project?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>