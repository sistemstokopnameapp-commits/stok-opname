```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Stock Opname</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            overflow: hidden;
            position: relative;
        }

        /* Background Blur Circle */
        .circle {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
        }

        .circle1 {
            width: 300px;
            height: 300px;
            background: #60a5fa;
            top: -80px;
            left: -80px;
        }

        .circle2 {
            width: 250px;
            height: 250px;
            background: #38bdf8;
            bottom: -70px;
            right: -70px;
        }

        .welcome-box {
            position: relative;
            z-index: 10;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            padding: 50px 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .emoji {
            font-size: 55px;
            animation: floating 2.5s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        .title {
            font-size: 42px;
            font-weight: 800;
            color: white;
            margin-top: 15px;
        }

        .subtitle {
            color: rgba(255,255,255,0.85);
            font-size: 17px;
            line-height: 1.8;
        }

        .btn-login {
            background: linear-gradient(to right, #3b82f6, #2563eb);
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-size: 18px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(37,99,235,0.4);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            background: linear-gradient(to right, #2563eb, #1d4ed8);
            box-shadow: 0 12px 25px rgba(37,99,235,0.5);
            color: white;
        }

        .btn-register {
            border-radius: 15px;
            padding: 13px;
            font-weight: 600;
            border: 2px solid rgba(255,255,255,0.4);
            color: white;
            transition: 0.3s ease;
        }

        .btn-register:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
            color: white;
        }

        .feature-box {
            margin-top: 35px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .feature-item {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            padding: 12px 18px;
            border-radius: 15px;
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        .footer-text {
            margin-top: 30px;
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }

        @media(max-width: 768px) {
            .welcome-box {
                margin: 20px;
                padding: 35px 25px;
            }

            .title {
                font-size: 32px;
            }

            .subtitle {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Background Blur -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>

    <!-- Main Content -->
    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="welcome-box text-center">

            <!-- Emoji -->
            <div class="emoji">📦</div>

            <!-- Greeting -->
            <h4 class="text-white mt-3 fw-semibold">
                Haii, Selamat Datang 👋
            </h4>

            <!-- Title -->
            <h1 class="title">
                System Stock Opname 
            </h1>

            <!-- Description -->
            <p class="subtitle mt-3">
                Sistem monitoring stok modern untuk membantu proses
                pengecekan, pengelolaan, dan pelaporan barang
                dengan lebih cepat, aman, dan efisien.
            </p>

            <!-- Buttons -->
            <div class="d-grid gap-3 mt-4">
                <a href="/login" class="btn btn-login">
                    🔐 Masuk ke Sistem
                </a>

                <a href="/register" class="btn btn-register">
                    ✨ Daftar Akun Baru
                </a>
            </div>

            <!-- Features -->
            <div class="feature-box">
                <div class="feature-item">📊 Monitoring Real-Time</div>
                <div class="feature-item">📦 Manajemen Stok</div>
                <div class="feature-item">⚡ Cepat & Efisien</div>
            </div>

            <!-- Footer -->
            <div class="footer-text">
                © 2026 Stock Opname Management System
            </div>

        </div>

    </div>

</body>
</html>
```
