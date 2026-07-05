<?php
include 'layouts/navsidebar.php';
include 'config/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
$total = mysqli_num_rows($data);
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
    .btn-add {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border: none;
        color: white;
        padding: 10px 18px;
        border-radius: 14px;
        text-decoration: none;
        transition: .3s;
    }
    .btn-add:hover {
        transform: translateY(-2px);
        color: white;
        box-shadow: 0 10px 25px rgba(37, 99, 235, .3);
    }
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        color: white;
        transition: .3s;
    }
    .action-btn:hover {
        background: rgba(255, 255, 255, .1);
        color: white;
    }
    .action-edit:hover {
        box-shadow: 0 0 20px rgba(59, 130, 246, .4);
    }
    .action-delete:hover {
        box-shadow: 0 0 20px rgba(239, 68, 68, .4);
    }
    .product-count {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
        padding: 10px 15px;
        border-radius: 12px;
        font-size: 14px;
        color: #cbd5e1;
    }
    .product-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .08);
    }
    .badge-stock {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 12px;
    }
    .stock-available {
        background: rgba(34, 197, 94, .15);
        color: #22c55e;
    }
    .stock-low {
        background: rgba(245, 158, 11, .15);
        color: #f59e0b;
    }
    .stock-empty {
        background: rgba(239, 68, 68, .15);
        color: #ef4444;
    }
    .desc-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<div class="card-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">
                <i class="fa-solid fa-box-open me-2"></i>
                Data Produk
            </h2>
            <div class="product-count">
                Total Produk : <?= $total ?>
            </div>
        </div>
        <a href="add_product.php" class="btn-add">
            <i class="fa fa-plus me-2"></i>
            Tambah Produk
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-theme">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Produk</th>
                    <th>Brand</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Terjual</th>
                    <th>Status</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($data)) {
                    $stok = isset($row['stock']) ? $row['stock'] : 0;
                    $terjual = isset($row['sold']) ? $row['sold'] : 0;
                    if ($stok <= 0) {
                        $status = "Habis";
                        $class = "stock-empty";
                    } elseif ($stok <= 10) {
                        $status = "Menipis";
                        $class = "stock-low";
                    } else {
                        $status = "Tersedia";
                        $class = "stock-available";
                    }
                    $gambar = !empty($row['image'])
                        ? $row['image']
                        : 'https://via.placeholder.com/60';
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <img src="<?= $gambar; ?>" class="product-img">
                        </td>
                        <td>
                            <strong><?= $row['name']; ?></strong>
                        </td>
                        <td><?= $row['brand']; ?></td>
                        <td>
                            Rp <?= number_format($row['price'], 0, ',', '.'); ?>
                        </td>
                        <td>
                            <strong><?= $stok; ?></strong>
                        </td>
                        <td>
                            <?= $terjual; ?>
                        </td>
                        <td>
                            <span class="badge-stock <?= $class; ?>">
                                <?= $status; ?>
                            </span>
                        </td>
                        <td>
                            <div class="desc-text">
                                <?= $row['description']; ?>
                            </div>
                        </td>
                        <td>
                            <?= isset($row['created_at']) ? date('d/m/Y', strtotime($row['created_at'])) : '-'; ?>
                        </td>
                        <td class="text-center">
                            <a href="edit_product.php?id=<?= $row['id']; ?>"
                                class="action-btn action-edit me-1">
                                <i class="fa fa-pen"></i>
                            </a>
                            <a href="delete_product.php?id=<?= $row['id']; ?>"
                                class="action-btn action-delete text-danger"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'footer.php'; ?>