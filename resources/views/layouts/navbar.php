<nav class="navbar navbar-expand-lg navbar-cgs">
    <div class="container-fluid">
        <a class="brand-badge" href="/">
            <div class="brand-icon">
                <i class="bi bi-shield-shaded"></i>
            </div>
            <div>
                <span class="d-block lh-1 fw-bold" style="letter-spacing: -0.02em;">Cyber Garud Samhita</span>
                <span class="d-block small text-muted font-monospace" style="font-size: 0.68rem;">साइबर गरुड़ संहिता • Knowledge. Intelligence. Protection.</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#cgsTopNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="cgsTopNavbar">
            <!-- Search bar -->
            <form class="d-flex mx-auto my-2 my-lg-0" style="max-width: 420px; width: 100%;" action="/search" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input class="form-control border-start-0 ps-0" type="search" name="q" placeholder="Search UPI fraud, phishing, forensics, 1930..." aria-label="Search" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>
            </form>

            <ul class="navbar-nav align-items-center gap-2">
                <!-- Emergency 1930 Helpline Button -->
                <li class="nav-item">
                    <a href="/raksha/helpline-1930" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1 fw-bold py-1 px-2">
                        <i class="bi bi-telephone-fill animate-pulse text-danger"></i> Helpline: 1930
                    </a>
                </li>

                <!-- Theme Switcher -->
                <li class="nav-item">
                    <button id="theme-toggle-btn" class="theme-switch-btn" title="Toggle Light / Dark Mode">
                        <i class="bi bi-moon-stars-fill text-primary"></i> Dark Mode
                    </button>
                </li>

                <?php if ($currentUser): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 fw-semibold" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="badge bg-primary text-uppercase" style="font-size: 0.75rem;"><?= htmlspecialchars(substr($currentUser['role'], 0, 5)) ?></span>
                            <span><?= htmlspecialchars($currentUser['name']) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><h6 class="dropdown-header"><?= htmlspecialchars($currentUser['email']) ?></h6></li>
                            <li><a class="dropdown-item" href="/dashboard"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                            <li><a class="dropdown-item" href="/anveshan"><i class="bi bi-folder2-open me-2"></i> My Investigations</a></li>
                            <li><a class="dropdown-item" href="/gamification"><i class="bi bi-trophy me-2"></i> Achievements & Badges</a></li>
                            <?php if (in_array($currentUser['role'], ['administrator', 'content_manager', 'analyst'])): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-primary fw-bold" href="/admin"><i class="bi bi-gear-fill me-2"></i> Admin Panel</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-cgs-primary" href="/register">Get Started</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show m-3 mb-0" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_SESSION['flash_error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['flash_success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
