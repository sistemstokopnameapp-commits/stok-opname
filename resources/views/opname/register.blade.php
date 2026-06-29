<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - system stok opname</title>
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
            background: linear-gradient(135deg, #10b981, #0d6efd);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* BACKGROUND CIRCLE */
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

        /* REGISTER CARD */
        .register-card{
            width: 100%;
            max-width: 470px;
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
            width: 95px;
            height: 95px;
            border-radius: 25px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            margin-bottom: 20px;
            font-size: 42px;
            color: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .title{
            font-size: 30px;
            font-weight: 700;
        }

        .subtitle{
            font-size: 14px;
            color: rgba(255,255,255,0.85);
        }

        .form-label{
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select{
            border-radius: 15px;
            border: none;
            padding: 14px;
            background: rgba(255,255,255,0.92);
        }

        .form-control:focus,
        .form-select:focus{
            box-shadow: 0 0 0 4px rgba(255,255,255,0.2);
        }

        .btn-register{
            background: white;
            color: #10b981;
            font-weight: 700;
            border-radius: 15px;
            padding: 13px;
            border: none;
            transition: 0.3s;
        }

        .btn-register:hover{
            transform: translateY(-2px);
            background: #f1f5f9;
        }

        .login-link a{
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover{
            text-decoration: underline;
        }

        .alert{
            border-radius: 15px;
            border: none;
        }

        .small-text{
            color: rgba(255,255,255,0.8);
            font-size: 12px;
        }

    </style>
</head>

<body>

    <!-- BACKGROUND -->
    <div class="circle circle1"></div>
    <div class="circle circle2"></div>
    <div class="circle circle3"></div>

    <!-- REGISTER -->
    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="register-card">

            <!-- LOGO -->
            <div class="logo-box">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <!-- HEADING -->
            <div class="text-center mb-4">
                <h2 class="title">Create Account</h2>

                <p class="subtitle">
                    Bergabung ke sistem aplikasi stok opname <br>
                    dan kelola inventaris dengan lebih modern 🚀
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

            <!-- VALIDATION -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- FORM -->
            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <!-- USER -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-person-fill me-1"></i>
                        Username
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
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-lock-fill me-1"></i>
                        Password
                    </label>

                    <input 
                        type="password"
                        name="pass"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-envelope-fill me-1"></i>
                        Email
                    </label>

                    <input 
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email aktif"
                        required
                    >
                </div>

                <!-- ROLE -->
                <div class="mb-4">

                    <label class="form-label">
                        <i class="bi bi-shield-lock-fill me-1"></i>
                        Pilih Hak Akses
                    </label>

                    <select name="role" class="form-select" required>

                        <option value="" disabled selected>
                            -- pilih posisi anda --
                        </option>

                        <option value="crew">
                            Crew Store (Operasional)
                        </option>

                        <option value="admin">
                            Admin (Logistik & Inventaris)
                        </option>

                        <option value="manager">
                            Manager (Monitoring)
                        </option>

                    </select>

                    <small class="small-text">
                        Pilih hak akses sesuai jabatan anda
                    </small>

                </div>

                <!-- BUTTON -->
                <div class="d-grid">

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-check-fill me-2"></i>
                        Register Sekarang
                    </button>

                </div>

            </form>

            <!-- LOGIN -->
            <div class="text-center mt-4 login-link">

                Sudah punya akun?

                <a href="{{ route('login') }}">
                    Login di sini
                </a>

            </div>

        </div>

    </div>

</body>
</html>