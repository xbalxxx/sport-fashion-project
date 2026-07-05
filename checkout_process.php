<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/koneksi.php';
/*CEK KERANJANG*/
if (empty($_SESSION['cart'])) {
    echo "<script>
    alert('Keranjang masih kosong');
    location='checkout.php';
    </script>";
    exit;
}
/*DATA CUSTOMER*/
$customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
$phone         = mysqli_real_escape_string($conn, $_POST['phone']);
$address       = mysqli_real_escape_string($conn, $_POST['address']);
$payment       = mysqli_real_escape_string($conn, $_POST['payment_method']);
$paid          = (int) $_POST['paid'];
/*HITUNG GRAND TOTAL*/
$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += $item['price'] * $item['qty'];
}
/*VALIDASI PEMBAYARAN*/
if ($paid < $grand_total) {
    echo "<script>
    alert('Pembayaran kurang');
    history.back();
    </script>";
    exit;
}
/*KEMBALIAN*/
$change = $paid - $grand_total;
/*NOMOR INVOICE*/
$invoice = "INV" . date("YmdHis");
/*SIMPAN ORDER*/
$insertOrder = mysqli_query($conn, "
INSERT INTO orders
(
    invoice,
    customer_name,
    phone,
    address,
    payment_method,
    grand_total,
    paid,
    change_money,
    status,
    created_at
)
VALUES
(
    '$invoice',
    '$customer_name',
    '$phone',
    '$address',
    '$payment',
    '$grand_total',
    '$paid',
    '$change',
    'Diproses',
    NOW()
)
");
if (!$insertOrder) {
    die(mysqli_error($conn));
}
$order_id = mysqli_insert_id($conn);
/*SIMPAN DETAIL ORDER*/
foreach ($_SESSION['cart'] as $item) {
    $product_id   = (int)$item['product_id'];
    $product_name = mysqli_real_escape_string($conn, $item['product_name']);
    $brand        = mysqli_real_escape_string($conn, $item['brand']);
    $price        = (int)$item['price'];
    $qty          = (int)$item['qty'];
    $subtotal     = $price * $qty;
    /* Cek stok terbaru */
    $cek = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT stock FROM products WHERE id='$product_id'"
        )
    );
    if (!$cek) {
        die("Produk tidak ditemukan.");
    }
    if ($cek['stock'] < $qty) {
        die("Stok produk <b>$product_name</b> tidak mencukupi.");
    }
    /* Simpan detail */
    $insertItem = mysqli_query($conn, "
        INSERT INTO order_items
        (
            order_id,
            product_id,
            product_name,
            brand,
            price,
            qty,
            subtotal
        )
        VALUES
        (
            '$order_id',
            '$product_id',
            '$product_name',
            '$brand',
            '$price',
            '$qty',
            '$subtotal'
        )
    ");
    if (!$insertItem) {
        die(mysqli_error($conn));
    }
    /* Update stok */
    $update = mysqli_query($conn, "
        UPDATE products
        SET
            stock = stock - $qty,
            sold = sold + $qty
        WHERE id='$product_id'
    ");
    if (!$update) {
        die(mysqli_error($conn));
    }
}
/*HAPUS KERANJANG*/
unset($_SESSION['cart']);
/*REDIRECT KE INVOICE*/
echo "<script>
alert('Pembayaran berhasil');
window.location='print_invoice.php?id=" . $order_id . "';
</script>";
exit;
