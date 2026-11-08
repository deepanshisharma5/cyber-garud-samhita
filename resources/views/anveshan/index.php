<?php
$pageTitle = "ANVESHAN Digital Forensics | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-cpu-fill text-success me-2"></i> ANVESHAN – Digital Forensics & Case Management</h3>
                <span class="text-muted small">अन्वेषण (Investigation) • Evidence intake, cryptographic SHA-256 integrity, chain of custody logging & forensic reports.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-cgs-primary" data-bs-toggle="modal" data-bs-target="#newCaseModal">
                    <i class="bi bi-plus-circle me-1"></i> Create Investigation
                </button>
            </div>
        </div>

        <!-- Cases Table -->
        <div class="cgs-card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-folder2-open text-primary me-2"></i> Active Forensic Cases</h5>
            <?php if (empty($cases)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-folder-x display-4 mb-3 d-block opacity-50"></i>
                    <h6>No investigations registered yet.</h6>
                    <p class="small">Click "Create Investigation" to begin preserving digital evidence with cryptographic chain of custody.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Public Case ID</th>
                                <th>Case Title</th>
                                <th>Type</th>
                                <th>Evidence Items</th>
                                <th>Reports</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cases as $c): ?>
                                <tr>
                                    <td class="font-monospace fw-bold text-primary"><?= htmlspecialchars($c['public_id']) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($c['title']) ?></strong>
                                        <?php if (!empty($c['description'])): ?>
                                            <span class="d-block text-muted text-truncate" style="max-width: 280px; font-size: 0.75rem;"><?= htmlspecialchars($c['description']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-secondary-subtle text-dark text-capitalize"><?= htmlspecialchars($c['investigation_type']) ?></span></td>
                                    <td><span class="badge bg-info-subtle text-info"><i class="bi bi-file-earmark-lock me-1"></i> <?= $c['evidence_count'] ?></span></td>
                                    <td><span class="badge bg-success-subtle text-success"><i class="bi bi-file-earmark-pdf me-1"></i> <?= $c['report_count'] ?></span></td>
                                    <td><span class="badge bg-success text-capitalize"><?= htmlspecialchars($c['status']) ?></span></td>
                                    <td class="text-muted"><?= date('d M Y, H:i', strtotime($c['created_at'])) ?></td>
                                    <td class="text-end">
                                        <a href="/anveshan/case/<?= $c['id'] ?>" class="btn btn-sm btn-cgs-outline py-1 px-3">
                                            Open Workspace <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Modal: New Case -->
<div class="modal fade" id="newCaseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content cgs-card p-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-folder-plus text-primary me-2"></i> Create New Investigation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/anveshan/case/create" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Case Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Suspicious SBI Net Banking Suspension Email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Investigation Type</label>
                        <select name="investigation_type" class="form-select">
                            <option value="email">Email Threat & Phishing (.eml)</option>
                            <option value="financial_fraud">UPI / Online Financial Fraud</option>
                            <option value="harassment">Cyberstalking / Social Media Harassment</option>
                            <option value="malware">Malware / APK / File Triage</option>
                            <option value="general">General Digital Investigation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Case Summary / Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Describe the incident, victim statements, or initial observations..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-cgs-primary"><i class="bi bi-check-circle me-1"></i> Initialize Case</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
