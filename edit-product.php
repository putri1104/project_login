<?php
// JANGAN pakai session_start() di sini, sudah ada di dashboard.php

$kode_barang = $_GET['kode_barang'] ?? '';
$product_edit = null;

// Cari produk berdasarkan kode_barang
if (isset($_SESSION['products'])) {
    foreach ($_SESSION['products'] as $index => $product) {
        if ($product['kode_barang'] === $kode_barang) {
            $product_edit = $_SESSION['products'][$index];
            $product_index = $index;
            break;
        }
    }
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['products'][$product_index] = [
        'kode_barang' => $_POST['kode_barang'] ?? '',
        'nama_barang' => $_POST['nama_barang'] ?? '',
        'kategori' => $_POST['kategori'] ?? '',
        'harga' => $_POST['harga'] ?? '',
        'stok' => $_POST['stok'] ?? '',
        'satuan' => $_POST['satuan'] ?? '',
    ];
    
header("Location: dashboard.php?page=listproducts&group=listproducts");    exit;
}
?>

<h2>Edit Produk</h2>
<style>
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 720px;
        margin-right: auto;
        margin-left: 0;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .card h3 {
        margin-bottom: 20px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
    }

    select, input {
        width: 100%;
        background-color: white;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    input:focus {
        outline: none;
        border-color: #3498db;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-tambah {
        background: #27ae60;
    }

    .btn-tambah:hover {
        background: #219150;
    }

    .btn-hapus {
        background: #c0392b;
    }

    .btn-hapus:hover {
        background: #a93226;
    }
</style>

<div class="card">
    <h3>Edit Produk</h3>
    
    <?php if ($product_edit): ?>
    <form method="post">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" placeholder="" value="<?php echo $product_edit['kode_barang']; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" placeholder="" value="<?php echo $product_edit['nama_barang']; ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Elektronik" <?php echo ($product_edit['kategori'] == 'Elektronik') ? 'selected' : ''; ?>>Elektronik</option>
                <option value="Pakaian" <?php echo ($product_edit['kategori'] == 'Pakaian') ? 'selected' : ''; ?>>Pakaian</option>
                <option value="Makanan" <?php echo ($product_edit['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                <option value="Minuman" <?php echo ($product_edit['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                <option value="Alat Tulis" <?php echo ($product_edit['kategori'] == 'Alat Tulis') ? 'selected' : ''; ?>>Alat Tulis</option>
            </select>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" placeholder="" value="<?php echo $product_edit['harga']; ?>" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" placeholder="" value="<?php echo $product_edit['stok']; ?>" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option value="pcs" <?php echo ($product_edit['satuan'] == 'pcs') ? 'selected' : ''; ?>>pcs</option>
                <option value="box" <?php echo ($product_edit['satuan'] == 'box') ? 'selected' : ''; ?>>box</option>
                <option value="kg" <?php echo ($product_edit['satuan'] == 'kg') ? 'selected' : ''; ?>>kg</option>
                <option value="liter" <?php echo ($product_edit['satuan'] == 'liter') ? 'selected' : ''; ?>>liter</option>
            </select>
        </div>
        <button type="submit" name="update" class="btn btn-tambah">Update</button>
        <a href="dashboard.php?page=listproducts&group=listproducts" class="btn btn-hapus">Batal</a>
    </form>
    <?php else: ?>
    <p>Produk tidak ditemukan!</p>
<a href="dashboard.php?page=listproducts&group=listproducts" class="btn btn-hapus">Kembali</a>    <?php endif; ?>
</div>