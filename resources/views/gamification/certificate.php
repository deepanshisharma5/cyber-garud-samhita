<?php
$pageTitle = "Platform Completion Certificate | Cyber Garud Samhita";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="/gamification" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Achievements
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-cgs-primary">
            <i class="bi bi-printer me-1"></i> Print / Download Certificate
        </button>
    </div>

    <!-- Official Certificate Canvas -->
    <div class="cgs-card p-5 border-4 shadow-lg text-center bg-white position-relative" style="border: 8px double #174A7E; border-radius: 16px;">
        <div class="mb-4">
            <div class="brand-icon mx-auto mb-2" style="width: 56px; height: 56px; font-size: 1.75rem;">
                <i class="bi bi-shield-shaded"></i>
            </div>
            <h5 class="text-uppercase fw-bold text-muted font-monospace mb-1" style="letter-spacing: 0.15em;">Cyber Garud Samhita</h5>
            <h6 class="text-secondary mb-0">साइबर गरुड़ संहिता • राष्ट्रीय साइबर जागरूकता एवं सुरक्षा पहल</h6>
        </div>

        <h1 class="display-5 fw-bold text-primary mb-3" style="font-family: Georgia, serif; letter-spacing: 0.02em;">
            Certificate of Completion
        </h1>
        <p class="text-muted fs-6 mb-4">This is to certify that</p>

        <h2 class="display-6 fw-bold text-dark text-decoration-underline mb-4" style="font-family: 'Times New Roman', serif;">
            <?= htmlspecialchars($user['name']) ?>
        </h2>

        <p class="mx-auto text-muted mb-5" style="max-width: 650px; font-size: 0.95rem; line-height: 1.8;">
            has successfully studied and demonstrated practical proficiency in the cybersecurity awareness curricula covering 
            <strong>Cybersecurity Fundamentals, Phishing & UPI Threat Intelligence, Digital Forensics Integrity, and Citizen Digital Safety</strong>
            under the four foundational pillars (GYAAN, DRISHTI, RAKSHA, ANVESHAN).
        </p>

        <div class="row align-items-end mt-5 pt-4 border-top">
            <div class="col-4 text-start">
                <span class="d-block small text-muted">Issue Date:</span>
                <strong class="font-monospace text-dark"><?= $issueDate ?></strong><br>
                <span class="d-block small text-muted mt-2">Certificate ID:</span>
                <code class="text-primary"><?= $certId ?></code>
            </div>
            <div class="col-4 text-center">
                <div class="d-inline-block p-3 rounded-circle border border-2 border-primary bg-light-subtle">
                    <i class="bi bi-patch-check-fill text-success fs-2"></i>
                    <span class="d-block small fw-bold mt-1 text-uppercase" style="font-size: 0.65rem;">CGS VERIFIED</span>
                </div>
            </div>
            <div class="col-4 text-end">
                <span class="d-block small text-muted">Verification Digest (SHA-256):</span>
                <span class="font-monospace text-muted d-block small" style="font-size: 0.65rem; word-break: break-all;"><?= substr($verifyHash, 0, 32) ?>...</span>
                <span class="d-block small fw-bold text-dark mt-2">Director of Academic Learning</span>
                <span class="small text-muted" style="font-size: 0.72rem;">Cyber Garud Samhita Portal</span>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top small text-muted opacity-75" style="font-size: 0.68rem;">
            Notice: This document is an academic platform completion certificate awarded for self-paced cyber awareness modules. It does not replace vendor-certified third-party professional credentials (e.g. CEH, CompTIA).
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, .navbar-cgs, .cgs-sidebar, footer { display: none !important; }
    .container { max-width: 100% !important; padding: 0 !important; }
    .cgs-card { box-shadow: none !important; }
}
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
