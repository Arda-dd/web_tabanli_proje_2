<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap | Yazılım Şirketi</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }
        .footer-link {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-muted);
            font-size: 0.95rem;
        }
        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .footer-link a:hover {
            color: var(--secondary);
        }
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: none;
            font-size: 0.95rem;
            text-align: center;
            border: 1px solid transparent;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.3);
        }
        .alert-danger {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.3);
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <main class="glass-panel">
            <header class="header">
                <h1>Giriş Yap</h1>
                <p>İş akış yönetim sistemine erişmek için bilgilerinizi girin.</p>
            </header>

            <div id="alertBox" class="alert"></div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="email">E-posta Adresi</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="ornek@sirket.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Şifreniz" required>
                </div>

                <button type="submit" class="btn" id="submitBtn">Giriş Yap</button>
            </form>

            <div class="footer-link">
                Hesabınız yok mu? <a href="register.php">Kayıt Ol</a>
            </div>
        </main>
    </div>

    <script>
        // Form focus micro-animations
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.015)';
                input.parentElement.style.transition = 'transform 0.3s ease';
            });
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });

        // Form submission with fetch API
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const alertBox = document.getElementById('alertBox');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Giriş Yapılıyor...';
            alertBox.style.display = 'none';

            const formData = new FormData(this);

            fetch('api/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json().then(data => ({ status: response.status, body: data })))
            .then(res => {
                if (res.status === 200 && res.body.success) {
                    alertBox.className = 'alert alert-success';
                    alertBox.textContent = 'Giriş başarılı! Yönlendiriliyorsunuz...';
                    alertBox.style.display = 'block';
                    
                    setTimeout(() => {
                        window.location.href = 'index.php';
                    }, 1000);
                } else {
                    alertBox.className = 'alert alert-danger';
                    alertBox.textContent = res.body.message || 'E-posta veya şifre hatalı.';
                    alertBox.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Giriş Yap';
                }
            })
            .catch(err => {
                alertBox.className = 'alert alert-danger';
                alertBox.textContent = 'Sistem hatası. Lütfen daha sonra tekrar deneyiniz.';
                alertBox.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.textContent = 'Giriş Yap';
                console.error(err);
            });
        });
    </script>
</body>
</html>
