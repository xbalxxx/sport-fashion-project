<?php
include 'config/koneksi.php';
include 'layouts/navsidebar.php';
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (isset($_POST['add_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];
    $product = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM products WHERE id='$product_id'"
        )
    );
    if ($product) {
        if ($qty > $product['stock']) {
            echo "
            <script>
            alert('Stok tidak mencukupi');
            </script>
            ";
        } else {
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
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'brand'        => $product['brand'],
                    'price'        => $product['price'],
                    'qty'          => $qty,
                    'stock'        => $product['stock']
                ];
            }
            echo "
            <script>
            alert('Produk ditambahkan ke keranjang');
            window.location='checkout.php';
            </script>
            ";
            exit;
        }
    }
}
if (isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] =
            array_values($_SESSION['cart']);
    }
    echo "<script> 
            window.location='checkout.php';
        </script>";
    exit;
}
$products = mysqli_query(
    $conn,
    "SELECT * FROM products
     WHERE stock > 0
     ORDER BY name ASC"
);
$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total +=
        $item['price'] * $item['qty'];
}
?>
<style>
    .table-theme {
        color: #fff;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0 12px;
    }
    .table-theme thead th {
        background: rgba(255, 255, 255, .08);
        color: #cbd5e1;
        border: none;
        padding: 16px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
    }
    .table-theme tbody tr {
        transition: .3s;
    }
    .table-theme tbody tr:hover {
        transform: translateY(-2px);
    }
    .table-theme tbody td {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-top: 1px solid rgba(255, 255, 255, .08);
        border-bottom: 1px solid rgba(255, 255, 255, .08);
        color: #fff;
        padding: 16px;
        vertical-align: middle;
    }
    .table-theme tbody td:first-child {
        border-left: 1px solid rgba(255, 255, 255, .08);
        border-radius: 15px 0 0 15px;
    }
    .table-theme tbody td:last-child {
        border-right: 1px solid rgba(255, 255, 255, .08);
        border-radius: 0 15px 15px 0;
    }
    .card-box {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 22px;
        padding: 25px;
    }
    .product-name {
        font-weight: 700;
        color: #fff;
        font-size: 15px;
    }
    .product-brand {
        color: #94a3b8;
        font-size: 13px;
    }
    .price {
        color: #22c55e;
        font-weight: 700;
    }
    .qty-box {
        background: rgba(255, 255, 255, .08);
        border-radius: 10px;
        padding: 6px 12px;
        display: inline-block;
        min-width: 50px;
        text-align: center;
        color: #fff;
    }
    .subtotal {
        color: #60a5fa;
        font-weight: bold;
        font-size: 16px;
    }
    .btn-delete {
        width: 42px;
        height: 42px;
        border-radius: 12px;
    }
</style>
<div class="card-box">
    <h2 class="mb-4">
        <i class="fas fa-cart-shopping"></i>
        Checkout Produk
    </h2>
    <form method="POST">
        <div class="row">
            <div class="col-md-7">
                <label>Produk</label>
                <select
                    name="product_id"
                    class="form-select"
                    required>
                    <option value="">
                        -- Pilih Produk --
                    </option>
                    <?php while ($p = mysqli_fetch_assoc($products)) { ?>
                        <option value="<?= $p['id'] ?>">
                            <?= $p['name'] ?>
                            |
                            <?= $p['brand'] ?>
                            |
                            Stok <?= $p['stock'] ?>
                            |
                            Rp <?= number_format($p['price']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Qty</label>
                <input
                    type="number"
                    name="qty"
                    value="1"
                    min="1"
                    class="form-control">
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button
                    type="submit"
                    name="add_cart"
                    class="btn btn-primary w-100">
                    Tambah
                </button>
            </div>
        </div>
    </form>
    <hr>
    <div class="card-box mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">
                <i class="fas fa-shopping-cart me-2"></i>
                Keranjang Belanja
            </h3>
            <span class="badge bg-primary fs-6">
                <?= count($_SESSION['cart']) ?> Produk
            </span>
        </div>
        <div class="table-responsive">
            <table class="table table-theme align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Brand</th>
                        <th>Harga</th>
                        <th width="100">Qty</th>
                        <th>Subtotal</th>
                        <th width="90">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($_SESSION['cart']) > 0) { ?>
                        <?php foreach ($_SESSION['cart'] as $key => $item) { ?>
                            <tr>
                                <td><?= $item['product_name'] ?></td>
                                <td><?= $item['brand'] ?></td>
                                <td>
                                    Rp <?= number_format($item['price']) ?>
                                </td>
                                <td>
                                    <?= $item['qty'] ?>
                                </td>
                                <td class="fw-bold text-success">
                                    Rp <?= number_format($item['price'] * $item['qty'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <a
                                        href="?remove=<?= $key ?>"
                                        class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Hapus produk dari keranjang?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Keranjang kosong
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="alert alert-success">
                <strong>
                    Total Belanja :
                    Rp <?= number_format($grand_total) ?>
                </strong>
            </div>
            <hr>
            <form action="checkout_process.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nama Pembeli</label>
                        <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>No HP</label>
                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Alamat Lengkap</label>
                    <textarea
                        name="address"
                        rows="3"
                        class="form-control"
                        required></textarea>
                </div>
                <div class="mb-3">
                    <label>Metode Pembayaran</label>
                    <select
                        class="form-select"
                        name="payment_method"
                        id="payment_method"
                        onchange="showQR()"
                        required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="Cash">Cash</option>
                        <option value="QRIS">QRIS</option>
                        <option value="DANA">DANA</option>
                        <option value="OVO">OVO</option>
                        <option value="GoPay">GoPay</option>
                        <option value="ShopeePay">ShopeePay</option>
                        <option value="BCA">Transfer BCA</option>
                        <option value="BRI">Transfer BRI</option>
                        <option value="BNI">Transfer BNI</option>
                        <option value="Mandiri">Transfer Mandiri</option>
                    </select>
                </div>
                <div
                    id="qrisBox"
                    style="display:none;"
                    class="text-center mb-3">
                    <h5>Scan QRIS Sekarang !!</h5>
                    <img
                        src="uploads/payment/QRIS.png"
                        style="width:280px">
                    <p class="mt-2">
                        scan QRIS untuk Pembayaran.
                    </p>
                </div>
                <div class="mb-3">
                    <label>Total Belanja</label>
                    <input
                        type="text"
                        class="form-control"
                        value="Rp <?= number_format($grand_total, 0, ',', '.') ?>"
                        readonly>
                    <input
                        type="hidden"
                        name="grand_total"
                        value="<?= $grand_total ?>">
                </div>
                <div class="mb-3">
                    <label>Nominal Pembayaran</label>
                    <input
                        type="number"
                        name="paid"
                        id="paid"
                        class="form-control"
                        onkeyup="hitungKembalian()"
                        required>
                </div>
                <div class="mb-3">
                    <label>Kembalian</label>
                    <input
                        type="text"
                        id="change"
                        class="form-control"
                        readonly>
                </div>
                <button
                    class="btn btn-success btn-lg"
                    type="submit">
                    <i class="fa fa-credit-card"></i>
                    Bayar Sekarang
                </button>
            </form>
            <script>
                let grandTotal = <?= $grand_total ?>;
                function hitungKembalian() {
                    let bayar =
                        parseInt(
                            document.getElementById("paid").value
                        ) || 0;
                    let kembali = bayar - grandTotal;
                    document.getElementById("change").value =
                        "Rp " + Math.max(kembali, 0).toLocaleString("id-ID");
                }
                function showQR() {
                    let metode =
                        document.getElementById("payment_method").value;
                    if (metode == "QRIS") {
                        document.getElementById("qrisBox").style.display = "block";
                    } else {
                        document.getElementById("qrisBox").style.display = "none";
                    }
                }
            </script>