<?php
// ============================================================
// Olah data dari session untuk keperluan laporan
// ============================================================

$transaksi  = $_SESSION['transaksi']  ?? [];
$customers  = $_SESSION['customers']  ?? [];
$products   = $_SESSION['products']   ?? [];

// --- 1. Rekap Transaksi ---
$total_transaksi    = count($transaksi);
$total_pendapatan   = 0;
foreach ($transaksi as $trx) {
    foreach ($trx['detail'] ?? [] as $item) {
        $total_pendapatan += $item['subtotal'];
    }
}

// --- 2. Produk Terlaris ---
$rekap_produk = [];
foreach ($transaksi as $trx) {
    foreach ($trx['detail'] ?? [] as $item) {
        $kode = $item['kode_barang'];
        if (!isset($rekap_produk[$kode])) {
            $rekap_produk[$kode] = [
                'kode_barang' => $item['kode_barang'],
                'nama_barang' => $item['nama_barang'],
                'kategori'    => $item['kategori'],
                'total_qty'   => 0,
                'total_nilai' => 0,
            ];
        }
        $rekap_produk[$kode]['total_qty']   += $item['qty'];
        $rekap_produk[$kode]['total_nilai'] += $item['subtotal'];
    }
}
// Urutkan dari qty terbanyak
usort($rekap_produk, fn($a, $b) => $b['total_qty'] - $a['total_qty']);


?>

<h2>Laporan</h2>
<style>
    /* === Summary Cards === */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .summary-card {
        background: white;
        border-radius: 10px;
        padding: 20px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 5px solid #3498db;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .summary-card.green  { border-left-color: #27ae60; }
    .summary-card.orange { border-left-color: #e67e22; }
    .summary-card.purple { border-left-color: #8e44ad; }

    .summary-card .label {
        font-size: 13px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .summary-card .value {
        font-size: 26px;
        font-weight: bold;
        color: #2c3e50;
    }

    .summary-card .sub {
        font-size: 12px;
        color: #aaa;
    }

    /* === Section Card === */
    .card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        margin-bottom: 24px;
    }

    .section-title {
        font-size: 16px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 14px;
        padding-bottom: 8px;
        border-bottom: 2px solid #3498db;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* === Tabel === */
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
        background: #f5f6fa;
        font-weight: 600;
        color: #555;
    }

    tr:hover td { background: #fafafa; }

    td.center { text-align: center; }
    td.right  { text-align: right; }
    th.center { text-align: center; }
    th.right  { text-align: right; }

    /* === Rank Badge === */
    .rank {
        display: inline-block;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #ddd;
        color: #555;
        font-weight: bold;
        font-size: 13px;
        line-height: 26px;
        text-align: center;
    }

    .rank.gold   { background: #f1c40f; color: #7d6608; }
    .rank.silver { background: #bdc3c7; color: #2c3e50; }
    .rank.bronze { background: #ca8a4a; color: white; }

    /* === Progress Bar === */
    .bar-wrap {
        background: #eee;
        border-radius: 20px;
        height: 8px;
        width: 100%;
        margin-top: 4px;
    }

    .bar-fill {
        height: 8px;
        border-radius: 20px;
        background: #3498db;
    }

    .bar-fill.green  { background: #27ae60; }
    .bar-fill.orange { background: #e67e22; }

    .empty-msg {
        text-align: center;
        color: #aaa;
        padding: 30px 0;
        font-size: 14px;
    }
</style>

<!-- ===================== SUMMARY CARDS ===================== -->
<div class="summary-grid">
    <div class="summary-card green">
        <div class="label">Total Transaksi</div>
        <div class="value"><?php echo $total_transaksi; ?></div>
        <div class="sub">transaksi tercatat</div>
    </div>
    <div class="summary-card orange">
        <div class="label">Total Pendapatan</div>
        <div class="value">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
        <div class="sub">dari semua transaksi</div>
    </div>
    <div class="summary-card purple">
        <div class="label">Jumlah Customer</div>
        <div class="value"><?php echo count($customers); ?></div>
        <div class="sub">customer terdaftar</div>
    </div>
</div>

<!-- ===================== TABEL REKAP TRANSAKSI ===================== -->
<div class="card">
    <div class="section-title">📋 Rekap Semua Transaksi</div>
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Kode Pelanggan</th>
                <th>Nama Pelanggan</th>
                <th class="center">Jumlah Produk</th>
                <th class="right">Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($transaksi)): ?>
                <?php $no = 1; foreach ($transaksi as $trx):
                    $total_trx = 0;
                    $jml_produk = count($trx['detail'] ?? []);
                    foreach ($trx['detail'] ?? [] as $item) $total_trx += $item['subtotal'];
                ?>
                <tr>
                    <td class="center"><?php echo $no++; ?></td>
                    <td><?php echo $trx['no_transaksi']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($trx['tanggal'])); ?></td>
                    <td><?php echo $trx['kode_pelanggan']; ?></td>
                    <td><?php echo $trx['nama_pelanggan']; ?></td>
                    <td class="center"><?php echo $jml_produk; ?> item</td>
                    <td class="right">Rp <?php echo number_format($total_trx, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                <!-- Baris Total -->
                <tr style="font-weight:bold; background:#f5f6fa;">
                    <td colspan="6" style="text-align:right; padding-right:12px;">GRAND TOTAL</td>
                    <td class="right">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></td>
                </tr>
            <?php else: ?>
                <tr><td colspan="7" class="empty-msg">Belum ada data transaksi</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- ===================== PRODUK TERLARIS ===================== -->
<div class="card">
    <div class="section-title">🏆 Produk Terlaris</div>
    <table>
        <thead>
            <tr>
                <th class="center">Rank</th>
                <th>Kode Barang</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="center">Total Qty Terjual</th>
                <th class="right">Total Nilai Penjualan</th>
                <th style="width:150px;">Popularitas</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rekap_produk)):
                $max_qty = $rekap_produk[0]['total_qty'] ?? 1;
                foreach ($rekap_produk as $i => $prod):
                    $rankClass = $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : ''));
                    $pct = $max_qty > 0 ? round(($prod['total_qty'] / $max_qty) * 100) : 0;
            ?>
                <tr>
                    <td class="center"><span class="rank <?php echo $rankClass; ?>"><?php echo $i+1; ?></span></td>
                    <td><?php echo $prod['kode_barang']; ?></td>
                    <td><?php echo $prod['nama_barang']; ?></td>
                    <td><?php echo $prod['kategori']; ?></td>
                    <td class="center"><?php echo $prod['total_qty']; ?> unit</td>
                    <td class="right">Rp <?php echo number_format($prod['total_nilai'], 0, ',', '.'); ?></td>
                    <td>
                        <div class="bar-wrap">
                            <div class="bar-fill green" style="width:<?php echo $pct; ?>%"></div>
                        </div>
                        <span style="font-size:11px; color:#888;"><?php echo $pct; ?>%</span>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7" class="empty-msg">Belum ada data penjualan produk</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>