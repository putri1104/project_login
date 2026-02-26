<?php
// Proses simpan transaksi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_transaksi   = $_POST['no_transaksi'] ?? '';
    $tanggal        = $_POST['tanggal'] ?? '';
    $kode_pelanggan = $_POST['kode_pelanggan'] ?? '';

    // Ambil nama pelanggan dari session customers
    $nama_pelanggan = '';
    if (isset($_SESSION['customers'])) {
        foreach ($_SESSION['customers'] as $cust) {
            if ($cust['kode_pelanggan'] === $kode_pelanggan) {
                $nama_pelanggan = $cust['nama_pelanggan'];
                break;
            }
        }
    }

    // Kumpulkan detail produk yang dipilih
    $detail = [];
    if (isset($_POST['kode_barang']) && is_array($_POST['kode_barang'])) {
        foreach ($_POST['kode_barang'] as $i => $kode) {
            if (empty($kode)) continue;

            $qty = (int)($_POST['qty'][$i] ?? 0);
            if ($qty <= 0) continue;

            // Ambil data produk dari session
            $produk_data = null;
            if (isset($_SESSION['products'])) {
                foreach ($_SESSION['products'] as $prod) {
                    if ($prod['kode_barang'] === $kode) {
                        $produk_data = $prod;
                        break;
                    }
                }
            }

            if ($produk_data) {
                $subtotal = $qty * (int)$produk_data['harga'];
                $detail[] = [
                    'kode_barang'  => $produk_data['kode_barang'],
                    'nama_barang'  => $produk_data['nama_barang'],
                    'kategori'     => $produk_data['kategori'],
                    'harga'        => $produk_data['harga'],
                    'satuan'       => $produk_data['satuan'],
                    'qty'          => $qty,
                    'subtotal'     => $subtotal,
                ];
            }
        }
    }

    // Simpan ke session
    if (!isset($_SESSION['transaksi'])) {
        $_SESSION['transaksi'] = [];
    }

    $_SESSION['transaksi'][] = [
        'no_transaksi'   => $no_transaksi,
        'tanggal'        => $tanggal,
        'kode_pelanggan' => $kode_pelanggan,
        'nama_pelanggan' => $nama_pelanggan,
        'detail'         => $detail,
    ];

    // ============================================================
    // KURANGI STOK PRODUK sesuai qty yang dibeli
    // Letak: tambah-transaksi.php, setelah transaksi disimpan
    // ============================================================
    foreach ($detail as $item_beli) {
        foreach ($_SESSION['products'] as $idx => $prod) {
            if ($prod['kode_barang'] === $item_beli['kode_barang']) {
                $_SESSION['products'][$idx]['stok'] -= $item_beli['qty'];
                // Pastikan stok tidak minus
                if ($_SESSION['products'][$idx]['stok'] < 0) {
                    $_SESSION['products'][$idx]['stok'] = 0;
                }
                break;
            }
        }
    }
    // ============================================================

    header("Location: dashboard.php?page=transaksi&group=transaksi");
    exit;
}

// Auto-generate nomor transaksi
$no_urut = isset($_SESSION['transaksi']) ? (count($_SESSION['transaksi']) + 1) : 1;
$no_transaksi_auto = 'TRX' . date('Ymd') . str_pad($no_urut, 3, '0', STR_PAD_LEFT);
?>

<h2>Tambah Transaksi</h2>
<style>
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 900px;
        margin-right: auto;
        margin-left: 0;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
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

    input, select {
        width: 100%;
        background-color: white;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #3498db;
    }

    .section-title {
        font-size: 16px;
        font-weight: bold;
        margin: 25px 0 10px;
        padding-bottom: 6px;
        border-bottom: 2px solid #3498db;
        color: #2c3e50;
    }

    /* Tabel pilih produk */
    #tabel-produk {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    #tabel-produk th, #tabel-produk td {
        padding: 10px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 14px;
    }

    #tabel-produk th {
        background: #f0f0f0;
    }

    #tabel-produk select, #tabel-produk input {
        padding: 6px;
        font-size: 13px;
    }

    .qty-input {
        width: 70px !important;
        text-align: center;
    }

    .harga-display {
        color: #27ae60;
        font-weight: bold;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 14px;
        display: inline-block;
    }

    .btn-tambah-row {
        background: #3498db;
        margin-bottom: 15px;
        padding: 7px 14px;
        font-size: 13px;
    }

    .btn-hapus-row {
        background: #e74c3c;
        padding: 5px 10px;
        font-size: 12px;
    }

    .btn-simpan { background: #27ae60; }
    .btn-batal  { background: #c0392b; }

    .total-box {
        text-align: right;
        font-size: 16px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .total-box span {
        color: #27ae60;
        font-size: 18px;
    }
</style>

<div class="card">
    <h3>Form Tambah Transaksi</h3>
    <form method="post" id="formTransaksi">

        <!-- Info Transaksi -->
        <div class="form-group">
            <label>No Transaksi</label>
            <input type="text" name="no_transaksi" value="<?php echo $no_transaksi_auto; ?>" readonly>
        </div>
        <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <!-- Pilih Customer -->
        <div class="form-group">
            <label>Pelanggan</label>
            <select name="kode_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                if (isset($_SESSION['customers']) && !empty($_SESSION['customers'])) {
                    foreach ($_SESSION['customers'] as $cust) {
                        echo "<option value='" . $cust['kode_pelanggan'] . "'>" 
                           . $cust['kode_pelanggan'] . " - " . $cust['nama_pelanggan'] 
                           . "</option>";
                    }
                } else {
                    echo "<option disabled>Belum ada customer</option>";
                }
                ?>
            </select>
        </div>

        <!-- Detail Produk -->
        <div class="section-title">Detail Produk</div>

        <button type="button" class="btn btn-tambah-row" onclick="tambahBaris()">+ Tambah Produk</button>

        <table id="tabel-produk">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Satuan</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Hapus</th>
                </tr>
            </thead>
            <tbody id="tbody-produk">
                <!-- Baris pertama otomatis muncul -->
            </tbody>
        </table>

        <div class="total-box">
            Total: <span id="grand-total">Rp 0</span>
        </div>

        <button type="submit" class="btn btn-simpan">Simpan Transaksi</button>
        <a href="dashboard.php?page=transaksi&group=transaksi" class="btn btn-batal" style="margin-left:8px;">Batal</a>

    </form>
</div>

<script>
// Data produk dari PHP ke JavaScript
const dataProduk = <?php
    $produk_js = [];
    if (isset($_SESSION['products'])) {
        foreach ($_SESSION['products'] as $p) {
            $produk_js[] = [
                'kode_barang' => $p['kode_barang'],
                'nama_barang' => $p['nama_barang'],
                'kategori'    => $p['kategori'],
                'harga'       => $p['harga'],
                'satuan'      => $p['satuan'],
                'stok'        => $p['stok'],
            ];
        }
    }
    echo json_encode($produk_js);
?>;

let rowCount = 0;

function tambahBaris() {
    rowCount++;
    const tbody = document.getElementById('tbody-produk');
    const row = document.createElement('tr');
    row.id = 'row-' + rowCount;

    // Buat opsi produk
    let optionsProduk = '<option value="">-- Pilih Produk --</option>';
    dataProduk.forEach(p => {
        optionsProduk += `<option value="${p.kode_barang}">${p.kode_barang} - ${p.nama_barang}</option>`;
    });

    row.innerHTML = `
        <td>${rowCount}</td>
        <td>
            <select name="kode_barang[]" onchange="piliProduk(this, ${rowCount})" required>
                ${optionsProduk}
            </select>
        </td>
        <td id="kategori-${rowCount}">-</td>
        <td id="harga-${rowCount}" class="harga-display">Rp 0</td>
        <td id="satuan-${rowCount}">-</td>
        <td>
            <input type="number" name="qty[]" class="qty-input" 
                   id="qty-${rowCount}" value="1" min="1" 
                   onchange="hitungSubtotal(${rowCount})" 
                   oninput="hitungSubtotal(${rowCount})">
        </td>
        <td id="subtotal-${rowCount}" class="harga-display">Rp 0</td>
        <td>
            <button type="button" class="btn btn-hapus-row" onclick="hapusBaris(${rowCount})">Hapus</button>
        </td>
    `;
    tbody.appendChild(row);
}

function piliProduk(selectEl, rowId) {
    const kode = selectEl.value;
    const produk = dataProduk.find(p => p.kode_barang === kode);

    if (produk) {
        document.getElementById('kategori-' + rowId).textContent = produk.kategori;
        document.getElementById('harga-' + rowId).textContent = 'Rp ' + formatRupiah(produk.harga);
        document.getElementById('harga-' + rowId).dataset.nilai = produk.harga;
        document.getElementById('satuan-' + rowId).textContent = produk.satuan;
        hitungSubtotal(rowId);
    } else {
        document.getElementById('kategori-' + rowId).textContent = '-';
        document.getElementById('harga-' + rowId).textContent = 'Rp 0';
        document.getElementById('harga-' + rowId).dataset.nilai = 0;
        document.getElementById('satuan-' + rowId).textContent = '-';
        document.getElementById('subtotal-' + rowId).textContent = 'Rp 0';
        hitungGrandTotal();
    }
}

function hitungSubtotal(rowId) {
    const hargaEl = document.getElementById('harga-' + rowId);
    const harga = parseInt(hargaEl.dataset.nilai || 0);
    const qty   = parseInt(document.getElementById('qty-' + rowId).value || 0);
    const sub   = harga * qty;
    document.getElementById('subtotal-' + rowId).textContent = 'Rp ' + formatRupiah(sub);
    hitungGrandTotal();
}

function hitungGrandTotal() {
    let total = 0;
    document.querySelectorAll('[id^="subtotal-"]').forEach(el => {
        const val = el.textContent.replace('Rp ', '').replace(/\./g, '').replace(',', '.');
        total += parseFloat(val) || 0;
    });
    document.getElementById('grand-total').textContent = 'Rp ' + formatRupiah(total);
}

function hapusBaris(rowId) {
    const row = document.getElementById('row-' + rowId);
    if (row) {
        row.remove();
        hitungGrandTotal();
    }
}

function formatRupiah(angka) {
    return Number(angka).toLocaleString('id-ID');
}

// Munculkan 1 baris otomatis saat halaman dibuka
tambahBaris();
</script>
