<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4 d-print-none">
    <div class="card-body">
        <h2 class="mb-1">Invoice</h2>
        <p class="text-muted mb-0">Order #O001 &middot; Press Ctrl+P to print this invoice</p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>SentraCam</h4>
                <p class="text-muted mb-0">
                    Smart Home Security Cameras<br>
                    Sales Invoice
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Invoice No.: </strong>O001<br>
                <strong>Date: </strong>2026-10-03
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                Alice Johnson<br>
                012-3456789
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                Jane Smith<br>
                jane@example.com
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Tapo C103</td>
                        <td>RM 129.00</td>
                        <td>2</td>
                        <td class="text-end">RM 258.00</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Tapo C460</td>
                        <td>RM 499.00</td>
                        <td>1</td>
                        <td class="text-end">RM 499.00</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th class="text-end">RM 757.00</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="orderdetails.php" class="btn btn-secondary d-print-none">
            <i class="bi bi-arrow-left me-1"></i>Back to Details
        </a>
    </div>
</div>

<style>
    @media print {
        #mySidebar, #myBurger, .d-print-none { display: none !important; }
        .card { box-shadow: none !important; border: 0 !important; }
        .bg-light { background: white !important; }
        .min-vh-100 { min-height: 0 !important; }
        .table-responsive { overflow: visible !important; }
    }
</style>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
