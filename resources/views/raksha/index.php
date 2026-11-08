<?php
$pageTitle = "RAKSHA India Cyber Help Desk | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Emergency Hotline Top Banner -->
        <div class="p-4 rounded-4 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #DC2626 0%, #991B1B 100%);">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <span class="badge bg-white text-danger fw-bold text-uppercase mb-2">Emergency Financial Cyber Fraud</span>
                    <h2 class="fw-bold mb-1"><i class="bi bi-telephone-fill me-2"></i> Dial 1930 Immediately</h2>
                    <p class="mb-0 opacity-90 small">
                        If money has been fraudulently debited from your bank account or UPI, call the 24x7 Citizen Financial Cyber Fraud Helpline within the <strong>Golden Hour</strong> to freeze transactions across intermediary payment banks.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="/raksha/helpline-1930" class="btn btn-light text-danger fw-bold shadow-sm">
                        <i class="bi bi-info-circle-fill me-1"></i> How 1930 Works
                    </a>
                    <a href="https://cybercrime.gov.in" target="_blank" class="btn btn-outline-light ms-2">
                        cybercrime.gov.in <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-shield-check text-danger me-2"></i> RAKSHA – India Cyber Help Desk</h3>
                <span class="text-muted small">रक्षा (Protection) • Official response protocols, national cyber helplines, and state-wise cyber police directory.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="/raksha/state-directory" class="btn btn-sm btn-cgs-outline"><i class="bi bi-geo-alt-fill me-1"></i> State Cyber Cell Directory</a>
            </div>
        </div>

        <!-- Incident Categories Grid -->
        <h5 class="fw-bold mb-3"><i class="bi bi-shield-slash text-primary me-2"></i> Select Incident Type For Immediate Guidance</h5>
        <div class="row g-3 mb-5">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="cgs-card cgs-card-hover h-100 p-3 pillar-card pillar-raksha d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge badge-risk-<?= $cat['severity'] === 'critical' ? 'critical' : 'high' ?>" style="font-size: 0.68rem;">
                                <?= ucfirst($cat['severity']) ?>
                            </span>
                            <i class="bi bi-shield-exclamation text-danger"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($cat['name']) ?></h6>
                        <p class="small text-muted mb-3 flex-grow-1" style="font-size: 0.78rem;"><?= htmlspecialchars(substr($cat['description'], 0, 85)) ?>...</p>
                        <a href="/raksha/category/<?= $cat['slug'] ?>" class="btn btn-sm btn-cgs-outline w-100 mt-auto">
                            View Action Steps <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Official National Resources Directory -->
        <h5 class="fw-bold mb-3"><i class="bi bi-building-check text-success me-2"></i> Official Government Cybercrime Authorities</h5>
        <div class="row g-3">
            <?php foreach ($govResources as $gr): ?>
                <div class="col-md-6">
                    <div class="cgs-card mb-0 h-100 p-3 border">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-success-subtle text-success fw-bold"><i class="bi bi-patch-check-fill me-1"></i> Official Portal</span>
                            <span class="small text-muted font-monospace" style="font-size: 0.72rem;"><?= htmlspecialchars($gr['source_name']) ?></span>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($gr['title']) ?></h6>
                        <p class="small text-muted mb-3" style="font-size: 0.8rem;"><?= htmlspecialchars($gr['description']) ?></p>
                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                            <?php if (!empty($gr['helpline_number'])): ?>
                                <span class="small fw-bold text-danger"><i class="bi bi-telephone-fill me-1"></i> <?= htmlspecialchars($gr['helpline_number']) ?></span>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            <a href="<?= htmlspecialchars($gr['official_url']) ?>" target="_blank" class="btn btn-sm btn-cgs-outline py-1 px-3">
                                Visit Official Portal <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
