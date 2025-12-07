<?php
session_start();
include 'koneksi.php';

if($_SESSION['status'] != "login" || ($_SESSION['role'] != 'kasir1' && $_SESSION['role'] != 'kasir2')){
    header("location:login.php");
    exit();
}

// Proses Transaksi
if(isset($_POST['proses_bayar'])) {
    $cart = json_decode($_POST['cart_data'], true);
    $subtotal = $_POST['subtotal'];
    $pajak = $_POST['pajak'];
    $total = $_POST['total'];
    $bayar = $_POST['bayar'];
    $kembalian = $_POST['kembalian'];
    $metode = $_POST['metode_bayar'];
    
    // Generate nomor transaksi
    $no_transaksi = 'TRX-' . date('Ymd') . '-' . sprintf("%04d", rand(1, 9999));
    
    // Insert transaksi
    $kasir_id = $_SESSION['user_id'];
    $kasir_nama = $_SESSION['nama_lengkap'];
    $tanggal = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO transaksi (no_transaksi, tanggal, kasir_id, kasir_nama, subtotal, pajak, total, bayar, kembalian, metode_bayar) 
              VALUES ('$no_transaksi', '$tanggal', '$kasir_id', '$kasir_nama', '$subtotal', '$pajak', '$total', '$bayar', '$kembalian', '$metode')";
    
    if(mysqli_query($koneksi, $query)) {
        $transaksi_id = mysqli_insert_id($koneksi);
        
        // Insert detail transaksi
        foreach($cart as $item) {
            $menu_id = $item['id'];
            $nama_menu = $item['nama'];
            $harga = $item['harga'];
            $qty = $item['qty'];
            $subtotal_item = $harga * $qty;
            
            mysqli_query($koneksi, "INSERT INTO detail_transaksi (transaksi_id, menu_id, nama_menu, harga, qty, subtotal) 
                                    VALUES ('$transaksi_id', '$menu_id', '$nama_menu', '$harga', '$qty', '$subtotal_item')");
            
            // Update stok
            mysqli_query($koneksi, "UPDATE menu SET stok = stok - $qty WHERE id = '$menu_id'");
        }
        
        // Redirect ke halaman cetak struk
        header("location:cetak_struk.php?id=$transaksi_id");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Aromatic Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); }
        
        /* Fix spacing issues */
        .cart-item {
            gap: 0.75rem;
        }
        
        .qty-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .qty-btn {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .qty-btn:active {
            transform: scale(0.95);
        }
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
                        <p class="font-bold text-neutral-900">Point of Sale</p>
                        <p class="text-xs text-neutral-500"><?php echo $_SESSION['nama_lengkap']; ?></p>
                    </div>
                </div>
                <a href="dashboard.php" class="px-4 py-2 bg-neutral-900 text-white rounded-lg font-medium hover:bg-neutral-800 transition text-sm">
                    Kembali
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl p-6 border border-neutral-200 mb-6">
                    <div class="flex items-center gap-4 mb-6">
                        <input type="text" id="searchMenu" placeholder="Cari menu..." class="flex-1 px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <select id="filterKategori" class="px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">Semua Kategori</option>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="menuList">
                        <?php
                        $menu_query = mysqli_query($koneksi, "SELECT * FROM menu WHERE status='tersedia' AND stok > 0 ORDER BY kategori, nama_menu");
                        while($menu = mysqli_fetch_array($menu_query)) {
                            $badge_color = $menu['kategori'] == 'minuman' ? 'bg-blue-100 text-blue-700' : ($menu['kategori'] == 'makanan' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700');
                        ?>
                        <div class="menu-item bg-neutral-50 rounded-xl p-4 border border-neutral-200 hover:border-orange-500 cursor-pointer transition" data-kategori="<?php echo $menu['kategori']; ?>" data-nama="<?php echo strtolower($menu['nama_menu']); ?>" onclick='addToCart(<?php echo json_encode($menu); ?>)'>
                            <div class="aspect-square bg-neutral-200 rounded-lg mb-3 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=300" alt="<?php echo $menu['nama_menu']; ?>" class="w-full h-full object-cover">
                            </div>
                            <span class="inline-block px-2 py-1 <?php echo $badge_color; ?> rounded text-xs font-medium mb-2">
                                <?php echo ucfirst($menu['kategori']); ?>
                            </span>
                            <h3 class="font-semibold text-neutral-900 mb-1 text-sm"><?php echo $menu['nama_menu']; ?></h3>
                            <p class="text-orange-600 font-bold text-sm">Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?></p>
                            <p class="text-neutral-500 text-xs mt-1">Stok: <?php echo $menu['stok']; ?></p>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl p-6 border border-neutral-200 sticky top-6">
                    <h2 class="text-xl font-bold text-neutral-900 mb-6">Keranjang Pesanan</h2>
                    
                    <div id="cartItems" class="space-y-2 mb-6 max-h-80 overflow-y-auto">
                        <p class="text-neutral-400 text-center py-8">Belum ada item</p>
                    </div>

                    <div class="border-t border-neutral-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-600">Subtotal</span>
                            <span class="font-semibold" id="subtotalDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-600">Pajak (10%)</span>
                            <span class="font-semibold" id="pajakDisplay">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold pt-2 border-t border-neutral-200">
                            <span>Total</span>
                            <span class="text-orange-600" id="totalDisplay">Rp 0</span>
                        </div>
                    </div>

                    <button onclick="showPaymentModal()" id="btnCheckout" class="w-full py-3 gradient-bg text-white rounded-lg font-semibold hover:shadow-lg transition mt-6 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Proses Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="modalPayment" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-neutral-900 mb-6">Pembayaran</h3>
            
            <form method="POST" id="formPayment">
                <input type="hidden" name="cart_data" id="cartData">
                <input type="hidden" name="subtotal" id="subtotalValue">
                <input type="hidden" name="pajak" id="pajakValue">
                <input type="hidden" name="total" id="totalValue">
                <input type="hidden" name="kembalian" id="kembalianValue">

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Metode Pembayaran</label>
                        <select name="metode_bayar" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required>
                            <option value="tunai">Tunai</option>
                            <option value="debit">Debit</option>
                            <option value="qris">QRIS</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Total Bayar</label>
                        <input type="text" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg bg-neutral-50" id="totalBayarDisplay" readonly>
                    </div>

                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Uang Diterima</label>
                        <input type="number" name="bayar" id="uangDiterima" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500" required oninput="hitungKembalian()">
                    </div>

                    <div>
                        <label class="block text-neutral-700 font-medium mb-2">Kembalian</label>
                        <input type="text" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg bg-neutral-50 text-green-600 font-bold" id="kembalianDisplay" readonly>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closePaymentModal()" class="flex-1 px-6 py-2.5 border border-neutral-300 text-neutral-700 rounded-lg font-medium hover:bg-neutral-50 transition">
                        Batal
                    </button>
                    <button type="submit" name="proses_bayar" class="flex-1 px-6 py-2.5 gradient-bg text-white rounded-lg font-semibold hover:shadow-lg transition">
                        Bayar & Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let cart = [];
        
        function addToCart(menu) {
            const existingItem = cart.find(item => item.id === menu.id);
            
            if(existingItem) {
                if(existingItem.qty < menu.stok) {
                    existingItem.qty++;
                } else {
                    alert('Stok tidak mencukupi!');
                    return;
                }
            } else {
                cart.push({
                    id: menu.id,
                    nama: menu.nama_menu,
                    harga: parseFloat(menu.harga),
                    qty: 1,
                    stok: parseInt(menu.stok)
                });
            }
            
            updateCart();
        }
        
        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCart();
        }
        
        function updateQty(id, change) {
            const item = cart.find(item => item.id === id);
            if(item) {
                const newQty = item.qty + change;
                if(newQty > 0 && newQty <= item.stok) {
                    item.qty = newQty;
                    updateCart();
                } else if(newQty <= 0) {
                    removeFromCart(id);
                } else if(newQty > item.stok) {
                    alert('Stok tidak mencukupi! Maksimal: ' + item.stok);
                }
            }
        }
        
        function updateCart() {
            const cartItems = document.getElementById('cartItems');
            
            if(cart.length === 0) {
                cartItems.innerHTML = '<p class="text-neutral-400 text-center py-8">Belum ada item</p>';
                document.getElementById('btnCheckout').disabled = true;
            } else {
                let html = '';
                cart.forEach(item => {
                    html += `
                        <div class="cart-item flex items-center justify-between p-3 bg-neutral-50 rounded-lg">
                            <div class="flex-1 min-w-0 pr-3">
                                <p class="font-semibold text-sm text-neutral-900 truncate">${item.nama}</p>
                                <p class="text-orange-600 text-sm font-medium">Rp ${item.harga.toLocaleString('id-ID')}</p>
                            </div>
                            <div class="qty-controls flex-shrink-0">
                                <button onclick="updateQty(${item.id}, -1)" class="qty-btn bg-neutral-200 rounded text-neutral-700 hover:bg-neutral-300">−</button>
                                <span class="w-8 text-center font-semibold text-sm">${item.qty}</span>
                                <button onclick="updateQty(${item.id}, 1)" class="qty-btn bg-neutral-200 rounded text-neutral-700 hover:bg-neutral-300">+</button>
                                <button onclick="removeFromCart(${item.id})" class="qty-btn bg-red-100 text-red-600 rounded hover:bg-red-200 ml-1">×</button>
                            </div>
                        </div>
                    `;
                });
                cartItems.innerHTML = html;
                document.getElementById('btnCheckout').disabled = false;
            }
            
            // Hitung total
            const subtotal = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            const pajak = subtotal * 0.1;
            const total = subtotal + pajak;
            
            document.getElementById('subtotalDisplay').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            document.getElementById('pajakDisplay').textContent = 'Rp ' + pajak.toLocaleString('id-ID');
            document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        
        function showPaymentModal() {
            if(cart.length === 0) return;
            
            const subtotal = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
            const pajak = subtotal * 0.1;
            const total = subtotal + pajak;
            
            document.getElementById('cartData').value = JSON.stringify(cart);
            document.getElementById('subtotalValue').value = subtotal;
            document.getElementById('pajakValue').value = pajak;
            document.getElementById('totalValue').value = total;
            document.getElementById('totalBayarDisplay').value = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('uangDiterima').value = '';
            document.getElementById('kembalianDisplay').value = 'Rp 0';
            
            document.getElementById('modalPayment').classList.remove('hidden');
        }
        
        function closePaymentModal() {
            document.getElementById('modalPayment').classList.add('hidden');
        }
        
        function hitungKembalian() {
            const total = parseFloat(document.getElementById('totalValue').value);
            const bayar = parseFloat(document.getElementById('uangDiterima').value) || 0;
            const kembalian = bayar - total;
            
            document.getElementById('kembalianValue').value = kembalian >= 0 ? kembalian : 0;
            document.getElementById('kembalianDisplay').value = 'Rp ' + (kembalian >= 0 ? kembalian : 0).toLocaleString('id-ID');
        }

        // Search and filter functionality
        document.getElementById('searchMenu').addEventListener('input', filterMenu);
        document.getElementById('filterKategori').addEventListener('change', filterMenu);

        function filterMenu() {
            const searchTerm = document.getElementById('searchMenu').value.toLowerCase();
            const kategori = document.getElementById('filterKategori').value;
            const items = document.querySelectorAll('.menu-item');

            items.forEach(item => {
                const itemNama = item.getAttribute('data-nama');
                const itemKategori = item.getAttribute('data-kategori');
                
                const matchSearch = itemNama.includes(searchTerm);
                const matchKategori = kategori === '' || itemKategori === kategori;

                if(matchSearch && matchKategori) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>

</body>
</html>