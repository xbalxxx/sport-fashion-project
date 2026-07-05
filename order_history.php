<?php
include 'layouts/navsidebar.php';
include 'config/koneksi.php';
$data = mysqli_query($conn, "
SELECT *
FROM orders
ORDER BY id DESC
");
$total_order = mysqli_num_rows($data);
$total_penjualan = mysqli_fetch_assoc(
    mysqli_query($conn, "
SELECT SUM(grand_total) total
FROM orders
")
);
$grand_total = $total_penjualan['total'] ?? 0;
?>
<style>
    .table-theme {
        color: #fff;
        margin-bottom: 0;
    }
    .table-theme th {
        background: rgba(255, 255, 255, .05);
        border: none;
        color: #cbd5e1;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .8px;
        padding: 15px;
        white-space: nowrap;
    }
    .table-theme td {
        background: transparent;
        border-color: rgba(255, 255, 255, .05);
        color: #fff;
        padding: 15px;
        vertical-align: middle;
    }
    .table-theme tbody tr {
        transition: .3s;
    }
    .table-theme tbody tr:hover {
        background: rgba(255, 255, 255, .03);
    }
    .info-box {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 14px;
        padding: 12px 18px;
        color: #cbd5e1;
    }
    .total-money {
        color: #22c55e;
        font-weight: 700;
    }
    .badge-order {
        background: rgba(37, 99, 235, .15);
        color: #60a5fa;
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
    }
</style>
<div class="card-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">
                <i class="fas fa-file-invoice-dollar me-2"></i>
                Riwayat Order
            </h2>
            <div class="info-box">
                Total Order :
                <strong><?= $total_order ?></strong>
            </div>
        </div>
        <div class="info-box">
            Total Penjualan
            <div class="total-money mt-1">
                Rp <?= number_format($grand_total, 0, ',', '.'); ?>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-theme">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>No HP</th>
                    <th>Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($data) > 0) {
                    while ($row = mysqli_fetch_assoc($data)) {
                ?>
                        <tr>
                            <td>
                                <b><?= $row['invoice'] ?></b>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['customer_name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['phone']) ?>
                            </td>
                            <td>
                                <?= $row['payment_method'] ?>
                            </td>
                            <td class="text-success fw-bold">
                                Rp <?= number_format($row['grand_total'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?php
                                $status = $row['status'];
                                if ($status == "Diproses") {
                                    echo '<span class="badge bg-warning">Diproses</span>';
                                } elseif ($status == "Dikirim") {
                                    echo '<span class="badge bg-info">Dikirim</span>';
                                } elseif ($status == "Selesai") {
                                    echo '<span class="badge bg-success">Selesai</span>';
                                } else {
                                    echo '<span class="badge bg-danger">' . $status . '</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?= date("d/m/Y H:i", strtotime($row['created_at'])) ?>
                            </td>
                            <td>
                                <a href="print_invoice.php?id=<?= $row['id'] ?>"
                                    class="btn btn-success btn-sm">
                                    <i class="fa fa-print"></i>
                                    Invoice
                                </a>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada transaksi
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>