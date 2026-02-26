<h2>Data Transaksi</h2>
<style>
    .card {
        background: white;
        padding: 20px;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .btn {
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 4px;
        color: white;
        font-size: 14px;
        display: inline-block;
        margin-right: 5px;
    }

    .btn-tambah { background: #27ae60; }
    .btn-tambah:hover { background: #219150; }
    .btn-detail { background: #8e44ad; }
    .btn-detail:hover { background: #6c3483; }
    .btn-hapus { background: #c0392b; }
    .btn-hapus:hover { background: #a93226; }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px 10px;
        border-bottom: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #f8f8f8;
        font-weight: 600;
    }

    td.text-center, th.text-center { text-align: center; }
    tr:hover { background: #f9f9f9; }

    .badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
        color: white;
        background: #27ae60;
    }
</style>

<div class="card">
    <div class="card-header">
        <h3>List Transaksi</h3>
        <a href="dashboard.php?page=tambah-transaksi&group=transaksi" class="btn btn-tambah">+ Tambah Transaksi</a>
    </div>
    <table>
        <tr>
            <th class="text-center">No</th>
            <th>No Transaksi</th>
            <th>Tanggal</th>
            <th>Kode Pelanggan</th>
            <th>Nama Pelanggan</th>
            <th class="text-center">Jumlah Item</th>
            <th class="text-center">Total Harga</th>
            <th class="text-center">Aksi</th>
        </tr>

        <?php
        if (isset($_SESSION['transaksi']) && !empty($_SESSION['transaksi'])) {
            $i = 1;
            foreach ($_SESSION['transaksi'] as $index => $trx) {
                // Hitung total harga dari semua item di transaksi ini
                $total = 0;
                $jumlah_item = 0;
                if (!empty($trx['detail'])) {
                    foreach ($trx['detail'] as $item) {
                        $total += $item['subtotal'];
                        $jumlah_item++;
                    }
                }

                echo "<tr>";
                echo "<td class='text-center'>" . $i++ . "</td>";
                echo "<td>" . $trx['no_transaksi'] . "</td>";
                echo "<td>" . $trx['tanggal'] . "</td>";
                echo "<td>" . $trx['kode_pelanggan'] . "</td>";
                echo "<td>" . $trx['nama_pelanggan'] . "</td>";
                echo "<td class='text-center'><span class='badge'>" . $jumlah_item . " produk</span></td>";
                echo "<td class='text-center'>Rp " . number_format($total, 0, ',', '.') . "</td>";
                echo "<td class='text-center'>";
                echo "<a href='dashboard.php?page=detail-transaksi&group=transaksi&no_transaksi=" . $trx['no_transaksi'] . "' class='btn btn-detail'>Detail</a>";
                echo "<a href='dashboard.php?page=delete-transaksi&group=transaksi&no_transaksi=" . $trx['no_transaksi'] . "' class='btn btn-hapus' onclick=\"return confirm('Yakin hapus transaksi ini?')\">Hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8' style='text-align:center; padding: 20px;'>Belum Ada Data Transaksi</td></tr>";
        }
        ?>
    </table>
</div>