<?php
include 'config/koneksi.php';

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    mysqli_query($conn, "
    INSERT INTO users (username, password, role)
    VALUES ('$username', '$password', 'pasien')
    ");

    $success = "Registrasi berhasil!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - RS Abadi V2</title>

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

        .register-card{
            width: 420px;

            background: rgba(255,255,255,0.75);

            backdrop-filter: blur(12px);

            border-radius: 25px;

            padding: 40px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.1);

            animation: fadeUp 0.8s ease;
        }

        .logo{
            text-align: center;
            font-size: 60px;
        }

        .title{
            text-align: center;
            color: #1976d2;
            font-weight: bold;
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

        .btn-register{
            background: linear-gradient(90deg, #29b6f6, #4fc3f7);

            border: none;

            border-radius: 12px;

            padding: 12px;

            color: white;

            font-weight: bold;

            transition: 0.3s;
        }

        .btn-register:hover{
            transform: scale(1.03);
        }

        .login-link{
            text-align: center;
            margin-top: 20px;
        }

        .login-link a{
            text-decoration: none;
            color: #1976d2;
            font-weight: bold;
        }

        .success{
            background: #e8f5e9;
            color: #2e7d32;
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

<div class="register-card">

    <div class="logo">
        🏥
    </div>

    <h2 class="title">
        Register
    </h2>

    <p class="subtitle">
        Buat akun pasien baru
    </p>

    <?php if(isset($success)) { ?>
        <div class="success">
            <?= $success ?>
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
                name="register"
                class="btn btn-register w-100">
            Register
        </button>

    </form>

    <div class="login-link">
        Sudah punya akun?
        <a href="login.php">
            Login
        </a>
    </div>

</div>

</body>
</html>