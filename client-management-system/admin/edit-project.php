<?php
$page_title = "Edit Project";
include('../includes/header.php');
include('../includes/dbconnection.php');

if (!isset($_GET['id'])) {
    header("Location: manage-projects.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$error = '';
$success = '';

// Get project data
$sql = "SELECT * FROM projects WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$project = mysqli_fetch_assoc($result);

if (!$project) {
    header("Location: manage-projects.php");
    exit();
}

// Get clients for dropdown
$clients = mysqli_query($conn, "SELECT id, client_name FROM clients ORDER BY client_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    if (empty($client_id) || empty($project_name)) {
        $error = "Client and Project Name are required!";
    } else {
        $update_sql = "UPDATE projects SET 
                      client_id = '$client_id',
                      project_name = '$project_name',
                      description = '$description',
                      start_date = '$start_date',
                      end_date = '$end_date',
                      status = '$status'
                      WHERE id = '$id'";
        
        if (mysqli_query($conn, $update_sql)) {
            $success = "Project updated successfully!";
            // Refresh project data
            $result = mysqli_query($conn, $sql);
            $project = mysqli_fetch_assoc($result);
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Project</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="client_id" class="form-label">Client *</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                <?php 
                                mysqli_data_seek($clients, 0);
                                while ($client = mysqli_fetch_assoc($clients)): 
                                ?>
                                    <option value="<?php echo $client['id']; ?>" 
                                            <?php echo ($project['client_id'] == $client['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($client['client_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="project_name" class="form-label">Project Name *</label>
                            <input type="text" class="form-control" id="project_name" name="project_name" 
                                   value="<?php echo htmlspecialchars($project['project_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($project['description']); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo $project['start_date']; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo $project['end_date']; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" <?php echo ($project['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="in_progress" <?php echo ($project['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
                            <option value="completed" <?php echo ($project['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="on_hold" <?php echo ($project['status'] == 'on_hold') ? 'selected' : ''; ?>>On Hold</option>
                        </select>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="manage-projects.php" class="btn btn-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>