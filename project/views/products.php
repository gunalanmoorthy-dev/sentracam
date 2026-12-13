<?php
// Value for a form field: what the user just typed (after a failed upload), else the product being edited
$fieldValue = function ($postKey, $dbKey) use (&$old, &$aproduct) {
    if (isset($old[$postKey])) return $old[$postKey];
    if (isset($aproduct[$dbKey])) return $aproduct[$dbKey];
    return '';
};
$isAdmin = ($_SESSION['staff']['role'] ?? '') === 'Admin';

ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your smart home security cameras</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <?php if (!$isAdmin): ?>
            <div class="alert alert-info py-2">
                <i class="bi bi-info-circle me-1"></i>You are logged in as Normal Staff. Only Admin can add, edit or delete products.
            </div>
        <?php endif; ?>

        <?php if (!empty($uploadError)): ?>
            <div class="alert alert-danger py-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($uploadError) ?>
                The product was not saved.
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?php echo htmlspecialchars($aproduct['fld_product_num']); ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID"
                        value="<?= htmlspecialchars($fieldValue('product_num', 'fld_product_num')) ?>" required>
                    <div class="invalid-feedback">
                        Please enter the product ID.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name"
                        value="<?= htmlspecialchars($fieldValue('product_name', 'fld_product_name')) ?>" required>
                    <div class="invalid-feedback">
                        Please enter the product name.
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price"
                        value="<?= htmlspecialchars($fieldValue('product_price', 'fld_product_price')) ?>" required min="0" step="0.01">
                    <div class="invalid-feedback">
                        Please enter a valid price (0 or more).
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $brands = ['Tapo'];
                    $selectedBrand = $fieldValue('product_brand', 'fld_product_brand');
                    ?>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select a brand.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_resolution" class="form-label">Resolution <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $resolutions = ['1080p', '2K', '2K dual lens', '3K', '4K'];
                    $selectedResolution = $fieldValue('product_resolution', 'fld_product_resolution');
                    ?>
                    <select name="product_resolution" id="product_resolution" class="form-select" required>
                        <option value="">Select Resolution</option>
                        <?php foreach ($resolutions as $resolution): ?>
                            <option value="<?= htmlspecialchars($resolution) ?>" <?= $selectedResolution === $resolution ? 'selected' : '' ?>><?= htmlspecialchars($resolution) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select a resolution.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="product_location" class="form-label">Installation Location <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $locations = ['Indoor', 'Outdoor', 'Indoor/Outdoor'];
                    $selectedLocation = $fieldValue('product_location', 'fld_product_location');
                    ?>
                    <select name="product_location" id="product_location" class="form-select" required>
                        <option value="">Select Location</option>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?= htmlspecialchars($location) ?>" <?= $selectedLocation === $location ? 'selected' : '' ?>><?= htmlspecialchars($location) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">
                        Please select an installation location.
                    </div>
                </div>

                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity"
                        value="<?= htmlspecialchars($fieldValue('product_quantity', 'fld_product_quantity')) ?>" required min="0">
                    <div class="invalid-feedback">
                        Please enter a quantity (0 or more).
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="product_image_upload" class="form-label">Image</label>
                    <input name="product_image_upload" id="product_image_upload" type="file"
                        class="form-control <?= !empty($uploadError) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <div class="invalid-feedback">
                        Please choose an image file (JPG, PNG or WEBP, max 2 MB).
                    </div>
                    <small class="text-muted">
                        <?php if (!empty($aproduct['fld_product_image'])): ?>
                            Current: <?= htmlspecialchars($aproduct['fld_product_image']) ?>. Choose a file to replace it, or leave empty to keep it.
                        <?php else: ?>
                            JPG, PNG or WEBP, max 2 MB.
                        <?php endif; ?>
                    </small>
                </div>
                <?php if (!empty($aproduct['fld_product_image'])): ?>
                    <div class="col-md-3">
                        <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($aproduct['fld_product_image']) ?>" alt="Current image"
                            class="img-thumbnail" width="110" height="110">
                    </div>
                <?php endif; ?>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <?php if (isset($aproduct)): ?>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">
                        <i class="bi bi-x-lg me-1"></i>Cancel
                    </a>
                <?php else: ?>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </button>
                <?php endif; ?>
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
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle datatable" data-export-title="SentraCam Products">
                <thead class="table-dark">
                    <tr>
                        <th class="no-sort no-export">Image</th>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Resolution</th>
                        <th>Installation</th>
                        <th>Quantity</th>
                        <th class="no-sort no-export">Actions</th>
                    </tr>
                </thead>
                <tbody>
                        <?php foreach ($products ?? [] as $product): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($product['fld_product_image'])): ?>
                                        <img src="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image']) ?>"
                                            alt="<?= htmlspecialchars($product['fld_product_name']) ?>" class="img-thumbnail" width="56" height="56" loading="lazy">
                                    <?php else: ?>
                                        <span class="text-muted"><i class="bi bi-image"></i></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
                                <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
                                <td data-order="<?= (float)$product['fld_product_price'] ?>">RM <?php echo number_format((float)$product['fld_product_price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
                                <td><?php echo htmlspecialchars($product['fld_product_resolution']); ?></td>
                                <td><?php echo htmlspecialchars($product['fld_product_location']); ?></td>
                                <td><?php echo htmlspecialchars($product['fld_product_quantity']); ?></td>
                                <td class="text-nowrap">
                                    <a href="<?= BASE_URL ?>productcontroller/details/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-primary" title="Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-info text-white" title="View image"
                                        data-bs-toggle="modal"
                                        data-bs-target="#imageModal"
                                        data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>"
                                        data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">
                                        <i class="bi bi-image"></i>
                                    </a>
                                    <?php if ($isAdmin): ?>
                                        <a href="<?= BASE_URL ?>productcontroller/edit/<?php echo htmlspecialchars($product['fld_product_num']); ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>productcontroller/delete/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure to delete?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a href="<?= BASE_URL ?>productcontroller/images" class="btn btn-outline-primary">
            <i class="bi bi-images me-1"></i>View all product images
        </a>
    </div>
</div>

<!-- Modal to view a product image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img id="modalImage" src="" alt="Product image" class="img-fluid rounded" style="max-height: 70vh;">
        <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Reject non-image files as soon as one is chosen (the server checks again)
    const fileInput = document.getElementById('product_image_upload');
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            const file = fileInput.files[0];
            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (file && (!allowed.includes(file.type) || file.size > 2097152)) {
                fileInput.setCustomValidity('Please choose an image file.');
                fileInput.classList.add('is-invalid');
            } else {
                fileInput.setCustomValidity('');
                fileInput.classList.remove('is-invalid');
            }
        });
    }

    const imageModal = document.getElementById('imageModal');
    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;          // the button that opened the modal
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {
            modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');
        } else {
            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');
        }
    });
});
</script>

<!-- Toast for create / update / delete messages -->
<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('productToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
