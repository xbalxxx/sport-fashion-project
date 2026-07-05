<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/koneksi.php';
if (!isset($_GET['id'])) {
    die("Invoice tidak ditemukan.");
}
$order_id = (int)$_GET['id'];
/*AMBIL DATA ORDER*/
$order = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM orders WHERE id='$order_id'"
    )
);
if (!$order) {
    die("Data order tidak ditemukan.");
}
/* AMBIL DATA PRODUK*/
$items = mysqli_query(
    $conn,
    "
    SELECT *
    FROM order_items
    WHERE order_id='$order_id'
    ORDER BY id ASC
    "
);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>
        Invoice <?= $order['invoice']; ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
        }
        .invoice {
            width: 850px;
            margin: 30px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, .15);
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h2 {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .status {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 30px;
            background: #d1fae5;
            color: #047857;
            font-weight: bold;
        }
        .info td {
            padding: 4px 0;
        }
        .table th {
            background: #111827;
            color: white;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="header">
            <h2>SPORT FASHION STORE</h2>
            <p>
                Jl. Teh Poci
            </p>
            <span class="status">
                Pesanan Sedang Diproses
            </span>
        </div>
        <table class="info">
            <tr>
                <td width="170">
                    Invoice
                </td>
                <td>
                    :
                    <?= $order['invoice']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Nama Customer
                </td>
                <td>
                    :
                    <?= $order['customer_name']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    No HP
                </td>
                <td>
                    :
                    <?= $order['phone']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Alamat
                </td>
                <td>
                    :
                    <?= nl2br($order['address']); ?>
                </td>
            </tr>
            <tr>
                <td>
                    Pembayaran
                </td>
                <td>
                    :
                    <?= $order['payment_method']; ?>
                </td>
            </tr>
            <tr>
                <td>
                    Tanggal
                </td>
                <td>
                    :
                    <?= date('d-m-Y H:i', strtotime($order['created_at'])); ?>
                </td>
            </tr>
        </table>
        <br>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Brand</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand = 0;
                while ($item = mysqli_fetch_assoc($items)) {
                    $subtotal = $item['subtotal'];
                    $grand += $subtotal;
                ?>
                    <tr>
                        <td class="text-start">
                            <?= htmlspecialchars($item['product_name']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($item['brand']) ?>
                        </td>
                        <td>
                            Rp <?= number_format($item['price'], 0, ',', '.') ?>
                        </td>
                        <td>
                            <?= $item['qty'] ?>
                        </td>
                        <td>
                            Rp <?= number_format($subtotal, 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">
                        Grand Total
                    </th>
                    <th>
                        Rp <?= number_format($grand, 0, ',', '.') ?>
                    </th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">
                        Dibayar
                    </th>
                    <th>
                        Rp <?= number_format($order['paid'], 0, ',', '.') ?>
                    </th>
                </tr>
                <tr>
                    <th colspan="4" class="text-end">
                        Kembalian
                    </th>
                    <th>
                        Rp <?= number_format($order['change_money'], 0, ',', '.') ?>
                    </th>
                </tr>
            </tfoot>
        </table>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <h5>Status Pesanan</h5>
                <div class="alert alert-warning">
                    <b><?= $order['status'] ?></b>
                    <br>
                    Pesanan Anda sedang diproses oleh admin.
                </div>
            </div>
            <div class="col-md-6 text-end">
                <h5>Metode Pembayaran</h5>
                <p>
                    <?= $order['payment_method']; ?>
                </p>
            </div>
        </div>
        <hr>
        <div class="text-center mb-4">
            <h5>
                Terima Kasih Telah Berbelanja
            </h5>
            <p class="text-muted">
                Simpan invoice ini sebagai bukti pembayaran.
            </p>
        </div>
        <div class="d-flex justify-content-between">
            <a href="checkout.php"
                class="btn btn-secondary">
                ← Kembali Belanja
            </a>
            <button
                onclick="window.print()"
                class="btn btn-success">
                🖨 Cetak Invoice
            </button>
        </div>
    </div>
    <script>
        window.onafterprint = function() {
            // nanti bisa diarahkan ke dashboard
            // location='dashboard.php';
        };
    </script>
</body>
</html>