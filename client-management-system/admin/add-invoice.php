<?php
$page_title = "Add New Invoice";
include('../includes/header.php');
include('../includes/dbconnection.php');

$error = '';
$success = '';

// Generate invoice number
$invoice_no = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

// Get clients for dropdown
$clients = mysqli_query($conn, "SELECT id, client_name FROM clients ORDER BY client_name");

// Get projects for dropdown (optional)
$projects = mysqli_query($conn, "SELECT id, project_name FROM projects ORDER BY project_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $invoice_no = mysqli_real_escape_string($conn, $_POST['invoice_no']);
    $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
    $project_id = mysqli_real_escape_string($conn, $_POST['project_id']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $tax = mysqli_real_escape_string($conn, $_POST['tax']);
    $total_amount = mysqli_real_escape_string($conn, $_POST['total_amount']);
    $invoice_date = mysqli_real_escape_string($conn, $_POST['invoice_date']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Validate
    if (empty($client_id) || empty($amount)) {
        $error = "Client and Amount are required!";
    } elseif ($total_amount <= 0) {
        $error = "Total amount must be greater than 0!";
    } else {
        // Check if invoice number already exists
        $check_invoice = mysqli_query($conn, "SELECT id FROM invoices WHERE invoice_no = '$invoice_no'");
        if (mysqli_num_rows($check_invoice) > 0) {
            $error = "Invoice number already exists!";
        } else {
            $sql = "INSERT INTO invoices (invoice_no, client_id, project_id, amount, tax, total_amount, invoice_date, due_date, status) 
                    VALUES ('$invoice_no', '$client_id', " . ($project_id ? "'$project_id'" : "NULL") . ", '$amount', '$tax', '$total_amount', '$invoice_date', '$due_date', '$status')";
            
            if (mysqli_query($conn, $sql)) {
                $success = "Invoice added successfully!";
                // Generate new invoice number for next entry
                $invoice_no = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
                $_POST = array();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<script>
function calculateTotal() {
    var amount = parseFloat(document.getElementById('amount').value) || 0;
    var tax = parseFloat(document.getElementById('tax').value) || 0;
    var total = amount + (amount * tax / 100);
    document.getElementById('total_amount').value = total.toFixed(2);
}
</script>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Add New Invoice</h4>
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
                            <label for="invoice_no" class="form-label">Invoice Number *</label>
                            <input type="text" class="form-control" id="invoice_no" name="invoice_no" 
                                   value="<?php echo $invoice_no; ?>" readonly required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="client_id" class="form-label">Client *</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                <?php 
                                mysqli_data_seek($clients, 0);
                                while ($client = mysqli_fetch_assoc($clients)): 
                                ?>
                                    <option value="<?php echo $client['id']; ?>" 
                                            <?php echo (isset($_POST['client_id']) && $_POST['client_id'] == $client['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($client['client_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="project_id" class="form-label">Project (Optional)</label>
                            <select class="form-select" id="project_id" name="project_id">
                                <option value="">Select Project</option>
                                <?php 
                                mysqli_data_seek($projects, 0);
                                while ($project = mysqli_fetch_assoc($projects)): 
                                ?>
                                    <option value="<?php echo $project['id']; ?>" 
                                            <?php echo (isset($_POST['project_id']) && $_POST['project_id'] == $project['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($project['project_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="invoice_date" class="form-label">Invoice Date *</label>
                            <input type="date" class="form-control" id="invoice_date" name="invoice_date" 
                                   value="<?php echo isset($_POST['invoice_date']) ? $_POST['invoice_date'] : date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="amount" class="form-label">Amount ($) *</label>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   value="<?php echo $_POST['amount'] ?? ''; ?>" step="0.01" 
                                   onkeyup="calculateTotal()" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="tax" class="form-label">Tax (%)</label>
                            <input type="number" class="form-control" id="tax" name="tax" 
                                   value="<?php echo $_POST['tax'] ?? 0; ?>" step="0.01" 
                                   onkeyup="calculateTotal()">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="total_amount" class="form-label">Total Amount ($)</label>
                            <input type="number" class="form-control" id="total_amount" name="total_amount" 
                                   value="<?php echo $_POST['total_amount'] ?? ''; ?>" step="0.01" readonly required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                   value="<?php echo isset($_POST['due_date']) ? $_POST['due_date'] : date('Y-m-d', strtotime('+30 days')); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="pending" <?php echo (isset($_POST['status']) && $_POST['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="paid" <?php echo (isset($_POST['status']) && $_POST['status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
                                <option value="overdue" <?php echo (isset($_POST['status']) && $_POST['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2">Reset</button>
                        <button type="submit" class="btn btn-primary">Create Invoice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>