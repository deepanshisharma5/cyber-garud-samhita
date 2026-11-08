<?php
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
if (!function_exists('isActive')) {
    function isActive(string $path, string $currentUri): string {
        return str_starts_with($currentUri, $path) ? 'active' : '';
    }
}
?>
<aside class="cgs-sidebar">
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <span class="small text-muted fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Cyber Ecosystem</span>
        <span class="badge bg-secondary-subtle text-secondary font-monospace" style="font-size: 0.7rem;">v4.1</span>
    </div>

    <div class="nav-section-title">Overview</div>
    <ul class="sidebar-nav">
        <li>
            <a href="/dashboard" class="sidebar-link <?= ($currentUri === '/dashboard') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="nav-section-title">Four Foundational Pillars</div>
    <ul class="sidebar-nav">
        <li>
            <a href="/gyaan" class="sidebar-link <?= isActive('/gyaan', $currentUri) ?>">
                <i class="bi bi-book-half text-primary"></i> 
                <div>
                    <span>GYAAN (ज्ञान)</span>
                    <span class="d-block small text-muted" style="font-size: 0.72rem;">Cyber Academy</span>
                </div>
            </a>
        </li>
        <li>
            <a href="/drishti" class="sidebar-link <?= isActive('/drishti', $currentUri) ?>">
                <i class="bi bi-eye-fill text-purple"></i> 
                <div>
                    <span>DRISHTI (दृष्टि)</span>
                    <span class="d-block small text-muted" style="font-size: 0.72rem;">Threat Intelligence</span>
                </div>
            </a>
        </li>
        <li>
            <a href="/raksha" class="sidebar-link <?= isActive('/raksha', $currentUri) ?>">
                <i class="bi bi-shield-check text-danger"></i> 
                <div>
                    <span>RAKSHA (रक्षा)</span>
                    <span class="d-block small text-muted" style="font-size: 0.72rem;">India Cyber Help Desk</span>
                </div>
            </a>
        </li>
        <li>
            <a href="/anveshan" class="sidebar-link <?= isActive('/anveshan', $currentUri) ?>">
                <i class="bi bi-cpu-fill text-success"></i> 
                <div>
                    <span>ANVESHAN (अन्वेषण)</span>
                    <span class="d-block small text-muted" style="font-size: 0.72rem;">Digital Forensics</span>
                </div>
            </a>
        </li>
    </ul>

    <div class="nav-section-title">AI & Intelligence</div>
    <ul class="sidebar-nav">
        <li>
            <a href="/cybersaathi" class="sidebar-link <?= isActive('/cybersaathi', $currentUri) ?>">
                <i class="bi bi-robot text-info"></i> CyberSaathi AI
            </a>
        </li>
        <li>
            <a href="/drishti/email" class="sidebar-link <?= ($currentUri === '/drishti/email') ? 'active' : '' ?>">
                <i class="bi bi-envelope-exclamation"></i> ThreatTrace Analyzer
            </a>
        </li>
    </ul>

    <div class="nav-section-title">Learning & Utilities</div>
    <ul class="sidebar-nav">
        <li>
            <a href="/certifications" class="sidebar-link <?= isActive('/certifications', $currentUri) ?>">
                <i class="bi bi-award"></i> Certification Hub
            </a>
        </li>
        <li>
            <a href="/toolkit" class="sidebar-link <?= isActive('/toolkit', $currentUri) ?>">
                <i class="bi bi-tools"></i> Security Toolkit
            </a>
        </li>
        <li>
            <a href="/gamification" class="sidebar-link <?= isActive('/gamification', $currentUri) ?>">
                <i class="bi bi-trophy"></i> Quizzes & Badges
            </a>
        </li>
        <li>
            <a href="/alerts" class="sidebar-link <?= isActive('/alerts', $currentUri) ?>">
                <i class="bi bi-bell"></i> Security Alerts
            </a>
        </li>
    </ul>

    <?php if ($currentUser && in_array($currentUser['role'], ['administrator', 'content_manager', 'analyst'])): ?>
        <div class="nav-section-title">Administration</div>
        <ul class="sidebar-nav">
            <li>
                <a href="/admin" class="sidebar-link <?= isActive('/admin', $currentUri) ?>">
                    <i class="bi bi-sliders"></i> Admin Control Panel
                </a>
            </li>
        </ul>
    <?php endif; ?>

    <div class="mt-auto p-3 border-top border-cgs">
        <?php if ($currentUser): ?>
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-truncate">
                    <span class="d-block fw-semibold small text-truncate"><?= htmlspecialchars($currentUser['name']) ?></span>
                    <span class="badge bg-primary-subtle text-primary text-uppercase" style="font-size: 0.65rem;"><?= htmlspecialchars($currentUser['role']) ?></span>
                </div>
                <a href="/logout" class="text-danger ms-2" title="Sign Out"><i class="bi bi-box-arrow-right fs-5"></i></a>
            </div>
        <?php else: ?>
            <a href="/login" class="btn btn-sm btn-cgs-outline w-100">Sign In</a>
        <?php endif; ?>
    </div>
</aside>
