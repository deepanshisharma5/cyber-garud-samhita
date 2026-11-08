<?php
$pageTitle = htmlspecialchars($case['title']) . " | Forensic Case";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/anveshan">ANVESHAN</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($case['public_id']) ?></li>
            </ol>
        </nav>

        <!-- Case Top Bar -->
        <div class="cgs-card p-4 mb-4 border-2" style="border-top: 4px solid var(--cgs-primary);">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div>
                    <span class="badge bg-secondary-subtle text-secondary font-monospace"><?= htmlspecialchars($case['public_id']) ?></span>
                    <h3 class="fw-bold mb-1 mt-1"><?= htmlspecialchars($case['title']) ?></h3>
                    <span class="text-muted small">Investigation Type: <strong class="text-capitalize text-primary"><?= htmlspecialchars($case['investigation_type']) ?></strong> • Status: <span class="badge bg-success"><?= htmlspecialchars($case['status']) ?></span></span>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <button type="button" class="btn btn-sm btn-cgs-primary" data-bs-toggle="modal" data-bs-target="#uploadEvidenceModal">
                        <i class="bi bi-upload me-1"></i> Add Evidence
                    </button>
                    <form action="/anveshan/case/<?= $case['id'] ?>/report" method="POST" class="d-inline">
                        <button type="submit" class="btn btn-sm btn-cgs-accent">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Generate Forensic Report
                        </button>
                    </form>
                </div>
            </div>
            <?php if (!empty($case['description'])): ?>
                <p class="small text-muted mb-0"><?= htmlspecialchars($case['description']) ?></p>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <!-- Left Column: Evidence List -->
            <div class="col-lg-7">
                <div class="cgs-card p-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-lock-fill text-primary me-2"></i> Preserved Digital Evidence Objects</h6>
                        <span class="small text-muted"><?= count($evidence) ?> items</span>
                    </div>

                    <?php if (empty($evidence)): ?>
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-cloud-arrow-up display-6 d-block mb-2 opacity-50"></i>
                            No evidence files uploaded to this case yet. Click "Add Evidence" to upload .eml, screenshots, or logs.
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($evidence as $ev): ?>
                                <div class="p-3 rounded border" style="background-color: var(--cgs-bg);">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-binary-fill text-primary fs-4"></i>
                                            <div>
                                                <strong class="d-block small"><?= htmlspecialchars($ev['original_filename']) ?></strong>
                                                <span class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($ev['evidence_public_id']) ?> • <?= round($ev['size_bytes'] / 1024, 1) ?> KB • <?= htmlspecialchars($ev['mime_detected']) ?></span>
                                            </div>
                                        </div>
                                        <div id="verify-status-<?= $ev['id'] ?>">
                                            <span class="badge bg-success-subtle text-success"><i class="bi bi-shield-check"></i> SHA-256 Verified</span>
                                        </div>
                                    </div>

                                    <!-- SHA-256 Digest Box -->
                                    <div class="p-2 rounded bg-light-subtle border small mb-2 font-monospace" style="font-size: 0.73rem; word-break: break-all;">
                                        <span class="text-muted d-block" style="font-size: 0.68rem;">SHA-256 CRYPTOGRAPHIC HASH:</span>
                                        <span id="hash-<?= $ev['id'] ?>"><?= htmlspecialchars($ev['sha256_hash'] ?? 'N/A') ?></span>
                                        <button class="btn btn-link btn-sm p-0 ms-2 btn-copy" data-target="hash-<?= $ev['id'] ?>"><i class="bi bi-copy"></i></button>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center small">
                                        <span class="text-muted" style="font-size: 0.72rem;">Acquired: <?= date('d M Y, H:i:s', strtotime($ev['acquired_at'])) ?></span>
                                        <button class="btn btn-sm btn-outline-primary py-0 px-2 btn-verify-hash" data-evidence-id="<?= $ev['id'] ?>" style="font-size: 0.75rem;">
                                            <i class="bi bi-arrow-repeat me-1"></i> Verify Hash Integrity
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Generated Reports -->
                <?php if (!empty($reports)): ?>
                    <div class="cgs-card p-4">
                        <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-file-earmark-check-fill text-success me-2"></i> Generated Forensic Reports</h6>
                        <div class="list-group list-group-flush small">
                            <?php foreach ($reports as $rep): ?>
                                <div class="list-group-item bg-transparent px-0 py-2 d-flex align-items-center justify-content-between">
                                    <div>
                                        <strong class="d-block"><?= htmlspecialchars($rep['title']) ?></strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Generated: <?= date('d M Y, H:i', strtotime($rep['created_at'])) ?> • SHA-256: <code><?= substr($rep['sha256'], 0, 16) ?>...</code></span>
                                    </div>
                                    <a href="/anveshan/report/<?= $rep['id'] ?>" class="btn btn-sm btn-cgs-outline py-1 px-3">
                                        <i class="bi bi-eye"></i> View Report
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Chain of Custody & Timeline -->
            <div class="col-lg-5">
                <div class="cgs-card p-4 mb-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-link-45deg text-success me-2"></i> Append-Only Chain of Custody Log</h6>
                    <p class="text-muted small mb-3" style="font-size: 0.75rem;">
                        Documenting handler, action, reason, and cryptographic state according to Section 61–63 of Bharatiya Sakshya Adhiniyam, 2023.
                    </p>

                    <?php if (empty($custody)): ?>
                        <p class="text-muted small text-center py-3 mb-0">No custody events recorded yet.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2 small">
                            <?php foreach ($custody as $coc): ?>
                                <div class="p-2 rounded border" style="background-color: var(--cgs-bg);">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-secondary-subtle text-dark text-uppercase" style="font-size: 0.68rem;"><?= htmlspecialchars($coc['action']) ?></span>
                                        <span class="text-muted" style="font-size: 0.7rem;"><?= date('d M, H:i', strtotime($coc['occurred_at'])) ?></span>
                                    </div>
                                    <strong class="d-block text-primary" style="font-size: 0.8rem;"><?= htmlspecialchars($coc['reason'] ?? 'Standard evidence operation') ?></strong>
                                    <span class="text-muted d-block" style="font-size: 0.72rem;">Handler: <?= htmlspecialchars($coc['handler_name'] ?: 'System Lead') ?></span>
                                    <span class="font-monospace text-muted d-block mt-1" style="font-size: 0.65rem;">Event Digest: <?= substr($coc['event_hash'], 0, 24) ?>...</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Timeline Events -->
                <div class="cgs-card p-4">
                    <h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-clock-history text-primary me-2"></i> Case Timeline</h6>
                    <div class="ps-2">
                        <?php foreach ($timeline as $tl): ?>
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <strong class="small d-block text-capitalize"><?= str_replace('_', ' ', $tl['event_type']) ?></strong>
                                <span class="text-muted small" style="font-size: 0.72rem;"><?= date('d M Y, H:i:s', strtotime($tl['occurred_at'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal: Upload Evidence -->
<div class="modal fade" id="uploadEvidenceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content cgs-card p-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-up text-primary me-2"></i> Register Digital Evidence</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/anveshan/case/<?= $case['id'] ?>/evidence/upload" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Select Evidence File (.eml, .png, .jpg, .txt, .pdf)</label>
                        <input type="file" name="evidence_file" class="form-control form-control-sm" required>
                        <span class="form-text small" style="font-size: 0.72rem;">Original file is preserved immutably. Working copies are created for inspection.</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Acquisition Notes / Source Description</label>
                        <textarea name="source_description" rows="3" class="form-control form-control-sm" placeholder="e.g. Exported phishing email received by victim on 03 Nov 2026..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-cgs-primary"><i class="bi bi-shield-check me-1"></i> Register & Calculate SHA-256</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
