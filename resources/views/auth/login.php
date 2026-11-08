<?php
$pageTitle = "Login | Cyber Garud Samhita";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="cgs-card shadow-lg p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-icon mx-auto mb-2" style="width: 48px; height: 48px; font-size: 1.5rem;">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <p class="text-muted small">Access your Cyber Garud Samhita account</p>
                </div>

                <form action="/login" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="login-pwd" class="form-control" placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary" type="button" onclick="const p = document.getElementById('login-pwd'); p.type = p.type === 'password' ? 'text' : 'password';"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 small">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe">
                            <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
                        </div>
                        <a href="/login" class="text-decoration-none" onclick="alert('For password resets, contact your administrator or register a new test citizen account.'); return false;">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-cgs-primary w-100 py-2 justify-content-center mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In to Ecosystem
                    </button>

                    <div class="p-2 rounded bg-light-subtle text-muted small text-center mb-3" style="font-size: 0.75rem;">
                        <strong>Demo Accounts:</strong><br>
                        Admin: <code>admin@cybergarud.gov.in</code> / <code>Admin@CyberGarud2026!</code><br>
                        Citizen: <code>citizen@example.com</code> / <code>User@CyberGarud2026!</code>
                    </div>

                    <div class="text-center small text-muted">
                        Don't have an account yet? <a href="/register" class="fw-semibold text-primary">Create an account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
