<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Products list: every logged-in staff can read it
    public function index() {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    // Product details page: every logged-in staff can read it
    public function details($id = '') {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            http_response_code(404);
            exit;
        }
        $this->view("productdetails", ["aproduct" => $aproduct]);
    }

    public function save() {
        $this->requireAdmin('add a new product');

        $data = $_POST;
        $upload = $this->uploadImage($data['product_num'] ?? '', '');
        if ($upload['error']) {
            // Show the form again with what the user typed and the upload error
            $this->view("products", [
                "products"    => $this->model->readAll(),
                "old"         => $data,
                "uploadError" => $upload['error']
            ]);
            return;
        }
        $data['product_image'] = $upload['file'];

        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $this->requireAdmin('edit a product');

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function update() {
        $this->requireAdmin('update a product');

        $data = $_POST;
        $current = $this->model->readById($data['original_product_num'] ?? '');
        if (!$current) {
            exit;
        }

        // No new file chosen: keep the existing image
        $upload = $this->uploadImage($data['product_num'] ?? '', $current['fld_product_image'] ?? '');
        if ($upload['error']) {
            $this->view("products", [
                "aproduct"    => $current,
                "products"    => $this->model->readAll(),
                "old"         => $data,
                "uploadError" => $upload['error']
            ]);
            return;
        }
        $data['product_image'] = $upload['file'];

        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $this->requireAdmin('delete a product');

        $aproduct = $this->model->readById($id);
        if (!$aproduct) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }

    // Gallery of every image in the images folder
    public function images() {
        $this->view("images", ["products" => $this->model->readAll()]);
    }

    // Save an uploaded product photo into images/ as <product id>.<ext> (e.g. p021.png).
    // Returns ['file' => image file name, 'error' => message or null].
    // When no file was chosen, the current image is kept.
    private function uploadImage($productNum, $currentImage) {
        $keep = ['file' => $currentImage, 'error' => null];

        if (!isset($_FILES['product_image_upload'])
            || $_FILES['product_image_upload']['error'] === UPLOAD_ERR_NO_FILE) {
            return $keep;
        }

        $upload = $_FILES['product_image_upload'];
        if ($upload['error'] === UPLOAD_ERR_INI_SIZE || $upload['error'] === UPLOAD_ERR_FORM_SIZE) {
            return ['file' => $currentImage, 'error' => 'The image is too large. The maximum size is 2 MB.'];
        }
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            return ['file' => $currentImage, 'error' => 'The image could not be uploaded. Please try again.'];
        }

        $file_tmp  = $upload['tmp_name'];
        $file_size = $upload['size'];
        $file_name_parts = explode('.', $upload['name']);
        $file_ext = strtolower(end($file_name_parts));

        $extensions = array("jpeg", "jpg", "png", "webp");
        $allowed_types = array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP);
        $image_info = @getimagesize($file_tmp);   // false when the file is not a real image

        if (!in_array($file_ext, $extensions)
            || $image_info === false
            || !in_array($image_info[2], $allowed_types)) {
            return ['file' => $currentImage,
                    'error' => '"' . $upload['name'] . '" is not an image file. Only JPG, PNG or WEBP images are accepted.'];
        }
        if ($file_size > 2097152) {
            return ['file' => $currentImage, 'error' => 'The image is too large. The maximum size is 2 MB.'];
        }

        $base_name = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', $productNum));
        if ($base_name === '') {
            return ['file' => $currentImage, 'error' => 'Please enter a valid Product ID before uploading an image.'];
        }

        $target_name = $base_name . '.' . $file_ext;
        if (!move_uploaded_file($file_tmp, "images/" . $target_name)) {
            return ['file' => $currentImage, 'error' => 'The image could not be saved on the server.'];
        }

        return ['file' => $target_name, 'error' => null];
    }
}

?>
