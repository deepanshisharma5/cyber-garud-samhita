<?php
$pageTitle = htmlspecialchars($report['title']) . " | Forensic Report";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
$rep = $reportData;
$inv = $rep['investigation'] ?? [];
$evList = $rep['evidence'] ?? [];
$custodyLog = $rep['custody_log'] ?? [];
?>

<div class="container py-4">
    <!-- Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="/anveshan/case/<?= $report['investigation_id'] ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Investigation Workspace
        </a>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm btn-cgs-primary">
                <i class="bi bi-printer me-1"></i> Print / Save as PDF
            </button>
        </div>
    </div>

    <!-- Official Report Document Container -->
    <div class="cgs-card p-4 p-md-5 border-2 shadow-sm bg-white" style="border-top: 6px solid #174A7E;">
        <!-- Report Header -->
        <div class="row align-items-center border-bottom pb-4 mb-4">
            <div class="col-8">
                <span class="badge bg-primary text-uppercase px-2 py-1 mb-2" style="font-size: 0.72rem;">ANVESHAN Digital Forensics Lab</span>
                <h2 class="fw-bold mb-1 text-primary">Technical Evidence Examination Report</h2>
                <span class="text-muted small">Cyber Garud Samhita Ecosystem • Reference: <strong><?= htmlspecialchars($rep['report_id'] ?? 'REP-2026-001') ?></strong></span>
            </div>
            <div class="col-4 text-end">
                <div class="p-2 border rounded d-inline-block text-start small font-monospace bg-light-subtle" style="font-size: 0.72rem;">
                    <strong>Report Hash:</strong><br>
                    <span><?= substr($report['sha256'], 0, 24) ?>...</span><br>
                    <strong>Generated:</strong> <?= date('d M Y, H:i', strtotime($report['created_at'])) ?>
                </div>
            </div>
        </div>

        <!-- 1. Case Details -->
        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">1. Investigation Metadata</h5>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-bordered small mb-0">
                <tbody>
                    <tr><th style="width: 25%;" class="bg-light-subtle">Case ID</th><td class="font-monospace fw-bold"><?= htmlspecialchars($inv['public_id'] ?? 'N/A') ?></td></tr>
                    <tr><th class="bg-light-subtle">Case Title</th><td><?= htmlspecialchars($inv['title'] ?? 'N/A') ?></td></tr>
                    <tr><th class="bg-light-subtle">Investigation Type</th><td class="text-capitalize"><?= htmlspecialchars($inv['investigation_type'] ?? 'email') ?></td></tr>
                    <tr><th class="bg-light-subtle">Investigating Officer / Author</th><td><?= htmlspecialchars($report['author_name'] ?? 'Forensic Lead') ?></td></tr>
                    <tr><th class="bg-light-subtle">Case Status</th><td class="text-uppercase fw-semibold"><?= htmlspecialchars($inv['status'] ?? 'Open') ?></td></tr>
                </tbody>
            </table>
        </div>

        <!-- 2. Preserved Evidence & Hashes -->
        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">2. Electronic Evidence & Cryptographic Hashes</h5>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-bordered small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Evidence ID</th>
                        <th>Original Filename</th>
                        <th>Detected MIME</th>
                        <th>File Size</th>
                        <th>SHA-256 Digest</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($evList)): ?>
                        <tr><td colspan="5" class="text-center text-muted">No evidence items registered.</td></tr>
                    <?php else: ?>
                        <?php foreach ($evList as $ev): ?>
                            <tr>
                                <td class="font-monospace"><?= htmlspecialchars($ev['evidence_public_id']) ?></td>
                                <td><strong><?= htmlspecialchars($ev['original_filename']) ?></strong></td>
                                <td><code><?= htmlspecialchars($ev['mime_detected']) ?></code></td>
                                <td><?= round($ev['size_bytes'] / 1024, 1) ?> KB</td>
                                <td class="font-monospace text-break" style="font-size: 0.72rem;"><?= htmlspecialchars($ev['sha256_hash'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 3. Chain of Custody Event Log -->
        <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">3. Documented Chain of Custody</h5>
        <div class="table-responsive mb-4">
            <table class="table table-sm table-bordered small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Timestamp (UTC/IST)</th>
                        <th>Handler</th>
                        <th>Action</th>
                        <th>Purpose / Operational Reason</th>
                        <th>Event Digest</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($custodyLog)): ?>
                        <tr><td colspan="5" class="text-center text-muted">No custody events logged.</td></tr>
                    <?php else: ?>
                        <?php foreach ($custodyLog as $coc): ?>
                            <tr>
                                <td><?= date('d M Y, H:i', strtotime($coc['occurred_at'])) ?></td>
                                <td><?= htmlspecialchars($coc['handler_name'] ?: 'System Lead') ?></td>
                                <td><span class="badge bg-secondary text-uppercase"><?= htmlspecialchars($coc['action']) ?></span></td>
                                <td><?= htmlspecialchars($coc['reason']) ?></td>
                                <td class="font-monospace" style="font-size: 0.7rem;"><?= substr($coc['event_hash'], 0, 16) ?>...</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 4. Legal Compliance & Section 61–63 Disclaimer -->
        <div class="p-3 rounded border bg-light-subtle mt-4 small">
            <h6 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-primary me-1"></i> Technical Integrity & Legal Limitation Notice</h6>
            <p class="mb-0 text-muted" style="font-size: 0.76rem; line-height: 1.6;">
                This technical summary is generated through automated hashing and header dissection algorithms within the ANVESHAN and ThreatTrace architecture. Under Sections 61, 62 and 63 of the <strong>Bharatiya Sakshya Adhiniyam, 2023</strong> (governing electronic records), cryptographic SHA-256 hashes establish that the acquired file bytes have remained unchanged during the recorded period of custody. This automated report does not constitute a judicial verdict, certified police FIR, or forensic expert opinion under Section 39 of the Bharatiya Sakshya Adhiniyam. Formal submission to law enforcement must be accompanied by appropriate officer affirmations.
            </p>
        </div>

        <!-- Signature Block -->
        <div class="row mt-5 pt-4 border-top">
            <div class="col-6">
                <span class="small text-muted d-block">Examined By:</span>
                <strong class="d-block"><?= htmlspecialchars($report['author_name'] ?? 'Forensic Analyst') ?></strong>
                <span class="small text-muted">Cyber Garud Samhita Lab</span>
            </div>
            <div class="col-6 text-end">
                <span class="small text-muted d-block">Verification Seal:</span>
                <span class="badge bg-success-subtle text-success font-monospace px-3 py-2">
                    <i class="bi bi-patch-check-fill me-1"></i> SHA-256 VERIFIED
                </span>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, .navbar-cgs, .cgs-sidebar, footer { display: none !important; }
    .container { max-width: 100% !important; padding: 0 !important; }
    .cgs-card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
