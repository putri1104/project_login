<?php
$no_transaksi = $_GET['no_transaksi'] ?? '';

if (isset($_SESSION['transaksi']) && !empty($no_transaksi)) {
    foreach ($_SESSION['transaksi'] as $index => $trx) {
        if ($trx['no_transaksi'] === $no_transaksi) {
            unset($_SESSION['transaksi'][$index]);
            $_SESSION['transaksi'] = array_values($_SESSION['transaksi']);
            break;
        }
    }
}
?>
<script>
    window.location.href = "dashboard.php?page=transaksi&group=transaksi";
</script>