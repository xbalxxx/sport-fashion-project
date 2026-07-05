<?php
ob_start();
include 'layouts/navsidebar.php';
include 'config/koneksi.php';
if (isset($_POST['save'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $new_name = time() . '_' . uniqid() . '.' . $ext;
            $target_file = $target_dir . $new_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }
    }
    mysqli_query($conn, "
        INSERT INTO products
        (
            name,
            brand,
            price,
            stock,
            sold,
            image,
            description
        )
        VALUES
        (
            '$name',
            '$brand',
            '$price',
            '$stock',
            '0',
            '$image_path',
            '$description'
        )
    ");
    header("Location: products.php");
    exit;
}
?>
<div class="card-box">
    <h2 class="mb-4">
        <i class="fa fa-plus-circle me-2"></i>
        Tambah Produk
    </h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input
                type="text"
                name="name"
                class="form-control"
                required>
        </div>
        <div class="mb-3">
            <label>Brand</label>
            <select name="brand" class="form-select">
                <option value="Nike">Nike</option>
                <option value="Adidas">Adidas</option>
                <option value="Puma">Puma</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input
                type="number"
                name="price"
                class="form-control"
                required>
        </div>
        <div class="mb-3">
            <label>Stok Awal</label>
            <input
                type="number"
                name="stock"
                class="form-control"
                value="0"
                required>
        </div>
        <div class="mb-3">
            <label>Gambar Produk</label>
            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea
                name="description"
                class="form-control"
                rows="5"></textarea>
        </div>
        <button
            type="submit"
            name="save"
            class="btn btn-primary">
            <i class="fa fa-save me-2"></i>
            Simpan Produk
        </button>
        <a href="products.php" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>
            Batal
        </a>
    </form>
</div>
</div>
</body>
</html>