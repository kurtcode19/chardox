<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Sign In - Jer's Burger</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/custom.css') ?>">
    <style>
        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--jb-surface);
        }
        .login-brand-panel {
            background: var(--jb-red);
            color: #FFFFFF;
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            background: var(--jb-canvas);
        }
        .login-box {
            width: 100%;
            max-width: 400px;
            background: var(--jb-surface);
            border: 1px solid var(--jb-border);
            border-radius: 20px;
            padding: 36px 32px;
        }
        @media (max-width: 900px) {
            .login-shell {
                grid-template-columns: 1fr;
            }
            .login-brand-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-brand-panel">
            <div class="d-flex align-items-center gap-3">
                <img src="<?= base_url('images/jers_logo.jpg') ?>" alt="Jer's Burger" height="54" class="rounded-3 shadow-sm">
                <div>
                    <div class="font-display fw-bold" style="font-size: 1.85rem; line-height: 1;">JER'S BURGER</div>
                    <div class="opacity-75 small">Store Operations Terminal</div>
                </div>
            </div>

            <div class="my-5">
                <span class="badge rounded-pill text-bg-warning text-dark fw-bold px-3 py-2 mb-3">Staff & Kitchen Portal</span>
                <h1 class="font-display fw-bold mb-3" style="font-size: 3.25rem; line-height: 1;">Fast counter service, live kitchen queue.</h1>
                <p class="mb-0 opacity-75" style="max-width: 420px;">Sign in with your crew or manager account to ring up counter orders, track kitchen prep, and manage the daily menu.</p>
            </div>

            <div class="small opacity-75">
                &copy; 2026 Jer's Burger &middot; POS & Kitchen Display System
            </div>
        </div>

        <div class="login-form-panel">
            <div class="login-box">
                <h2 class="font-display fw-bold mb-1" style="font-size: 2rem;">Crew Sign In</h2>
                <p class="text-muted small mb-4">Enter your username and password to open the portal.</p>

                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger border-0 py-2 px-3 small mb-4">
                        <i class="fa-solid fa-circle-exclamation me-2"></i><?= esc(session('error')) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" value="<?= esc(old('username')) ?>" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn btn-brand w-100 py-2 rounded-3 mb-3">
                        Sign In to Portal
                    </button>
                </form>

                <div class="text-center pt-2 border-top">
                    <a href="<?= site_url('/') ?>" class="text-decoration-none text-muted small fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Return to Customer Kiosk
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
