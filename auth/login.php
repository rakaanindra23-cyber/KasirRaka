<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Raka</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-purple: #7c3aed; /* Violet 600 */
            --light-purple: #a78bfa;   /* Violet 400 */
            --dark-purple: #5b21b6;    /* Violet 800 */
            --bg-gradient: linear-gradient(135deg, #f5f3ff 0%, #ddd6fe 100%);
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        /* Animated Background Orbs */
        .orb {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.15) 0%, rgba(167, 139, 250, 0) 70%);
            border-radius: 50%;
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-20%, -20%); }
            to { transform: translate(20%, 20%); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 40px;
            box-shadow: 0 40px 100px rgba(124, 58, 237, 0.1);
            width: 100%;
            max-width: 440px;
            padding: 4rem 3rem;
            position: relative;
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-icon-wrapper {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary-purple), var(--light-purple));
            color: white;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.3);
            transform: rotate(-6deg);
            transition: 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .brand-icon-wrapper:hover {
            transform: rotate(0deg) scale(1.1);
        }

        .brand-title {
            color: var(--dark-purple);
            font-weight: 800;
            font-size: 1.8rem;
            letter-spacing: -1px;
            margin-bottom: 0.2rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.75rem;
            color: #64748b;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-label i {
            margin-right: 8px;
            color: var(--primary-purple);
        }

        .input-group {
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            border-radius: 20px;
            padding: 4px 12px;
            transition: all 0.3s;
        }

        .input-group:focus-within {
            background: white;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 5px rgba(124, 58, 237, 0.1);
        }

        .form-control {
            border: none;
            background: transparent;
            padding: 12px 10px;
            font-weight: 600;
            color: #1e293b;
            font-size: 0.95rem;
        }

        .form-control:focus {
            box-shadow: none;
            background: transparent;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #94a3b8;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            border: none;
            border-radius: 20px;
            padding: 18px;
            font-weight: 800;
            color: white;
            letter-spacing: 1px;
            margin-top: 1.5rem;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(124, 58, 237, 0.4);
            filter: brightness(1.1);
        }

        .alert-gagal {
            background: #fff1f2;
            color: #e11d48;
            border: none;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 700;
            padding: 12px;
        }

        .toggle-password {
            cursor: pointer;
            color: #cbd5e1;
            transition: 0.3s;
        }

        .toggle-password:hover { color: var(--primary-purple); }
    </style>
</head>
<body>

<div class="orb"></div>

<div class="login-card">
    <div class="brand-section">
        <div class="brand-icon-wrapper">
            <i class="fas fa-store"></i>
        </div>
        <h2 class="brand-title">KASIR RAKA</h2>
        <p class="text-muted small fw-500">Kelola Toko dalam Satu Klik.</p>
    </div>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
        <div class="alert alert-gagal text-center mb-4">
            <i class="fas fa-shield-virus me-2"></i> Username atau password salah!
        </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        <div class="mb-4">
            <label class="form-label">
                <i class="fas fa-id-badge"></i> Username Pengguna
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-at"></i></span>
                <input type="text" name="username" class="form-control" placeholder="username" required autocomplete="off">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="fas fa-key"></i> Sandi
            </label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="••••••••" required>
                <span class="input-group-text toggle-password" onclick="togglePass()">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-login shadow">
            LOGIN <i class="fas fa-fingerprint"></i>
        </button>
    </form>

    <div class="text-center mt-5">
        <p style="font-size: 10px; font-weight: 800; color: var(--light-purple); letter-spacing: 2px; text-transform: uppercase; opacity: 0.7;">
            &copy; 2026 RAKA VERSION • SECURITY ENCRYPTED
        </p>
    </div>
</div>

<script>
    function togglePass() {
        const input = document.getElementById("passwordInput");
        const icon = document.getElementById("eyeIcon");
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }
</script>

</body>
</html>