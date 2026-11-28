<?php
$page_title = "View Invoice";
include('../includes/header.php');
include('../includes/dbconnection.php');

if (!isset($_GET['id'])) {
    header("Location: manage-invoices.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Get invoice data with client and project details
$sql = "SELECT i.*, c.client_name, c.email, c.phone, c.company, c.address, 
               p.project_name, p.description as project_description 
        FROM invoices i 
        LEFT JOIN clients c ON i.client_id = c.id 
        LEFT JOIN projects p ON i.project_id = p.id 
        WHERE i.id = '$id'";
$result = mysqli_query($conn, $sql);
$invoice = mysqli_fetch_assoc($result);

if (!$invoice) {
    header("Location: manage-invoices.php");
    exit();
}
?>

<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Invoice Details</h4>
            </div>
            <div class="card-body">
                <!-- Invoice Header -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Client Management System</h5>
                        <p class="mb-0">123 Business Street</p>
                        <p class="mb-0">New York, NY 10001</p>
                        <p class="mb-0">Email: info@cms.com</p>
                        <p class="mb-0">Phone: (123) 456-7890</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h3>INVOICE</h3>
                        <p class="mb-0"><strong>Invoice #:</strong> <?php echo $invoice['invoice_no']; ?></p>
                        <p class="mb-0"><strong>Invoice Date:</strong> <?php echo date('F d, Y', strtotime($invoice['invoice_date'])); ?></p>
                        <p class="mb-0"><strong>Due Date:</strong> <?php echo date('F d, Y', strtotime($invoice['due_date'])); ?></p>
                        <p class="mb-0">
                            <strong>Status:</strong> 
                            <span class="badge <?php 
                                echo $invoice['status'] == 'paid' ? 'bg-success' : 
                                     ($invoice['status'] == 'overdue' ? 'bg-danger' : 'bg-warning'); 
                            ?>">
                                <?php echo ucfirst($invoice['status']); ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <!-- Bill To -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Bill To</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0"><strong><?php echo htmlspecialchars($invoice['client_name']); ?></strong></p>
                                <p class="mb-0"><?php echo htmlspecialchars($invoice['company']); ?></p>
                                <p class="mb-0"><?php echo htmlspecialchars($invoice['address']); ?></p>
                                <p class="mb-0">Email: <?php echo htmlspecialchars($invoice['email']); ?></p>
                                <p class="mb-0">Phone: <?php echo htmlspecialchars($invoice['phone']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($invoice['project_name']): ?>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Project Details</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0"><strong><?php echo htmlspecialchars($invoice['project_name']); ?></strong></p>
                                <p class="mb-0"><?php echo htmlspecialchars($invoice['project_description']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Invoice Items -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Tax</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Invoice for services rendered</td>
                                <td class="text-end">$<?php echo number_format($invoice['amount'], 2); ?></td>
                                <td class="text-end">$<?php echo number_format($invoice['tax'], 2); ?></td>
                                <td class="text-end">$<?php echo number_format($invoice['total_amount'], 2); ?></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-end">$<?php echo number_format($invoice['amount'], 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Tax:</th>
                                <th class="text-end">$<?php echo number_format($invoice['tax'], 2); ?></th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Total Amount:</th>
                                <th class="text-end">$<?php echo number_format($invoice['total_amount'], 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Notes -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Notes</h6>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">Thank you for your business. Please make payment by the due date.</p>
                                <p class="mb-0">Payment can be made via bank transfer or credit card.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Print Button -->
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Invoice
                        </button>
                        <a href="manage-invoices.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Invoices
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>