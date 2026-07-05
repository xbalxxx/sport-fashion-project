<?php
ob_start();
include 'layouts/navsidebar.php';
include 'config/koneksi.php';
$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM products WHERE id='$id'")
);
if (!$data) {
    die("Produk tidak ditemukan");
}
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_path = $data['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $new_name = time() . '_' . uniqid() . '.' . $ext;
            $target_file = $target_dir . $new_name;
            if (move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $target_file
            )) {
                if (
                    !empty($data['image']) &&
                    file_exists($data['image'])
                ) {
                    unlink($data['image']);
                }
                $image_path = $target_file;
            }
        }
    }
    mysqli_query($conn, "
        UPDATE products SET
            name='$name',
            brand='$brand',
            price='$price',
            stock='$stock',
            image='$image_path',
            description='$description'
        WHERE id='$id'
    ");
    header("Location: products.php");
    exit;
}
?>
<div class="card-box">
    <h2 class="mb-4">
        <i class="fa fa-edit me-2"></i>
        Edit Produk
    </h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($data['name']); ?>"
                required>
        </div>
        <div class="mb-3">
            <label>Brand</label>
            <select name="brand" class="form-select">
                <option value="Nike"
                    <?= ($data['brand'] == 'Nike') ? 'selected' : ''; ?>>
                    Nike
                </option>
                <option value="Adidas"
                    <?= ($data['brand'] == 'Adidas') ? 'selected' : ''; ?>>
                    Adidas
                </option>
                <option value="Puma"
                    <?= ($data['brand'] == 'Puma') ? 'selected' : ''; ?>>
                    Puma
                </option>
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input
                type="number"
                name="price"
                class="form-control"
                value="<?= $data['price']; ?>"
                required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input
                type="number"
                name="stock"
                class="form-control"
                value="<?= $data['stock']; ?>"
                required>
        </div>
        <div class="mb-3">
            <label>Gambar Saat Ini</label><br>
            <?php if (!empty($data['image'])) { ?>
                <img
                    src="<?= $data['image']; ?>"
                    style="
                        width:120px;
                        height:120px;
                        object-fit:cover;
                        border-radius:12px;
                        border:1px solid rgba(255,255,255,.1);
                    ">
            <?php } else { ?>
                <p class="text-secondary">Tidak ada gambar</p>
            <?php } ?>
        </div>
        <div class="mb-3">
            <label>Ganti Gambar</label>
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
                rows="5"><?= htmlspecialchars($data['description']); ?></textarea>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button
                type="submit"
                name="update"
                class="btn btn-success">
                <i class="fa fa-save me-2"></i>
                Update Produk
            </button>
            <a
                href="products.php"
                class="btn btn-secondary">
                <i class="fa fa-arrow-left me-2"></i>
                Kembali
            </a>
        </div>
    </form>
</div>