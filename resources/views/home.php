<?php
$pageTitle = "Cyber Garud Samhita | साइबर गरुड़ संहिता - Knowledge. Intelligence. Protection.";
require __DIR__ . '/layouts/header.php';
require __DIR__ . '/layouts/navbar.php';
?>

<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(180deg, rgba(23, 74, 126, 0.04) 0%, transparent 100%);">
    <div class="container py-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-3 rounded-pill" style="background-color: var(--cgs-accent-light); color: var(--cgs-primary); font-size: 0.85rem; font-weight: 600;">
                    <i class="bi bi-shield-check text-success"></i> India-First Cybersecurity & Forensics Ecosystem
                </div>
                <h1 class="display-4 fw-bold lh-sm mb-3" style="letter-spacing: -0.02em;">
                    Knowledge. Intelligence. Protection.
                </h1>
                <p class="fs-5 text-muted mb-4" style="max-width: 620px;">
                    An integrated AI-powered cybersecurity platform empowering citizens, students, and professionals to understand cyber threats, dissect suspicious messages, locate verified cybercrime assistance, and maintain digital forensics integrity.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if ($currentUser): ?>
                        <a href="/dashboard" class="btn btn-lg btn-cgs-primary shadow-sm">
                            <i class="bi bi-speedometer2"></i> Open User Dashboard
                        </a>
                    <?php else: ?>
                        <a href="/register" class="btn btn-lg btn-cgs-primary shadow-sm">
                            <i class="bi bi-person-plus-fill"></i> Get Started Free
                        </a>
                    <?php endif; ?>
                    <a href="/cybersaathi" class="btn btn-lg btn-cgs-accent shadow-sm">
                        <i class="bi bi-robot"></i> Ask CyberSaathi AI
                    </a>
                    <a href="/drishti/email" class="btn btn-lg btn-cgs-outline">
                        <i class="bi bi-envelope-check"></i> Analyze Email (.eml)
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="cgs-card p-4 border-2 shadow-lg position-relative" style="border-top: 5px solid var(--cgs-primary);">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <span class="fw-bold text-primary"><i class="bi bi-shield-lock me-1"></i> Threat Intelligence Radar</span>
                        <span class="badge bg-success-subtle text-success"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> System Live</span>
                    </div>
                    <div class="p-3 rounded-3 mb-3" style="background-color: var(--cgs-bg);">
                        <span class="d-block small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Emergency Hotline</span>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <span class="fs-3 fw-bold text-danger"><i class="bi bi-telephone-outbound-fill me-2"></i>1930</span>
                            <span class="badge bg-danger text-uppercase">Financial Fraud</span>
                        </div>
                        <span class="d-block small text-muted mt-1" style="font-size: 0.75rem;">National Cybercrime Reporting Portal (cybercrime.gov.in)</span>
                    </div>
                    <div class="list-group list-group-flush small">
                        <a href="/gyaan" class="list-group-item list-group-item-action bg-transparent px-1 py-2 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-book-half text-primary me-2"></i> GYAAN Cyber Academy</span>
                            <span class="badge bg-primary rounded-pill">4 Levels</span>
                        </a>
                        <a href="/drishti" class="list-group-item list-group-item-action bg-transparent px-1 py-2 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-eye-fill text-purple me-2"></i> DRISHTI Threat Intelligence</span>
                            <span class="badge bg-purple rounded-pill text-bg-info">ThreatTrace</span>
                        </a>
                        <a href="/anveshan" class="list-group-item list-group-item-action bg-transparent px-1 py-2 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-cpu-fill text-success me-2"></i> ANVESHAN Forensics</span>
                            <span class="badge bg-success rounded-pill">SHA-256 Custody</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- The Four Foundational Pillars Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold text-primary" style="letter-spacing: 0.08em; font-size: 0.85rem;">Platform Architecture</h6>
            <h2 class="fw-bold">The Four Foundational Pillars</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Four interconnected dimensions providing a 360-degree digital security ecosystem for education, threat triage, victim assistance and forensic investigation.
            </p>
        </div>

        <div class="row g-4">
            <!-- Pillar 1: GYAAN -->
            <div class="col-md-6 col-lg-3">
                <div class="cgs-card cgs-card-hover h-100 pillar-card pillar-gyaan d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-primary-subtle text-primary fw-bold">Pillar 1</span>
                        <i class="bi bi-book-half fs-4 text-primary"></i>
                    </div>
                    <h4 class="fw-bold mb-1">GYAAN (ज्ञान)</h4>
                    <span class="text-muted small mb-3">Knowledge & Awareness</span>
                    <p class="small text-muted flex-grow-1">
                        Structured learning modules spanning Fundamentals, Common Cyber Threats, Advanced Security, and dedicated pathways for women, children, and elders.
                    </p>
                    <a href="/gyaan" class="btn btn-sm btn-cgs-outline mt-2 w-100">
                        Explore Academy <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Pillar 2: DRISHTI -->
            <div class="col-md-6 col-lg-3">
                <div class="cgs-card cgs-card-hover h-100 pillar-card pillar-drishti d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-info-subtle text-info fw-bold">Pillar 2</span>
                        <i class="bi bi-eye-fill fs-4 text-info"></i>
                    </div>
                    <h4 class="fw-bold mb-1">DRISHTI (दृष्टि)</h4>
                    <span class="text-muted small mb-3">Vision & Threat Intelligence</span>
                    <p class="small text-muted flex-grow-1">
                        ThreatTrace engine integration for dissecting suspicious emails, checking SPF/DKIM/DMARC headers, isolating malicious URLs, and inspecting IP geolocation.
                    </p>
                    <a href="/drishti" class="btn btn-sm btn-cgs-outline mt-2 w-100">
                        Threat Intel <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Pillar 3: RAKSHA -->
            <div class="col-md-6 col-lg-3">
                <div class="cgs-card cgs-card-hover h-100 pillar-card pillar-raksha d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-danger-subtle text-danger fw-bold">Pillar 3</span>
                        <i class="bi bi-shield-check fs-4 text-danger"></i>
                    </div>
                    <h4 class="fw-bold mb-1">RAKSHA (रक्षा)</h4>
                    <span class="text-muted small mb-3">Protection & Assistance</span>
                    <p class="small text-muted flex-grow-1">
                        India Cyber Help Desk with immediate financial fraud freeze guidance, 1930 assistance, official cybercrime.gov.in redirection, and State-wise Cyber Cell directory.
                    </p>
                    <a href="/raksha" class="btn btn-sm btn-cgs-outline mt-2 w-100">
                        Get Help <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Pillar 4: ANVESHAN -->
            <div class="col-md-6 col-lg-3">
                <div class="cgs-card cgs-card-hover h-100 pillar-card pillar-anveshan d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-success-subtle text-success fw-bold">Pillar 4</span>
                        <i class="bi bi-cpu-fill fs-4 text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-1">ANVESHAN (अन्वेषण)</h4>
                    <span class="text-muted small mb-3">Investigation & Forensics</span>
                    <p class="small text-muted flex-grow-1">
                        End-to-end evidence preservation, immutable SHA-256 integrity verification, append-only chain of custody logs, and downloadable forensic reports.
                    </p>
                    <a href="/anveshan" class="btn btn-sm btn-cgs-outline mt-2 w-100">
                        Forensic Cases <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CyberSaathi Section -->
<section class="py-5" style="background-color: var(--cgs-card-bg); border-top: 1px solid var(--cgs-border); border-bottom: 1px solid var(--cgs-border);">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary fw-bold mb-2">Multilingual Assistant</span>
                <h2 class="fw-bold mb-3">CyberSaathi: Your Intelligent Cyber Companion</h2>
                <p class="text-muted mb-4">
                    Trained in English, Hindi (हिन्दी), and Hinglish to help internet users identify deceptive messages, understand complex technical threats, and receive prompt emergency response guidance.
                </p>
                <div class="d-flex flex-column gap-2 mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-shield-slash-fill text-danger fs-5 mt-1"></i>
                        <div>
                            <strong>Suspicious Message Analysis</strong>
                            <p class="text-muted small mb-0">Paste SMS, WhatsApp texts or email snippets to instantly evaluate urgency and scam patterns.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-lock-fill text-success fs-5 mt-1"></i>
                        <div>
                            <strong>Strict Privacy & Safety Guardrails</strong>
                            <p class="text-muted small mb-0">Never asks for or retains passwords, OTPs, or banking PINs. Built-in prompt injection defense.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-telephone-forward-fill text-primary fs-5 mt-1"></i>
                        <div>
                            <strong>Immediate 1930 & Golden Hour Triage</strong>
                            <p class="text-muted small mb-0">Detects financial fraud distress and immediately displays official helpline procedures.</p>
                        </div>
                    </div>
                </div>
                <a href="/cybersaathi" class="btn btn-cgs-accent btn-lg">
                    <i class="bi bi-chat-dots-fill me-2"></i> Launch CyberSaathi AI
                </a>
            </div>
            <div class="col-lg-6">
                <div class="chat-window shadow-lg border">
                    <div class="p-3 border-bottom d-flex align-items-center gap-2 bg-light-subtle">
                        <span class="badge bg-success rounded-circle p-1"></span>
                        <strong class="small"><i class="bi bi-robot text-primary me-1"></i> CyberSaathi Live Preview</strong>
                        <span class="ms-auto badge bg-secondary-subtle text-secondary">English / हिन्दी / Hinglish</span>
                    </div>
                    <div class="chat-messages p-3">
                        <div class="chat-bubble chat-bubble-assistant">
                            नमस्ते! मैं <strong>साइबर साथी (CyberSaathi)</strong> हूँ। How can I help you stay safe online today?
                        </div>
                        <div class="chat-bubble chat-bubble-user">
                            I received an SMS: "Electricity power will be cut tonight at 9:30 PM. Call officer immediately or install UPPCL_Update.apk". Is this real?
                        </div>
                        <div class="chat-bubble chat-bubble-assistant">
                            ⚠️ <strong>CRITICAL WARNING: This is a verified Scam!</strong><br><br>
                            1. Discom power companies NEVER send APK file links over SMS.<br>
                            2. <strong>DO NOT</strong> install the <code>.apk</code> file – it is an Android banking trojan that steals SMS OTPs.<br>
                            3. Power departments issue notices on monthly bills, not via stranger mobile numbers.<br><br>
                            👉 <em>Action</em>: Block the number and report on the Chakshu Portal (sancharsaathi.gov.in).
                        </div>
                    </div>
                    <div class="p-2 border-top bg-light-subtle text-center small text-muted">
                        <a href="/cybersaathi" class="text-decoration-none fw-semibold">Click here to start a full interactive conversation with CyberSaathi &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Security Alerts Banner -->
<section class="py-5">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h6 class="text-uppercase fw-bold text-danger mb-1" style="font-size: 0.82rem; letter-spacing: 0.05em;"><i class="bi bi-bell-fill me-1"></i> Live Intelligence Feed</h6>
                <h3 class="fw-bold mb-0">Verified Security Alerts</h3>
            </div>
            <a href="/alerts" class="btn btn-sm btn-cgs-outline">View All Alerts <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="cgs-card mb-0 h-100 border-start border-danger border-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge badge-risk-critical">Critical Severity</span>
                        <span class="small text-muted font-monospace">I4C / MHA</span>
                    </div>
                    <h5 class="fw-bold mb-2">Wave of Fake WhatsApp Video "Digital Arrest" Scams Impersonating Police & CBI</h5>
                    <p class="small text-muted mb-3">
                        Criminal networks are coercing citizens over video calls claiming drug parcels. Indian law does not permit digital arrests or video trials.
                    </p>
                    <a href="/raksha/category/digital_arrest" class="btn btn-sm btn-link text-danger p-0 text-decoration-none fw-bold">Read Protective Steps &rarr;</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="cgs-card mb-0 h-100 border-start border-warning border-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge badge-risk-high">High Severity</span>
                        <span class="small text-muted font-monospace">CERT-In Advisory</span>
                    </div>
                    <h5 class="fw-bold mb-2">Malicious Android APKs Masquerading as Traffic E-Challan Updates</h5>
                    <p class="small text-muted mb-3">
                        Scammers send fake SMS stating "Pending Challan: Click to Pay". Installing the APK harvests contact lists and intercepts two-factor SMS OTPs.
                    </p>
                    <a href="/alerts" class="btn btn-sm btn-link text-warning p-0 text-decoration-none fw-bold">View Advisory Details &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/layouts/footer.php'; ?>
