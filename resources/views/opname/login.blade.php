<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - sistem stok opname</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg, #0d6efd, #4f46e5);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* BULATAN BACKGROUND */
        .circle{
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .circle1{
            width: 250px;
            height: 250px;
            top: -80px;
            left: -80px;
        }

        .circle2{
            width: 350px;
            height: 350px;
            bottom: -120px;
            right: -120px;
        }

        .circle3{
            width: 150px;
            height: 150px;
            bottom: 100px;
            left: 100px;
        }

        /* LOGIN CARD */
        .login-card{
            width: 100%;
            max-width: 430px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            color: white;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn{
            from{
                opacity: 0;
                transform: translateY(30px);
            }
            to{
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-box{
            width: 90px;
            height: 90px;
            border-radius: 25px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            margin-bottom: 20px;
            font-size: 40px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .title{
            font-weight: 700;
            font-size: 30px;
        }

        .subtitle{
            color: rgba(255,255,255,0.8);
            font-size: 14px;
        }

        .form-label{
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control{
            border-radius: 15px;
            border: none;
            padding: 14px;
            background: rgba(255,255,255,0.9);
        }

        .form-control:focus{
            box-shadow: 0 0 0 4px rgba(255,255,255,0.2);
        }

        .btn-login{
            background: white;
            color: #0d6efd;
            font-weight: 700;
            border-radius: 15px;
            padding: 13px;
            transition: 0.3s;
            border: none;
        }

        .btn-login:hover{
            transform: translateY(-2px);
            background: #f1f5f9;
        }

        .btn-reset{
            background: rgba(255,255,255,0.15);
            color: white;
            font-weight: 600;
            border-radius: 15px;
            padding: 13px;
            border: 1px solid rgba(255,255,255,0.2);
            transition: 0.3s;
        }

        .btn-reset:hover{
            background: rgba(255,255,255,0.25);
        }

        .register-link a{
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover{
            text-decoration: underline;
        }

        .alert{
            border-radius: 15px;
            border: none;
        }

    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>
    <div class="circle circle3"></div>

    <!-- LOGIN -->
    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="login-card">

            <!-- LOGO -->
            <div class="logo-box">
                <i class="bi bi-box-seam-fill"></i>
            </div>

            <!-- HEADING -->
            <div class="text-center mb-4">
                <h2 class="title">system stok opname</h2>

                <p class="subtitle">
                    Haii, apa kabar? 👋 <br>
                    Selamat datang lagi, pada sistem aplikasi stok opname
                </p>
            </div>

            <!-- ALERT -->
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <!-- USER -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-person-fill me-1"></i> Username
                    </label>

                    <input 
                        type="text"
                        name="user"
                        class="form-control"
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <!-- PASSWORD -->
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-lock-fill me-1"></i> Password
                    </label>

                    <input 
                        type="password"
                        name="pass"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <!-- BUTTON -->
                <div class="d-grid gap-2">

                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login Sekarang
                    </button>

                    <button type="reset" class="btn btn-reset">
                        <i class="bi bi-x-circle me-2"></i>
                        Reset Form
                    </button>

                </div>

            </form>

            <!-- REGISTER -->
            <div class="text-center mt-4 register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">
                    Register sekarang
                </a>
            </div>

        </div>

    </div>

    <!-- POPUP -->
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
    @endif

    @if(session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
    @endif

</body>
</html>