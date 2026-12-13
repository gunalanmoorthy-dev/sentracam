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

    public function save() {
        $data = $_POST;
        $data['product_image'] = $this->uploadImage($data['product_num'] ?? '', $data['product_image'] ?? '');
        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');

        $this->index();
    }

    public function edit($id) {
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
        $data = $_POST;
        $data['product_image'] = $this->uploadImage($data['product_num'] ?? '', $data['product_image'] ?? '');
        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');

        $this->index();
    }

    public function delete($id) {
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

    // Save an uploaded product photo into images/ as <product id>.<ext> (e.g. p021.png)
    // and return its file name. Keeps the current image when nothing valid is uploaded.
    private function uploadImage($productNum, $currentImage) {
        if (!isset($_FILES['product_image_upload']) || $_FILES['product_image_upload']['error'] !== UPLOAD_ERR_OK) {
            return $currentImage;
        }

        $file_tmp  = $_FILES['product_image_upload']['tmp_name'];
        $file_size = $_FILES['product_image_upload']['size'];
        $file_name_parts = explode('.', $_FILES['product_image_upload']['name']);
        $file_ext = strtolower(end($file_name_parts));

        $extensions = array("jpeg", "jpg", "png", "webp");
        $allowed_types = array(IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP);
        $image_info = getimagesize($file_tmp);   // false when the file is not a real image

        if (!in_array($file_ext, $extensions)
            || $file_size > 2097152
            || $image_info === false
            || !in_array($image_info[2], $allowed_types)) {
            return $currentImage;
        }

        $base_name = strtolower(preg_replace('/[^A-Za-z0-9_-]/', '', $productNum));
        if ($base_name === '') {
            return $currentImage;
        }

        $target_name = $base_name . '.' . $file_ext;
        if (!move_uploaded_file($file_tmp, "images/" . $target_name)) {
            return $currentImage;
        }

        return $target_name;
    }
}

?>
