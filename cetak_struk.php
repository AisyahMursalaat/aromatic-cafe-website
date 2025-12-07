<?php
session_start();
include 'koneksi.php';

if(!isset($_GET['id'])) {
    header("location:dashboard.php");
    exit();
}

$id = $_GET['id'];
$transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'"));
$detail = mysqli_query($koneksi, "SELECT * FROM detail_transaksi WHERE transaksi_id='$id'");

if(!$transaksi) {
    header("location:dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?php echo $transaksi['no_transaksi']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Courier Prime', monospace; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 20px; }
        }
    </style>
</head>
<body class="bg-neutral-50">

    <div class="no-print max-w-md mx-auto p-6">
        <div class="flex gap-3 mb-4">
            <button onclick="window.print()" class="flex-1 px-6 py-3 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                Cetak Struk
            </button>
            <a href="kasir_transaksi.php" class="flex-1 px-6 py-3 bg-neutral-900 text-white rounded-lg font-semibold hover:bg-neutral-800 transition text-center">
                Transaksi Baru
            </a>
        </div>
        <a href="dashboard.php" class="block text-center text-neutral-600 hover:text-orange-500 font-medium">
            ← Kembali ke Dashboard
        </a>
    </div>

    <div class="max-w-md mx-auto bg-white p-8" id="struk">
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full mx-auto mb-3 flex items-center justify-center">
                <span class="text-white text-2xl font-bold">A</span>
            </div>
            <h1 class="text-2xl font-bold mb-1">AROMATIC CAFE</h1>
            <p class="text-sm text-neutral-600">Jl. Margonda Raya No. 123</p>
            <p class="text-sm text-neutral-600">Telp: (021) 1234-5678</p>
        </div>

        <div class="border-t-2 border-b-2 border-dashed border-neutral-300 py-3 mb-4">
            <div class="grid grid-cols-2 gap-2 text-sm">
                <div>
                    <p class="text-neutral-600">No. Transaksi:</p>
                    <p class="font-bold"><?php echo $transaksi['no_transaksi']; ?></p>
                </div>
                <div class="text-right">
                    <p class="text-neutral-600">Tanggal:</p>
                    <p class="font-bold"><?php echo date('d/m/Y H:i', strtotime($transaksi['tanggal'])); ?></p>
                </div>
                <div class="col-span-2">
                    <p class="text-neutral-600">Kasir:</p>
                    <p class="font-bold"><?php echo $transaksi['kasir_nama']; ?></p>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-300">
                        <th class="text-left py-2">Item</th>
                        <th class="text-center py-2">Qty</th>
                        <th class="text-right py-2">Harga</th>
                        <th class="text-right py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = mysqli_fetch_array($detail)) { ?>
                    <tr class="border-b border-neutral-200">
                        <td class="py-2"><?php echo $item['nama_menu']; ?></td>
                        <td class="text-center py-2"><?php echo $item['qty']; ?></td>
                        <td class="text-right py-2"><?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td class="text-right py-2 font-semibold"><?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="border-t-2 border-dashed border-neutral-300 pt-3 space-y-2 mb-4">
            <div class="flex justify-between text-sm">
                <span>Subtotal:</span>
                <span class="font-semibold">Rp <?php echo number_format($transaksi['subtotal'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Pajak (10%):</span>
                <span class="font-semibold">Rp <?php echo number_format($transaksi['pajak'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between text-lg font-bold border-t border-neutral-300 pt-2">
                <span>TOTAL:</span>
                <span>Rp <?php echo number_format($transaksi['total'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="border-t border-b border-neutral-300 py-3 space-y-2 mb-4">
            <div class="flex justify-between text-sm">
                <span>Metode Bayar:</span>
                <span class="font-semibold uppercase"><?php echo $transaksi['metode_bayar']; ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Bayar:</span>
                <span class="font-semibold">Rp <?php echo number_format($transaksi['bayar'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span>Kembalian:</span>
                <span class="font-semibold text-green-600">Rp <?php echo number_format($transaksi['kembalian'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="text-center text-sm space-y-1">
            <p class="font-semibold">Terima Kasih Atas Kunjungan Anda!</p>
            <p class="text-neutral-600">Selamat menikmati pesanan Anda</p>
            <p class="text-xs text-neutral-500 mt-3">Simpan struk ini sebagai bukti pembayaran</p>
        </div>

        <div class="mt-6 pt-4 border-t border-dashed border-neutral-300 text-center">
            <p class="text-xs text-neutral-500">Powered by Aromatic Cafe Management System</p>
            <p class="text-xs text-neutral-500">www.aromaticcafe.com</p>
        </div>
    </div>

    <script>
        // Auto print on load (optional)
        // window.onload = function() { window.print(); }
    </script>

</body>
</html>