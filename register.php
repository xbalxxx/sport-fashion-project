<?php
include 'config/koneksi.php';
// Inisialisasi variabel error agar tidak muncul peringatan "Undefined variable"
$error = null;
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    //MengeCek apakah username sudah ada di database
    $cek_username = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_username) > 0) {
        // Jika username sudah dipakai, muncul error
        $error = "Username sudah terdaftar! Silakan gunakan nama lain.";
    } else {
        // Jika username belum ada, masukkan ke database
        $insert = mysqli_query($conn, "INSERT INTO users(username, password) VALUES('$username', '$password')");
        if ($insert) {
            // Berhasil? Akan Pindah ke halaman login
            header("Location: login.php");
            exit; // Penting: Hentikan eksekusi script setelah berpindah halaman
        } else {
            // Jika database error (semisal koneksi putus)
            $error = "Sistem sedang gangguan, gagal mendaftar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            position: relative;
        }
        /* Background Blur Circle */
        body::before,
        body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.5;
        }
        body::before {
            background: #3b82f6;
            top: -80px;
            left: -80px;
        }
        body::after {
            background: #8b5cf6;
            bottom: -80px;
            right: -80px;
        }
        .login-card {
            width: 400px;
            padding: 40px;
            border-radius: 25px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.3);
            color: white;
            position: relative;
            z-index: 2;
        }
        .login-card h2 {
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
            height: 50px;
            border-radius: 12px;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #60a5fa;
            box-shadow: none;
            color: white;
        }
        .btn-login {
            height: 50px;
            border-radius: 12px;
            border: none;
            font-weight: bold;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            transition: 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }
        a {
            color: #93c5fd;
            text-decoration: none;
        }
        a:hover {
            color: white;
        }
        .alert {
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Register</h2>
        <?php if ($error != null) { ?>
            <div class="alert alert-danger py-2 text-center shadow-sm">
                <?php echo $error; ?>
            </div>
        <?php } ?>
        <form method="POST">
            <input type="text" class="form-control mb-3" name="username" placeholder="Username" required>
            <input type="password" class="form-control mb-3" name="password" placeholder="Password" required>
            <button class="btn btn-login text-white w-100" name="register">Register</button>
        </form>
        <div class="text-center mt-4">
            <a href="login.php">
                Sudah Punya Akun? Login di sini
            </a>
        </div>
    </div>
</body>
</html>