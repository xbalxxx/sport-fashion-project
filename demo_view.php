<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/koneksi.php';
/*SESSION KERANJANG*/
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
/*TAMBAH KE KERANJANG*/
if (isset($_POST['add_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $qty        = (int)$_POST['qty'];
    $query = mysqli_query($conn, "
        SELECT *
        FROM products
        WHERE id='$product_id'
    ");
    if ($query && mysqli_num_rows($query) > 0) {
        $produk = mysqli_fetch_assoc($query);
        if ($qty > $produk['stock']) {
            echo "<script>
                alert('Stok tidak mencukupi');
                location='demo_view.php';
            </script>";
            exit;
        }
        $found = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['product_id'] == $product_id) {
                $_SESSION['cart'][$key]['qty'] += $qty;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id'   => $produk['id'],
                'product_name' => $produk['name'],
                'brand'        => $produk['brand'],
                'price'        => $produk['price'],
                'qty'          => $qty
            ];
        }
        echo "<script>
            alert('Produk berhasil ditambahkan ke keranjang');
            location='checkout.php';
        </script>";
        exit;
    }
}
/*AMBIL DATA PRODUK*/
$data = mysqli_query($conn, "
    SELECT *
    FROM products
    ORDER BY id DESC
");
include 'layouts/navsidebar.php';
?>
<style>
    .page-header {
        margin-bottom: 30px;
    }
    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #fff;
    }
    .page-subtitle {
        color: #94a3b8;
    }
    .product-card {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 24px;
        overflow: hidden;
        transition: .3s;
        height: 100%;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, .25);
    }
    .product-image {
        width: 100%;
        height: 260px;
        object-fit: cover;
    }
    .product-body {
        padding: 20px;
    }
    .brand-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 10px;
        background: rgba(37, 99, 235, .15);
        color: #60a5fa;
        margin-bottom: 10px;
        font-size: 12px;
    }
    .product-title {
        color: #fff;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .product-price {
        color: #22c55e;
        font-size: 24px;
        font-weight: bold;
    }
    .product-stock {
        color: #cbd5e1;
        margin-top: 10px;
        font-size: 14px;
    }
    .btn-detail {
        width: 100%;
        margin-top: 15px;
        border: none;
        border-radius: 12px;
        padding: 12px;
        color: #fff;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }
    .btn-detail:hover {
        color: #fff;
    }
    .detail-box {
        margin-top: 15px;
        background: rgba(255, 255, 255, .04);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 15px;
        padding: 15px;
    }
    .detail-box hr {
        border-color: rgba(255, 255, 255, .08);
    }
    .btn-buy {
        width: 100%;
        margin-top: 10px;
        border: none;
        border-radius: 12px;
        padding: 12px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
    }
    .btn-buy:hover {
        color: #fff;
        transform: translateY(-2px);
    }
    .empty-box {
        text-align: center;
        padding: 60px;
        color: #94a3b8;
    }
</style>
<div class="card-box page-header">
    <h1 class="page-title">
        <i class="fa-solid fa-store me-2"></i>
        Demo Toko Online
    </h1>
    <div class="page-subtitle">
        Produk SportFashionPro
    </div>
</div>
<div class="row g-4">
    <?php
    if (mysqli_num_rows($data) > 0) {
        while ($row = mysqli_fetch_assoc($data)) {
            $gambar = !empty($row['image'])
                ? $row['image']
                : 'uploads/no-image.png';
            $stok = (int)$row['stock'];
    ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="product-card">
                    <img
                        src="<?= htmlspecialchars($gambar) ?>"
                        class="product-image">
                    <div class="product-body">
                        <div class="brand-badge">
                            <?= htmlspecialchars($row['brand']) ?>
                        </div>
                        <div class="product-title">
                            <?= htmlspecialchars($row['name']) ?>
                        </div>
                        <div class="product-price">
                            Rp <?= number_format($row['price'], 0, ',', '.') ?>
                        </div>
                        <div class="product-stock">
                            <i class="fa fa-box me-1"></i>
                            Stok : <?= $stok ?>
                        </div>
                        <button
                            class="btn btn-detail"
                            data-bs-toggle="collapse"
                            data-bs-target="#detail<?= $row['id'] ?>">
                            <i class="fa fa-eye me-2"></i>
                            Lihat Detail
                        </button>
                        <div
                            class="collapse"
                            id="detail<?= $row['id'] ?>">
                            <div class="detail-box">
                                <p>
                                    <strong>Brand :</strong>
                                    <?= htmlspecialchars($row['brand']) ?>
                                </p>
                                <p>
                                    <strong>Harga :</strong>
                                    Rp <?= number_format($row['price'], 0, ',', '.') ?>
                                </p>
                                <p>
                                    <strong>Stok :</strong>
                                    <?= $stok ?>
                                </p>
                                <hr>
                                <strong>Deskripsi Produk</strong>
                                <p class="mt-2">
                                    <?=
                                    !empty($row['description'])
                                        ? nl2br(htmlspecialchars($row['description']))
                                        : "Belum ada deskripsi produk."
                                    ?>
                                </p>
                                <?php if ($stok > 0) { ?>
                                    <form method="POST">
                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?= $row['id'] ?>">
                                        <input
                                            type="hidden"
                                            name="qty"
                                            value="1">
                                        <button
                                            type="submit"
                                            name="add_cart"
                                            class="btn btn-buy">
                                            <i class="fa fa-cart-plus me-2"></i>
                                            Tambah ke Keranjang
                                        </button>
                                    </form>
                                <?php } else { ?>
                                    <button
                                        class="btn btn-secondary w-100"
                                        disabled>
                                        Stok Habis
                                    </button>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
    } else {
        ?>
        <div class="col-12">
            <div class="card-box empty-box">
                <i class="fa-solid fa-box-open fa-4x mb-3"></i>
                <h4>Belum Ada Produk</h4>
                <p>
                    Tambahkan produk terlebih dahulu.
                </p>
            </div>
        </div>
    <?php } ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>