<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama_lengkap'];

// ADMIN - Tambah Menu
if(isset($_POST['tambah_menu']) && $role == 'admin') {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    
    mysqli_query($koneksi, "INSERT INTO menu (nama_menu, kategori, deskripsi, harga, stok) VALUES ('$nama_menu', '$kategori', '$deskripsi', '$harga', '$stok')");
    header("location:dashboard.php?success=menu_added");
}

// ADMIN - Hapus Menu
if(isset($_GET['hapus_menu']) && $role == 'admin') {
    $id = $_GET['hapus_menu'];
    mysqli_query($koneksi, "DELETE FROM menu WHERE id='$id'");
    header("location:dashboard.php?success=menu_deleted");
}

// ADMIN - Update Menu
if(isset($_POST['update_menu']) && $role == 'admin') {
    $id = $_POST['id'];
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $status = $_POST['status'];
    
    mysqli_query($koneksi, "UPDATE menu SET nama_menu='$nama_menu', kategori='$kategori', harga='$harga', stok='$stok', status='$status' WHERE id='$id'");
    header("location:dashboard.php?success=menu_updated");
}

// ADMIN - Tambah Kasir
if(isset($_POST['tambah_kasir']) && $role == 'admin') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $role_kasir = $_POST['role'];
    
    mysqli_query($koneksi, "INSERT INTO users (username, password, role, nama_lengkap) VALUES ('$username', '$password', '$role_kasir', '$nama_lengkap')");
    header("location:dashboard.php?success=kasir_added");
}

// ADMIN - Hapus Kasir
if(isset($_GET['hapus_kasir']) && $role == 'admin') {
    $id = $_GET['hapus_kasir'];
    mysqli_query($koneksi, "DELETE FROM users WHERE id='$id' AND role != 'admin'");
    header("location:dashboard.php?success=kasir_deleted");
}

// Get Statistics
$total_menu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM menu"))['total'];
$total_transaksi_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal) = CURDATE()"))['total'];
$pendapatan_hari_ini = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total), 0) as total FROM transaksi WHERE DATE(tanggal) = CURDATE()"))['total'];
$total_kasir = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role != 'admin'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aromatic Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); }
    </style>
</head>
<body class="bg-neutral-50">

    <nav class="bg-white border-b border-neutral-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full gradient-bg flex items-center justify-center">
                        <span class="text-white font-bold">A</span>
                    </div>
                    <div>
                        <p class="font-bold text-neutral-900">Aromatic Cafe</p>
                        <p class="text-xs text-neutral-500">Management System</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-neutral-900"><?php echo $nama; ?></p>
                        <p class="text-xs text-neutral-500"><?php echo strtoupper($role); ?></p>
                    </div>
                    <a href="logout.php" class="px-4 py-2 bg-red-500 text-white rounded-lg font-medium hover:bg-red-600 transition text-sm">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        
        <?php if(isset($_GET['success'])){ ?>
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
            <p class="text-green-700 font-medium">Operasi berhasil dilakukan</p>
        </div>
        <?php } ?>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-neutral-900 mb-2">Dashboard</h1>
            <p class="text-neutral-600">Welcome back, <?php echo explode(' ', $nama)[0]; ?>!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900"><?php echo $total_menu; ?></p>
                <p class="text-neutral-600 text-sm">Total Menu Items</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900"><?php echo $total_transaksi_hari_ini; ?></p>
                <p class="text-neutral-600 text-sm">Transaksi Hari Ini</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900">Rp <?php echo number_format($pendapatan_hari_ini, 0, ',', '.'); ?></p>
                <p class="text-neutral-600 text-sm">Pendapatan Hari Ini</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-neutral-900"><?php echo $total_kasir; ?></p>
                <p class="text-neutral-600 text-sm">Total Kasir</p>
            </div>
        </div>

        <div class="mb-6">
            <div class="flex gap-2 border-b border-neutral-200 overflow-x-auto">
                <?php if($role == 'admin') { ?>
                    <button onclick="showTab('menu')" id="tab-menu" class="px-6 py-3 font-medium text-neutral-900 border-b-2 border-orange-500 whitespace-nowrap">Kelola Menu</button>
                    <button onclick="showTab('kasir')" id="tab-kasir" class="px-6 py-3 font-medium text-neutral-600 hover:text-neutral-900 whitespace-nowrap">Kelola Kasir</button>
                    <a href="admin_laporan.php" class="px-6 py-3 font-medium text-neutral-600 hover:text-orange-600 transition whitespace-nowrap flex items-center gap-2">
                        <span>📊</span>
                        <span>Laporan & Analisis</span>
                    </a>
                <?php } else { ?>
                    <button onclick="showTab('kasir-transaksi')" id="tab-kasir-transaksi" class="px-6 py-3 font-medium text-neutral-900 border-b-2 border-orange-500 whitespace-nowrap">Buat Transaksi</button>
                <?php } ?>
                <button onclick="showTab('riwayat')" id="tab-riwayat" class="px-6 py-3 font-medium text-neutral-600 hover:text-neutral-900 whitespace-nowrap">Riwayat Transaksi</button>
            </div>

        <?php if($role == 'admin') { ?>
        
        <div id="content-menu" class="tab-content">
            <div class="bg-white rounded-xl p-6 border border-neutral-200 mb-6">
                <h2 class="text-xl font-bold text-neutral-900 mb-4">Tambah Menu Baru</h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <input type="text" name="nama_menu" placeholder="Nama Menu" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <select name="kategori" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                        <option value="">Pilih Kategori</option>
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="snack">Snack</option>
                    </select>
                    <input type="number" name="harga" placeholder="Harga" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <input type="number" name="stok" placeholder="Stok" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <button type="submit" name="tambah_menu" class="px-6 py-2.5 gradient-bg text-white rounded-lg font-medium hover:shadow-lg transition">
                        Tambah Menu
                    </button>
                </form>
                <input type="text" name="deskripsi" placeholder="Deskripsi Menu" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500 mt-4" form="<?php echo isset($_POST['tambah_menu']) ? '' : 'form1'; ?>">
            </div>

            <div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Nama Menu</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Kategori</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Harga</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Stok</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Status</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-neutral-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            <?php
                            $data_menu = mysqli_query($koneksi, "SELECT * FROM menu ORDER BY id DESC");
                            while($menu = mysqli_fetch_array($data_menu)){
                                $badge_color = $menu['status'] == 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                            ?>
                            <tr class="hover:bg-neutral-50">
                                <td class="px-6 py-4 text-sm text-neutral-900"><?php echo $menu['id']; ?></td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-neutral-900"><?php echo $menu['nama_menu']; ?></p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full <?php echo $menu['kategori'] == 'minuman' ? 'bg-blue-100 text-blue-700' : ($menu['kategori'] == 'makanan' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700'); ?>">
                                        <?php echo ucfirst($menu['kategori']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-neutral-900">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4 text-sm text-neutral-900"><?php echo $menu['stok']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full <?php echo $badge_color; ?>">
                                        <?php echo ucfirst($menu['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick="editMenu(<?php echo htmlspecialchars(json_encode($menu)); ?>)" class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-3">Edit</button>
                                    <a href="?hapus_menu=<?php echo $menu['id']; ?>" onclick="return confirm('Yakin hapus menu ini?')" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="content-kasir" class="tab-content hidden">
            <div class="bg-white rounded-xl p-6 border border-neutral-200 mb-6">
                <h2 class="text-xl font-bold text-neutral-900 mb-4">Tambah Kasir Baru</h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="username" placeholder="Username" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <input type="password" name="password" placeholder="Password" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    <select name="role" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                        <option value="kasir1">Kasir 1</option>
                        <option value="kasir2">Kasir 2</option>
                    </select>
                    <button type="submit" name="tambah_kasir" class="px-6 py-2.5 gradient-bg text-white rounded-lg font-medium hover:shadow-lg transition md:col-span-4">
                        Tambah Kasir
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Username</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Nama Lengkap</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Role</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-neutral-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            <?php
                            $data_kasir = mysqli_query($koneksi, "SELECT * FROM users WHERE role != 'admin' ORDER BY id DESC");
                            while($kasir = mysqli_fetch_array($data_kasir)){
                            ?>
                            <tr class="hover:bg-neutral-50">
                                <td class="px-6 py-4 text-sm text-neutral-900"><?php echo $kasir['id']; ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-neutral-900"><?php echo $kasir['username']; ?></td>
                                <td class="px-6 py-4 text-sm text-neutral-900"><?php echo $kasir['nama_lengkap']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-700">
                                        <?php echo strtoupper($kasir['role']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="?hapus_kasir=<?php echo $kasir['id']; ?>" onclick="return confirm('Yakin hapus kasir ini?')" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php } else { ?>
        
        <div id="content-kasir-transaksi" class="tab-content">
            <div class="bg-white rounded-xl p-6 border border-neutral-200">
                <h2 class="text-xl font-bold text-neutral-900 mb-6">Buat Transaksi Baru</h2>
                <a href="kasir_transaksi.php" class="inline-block px-8 py-3 gradient-bg text-white rounded-lg font-medium hover:shadow-lg transition">
                    Mulai Transaksi
                </a>
            </div>
        </div>

        <?php } ?>

        <div id="content-riwayat" class="tab-content hidden">
            <div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
                <div class="p-6 border-b border-neutral-200">
                    <h2 class="text-xl font-bold text-neutral-900">Riwayat Transaksi</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">No. Transaksi</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Tanggal</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Kasir</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Total</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-900">Metode</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-neutral-900">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            <?php
                            $data_transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 50");
                            while($trx = mysqli_fetch_array($data_transaksi)){
                            ?>
                            <tr class="hover:bg-neutral-50">
                                <td class="px-6 py-4 text-sm font-medium text-neutral-900"><?php echo $trx['no_transaksi']; ?></td>
                                <td class="px-6 py-4 text-sm text-neutral-600"><?php echo date('d/m/Y H:i', strtotime($trx['tanggal'])); ?></td>
                                <td class="px-6 py-4 text-sm text-neutral-900"><?php echo $trx['kasir_nama']; ?></td>
                                <td class="px-6 py-4 text-sm font-semibold text-neutral-900">Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                        <?php echo strtoupper($trx['metode_bayar']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="cetak_struk.php?id=<?php echo $trx['id']; ?>" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Cetak</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-neutral-900 mb-6">Edit Menu</h3>
            <form method="POST" id="formEdit">
                <input type="hidden" name="id" id="edit_id">
                <div class="space-y-4">
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Nama Menu</label>
                        <input type="text" name="nama_menu" id="edit_nama" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Kategori</label>
                        <select name="kategori" id="edit_kategori" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Harga</label>
                        <input type="number" name="harga" id="edit_harga" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Stok</label>
                        <input type="number" name="stok" id="edit_stok" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                    </div>
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Status</label>
                        <select name="status" id="edit_status" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Habis</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="closeModal()" class="flex-1 px-6 py-2.5 border border-neutral-300 text-neutral-700 rounded-lg font-medium hover:bg-neutral-50 transition">
                        Batal
                    </button>
                    <button type="submit" name="update_menu" class="flex-1 px-6 py-2.5 gradient-bg text-white rounded-lg font-medium hover:shadow-lg transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('[id^="tab-"]').forEach(el => {
                el.classList.remove('border-b-2', 'border-orange-500', 'text-neutral-900');
                el.classList.add('text-neutral-600');
            });
            
            document.getElementById('content-' + tab).classList.remove('hidden');
            document.getElementById('tab-' + tab).classList.add('border-b-2', 'border-orange-500', 'text-neutral-900');
            document.getElementById('tab-' + tab).classList.remove('text-neutral-600');
        }

        function editMenu(menu) {
            document.getElementById('edit_id').value = menu.id;
            document.getElementById('edit_nama').value = menu.nama_menu;
            document.getElementById('edit_kategori').value = menu.kategori;
            document.getElementById('edit_harga').value = menu.harga;
            document.getElementById('edit_stok').value = menu.stok;
            document.getElementById('edit_status').value = menu.status;
            document.getElementById('modalEdit').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modalEdit').classList.add('hidden');
        }
    </script>

</body>
</html>