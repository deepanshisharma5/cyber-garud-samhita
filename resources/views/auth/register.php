<?php
$pageTitle = "Register | Cyber Garud Samhita";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="cgs-card shadow-lg p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-icon mx-auto mb-2" style="width: 48px; height: 48px; font-size: 1.5rem;">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Create Account</h3>
                    <p class="text-muted small">Join Cyber Garud Samhita to track learning & investigate threats</p>
                </div>

                <form action="/register" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Aditya Sharma" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="citizen@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password (min 8 characters)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="reg-pwd" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="form-check mb-4 small">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required checked>
                        <label class="form-check-label text-muted" for="termsCheck">
                            I understand that Cyber Garud Samhita is an assistance platform and does not independently register police FIRs.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-cgs-primary w-100 py-2 justify-content-center mb-3">
                        <i class="bi bi-check-circle-fill"></i> Register Free Account
                    </button>

                    <div class="text-center small text-muted">
                        Already have an account? <a href="/login" class="fw-semibold text-primary">Sign in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
