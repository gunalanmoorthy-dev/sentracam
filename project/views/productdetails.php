<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Product Details</h2>
        <p class="text-muted mb-0"><?= htmlspecialchars($aproduct['fld_product_num']) ?> - <?= htmlspecialchars($aproduct['fld_product_name']) ?></p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center">
                <?php if (!empty($aproduct['fld_product_image'])): ?>
                    <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($aproduct['fld_product_image']) ?>"
                        alt="<?= htmlspecialchars($aproduct['fld_product_name']) ?>" class="img-fluid rounded">
                <?php else: ?>
                    <div class="text-muted py-5"><i class="bi bi-image fs-1 d-block mb-2"></i>No image available for this product.</div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <span class="badge bg-primary mb-2"><?= htmlspecialchars($aproduct['fld_product_resolution']) ?></span>
                <h3><?= htmlspecialchars($aproduct['fld_product_name']) ?></h3>
                <p class="display-6 text-primary">RM <?= number_format((float)$aproduct['fld_product_price'], 2) ?></p>
                <table class="table table-sm mb-4">
                    <tbody>
                        <tr><th class="w-50">Product ID</th><td><?= htmlspecialchars($aproduct['fld_product_num']) ?></td></tr>
                        <tr><th>Brand</th><td><?= htmlspecialchars($aproduct['fld_product_brand']) ?></td></tr>
                        <tr><th>Resolution</th><td><?= htmlspecialchars($aproduct['fld_product_resolution']) ?></td></tr>
                        <tr><th>Installation Location</th><td><?= htmlspecialchars($aproduct['fld_product_location']) ?></td></tr>
                        <tr><th>Quantity in Stock</th><td><?= htmlspecialchars($aproduct['fld_product_quantity']) ?></td></tr>
                    </tbody>
                </table>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Products
                </a>
                <?php if (($_SESSION['staff']['role'] ?? '') === 'Admin'): ?>
                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= htmlspecialchars($aproduct['fld_product_num']) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
