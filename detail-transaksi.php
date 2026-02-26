<?php
$no_transaksi = $_GET['no_transaksi'] ?? '';
$trx = null;

if (isset($_SESSION['transaksi'])) {
    foreach ($_SESSION['transaksi'] as $t) {
        if ($t['no_transaksi'] === $no_transaksi) {
            $trx = $t;
            break;
        }
    }
}
?>

<h2>Detail Transaksi</h2>
<style>
    .card {
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        max-width: 850px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px 30px;
        margin-bottom: 25px;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        border-left: 4px solid #3498db;
    }

    .info-item label {
        font-size: 12px;
        color: #888;
        display: block;
        margin-bottom: 2px;
    }

    .info-item span {
        font-weight: bold;
        font-size: 14px;
        color: #2c3e50;
    }

    .section-title {
        font-size: 15px;
        font-weight: bold;
        margin: 20px 0 10px;
        padding-bottom: 6px;
        border-bottom: 2px solid #3498db;
        color: #2c3e50;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    th, td {
        padding: 11px 10px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    th {
        background: #f0f0f0;
        font-weight: 600;
        text-align: center;
    }

    td.center { text-align: center; }
    td.right  { text-align: right; }

    .total-row td {
        font-weight: bold;
        background: #f8f8f8;
        font-size: 15px;
    }

    .btn {
        padding: 9px 15px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 14px;
        display: inline-block;
        margin-top: 20px;
    }

    .btn-kembali { background: #7f8c8d; }
    .btn-kembali:hover { background: #626567; }
</style>

<div class="card">
    <?php if ($trx): ?>

    <!-- Info Header Transaksi -->
    <div class="info-grid">
        <div class="info-item">
            <label>No Transaksi</label>
            <span><?php echo $trx['no_transaksi']; ?></span>
        </div>
        <div class="info-item">
            <label>Tanggal</label>
            <span><?php echo date('d-m-Y', strtotime($trx['tanggal'])); ?></span>
        </div>
        <div class="info-item">
            <label>Kode Pelanggan</label>
            <span><?php echo $trx['kode_pelanggan']; ?></span>
        </div>
        <div class="info-item">
            <label>Nama Pelanggan</label>
            <span><?php echo $trx['nama_pelanggan']; ?></span>
        </div>
    </div>

    <!-- Tabel Detail Produk -->
    <div class="section-title">Detail Produk yang Dibeli</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga Satuan</th>
                <th>Satuan</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            if (!empty($trx['detail'])) {
                $no = 1;
                foreach ($trx['detail'] as $item) {
                    $grand_total += $item['subtotal'];
                    echo "<tr>";
                    echo "<td class='center'>" . $no++ . "</td>";
                    echo "<td class='center'>" . $item['kode_barang'] . "</td>";
                    echo "<td>" . $item['nama_barang'] . "</td>";
                    echo "<td class='center'>" . $item['kategori'] . "</td>";
                    echo "<td class='right'>Rp " . number_format($item['harga'], 0, ',', '.') . "</td>";
                    echo "<td class='center'>" . $item['satuan'] . "</td>";
                    echo "<td class='center'>" . $item['qty'] . "</td>";
                    echo "<td class='right'>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>Tidak ada produk</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="7" style="text-align:right; padding-right: 15px;">GRAND TOTAL</td>
                <td class="right">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <?php else: ?>
        <p>Transaksi tidak ditemukan!</p>
    <?php endif; ?>

    <a href="dashboard.php?page=transaksi&group=transaksi" class="btn btn-kembali">← Kembali</a>
</div>