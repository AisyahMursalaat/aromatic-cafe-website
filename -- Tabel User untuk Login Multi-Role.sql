-- Database: db_cafe_management

-- Tabel Users untuk Login Multi-Role
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir1', 'kasir2') NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Menu Cafe
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori ENUM('makanan', 'minuman', 'snack') NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    gambar VARCHAR(255) DEFAULT 'default-menu.jpg',
    stok INT DEFAULT 0,
    status ENUM('tersedia', 'habis') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(50) UNIQUE NOT NULL,
    tanggal DATETIME NOT NULL,
    kasir_id INT NOT NULL,
    kasir_nama VARCHAR(100),
    subtotal DECIMAL(10,2) NOT NULL,
    pajak DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    bayar DECIMAL(10,2) NOT NULL,
    kembalian DECIMAL(10,2) NOT NULL,
    metode_bayar ENUM('tunai', 'debit', 'qris') DEFAULT 'tunai',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kasir_id) REFERENCES users(id)
);

-- Tabel Detail Transaksi
CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    menu_id INT NOT NULL,
    nama_menu VARCHAR(100),
    harga DECIMAL(10,2),
    qty INT NOT NULL,
    subtotal DECIMAL(10,2),
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);

-- Insert Default Users (Password: admin123, kasir123)
INSERT INTO users (username, password, role, nama_lengkap) VALUES 
('admin', MD5('admin123'), 'admin', 'Administrator Cafe'),
('kasir1', MD5('kasir123'), 'kasir1', 'Kasir Pertama'),
('kasir2', MD5('kasir123'), 'kasir2', 'Kasir Kedua');

-- Insert Sample Menu Items
INSERT INTO menu (nama_menu, kategori, deskripsi, harga, stok, status) VALUES 
('Americano', 'minuman', 'Espresso dengan air panas, rasa bold dan rich', 25000, 100, 'tersedia'),
('Cappuccino', 'minuman', 'Espresso dengan susu steamed dan foam lembut', 30000, 100, 'tersedia'),
('Latte', 'minuman', 'Espresso dengan susu steamed, creamy dan smooth', 32000, 100, 'tersedia'),
('Matcha Latte', 'minuman', 'Premium matcha dengan fresh milk', 35000, 50, 'tersedia'),
('Croissant', 'makanan', 'Pastry butter Prancis yang flaky dan lembut', 28000, 30, 'tersedia'),
('Club Sandwich', 'makanan', 'Triple decker sandwich dengan ayam, telur, dan sayuran', 45000, 20, 'tersedia'),
('Spaghetti Carbonara', 'makanan', 'Pasta creamy dengan bacon dan parmesan', 55000, 15, 'tersedia'),
('Cookies', 'snack', 'Homemade chocolate chip cookies', 15000, 50, 'tersedia'),
('Cheesecake', 'snack', 'New York style cheesecake dengan berry compote', 38000, 10, 'tersedia'),
('French Fries', 'snack', 'Kentang goreng crispy dengan pilihan saus', 20000, 40, 'tersedia');