<?php
$pageTitle = "Security News & Alerts | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-bell-fill text-danger me-2"></i> Cyber News & Security Alerts</h3>
                <span class="text-muted small">Verified security advisories, vulnerability updates, and banking fraud alerts from CERT-In and I4C.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="/alerts" class="btn btn-sm <?= empty($severity) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">All Alerts</a>
                <a href="/alerts?severity=critical" class="btn btn-sm <?= ($severity === 'critical') ? 'btn-danger' : 'btn-outline-danger' ?>">Critical</a>
                <a href="/alerts?severity=high" class="btn btn-sm <?= ($severity === 'high') ? 'btn-warning text-dark' : 'btn-outline-warning' ?>">High</a>
                <a href="/alerts?severity=medium" class="btn btn-sm <?= ($severity === 'medium') ? 'btn-info text-white' : 'btn-outline-info' ?>">Medium</a>
            </div>
        </div>

        <div class="row g-3">
            <?php if (empty($alerts)): ?>
                <div class="col-12 text-center py-5 text-muted">
                    <p>No active security alerts found for the selected severity level.</p>
                </div>
            <?php else: ?>
                <?php foreach ($alerts as $al): 
                    $sevLower = strtolower($al['severity']);
                ?>
                    <div class="col-12">
                        <div class="cgs-card mb-0 p-4 border-start border-4 <?= ($sevLower === 'critical') ? 'border-danger' : (($sevLower === 'high') ? 'border-warning' : 'border-info') ?>">
                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge badge-risk-<?= $sevLower ?>">
                                        <?= htmlspecialchars($al['severity']) ?>
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.72rem;"><?= htmlspecialchars($al['category']) ?></span>
                                </div>
                                <span class="small text-muted font-monospace">Source: <strong><?= htmlspecialchars($al['source_name']) ?></strong> • Published: <?= date('d M Y, H:i', strtotime($al['published_at'])) ?></span>
                            </div>

                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($al['title']) ?></h5>
                            <p class="text-muted small mb-3" style="line-height: 1.7;"><?= htmlspecialchars($al['body']) ?></p>

                            <div class="pt-2 border-top d-flex justify-content-between align-items-center small">
                                <span class="text-muted" style="font-size: 0.72rem;"><i class="bi bi-shield-check text-success me-1"></i> Admin & Source Verified</span>
                                <?php if (!empty($al['source_url'])): ?>
                                    <a href="<?= htmlspecialchars($al['source_url']) ?>" target="_blank" class="btn btn-sm btn-cgs-outline py-0 px-2" style="font-size: 0.75rem;">
                                        View Original Advisory <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
