<?php
include 'layouts/navsidebar.php';
include 'config/koneksi.php';
/* TOTAL PRODUK */
$p = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) total
        FROM products
    ")
);
$total_produk = $p['total'] ?? 0;
/* TOTAL STOK */
$s = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT SUM(stock) total
        FROM products
    ")
);
$total_stok = $s['total'] ?? 0;
/*TOTAL PRODUK TERJUAL*/
$t = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COALESCE(SUM(oi.qty),0) AS total
        FROM order_items oi
        JOIN orders o ON oi.order_id=o.id
        WHERE o.status IN ('Diproses','Dikirim','Selesai')
    ")
);
$total_terjual = $t['total'];
/* TOTAL ORDER */
$o = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT COUNT(*) total
        FROM orders
    ")
);
$total_order = $o['total'] ?? 0;
/* TOTAL PENDAPATAN */
$r = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT SUM(grand_total) AS total
        FROM orders
        WHERE status='Diproses'
    ")
);
$total_pendapatan = $r['total'] ?? 0;
$best = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT
            p.name,
            p.brand,
            SUM(oi.qty) AS sold
        FROM order_items oi
        JOIN products p ON oi.product_id=p.id
        GROUP BY oi.product_id
        ORDER BY sold DESC
        LIMIT 1
    ")
);
?>
<style>
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }
    .stat-card {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 22px;
        padding: 25px;
        transition: .3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 15px;
    }
    .icon-blue {
        background: rgba(59, 130, 246, .15);
        color: #60a5fa;
    }
    .icon-green {
        background: rgba(34, 197, 94, .15);
        color: #22c55e;
    }
    .icon-yellow {
        background: rgba(245, 158, 11, .15);
        color: #f59e0b;
    }
    .icon-red {
        background: rgba(239, 68, 68, .15);
        color: #ef4444;
    }
    .icon-purple {
        background: rgba(168, 85, 247, .15);
        color: #a855f7;
    }
    .stat-title {
        color: #94a3b8;
        font-size: 14px;
    }
    .stat-number {
        font-size: 30px;
        font-weight: 700;
        color: white;
    }
    .welcome-card {
        background: linear-gradient(135deg,
                rgba(37, 99, 235, .35),
                rgba(15, 23, 42, .6));
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 25px;
        margin-top: 25px;
        padding: 35px;
        margin-bottom: 25px;
    }
    .info-card {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 22px;
        padding: 25px;
        margin-top: 25px;
    }
    .product-best {
        font-size: 22px;
        font-weight: 700;
        color: #60a5fa;
    }
</style>
<div class="welcome-card">
    <h1 class="fw-bold mb-2">
        SportFashionPro Dashboard
    </h1>
    <p class="mb-0 text-light">
        Monitoring Produk, Order, Stok dan Pendapatan
    </p>
</div>
<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon icon-blue">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-title">
            Total Produk
        </div>
        <div class="stat-number">
            <?= $total_produk ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-green">
            <i class="fas fa-warehouse"></i>
        </div>
        <div class="stat-title">
            Total Stok
        </div>
        <div class="stat-number">
            <?= $total_stok ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-yellow">
            <i class="fas fa-cart-shopping"></i>
        </div>
        <div class="stat-title">
            Produk Terjual
        </div>
        <div class="stat-number">
            <?= $total_terjual ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-purple">
            <i class="fas fa-file-invoice"></i>
        </div>
        <div class="stat-title">
            Total Order
        </div>
        <div class="stat-number">
            <?= $total_order ?>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-red">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="stat-title">
            Pendapatan
        </div>
        <div class="stat-number" style="font-size:22px">
            Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
        </div>
    </div>
</div>
<div class="info-card">
    <h4 class="mb-3">
        Produk Terlaris
    </h4>
    <?php if ($best) { ?>
        <div class="product-best">
            <?= $best['name']; ?>
        </div>
        <div class="text-secondary mt-2">
            Brand :
            <?= $best['brand']; ?>
        </div>
        <div class="text-success mt-1">
            Terjual :
            <?= $best['sold']; ?> Produk
        </div>
    <?php } else { ?>
        <div class="text-secondary">
            Belum ada data penjualan.
        </div>
    <?php } ?>
</div>
<div class="info-card mt-4">
    <h4>
        5 Transaksi Terbaru
    </h4>
    <table class="table table-dark mt-3">
        <tr>
            <th>Invoice</th>
            <th>Pembeli</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
        <?php
        $data = mysqli_query($conn, "
            SELECT *
            FROM orders
            ORDER BY id DESC
            LIMIT 5
            ");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
            <tr>
                <td><?= $d['invoice']; ?></td>
                <td><?= $d['customer_name']; ?></td>
                <td>
                    Rp <?= number_format($d['grand_total'], 0, ",", "."); ?>
                </td>
                <td>
                    <span class="badge bg-success">
                        <?= $d['status']; ?>
                    </span>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include 'footer.php'; ?>