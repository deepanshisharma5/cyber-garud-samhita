<?php
$pageTitle = "Email Threat Analyser | DRISHTI";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/drishti">DRISHTI</a></li>
                <li class="breadcrumb-item active">Email Threat Analyser</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Column: Input Form -->
            <div class="col-lg-5">
                <div class="cgs-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-arrow-up text-primary me-2"></i> Submit Email for Analysis</h5>
                    <p class="text-muted small mb-4">
                        Upload an exported <code>.eml</code> / <code>.msg</code> file from Outlook, Thunderbird, or Gmail, or paste raw RFC 822 email headers.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger small p-2 mb-3"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="/drishti/email" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Upload .EML File</label>
                            <input type="file" name="email_file" class="form-control form-control-sm" accept=".eml,.msg,.txt">
                            <span class="form-text small" style="font-size: 0.72rem;">Maximum upload size: 25MB. Files are analyzed in private memory.</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">OR Paste Raw Message Headers / Body</label>
                            <textarea name="raw_email" rows="6" class="form-control form-control-sm font-monospace" placeholder="From: alert@secure-bank.xyz&#10;To: citizen@example.com&#10;Subject: Urgent: KYC Blocked&#10;Received: from mail.scam.top (192.168.1.1)..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-cgs-primary w-100 py-2">
                            <i class="bi bi-shield-shaded me-1"></i> Run ThreatTrace Engine
                        </button>
                    </form>

                    <div class="mt-4 p-3 rounded bg-light-subtle small border">
                        <strong class="d-block mb-1 text-primary"><i class="bi bi-lightbulb me-1"></i> Quick Test Sample:</strong>
                        <button class="btn btn-sm btn-outline-secondary w-100 py-1" onclick="document.querySelector('textarea[name=raw_email]').value = 'From: service@state-bank-kyc.top\nTo: citizen@example.com\nReply-To: phisher@scam-mail.xyz\nSubject: URGENT: Net Banking Blocked within 24 Hours\nAuthentication-Results: spf=fail dkim=fail dmarc=fail\nReceived: from mail.spoof.net (192.168.1.1) by mx.google.com\n\nDear Customer, your SBI net banking is deactivated. Click http://192.168.1.50/sbi-update to verify your PAN immediately.';">
                            <i class="bi bi-magic me-1"></i> Load Sample Phishing Email
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Analysis Results -->
            <div class="col-lg-7">
                <?php if ($result): 
                    $analysis = $result['analysis'] ?? [];
                    $headers = $result['parsed_headers'] ?? [];
                    $auth = $result['authentication'] ?? [];
                    $hops = $result['route_hops'] ?? [];
                    $fileInfo = $result['file_info'] ?? [];
                    $riskLevel = $analysis['risk_level'] ?? 'Unknown';
                ?>
                    <div class="cgs-card p-4 border-2 shadow-sm" style="border-top: 5px solid <?= $riskLevel === 'Critical' ? '#DC2626' : ($riskLevel === 'High' ? '#D97706' : '#15803D') ?>;">
                        <!-- Top Risk Verdict Header -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 border-bottom pb-3">
                            <div>
                                <span class="badge badge-risk-<?= strtolower($riskLevel) ?> mb-1">
                                    <i class="bi bi-shield-exclamation"></i> <?= htmlspecialchars($riskLevel) ?> Risk (Score: <?= $analysis['risk_score'] ?? 0 ?>/100)
                                </span>
                                <h4 class="fw-bold mb-0"><?= htmlspecialchars($analysis['verdict'] ?? 'Analysis Completed') ?></h4>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="http://127.0.0.1:8001" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> ThreatTrace Visual Lab
                                </a>
                                <span class="badge bg-secondary-subtle text-secondary font-monospace" style="font-size: 0.72rem;">Engine: <?= htmlspecialchars($result['engine'] ?? 'ThreatTrace') ?></span>
                            </div>
                        </div>

                        <!-- Email Header Metadata -->
                        <h6 class="fw-bold text-primary mb-2"><i class="bi bi-card-text me-1"></i> Dissected Email Headers</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered small mb-0">
                                <tbody>
                                    <tr><th style="width: 25%;" class="bg-light-subtle">From</th><td class="font-monospace"><?= htmlspecialchars($headers['sender'] ?? 'N/A') ?></td></tr>
                                    <tr><th class="bg-light-subtle">Reply-To</th><td class="font-monospace <?= (!empty($headers['reply_to']) && $headers['reply_to'] !== $headers['sender']) ? 'text-danger fw-bold' : '' ?>"><?= htmlspecialchars($headers['reply_to'] ?: '(Same as From)') ?></td></tr>
                                    <tr><th class="bg-light-subtle">Subject</th><td class="fw-semibold"><?= htmlspecialchars($headers['subject'] ?? 'N/A') ?></td></tr>
                                    <tr><th class="bg-light-subtle">Date</th><td><?= htmlspecialchars($headers['date'] ?? 'N/A') ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Authentication Checks (SPF, DKIM, DMARC) -->
                        <h6 class="fw-bold text-primary mb-2"><i class="bi bi-check-all me-1"></i> Authentication Protocol Alignment</h6>
                        <div class="row g-2 mb-4">
                            <div class="col-4">
                                <div class="p-2 border rounded text-center" style="background-color: var(--cgs-bg);">
                                    <span class="d-block text-muted small" style="font-size: 0.7rem;">SPF Status</span>
                                    <strong class="text-uppercase <?= $auth['spf'] === 'pass' ? 'text-success' : 'text-danger' ?>"><?= htmlspecialchars($auth['spf'] ?? 'none') ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 border rounded text-center" style="background-color: var(--cgs-bg);">
                                    <span class="d-block text-muted small" style="font-size: 0.7rem;">DKIM Status</span>
                                    <strong class="text-uppercase <?= $auth['dkim'] === 'pass' ? 'text-success' : 'text-danger' ?>"><?= htmlspecialchars($auth['dkim'] ?? 'none') ?></strong>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 border rounded text-center" style="background-color: var(--cgs-bg);">
                                    <span class="d-block text-muted small" style="font-size: 0.7rem;">DMARC Policy</span>
                                    <strong class="text-uppercase <?= $auth['dmarc'] === 'pass' ? 'text-success' : 'text-danger' ?>"><?= htmlspecialchars($auth['dmarc'] ?? 'none') ?></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Threat Indicators Found -->
                        <?php if (!empty($analysis['threat_indicators'])): ?>
                            <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-octagon-fill me-1"></i> Detected Threat Indicators (IOCs)</h6>
                            <ul class="list-group list-group-flush small mb-4 border rounded">
                                <?php foreach ($analysis['threat_indicators'] as $ioc): ?>
                                    <li class="list-group-item d-flex align-items-center justify-content-between py-2">
                                        <span><span class="badge bg-secondary-subtle text-dark me-2"><?= htmlspecialchars($ioc['type']) ?></span> <?= htmlspecialchars($ioc['value']) ?></span>
                                        <span class="badge badge-risk-<?= strtolower($ioc['severity']) ?>"><?= htmlspecialchars($ioc['severity']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <!-- Delivery Route Hops Reconstruction -->
                        <?php if (!empty($hops)): ?>
                            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-diagram-3-fill me-1"></i> Delivery Route Reconstruction (Received Hops)</h6>
                            <div class="p-3 rounded border mb-4 small" style="background-color: var(--cgs-bg);">
                                <?php foreach ($hops as $h): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-dot"></div>
                                        <strong class="d-block text-primary">Hop #<?= $h['hop_number'] ?> <?= $h['relay_ip'] ? "[IP: {$h['relay_ip']}]" : "" ?></strong>
                                        <span class="text-muted font-monospace" style="font-size: 0.75rem; word-break: break-all;"><?= htmlspecialchars($h['raw_hop']) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- MITRE ATT&CK Mapping (if detected by ThreatTrace) -->
                        <?php if (!empty($result['mitre'])): ?>
                            <h6 class="fw-bold text-danger mb-2"><i class="bi bi-diagram-2 me-1"></i> MITRE ATT&CK® Techniques Mapped</h6>
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <?php foreach ($result['mitre'] as $mItem): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-1 px-2 font-monospace" style="font-size: 0.75rem;">
                                        <strong><?= htmlspecialchars($mItem[0]) ?></strong>: <?= htmlspecialchars($mItem[1]) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <!-- File Integrity Hashes -->
                        <?php if (!empty($fileInfo['hashes'])): ?>
                            <div class="p-3 rounded bg-light-subtle border small mb-4">
                                <span class="d-block fw-bold text-muted mb-1" style="font-size: 0.72rem;">CRYPTOGRAPHIC INTEGRITY (SHA-256):</span>
                                <span class="font-monospace text-primary text-break" id="analyzed-sha256"><?= htmlspecialchars($fileInfo['hashes']['sha256']) ?></span>
                                <button class="btn btn-link btn-sm p-0 ms-2 btn-copy" data-target="analyzed-sha256"><i class="bi bi-copy"></i></button>
                            </div>
                        <?php endif; ?>

                        <!-- Action Recommendations -->
                        <?php if (!empty($analysis['recommendation'])): ?>
                            <div class="p-3 rounded-3 mb-4" style="background-color: var(--cgs-bg); border-left: 4px solid var(--cgs-accent);">
                                <h6 class="fw-bold text-accent mb-2"><i class="bi bi-shield-check me-1"></i> Recommended Safety Actions</h6>
                                <ul class="mb-0 small ps-3">
                                    <?php foreach ($analysis['recommendation'] as $rec): ?>
                                        <li class="mb-1"><?= htmlspecialchars($rec) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Case Transfer CTA -->
                        <div class="p-3 border rounded text-center">
                            <span class="d-block small text-muted mb-2">Need to preserve this analysis for official complaint or forensic tracking?</span>
                            <a href="/anveshan" class="btn btn-sm btn-cgs-primary">
                                <i class="bi bi-folder-plus me-1"></i> Create Case in ANVESHAN
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="cgs-card p-5 text-center text-muted">
                        <i class="bi bi-envelope-open display-4 text-muted mb-3 d-block opacity-50"></i>
                        <h5>No Email Analyzed Yet</h5>
                        <p class="small">Upload an <code>.eml</code> file or paste message headers on the left to view technical dissection, SPF/DKIM validation, and threat indicators.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
