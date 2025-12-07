<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($cek) > 0){
        $data = mysqli_fetch_assoc($cek);
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $username;
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
        $_SESSION['role'] = $data['role'];
        $_SESSION['status'] = "login";
        header("location:dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Aromatic Cafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); }
    </style>
</head>
<body class="bg-neutral-50">
    
    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full gradient-bg mb-4">
                    <span class="text-white text-2xl font-bold">A</span>
                </div>
                <h1 class="text-3xl font-bold text-neutral-900 mb-2">Staff Login</h1>
                <p class="text-neutral-600">Sign in to access the management system</p>
            </div>

            <?php if(isset($error)){ ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <p class="text-red-700 text-sm font-medium"><?php echo $error; ?></p>
            </div>
            <?php } ?>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <form method="POST">
                    <div class="mb-6">
                        <label class="block text-neutral-700 font-medium mb-2">Username</label>
                        <input type="text" name="username" class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" placeholder="Enter your username" required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-neutral-700 font-medium mb-2">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" name="login" class="w-full py-3.5 gradient-bg text-white font-semibold rounded-xl hover:shadow-lg transition">
                        Sign In
                    </button>
                </form>

                <div class="mt-6 text-center">
                    <p class="text-neutral-600 text-sm">Demo Credentials:</p>
                    <p class="text-neutral-500 text-xs mt-1">Admin: admin / admin123</p>
                    <p class="text-neutral-500 text-xs">Kasir: kasir1 / kasir123</p>
                </div>
            </div>

            <div class="text-center mt-6">
                <a href="index.php" class="text-neutral-600 hover:text-orange-500 font-medium transition">
                    &larr; Back to Homepage
                </a>
            </div>
        </div>
    </div>

</body>
</html>