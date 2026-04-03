<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPEED RENT</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="logo-section">
                <div class="logo">
                    <span class="car-icon">🚗</span>
                    <h1>
                        <span class="speed">SPEED</span>
                        <span class="rent">RENT</span>
                    </h1>
                </div>
                <p>Masuk ke akun Anda</p>
            </div>
            
            <form class="login-form" action="js/auth.php" method="POST">
                <div class="input-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required>
                </div>
                
                <div class="input-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                
                <?php
                if (isset($_GET['error'])) {
                    $error = $_GET['error'];
                    $message = '';
                    
                    if ($error == 'empty_fields') $message = 'Harap isi semua field!';
                    if ($error == 'invalid_credentials') $message = 'Email atau password salah!';
                    if ($error == 'user_not_found') $message = 'User tidak ditemukan!';
                    
                    echo '<div class="error-message">'.$message.'</div>';
                }
                ?>
                
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-password">Lupa password?</a>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk</span>
                </button>
            </form>
            
            <div class="register-link">
                Belum punya akun? <a href="#">Daftar sekarang</a>
            </div>
        </div>
        
        <div class="features-section">
            <h2>Mengapa Memilih SPEED RENT?</h2>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Proses Cepat</h3>
                    <p>Penyewaan mobil hanya dalam hitungan menit</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Armada Terbaru</h3>
                    <p>Mobil-mobil terbaru dengan kondisi prima</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Asuransi Lengkap</h3>
                    <p>Perlindungan maksimal untuk setiap perjalanan</p>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>