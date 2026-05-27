<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn, "
    SELECT * FROM users 
    WHERE username='$user' 
    AND password='$pass'
    ");

    $cek = mysqli_num_rows($data);

    if ($cek > 0) {

        $d = mysqli_fetch_assoc($data);

        $_SESSION['login'] = true;
        $_SESSION['role'] = $d['role'];

        if ($d['role'] == 'admin') {
            header("Location: admin/dashboard.php");

        } elseif ($d['role'] == 'dokter') {
            header("Location: dokter/dashboard.php");

        } else {
            header("Location: pasien/dashboard.php");
        }

    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - RS Abadi V2</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #dbeafe, #ffffff);
        }

        .login-card{
            width: 400px;
            background: rgba(255,255,255,0.75);

            backdrop-filter: blur(12px);

            border-radius: 25px;

            padding: 40px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.1);

            animation: fadeUp 0.8s ease;
        }

        .logo{
            font-size: 60px;
            text-align: center;
        }

        .title{
            text-align: center;
            color: #1976d2;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle{
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-control{
            border-radius: 12px;
            padding: 12px;
        }

        .btn-login{
            background: linear-gradient(90deg, #29b6f6, #4fc3f7);
            border: none;
            border-radius: 12px;
            padding: 12px;

            font-weight: bold;
            color: white;

            transition: 0.3s;
        }

        .btn-login:hover{
            transform: scale(1.03);
        }

        .register-link{
            text-align: center;
            margin-top: 20px;
        }

        .register-link a{
            text-decoration: none;
            color: #1976d2;
            font-weight: bold;
        }

        .error{
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            text-align: center;
        }

        @keyframes fadeUp{
            from{
                opacity: 0;
                transform: translateY(30px);
            }
            to{
                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>
</head>
<body>

<div class="login-card">

    <div class="logo">
        🏥
    </div>

    <h2 class="title">
        RS Abadi V2
    </h2>

    <p class="subtitle">
        Sistem Informasi Rumah Sakit
    </p>

    <?php if(isset($error)) { ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Username"
                   required>
        </div>

        <div class="mb-3">
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Password"
                   required>
        </div>

        <button type="submit"
                name="login"
                class="btn btn-login w-100">
            Login
        </button>

    </form>

    <div class="register-link">
        Belum punya akun?
        <a href="register.php">
            Daftar
        </a>
    </div>

</div>

</body>
</html>