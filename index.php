<?php
include 'koneksi.php';
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aromatic Cafe - Where Coffee Meets Perfection</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Inter+Tight:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-tight { font-family: 'Inter Tight', sans-serif; }
        
        .blur-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
        }
        
        .blur-shape-sm {
            filter: blur(70px);
        }
        
        .coffee-steam {
            animation: steam 3s ease-in-out infinite;
        }
        
        @keyframes steam {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.6; }
            50% { transform: translateY(-20px) scale(1.1); opacity: 0.3; }
        }
    </style>
</head>
<body class="bg-neutral-50 text-neutral-900">

    <!-- Header -->
    <header class="fixed top-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-5">
            <div class="bg-white/70 backdrop-blur-md rounded-2xl shadow-sm px-6 py-3 flex items-center justify-between border border-orange-100/50">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-orange-400 to-amber-600 rounded-lg flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2 21h19v-3H2v3zM20 8H4V6h16v2zm0-5H4c-1.1 0-2 .9-2 2v3c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM12 13c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-neutral-900">Aromatic</span>
                </div>

                <nav class="hidden md:flex items-center gap-6">
                    <a class="text-neutral-600 hover:text-orange-600 font-medium text-sm transition" href="#menu">Menu</a>
                    <a class="text-neutral-600 hover:text-orange-600 font-medium text-sm transition" href="#about">About</a>
                    <?php if(!isset($_SESSION['status'])) { ?>
                        <a class="px-5 py-2 bg-gradient-to-b from-orange-500 to-orange-600 text-white rounded-lg font-medium text-sm shadow-md hover:shadow-lg transition" href="login.php">Staff Login</a>
                    <?php } else { ?>
                        <a class="px-5 py-2 bg-neutral-900 text-white rounded-lg font-medium text-sm hover:bg-neutral-800 transition" href="dashboard.php">Dashboard</a>
                        <a class="text-neutral-600 hover:text-red-600 font-medium text-sm transition" href="logout.php">Logout</a>
                    <?php } ?>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen pt-32 pb-20 px-6 overflow-hidden">
        <!-- Background Coffee Shapes -->
        <div class="blur-shape w-[400px] h-[400px] top-20 -right-20 bg-gradient-to-br from-orange-400/30 to-amber-600/30"></div>
        <div class="blur-shape w-[350px] h-[350px] top-[500px] -left-20 bg-gradient-to-br from-amber-500/25 to-orange-500/25"></div>
        <div class="blur-shape w-[300px] h-[300px] bottom-20 right-1/3 bg-gradient-to-br from-orange-300/20 to-amber-400/20"></div>
        
        <!-- Coffee Cup Steam Effect -->
        <div class="absolute top-40 right-40 opacity-20">
            <div class="coffee-steam w-2 h-16 bg-gradient-to-t from-orange-200 to-transparent rounded-full"></div>
        </div>
        <div class="absolute top-40 right-52 opacity-15 animation-delay-1000">
            <div class="coffee-steam w-2 h-20 bg-gradient-to-t from-orange-200 to-transparent rounded-full"></div>
        </div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Coffee Beans Icons -->
            <div class="flex justify-center items-center gap-3 mb-12 relative" style="margin-top: 40px;">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-700 to-orange-900 border-2 border-white shadow-lg transform rotate-12"></div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-800 to-amber-900 border-2 border-white shadow-lg transform -rotate-6 -ml-3"></div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-800 to-orange-950 border-2 border-white shadow-lg transform rotate-3 -ml-3"></div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-700 to-amber-900 border-2 border-white shadow-lg transform -rotate-12 -ml-3"></div>
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-900 to-orange-900 border-2 border-white shadow-lg transform rotate-6 -ml-3"></div>
            </div>

            <div class="text-center mb-16">
                <h1 class="text-6xl lg:text-7xl font-bold font-tight leading-tight mb-6 tracking-tight">
                    Experience Coffee<br>
                    <span class="bg-gradient-to-r from-orange-600 via-amber-500 to-orange-600 bg-clip-text text-transparent">
                        Like Never Before
                    </span>
                </h1>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto leading-relaxed mb-10">
                    Di Aromatic Cafe, setiap cangkir kopi adalah perjalanan cita rasa. Dari biji pilihan terbaik hingga seduhan sempurna, kami hadirkan pengalaman kopi yang tak terlupakan.
                </p>

                <div class="flex justify-center gap-4">
                    <a href="#menu" class="px-7 py-3.5 bg-gradient-to-b from-orange-500 to-orange-600 text-white rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all">
                        Lihat Menu Kami
                    </a>
                    <a href="#about" class="px-7 py-3.5 bg-white/80 backdrop-blur-sm text-neutral-900 rounded-xl font-semibold text-sm shadow-md hover:shadow-lg border border-orange-100 hover:border-orange-200 transition-all">
                        Tentang Kami
                    </a>
                </div>
            </div>

            <!-- Coffee Cup Illustration -->
            <div class="relative max-w-4xl mx-auto">
                <div class="bg-gradient-to-br from-amber-900 via-orange-950 to-neutral-900 rounded-3xl shadow-2xl p-8 relative overflow-hidden border border-orange-800/30">
                    <!-- Latte Art Pattern -->
                    <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
                        <div class="w-full h-full rounded-full bg-gradient-to-br from-amber-400 to-transparent"></div>
                    </div>
                    
                    <div class="relative z-10">
                        <div class="grid md:grid-cols-3 gap-6 text-center">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-white font-bold text-xl mb-2">50+</h3>
                                <p class="text-orange-200 text-sm">Menu Pilihan</p>
                            </div>

                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-white font-bold text-xl mb-2">08:00 - 22:00</h3>
                                <p class="text-orange-200 text-sm">Buka Setiap Hari</p>
                            </div>

                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/10">
                                <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-white font-bold text-xl mb-2">10K+</h3>
                                <p class="text-orange-200 text-sm">Pelanggan Puas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-24 px-6 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-block px-4 py-2 bg-orange-50 rounded-full mb-4">
                    <span class="text-orange-600 font-semibold text-sm">Menu Favorit</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold font-tight text-neutral-900 mb-4 tracking-tight">
                    Signature Coffee & Food
                </h2>
                <p class="text-lg text-neutral-600 max-w-2xl mx-auto">
                    Pilihan menu terbaik yang diolah dengan cinta dan passion
                </p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $query = mysqli_query($koneksi, "SELECT * FROM menu WHERE status='tersedia' ORDER BY kategori, nama_menu LIMIT 6");
                while($row = mysqli_fetch_array($query)) {
                    $badge_color = $row['kategori'] == 'minuman' ? 'bg-blue-50 text-blue-700 border-blue-200' : ($row['kategori'] == 'makanan' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-purple-50 text-purple-700 border-purple-200');
                    
                    $images = [
                        'minuman' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500',
                        'makanan' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500',
                        'snack' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=500'
                    ];
                    $img = $images[$row['kategori']] ?? $images['minuman'];
                ?>
                <div class="group bg-white rounded-2xl overflow-hidden border border-neutral-200 hover:border-orange-300 hover:shadow-xl transition-all duration-300">
                    <div class="h-56 bg-neutral-100 overflow-hidden relative">
                        <img src="<?php echo $img; ?>" alt="<?php echo $row['nama_menu']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute top-4 left-4">
                            <span class="inline-block px-3 py-1.5 <?php echo $badge_color; ?> rounded-full text-xs font-semibold border backdrop-blur-sm">
                                <?php echo ucfirst($row['kategori']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-neutral-900 mb-2 group-hover:text-orange-600 transition">
                            <?php echo $row['nama_menu']; ?>
                        </h3>
                        <p class="text-neutral-600 text-sm mb-4 leading-relaxed line-clamp-2">
                            <?php echo $row['deskripsi']; ?>
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-2xl font-bold bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">
                                Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                            </span>
                            <button class="px-5 py-2 bg-orange-500 text-white rounded-lg text-sm font-semibold hover:bg-orange-600 hover:shadow-lg transition">
                                Pesan
                            </button>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="text-center mt-12">
                <a href="login.php" class="inline-block px-8 py-3 border-2 border-orange-500 text-orange-600 rounded-xl font-semibold hover:bg-orange-50 transition">
                    Lihat Semua Menu
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="relative py-24 px-6 overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 bg-gradient-to-b from-amber-50 via-orange-50 to-white"></div>
        <div class="blur-shape-sm w-[500px] h-[500px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-orange-300/30 to-amber-400/30"></div>
        
        <div class="max-w-6xl mx-auto relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-block px-4 py-2 bg-white/70 backdrop-blur-sm rounded-full mb-6 border border-orange-200">
                        <span class="text-orange-600 font-semibold text-sm">Tentang Kami</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold font-tight text-neutral-900 mb-6 tracking-tight">
                        Crafted with Passion,<br>Served with Love
                    </h2>
                    <p class="text-lg text-neutral-700 leading-relaxed mb-6">
                        Sejak 2020, Aromatic Cafe telah menjadi rumah bagi pecinta kopi sejati. Kami berkomitmen menghadirkan biji kopi pilihan terbaik dari berbagai daerah, diseduh dengan teknik yang sempurna.
                    </p>
                    <p class="text-neutral-600 leading-relaxed mb-8">
                        Setiap cangkir yang kami sajikan adalah hasil dari dedikasi barista profesional kami yang berpengalaman lebih dari 5 tahun di industri kopi.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-orange-100">
                            <h4 class="text-3xl font-bold text-orange-600 mb-2">5+</h4>
                            <p class="text-neutral-700 text-sm font-medium">Tahun Pengalaman</p>
                        </div>
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-orange-100">
                            <h4 class="text-3xl font-bold text-orange-600 mb-2">100%</h4>
                            <p class="text-neutral-700 text-sm font-medium">Biji Kopi Premium</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="h-48 rounded-2xl overflow-hidden shadow-lg">
                                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400" alt="Coffee" class="w-full h-full object-cover">
                            </div>
                            <div class="h-64 rounded-2xl overflow-hidden shadow-lg">
                                <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=400" alt="Cafe Interior" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="space-y-4 pt-8">
                            <div class="h-64 rounded-2xl overflow-hidden shadow-lg">
                                <img src="https://images.unsplash.com/photo-1453614512568-c4024d13c247?w=400" alt="Barista" class="w-full h-full object-cover">
                            </div>
                            <div class="h-48 rounded-2xl overflow-hidden shadow-lg">
                                <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=400" alt="Coffee Beans" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 px-6 bg-neutral-900 relative overflow-hidden">
        <div class="blur-shape-sm w-[600px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-gradient-to-br from-orange-600/40 to-amber-600/40"></div>
        
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h2 class="text-4xl lg:text-5xl font-bold font-tight text-white mb-6 tracking-tight">
                Kunjungi Aromatic Cafe Hari Ini
            </h2>
            <p class="text-xl text-orange-100 mb-10 max-w-2xl mx-auto">
                Rasakan pengalaman kopi yang berbeda. Tempat yang nyaman, kopi yang nikmat, dan suasana yang hangat menanti Anda.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#menu" class="px-8 py-4 bg-gradient-to-b from-orange-500 to-orange-600 text-white rounded-xl font-bold text-base shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all">
                    Lihat Menu
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white rounded-xl font-bold text-base border-2 border-white/20 hover:bg-white/20 transition-all">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative bg-neutral-900 text-white py-16 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-amber-600 rounded-lg flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2 21h19v-3H2v3zM20 8H4V6h16v2zm0-5H4c-1.1 0-2 .9-2 2v3c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM12 13c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold">Aromatic</span>
                    </div>
                    <p class="text-neutral-400 mb-4 max-w-sm">
                        Tempat terbaik untuk menikmati kopi berkualitas premium dengan suasana yang nyaman dan hangat.
                    </p>
                    <p class="text-neutral-500 text-sm">Buka: Setiap Hari, 08:00 - 22:00</p>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-neutral-400 text-sm">
                        <li><a href="#menu" class="hover:text-orange-400 transition">Menu</a></li>
                        <li><a href="#about" class="hover:text-orange-400 transition">About</a></li>
                        <li><a href="login.php" class="hover:text-orange-400 transition">Staff Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Contact</h4>
                    <ul class="space-y-2 text-neutral-400 text-sm">
                        <li>Jl. Margonda Raya No. 123</li>
                        <li>Depok, Jawa Barat</li>
                        <li>Phone: (021) 1234-5678</li>
                        <li>Email: hello@aromatic.cafe</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-neutral-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-neutral-500 text-sm">&copy; 2025 Aromatic Cafe. Crafted with ❤️ and ☕</p>
                <div class="flex gap-4">
                    <a href="#" class="w-8 h-8 bg-neutral-800 rounded-lg flex items-center justify-center hover:bg-orange-600 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 bg-neutral-800 rounded-lg flex items-center justify-center hover:bg-orange-600 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg>
                    </a>
                    <a href="#" class="w-8 h-8 bg-neutral-800 rounded-lg flex items-center justify-center hover:bg-orange-600 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>