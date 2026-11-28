<?php
$page_title = "Manage Invoices";
include('../includes/header.php');
include('../includes/dbconnection.php');

// Delete invoice
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM invoices WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("Invoice deleted successfully!"); window.location.href="manage-invoices.php";</script>';
    } else {
        echo '<script>alert("Error deleting invoice!");</script>';
    }
}

// Get all invoices with client names
$sql = "SELECT i.*, c.client_name, p.project_name FROM invoices i 
        LEFT JOIN clients c ON i.client_id = c.id 
        LEFT JOIN projects p ON i.project_id = p.id 
        ORDER BY i.created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="card">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-receipt me-2"></i>Manage Invoices</h4>
        <a href="add-invoice.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Add New
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Invoice No</th>
                        <th>Client</th>
                        <th>Project</th>
                        <th>Amount</th>
                        <th>Tax</th>
                        <th>Total</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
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
                            case 'paid': $status_class = 'badge bg-success'; break;
                            case 'overdue': $status_class = 'badge bg-danger'; break;
                            default: $status_class = 'badge bg-warning';
                        }
                    ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td><?php echo htmlspecialchars($row['invoice_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                        <td><?php echo $row['project_name'] ? htmlspecialchars($row['project_name']) : 'N/A'; ?></td>
                        <td>$<?php echo number_format($row['amount'], 2); ?></td>
                        <td>$<?php echo number_format($row['tax'], 2); ?></td>
                        <td>$<?php echo number_format($row['total_amount'], 2); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['invoice_date'])); ?></td>
                        <td><?php echo date('d-m-Y', strtotime($row['due_date'])); ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td>
                            <a href="view-invoice.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="manage-invoices.php?delete_id=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this invoice?')">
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