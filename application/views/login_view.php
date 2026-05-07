<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Auth | RNS Sablon Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4318FF; --bg: #0B0E14; --card: #111C44; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); height: 100vh; color: #fff; overflow: hidden; }
        .login-container { display: flex; height: 100vh; align-items: center; justify-content: center; background: radial-gradient(circle at top right, rgba(67, 24, 255, 0.15), transparent); }
        .auth-card { background: var(--card); border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 50px; width: 100%; max-width: 440px; box-shadow: 0 40px 80px rgba(0,0,0,0.5); }
        .auth-header h2 { font-weight: 700; letter-spacing: -1.5px; margin-bottom: 8px; font-size: 32px; }
        .auth-header p { color: #A3AED0; font-size: 14px; margin-bottom: 35px; }
        .label-custom { color: #A3AED0; font-size: 12px; font-weight: 500; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 1px; }
        .form-control { background: #0B1437; border: 1px solid rgba(255,255,255,0.1); color: #fff; border-radius: 16px; padding: 15px 20px; height: auto; transition: 0.3s; }
        .form-control:focus { background: #0B1437; border-color: var(--primary); box-shadow: none; color: #fff; }
        .btn-auth { background: var(--primary); border: none; border-radius: 16px; padding: 14px; font-weight: 700; transition: 0.4s; margin-top: 20px; }
        .btn-auth:hover { background: #3311CC; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(67, 24, 255, 0.3); }
        .alert-error { background: rgba(235, 59, 90, 0.1); border: 1px solid #eb3b5a; color: #eb3b5a; border-radius: 12px; font-size: 13px; text-align: center; padding: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>RNS Sign In</h2>
                <p>Enter your credentials to manage production</p>
            </div>

            <?php if($this->session->flashdata('pesan')): ?>
                <div class="alert-error"><?= $this->session->flashdata('pesan'); ?></div>
            <?php endif; ?>

            <form action="<?= base_url('index.php/Auth/login_aksi'); ?>" method="POST">
                <div class="form-group">
                    <span class="label-custom">Account Username</span>
                    <input type="text" name="username" class="form-control" placeholder="e.g. admin" required autocomplete="off">
                </div>
                <div class="form-group">
                    <span class="label-custom">Password Key</span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-auth">Authenticate</button>
            </form>
            
            <div class="text-center mt-5">
                <p style="color: #4318FF; font-size: 12px; font-weight: 700; margin: 0;">RNS SABLON INTERNAL SYSTEM v1.0</p>
            </div>
        </div>
    </div>
</body>
</html>