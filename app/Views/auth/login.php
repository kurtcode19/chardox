<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Jer's Burger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e2a3a 0%, #0d1218 100%);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .login-header {
            background: rgba(255, 193, 7, 0.1);
            padding: 40px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px 16px;
            border-radius: 12px;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #ffc107;
            color: white;
            box-shadow: none;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }
        .btn-login {
            background: #ffc107;
            border: none;
            color: #000;
            font-weight: 700;
            padding: 14px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #ffca2c;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
        }
        .back-to-site {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-to-site:hover {
            color: #ffc107;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="80" class="rounded shadow-sm mb-3">
            <p class="text-white-50 small mt-2">Enter your credentials to continue</p>
        </div>
        <div class="card-body p-4 p-md-5">
            <?php if(session()->has('error')): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session('error') ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label class="form-label text-white-50 small fw-bold">USERNAME</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-white-10 text-white-50">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="e.g. admin" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label text-white-50 small fw-bold">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 border-white-10 text-white-50">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100 mb-4">
                    SIGN IN
                </button>
                <div class="text-center">
                    <a href="<?= site_url('/') ?>" class="back-to-site">
                        <i class="fas fa-arrow-left me-2"></i>Back to Customer Menu
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>