<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Order Details</h2>
        <p class="text-muted mb-0">Order #O001 for Alice Johnson</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <strong>Order Date</strong><br>
                2026-10-03
            </div>
            <div class="col-md-4">
                <strong>Staff</strong><br>
                S001 — Jane Smith
            </div>
            <div class="col-md-4">
                <strong>Customer</strong><br>
                C001 — Alice Johnson
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Add Product
                </h5>
                <small class="text-muted">Fill in the product and quantity for this order</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="" method="post" class="needs-validation" novalidate>
            <input type="hidden" name="order_num" value="O001">
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="product_num" class="form-label">Product <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="product_num" id="product_num" class="form-select" required>
                        <option value="">Select Product</option>
                        <option value="P001">P001 — Tapo C103 (Stock = 20)</option>
                        <option value="P002">P002 — Tapo C104 (Stock = 18)</option>
                        <option value="P003">P003 — Tapo C236 (Stock = 12)</option>
                        <option value="P004">P004 — Tapo C113 (Stock = 16)</option>
                        <option value="P005">P005 — Tapo C246D (Stock = 8)</option>
                        <option value="P006">P006 — Tapo C207 (Stock = 15)</option>
                        <option value="P007">P007 — Tapo C217 (Stock = 14)</option>
                        <option value="P008">P008 — Tapo C460 (Stock = 6)</option>
                        <option value="P009">P009 — Tapo C216 (Stock = 10)</option>
                        <option value="P010">P010 — Tapo C206 (Stock = 18)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="1" required min="1">
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="create" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Add Product
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Products in Order
                </h5>
                <small class="text-muted">View and manage the products in this order</small>
            </div>
            <div class="col-auto">
                <a href="invoice.php" class="btn btn-success">
                    <i class="bi bi-receipt me-1"></i>View Invoice
                </a>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Tapo C103</td>
                        <td>RM 129.00</td>
                        <td>2</td>
                        <td>RM 258.00</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>Tapo C460</td>
                        <td>RM 499.00</td>
                        <td>1</td>
                        <td>RM 499.00</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Grand Total</th>
                        <th>RM 757.00</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="orders.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Orders
        </a>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
