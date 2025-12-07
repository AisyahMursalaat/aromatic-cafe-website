<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login" || $_SESSION['role'] != 'admin'){
    header("location:login.php");
    exit();
}

// Filter tanggal
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'today';
$start_date = '';
$end_date = '';

switch($filter) {
    case 'today':
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        break;
    case 'week':
        $start_date = date('Y-m-d', strtotime('-7 days'));
        $end_date = date('Y-m-d');
        break;
    case 'month':
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
    case 'custom':
        $start_date = isset($_GET['start']) ? $_GET['start'] : date('Y-m-d');
        $end_date = isset($_GET['end']) ? $_GET['end'] : date('Y-m-d');
        break;
}

// KPI - Total Pendapatan
$pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COALESCE(SUM(total), 0) as total 
    FROM transaksi 
    WHERE DATE(tanggal) BETWEEN '$start_date' AND '$end_date'
"))['total'];

// KPI - Jumlah Transaksi
$jumlah_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COUNT(*) as total 
    FROM transaksi 
    WHERE DATE(tanggal) BETWEEN '$start_date' AND '$end_date'
"))['total'];

// KPI - Rata-rata Transaksi
$rata_rata = $jumlah_transaksi > 0 ? $pendapatan / $jumlah_transaksi : 0;

// Menu Terlaris
$menu_terlaris = mysqli_query($koneksi, "
    SELECT m.nama_menu, SUM(dt.qty) as total_terjual, SUM(dt.subtotal) as total_pendapatan
    FROM detail_transaksi dt
    JOIN menu m ON dt.menu_id = m.id
    JOIN transaksi t ON dt.transaksi_id = t.id
    WHERE DATE(t.tanggal) BETWEEN '$start_date' AND '$end_date'
    GROUP BY dt.menu_id
    ORDER BY total_terjual DESC
    LIMIT 5
");

// Performa Kasir
$performa_kasir = mysqli_query($koneksi, "
    SELECT kasir_nama, COUNT(*) as jumlah_transaksi, SUM(total) as total_pendapatan
    FROM transaksi
    WHERE DATE(tanggal) BETWEEN '$start_date' AND '$end_date'
    GROUP BY kasir_id
    ORDER BY jumlah_transaksi DESC
");

// Data untuk grafik pendapatan harian (7 hari terakhir)
$grafik_data = [];
for($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $revenue = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COALESCE(SUM(total), 0) as total 
        FROM transaksi 
        WHERE DATE(tanggal) = '$date'
    "))['total'];
    $grafik_data[] = ['date' => date('d M', strtotime($date)), 'revenue' => $revenue];
}

// Export CSV
if(isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="laporan_transaksi_'.$start_date.'_to_'.$end_date.'.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No Transaksi', 'Tanggal', 'Kasir', 'Subtotal', 'Pajak', 'Total', 'Metode Bayar']);
    
    $transaksi_data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE DATE(tanggal) BETWEEN '$start_date' AND '$end_date' ORDER BY tanggal DESC");
    while($row = mysqli_fetch_assoc($transaksi_data)) {
        fputcsv($output, [
            $row['no_transaksi'],
            $row['tanggal'],
            $row['kasir_nama'],
            $row['subtotal'],
            $row['pajak'],
            $row['total'],
            $row['metode_bayar']
        ]);
    }
    fclose($output);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Analisis - Aromatic Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); }
    </style>
</head>
<body class="bg-neutral-50">

    <nav class="bg-white border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center">
                        <span class="text-white font-bold">A</span>
                    </div>
                    <div>
                        <p class="font-bold text-neutral-900">Laporan & Analisis</p>
                        <p class="text-xs text-neutral-500">Dashboard Admin</p>
                    </div>
                </div>
                <a href="dashboard.php" class="px-4 py-2 bg-neutral-900 text-white rounded-lg font-medium hover:bg-neutral-800 transition text-sm">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        
        <!-- Filter Periode -->
        <div class="bg-white rounded-xl p-6 border border-neutral-200 mb-6">
            <h2 class="text-xl font-bold text-neutral-900 mb-4">Filter Periode Laporan</h2>
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Periode</label>
                    <select name="filter" id="filterPeriode" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" onchange="toggleCustomDate()">
                        <option value="today" <?php echo $filter == 'today' ? 'selected' : ''; ?>>Hari Ini</option>
                        <option value="week" <?php echo $filter == 'week' ? 'selected' : ''; ?>>7 Hari Terakhir</option>
                        <option value="month" <?php echo $filter == 'month' ? 'selected' : ''; ?>>Bulan Ini</option>
                        <option value="custom" <?php echo $filter == 'custom' ? 'selected' : ''; ?>>Custom Range</option>
                    </select>
                </div>
                
                <div id="customDateFields" style="display: <?php echo $filter == 'custom' ? 'flex' : 'none'; ?>;" class="gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Dari Tanggal</label>
                        <input type="date" name="start" value="<?php echo $start_date; ?>" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Sampai Tanggal</label>
                        <input type="date" name="end" value="<?php echo $end_date; ?>" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                </div>
                
                <button type="submit" class="px-6 py-2.5 gradient-bg text-white rounded-lg font-medium hover:shadow-lg transition">
                    Tampilkan
                </button>
                
                <a href="?filter=<?php echo $filter; ?>&start=<?php echo $start_date; ?>&end=<?php echo $end_date; ?>&export=csv" class="px-6 py-2.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition">
                    📥 Ekspor CSV
                </a>
            </form>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900">Rp <?php echo number_format($pendapatan, 0, ',', '.'); ?></p>
                <p class="text-neutral-600 text-sm mt-1">Total Pendapatan</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900"><?php echo $jumlah_transaksi; ?></p>
                <p class="text-neutral-600 text-sm mt-1">Jumlah Transaksi</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900">Rp <?php echo number_format($rata_rata, 0, ',', '.'); ?></p>
                <p class="text-neutral-600 text-sm mt-1">Rata-rata per Transaksi</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900"><?php echo date('d M Y', strtotime($start_date)); ?></p>
                <p class="text-neutral-600 text-sm mt-1">s/d <?php echo date('d M Y', strtotime($end_date)); ?></p>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6 mb-8">
            <!-- Grafik Pendapatan -->
            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <h3 class="text-lg font-bold text-neutral-900 mb-4">Tren Pendapatan (7 Hari Terakhir)</h3>
                <canvas id="revenueChart"></canvas>
            </div>

            <!-- Menu Terlaris -->
            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <h3 class="text-lg font-bold text-neutral-900 mb-4">Menu Terlaris</h3>
                <div class="space-y-3">
                    <?php 
                    $rank = 1;
                    while($menu = mysqli_fetch_array($menu_terlaris)) { 
                        $percentage = $jumlah_transaksi > 0 ? ($menu['total_terjual'] / $jumlah_transaksi) * 100 : 0;
                    ?>
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white font-bold text-sm">
                            <?php echo $rank++; ?>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between mb-1">
                                <span class="font-semibold text-sm"><?php echo $menu['nama_menu']; ?></span>
                                <span class="text-sm text-neutral-600"><?php echo $menu['total_terjual']; ?> terjual</span>
                            </div>
                            <div class="flex justify-between text-xs text-neutral-500">
                                <span>Rp <?php echo number_format($menu['total_pendapatan'], 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Performa Kasir -->
        <div class="bg-white rounded-xl border border-neutral-200 overflow-hidden mb-8">
            <div class="p-6 border-b border-neutral-200">
                <h3 class="text-lg font-bold text-neutral-900">Performa Kasir</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Nama Kasir</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-neutral-900">Jumlah Transaksi</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-neutral-900">Total Pendapatan</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-neutral-900">Rata-rata/Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        <?php while($kasir = mysqli_fetch_array($performa_kasir)) { 
                            $avg = $kasir['jumlah_transaksi'] > 0 ? $kasir['total_pendapatan'] / $kasir['jumlah_transaksi'] : 0;
                        ?>
                        <tr class="hover:bg-neutral-50">
                            <td class="px-6 py-4 text-sm font-medium text-neutral-900"><?php echo $kasir['kasir_nama']; ?></td>
                            <td class="px-6 py-4 text-sm text-center text-neutral-900"><?php echo $kasir['jumlah_transaksi']; ?></td>
                            <td class="px-6 py-4 text-sm text-right font-semibold text-neutral-900">Rp <?php echo number_format($kasir['total_pendapatan'], 0, ',', '.'); ?></td>
                            <td class="px-6 py-4 text-sm text-right text-neutral-600">Rp <?php echo number_format($avg, 0, ',', '.'); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        function toggleCustomDate() {
            const filter = document.getElementById('filterPeriode').value;
            const customFields = document.getElementById('customDateFields');
            customFields.style.display = filter === 'custom' ? 'flex' : 'none';
        }

        // Chart.js - Revenue Chart
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const grafikData = <?php echo json_encode($grafik_data); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: grafikData.map(d => d.date),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: grafikData.map(d => d.revenue),
                    borderColor: '#FF8C00',
                    backgroundColor: 'rgba(255, 140, 0, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>