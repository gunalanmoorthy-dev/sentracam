<?php
// home.php is loaded straight from index.php, so read the dashboard counts through the models here
require_once 'models/productmodel.php';
require_once 'models/customermodel.php';
require_once 'models/staffmodel.php';
require_once 'models/ordermodel.php';

$productCount  = count((new ProductModel())->readAll());
$customerCount = count((new CustomerModel())->readAll());
$staffCount    = count((new StaffModel())->readAll());
$orderCount    = count((new OrderModel())->readAll());

ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Welcome to SentraCam</h2>
        <p class="text-muted mb-0">A back-office system for smart home security cameras</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <span class="badge bg-primary mb-3">Smart home security</span>
                <h3 class="display-6">A clearer view of your business.</h3>
                <p class="text-muted">
                    Manage camera products, customers, staff and orders from one workspace.
                    Review order items and prepare a clean sales invoice.
                </p>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-primary">
                    <i class="bi bi-camera-video me-2"></i>Explore Products
                </a>
                <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-outline-primary">View Orders</a>
            </div>
            <div class="col-md-4 text-center">
                <img src="<?= BASE_URL ?>images/tapo-c460.png" alt="Tapo C460 smart security camera" width="280" height="280" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<div id="dashboard" class="mb-4">
    <h4 class="mb-3">Dashboard</h4>
    <div class="row g-3">
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-camera-video text-primary fs-3"></i>
                    <h5 class="mt-3">Products</h5>
                    <p class="display-6 mb-3"><?= $productCount ?? 0 ?></p>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary">Open Products</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-people text-primary fs-3"></i>
                    <h5 class="mt-3">Customers</h5>
                    <p class="display-6 mb-3"><?= $customerCount ?? 0 ?></p>
                    <a href="<?= BASE_URL ?>customercontroller" class="btn btn-outline-primary">Open Customers</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-person-badge text-primary fs-3"></i>
                    <h5 class="mt-3">Staffs</h5>
                    <p class="display-6 mb-3"><?= $staffCount ?? 0 ?></p>
                    <a href="<?= BASE_URL ?>staffcontroller" class="btn btn-outline-primary">Open Staffs</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-cart text-primary fs-3"></i>
                    <h5 class="mt-3">Orders</h5>
                    <p class="display-6 mb-3"><?= $orderCount ?? 0 ?></p>
                    <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-outline-primary">Open Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div>
    <div class="row align-items-center mb-3">
        <div class="col">
            <h4 class="mb-0">Camera Collection</h4>
        </div>
        <div class="col-auto">
            <a href="<?= BASE_URL ?>productcontroller/images" class="btn btn-outline-secondary">View all images</a>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <a href="<?= BASE_URL ?>images/tapo-c103.png" class="text-center p-3">
                    <img src="<?= BASE_URL ?>images/tapo-c103.png" alt="Tapo C103" width="200" height="200" class="img-fluid">
                </a>
                <div class="card-body">
                    <span class="badge bg-primary mb-2">1080p</span>
                    <h5>Tapo C103</h5>
                    <p class="text-muted">Indoor/Outdoor security camera</p>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary">View Products</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <a href="<?= BASE_URL ?>images/tapo-c246d.png" class="text-center p-3">
                    <img src="<?= BASE_URL ?>images/tapo-c246d.png" alt="Tapo C246D" width="200" height="200" class="img-fluid">
                </a>
                <div class="card-body">
                    <span class="badge bg-primary mb-2">2K dual lens</span>
                    <h5>Tapo C246D</h5>
                    <p class="text-muted">Indoor/Outdoor security camera</p>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary">View Products</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <a href="<?= BASE_URL ?>images/tapo-c460.png" class="text-center p-3">
                    <img src="<?= BASE_URL ?>images/tapo-c460.png" alt="Tapo C460" width="200" height="200" class="img-fluid">
                </a>
                <div class="card-body">
                    <span class="badge bg-primary mb-2">4K</span>
                    <h5>Tapo C460</h5>
                    <p class="text-muted">Indoor/Outdoor security camera</p>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-primary">View Products</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
