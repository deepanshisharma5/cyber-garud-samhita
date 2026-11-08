<?php
$pageTitle = "DRISHTI Threat Intelligence | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-eye-fill text-purple me-2"></i> DRISHTI – Threat Intelligence</h3>
                <span class="text-muted small">दृष्टि (Vision) • Specialised technical analysis engine integrated with ThreatTrace for email, URL and IP triage.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="http://127.0.0.1:8001" target="_blank" class="btn btn-sm btn-cgs-accent">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Open ThreatTrace Visual Lab (:8001)
                </a>
                <span class="badge bg-success-subtle text-success d-flex align-items-center gap-1">
                    <i class="bi bi-cpu"></i> ThreatTrace v4 Connected
                </span>
            </div>
        </div>

        <!-- Capability Cards Grid -->
        <div class="row g-4 mb-4">
            <!-- Email Threat Dissector -->
            <div class="col-md-4">
                <div class="cgs-card cgs-card-hover h-100 p-4 border-2 d-flex flex-column" style="border-top: 4px solid var(--cgs-primary);">
                    <div class="p-3 rounded-circle bg-primary-subtle text-primary mb-3 align-self-start">
                        <i class="bi bi-envelope-exclamation-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Email Threat Analyser</h5>
                    <p class="small text-muted mb-4 flex-grow-1">
                        Upload raw <code>.eml</code> files to inspect RFC 822 headers, evaluate SPF, DKIM, and DMARC alignment, and reconstruct relay hops.
                    </p>
                    <a href="/drishti/email" class="btn btn-cgs-primary w-100">
                        <i class="bi bi-upload me-1"></i> Dissect Email File
                    </a>
                </div>
            </div>

            <!-- URL Reputation Inspector -->
            <div class="col-md-4">
                <div class="cgs-card cgs-card-hover h-100 p-4 border-2 d-flex flex-column" style="border-top: 4px solid var(--cgs-accent);">
                    <div class="p-3 rounded-circle bg-info-subtle text-info mb-3 align-self-start">
                        <i class="bi bi-link-45deg fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Suspicious URL Analyser</h5>
                    <p class="small text-muted mb-4 flex-grow-1">
                        Inspect website links for credential harvesting traps, disposable TLDs, raw IP hostnames, and brand impersonation without visiting malicious servers.
                    </p>
                    <a href="/drishti/url" class="btn btn-cgs-accent w-100">
                        <i class="bi bi-shield-check me-1"></i> Inspect URL
                    </a>
                </div>
            </div>

            <!-- IP Intelligence & Geolocation -->
            <div class="col-md-4">
                <div class="cgs-card cgs-card-hover h-100 p-4 border-2 d-flex flex-column" style="border-top: 4px solid var(--cgs-secondary);">
                    <div class="p-3 rounded-circle bg-secondary-subtle text-secondary mb-3 align-self-start">
                        <i class="bi bi-geo-alt-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">IP Intelligence & Route</h5>
                    <p class="small text-muted mb-4 flex-grow-1">
                        Analyze IPv4/IPv6 addresses for autonomous systems (ASN), network provider, and regional routing caveats (distinguishing network location from physical person).
                    </p>
                    <a href="/drishti/ip" class="btn btn-cgs-outline w-100">
                        <i class="bi bi-compass me-1"></i> Lookup IP Address
                    </a>
                </div>
            </div>
        </div>

        <!-- Technical Integration Note -->
        <div class="cgs-card p-4 bg-light-subtle">
            <h6 class="fw-bold mb-2 text-primary"><i class="bi bi-info-circle-fill me-1"></i> ThreatTrace Architecture Boundary</h6>
            <p class="small text-muted mb-0">
                ThreatTrace operates as an independent technical analysis microservice (Python / FastAPI) communicating with the Laravel portal via versioned JSON contracts. Technical extractions constitute analysis observations; attributable threat intelligence requires source context. Findings can be seamlessly transferred to ANVESHAN for immutable cryptographic chain of custody preservation.
            </p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
