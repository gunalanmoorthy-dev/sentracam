<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-danger mb-4">
    <div class="card-body">
        <h2 class="mb-1 text-danger"><i class="bi bi-shield-x me-2"></i>Access Denied</h2>
        <p class="text-muted mb-0">You do not have the necessary permission</p>
    </div>
</div>

<div class="alert alert-danger d-flex align-items-center shadow-sm" role="alert">
    <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
    <div>
        <strong>Permission denied.</strong>
        <?= htmlspecialchars($message ?? 'You do not have permission to do this.') ?>
        <div class="small mt-1">
            You are logged in as <strong><?= htmlspecialchars($_SESSION['staff']['name'] ?? '') ?></strong>
            (<?= htmlspecialchars($_SESSION['staff']['role'] ?? '') ?>).
        </div>
    </div>
</div>

<a href="<?= BASE_URL ?>" class="btn btn-primary"><i class="bi bi-house me-1"></i>Back to Home</a>
<a href="<?= BASE_URL ?>ordercontroller" class="btn btn-outline-primary">Go to Orders</a>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
