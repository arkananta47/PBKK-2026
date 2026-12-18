<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Register - ShopEase') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #172554;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: #f1f5f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 16px;
            background:
                radial-gradient(circle at 10% 10%, rgba(37,99,235,.10), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(23,37,84,.10), transparent 30%),
                #f8fafc;
        }

        .auth-card {
            width: 100%;
            max-width: 510px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 38px 42px;
            box-shadow: 0 20px 60px rgba(15,23,42,.09);
        }

        .auth-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
        }

        .auth-title {
            color: var(--navy);
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .auth-subtitle {
            color: #64748b;
            font-size: 14px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .input-group-text {
            background: #f8fafc;
            color: #64748b;
            border-color: #cbd5e1;
        }

        .form-control {
            padding: 11px 13px;
            border-color: #cbd5e1;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(37,99,235,.12);
        }

        .btn-auth {
            background: var(--primary);
            border: none;
            color: white;
            padding: 13px;
            font-weight: 700;
            border-radius: 10px;
            transition: .2s;
        }

        .btn-auth:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-1px);
        }

        .auth-link {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .back-link {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover { color: var(--primary); }

        @media (max-width: 480px) {
            .auth-card { padding: 29px 22px; }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="text-center mb-4">
            <img src="<?= base_url('assets/—Pngtree—the online shop logo uses_6151588.png') ?>"
                alt="ShopEase Logo" class="auth-logo">

            <h2 class="auth-title mt-2 mb-1">Create Account</h2>
            <p class="auth-subtitle mb-0">
                Join ShopEase and start your shopping journey.
            </p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger small" role="alert">
                <strong>Please check the following:</strong>
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('register') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="name" class="form-control"
                        placeholder="Enter your full name"
                        value="<?= esc(old('name')) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control"
                        placeholder="Enter your email"
                        value="<?= esc(old('email')) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" name="phone" class="form-control"
                        placeholder="Enter your phone number"
                        value="<?= esc(old('phone')) ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="password"
                        class="form-control" placeholder="Minimum 8 characters"
                        minlength="8" required>
                    <button class="input-group-text" type="button"
                        onclick="togglePassword('password', 'passwordIcon')"
                        aria-label="Show password">
                        <i class="bi bi-eye" id="passwordIcon"></i>
                    </button>
                </div>
                <small class="text-secondary">Use at least 8 characters.</small>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" name="password_confirm" id="passwordConfirm"
                        class="form-control" placeholder="Re-enter your password" required>
                    <button class="input-group-text" type="button"
                        onclick="togglePassword('passwordConfirm', 'confirmIcon')"
                        aria-label="Show confirmation password">
                        <i class="bi bi-eye" id="confirmIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-auth w-100">
                Create Account <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-secondary small mb-2">
                Already have an account?
                <a href="<?= site_url('login') ?>" class="auth-link">Sign In</a>
            </p>

            <a href="<?= site_url() ?>" class="back-link">
                <i class="bi bi-arrow-left me-1"></i> Back to ShopEase
            </a>
        </div>

    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
