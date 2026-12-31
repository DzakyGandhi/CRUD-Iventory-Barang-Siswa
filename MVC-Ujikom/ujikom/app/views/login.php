<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rpl | Iventory Management Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #afcff2c7;
        }

        .login-panel {
            width: min(100%, 430px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 12px;
        }

        .brand-mark {
            display: flex;
            justify-content: center;
            align-item:center;
            color:  #0d0a75;
            font-weight: 700;
            font-size:20px;
        }
        .text{
           text-align: center;
           font-size: 15px;
           color: #00000075;
        }
        .btn-login {
           background-color: #0d0a75;
           border-color: #0d0a75;
           color: white;
        }

        .btn-login:hover {
           background-color: #17149a;
           border-color: #17149a;
           color: white;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center p-3">
    <main class="login-panel bg-white shadow-sm p-4 p-md-5">
        <div class="brand-mark" aria-hidden="true">Login Admin</div>
        <p class="text">Sistem Informasi Penyimpanan Barang RPL SMKN 2 Trenggalek</p>


        <form action="index.php?action=login_process" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control form-control-lg" id="username" name="username" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control form-control-lg" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-login btn-lg w-100"> Login</button>
        </form>
    </main>
</body>

</html>