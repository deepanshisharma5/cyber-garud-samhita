<?php
$pageTitle = htmlspecialchars($category['name']) . " | RAKSHA Help Desk";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/raksha">RAKSHA</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($category['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cgs-card p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge badge-risk-<?= $category['severity'] === 'critical' ? 'critical' : 'high' ?>">
                            <?= strtoupper($category['severity']) ?> PRIORITY RESPONSE
                        </span>
                        <span class="small text-muted"><i class="bi bi-shield-lock me-1"></i> Official Indian Police Redirection</span>
                    </div>

                    <h2 class="fw-bold mb-2"><?= htmlspecialchars($category['name']) ?></h2>
                    <p class="text-muted mb-4 border-bottom pb-3"><?= htmlspecialchars($category['description']) ?></p>

                    <!-- Step by Step Action Checklist -->
                    <h5 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> Mandatory Step-by-Step Response Checklist</h5>
                    <div class="list-group mb-4">
                        <?php 
                        $steps = explode('|', $category['urgency_guidance'] ?? '');
                        foreach ($steps as $idx => $st): 
                        ?>
                            <div class="list-group-item d-flex align-items-start gap-3 p-3">
                                <span class="badge bg-danger rounded-circle p-2 mt-1" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;"><?= $idx + 1 ?></span>
                                <div>
                                    <span class="fw-semibold text-dark"><?= htmlspecialchars(trim($st)) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Redirection Callout -->
                    <div class="p-4 rounded-3 text-center mb-4 border shadow-sm" style="background: linear-gradient(135deg, rgba(220, 38, 38, 0.05) 0%, rgba(23, 74, 126, 0.05) 100%);">
                        <h5 class="fw-bold mb-2">Ready to File an Official Cyber Complaint?</h5>
                        <p class="small text-muted mb-3" style="max-width: 500px; margin: 0 auto;">
                            Cyber Garud Samhita provides technical assistance and guidance. To register your formal police grievance or FIR, navigate directly to the official National Cyber Crime Reporting Portal.
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="https://cybercrime.gov.in" target="_blank" class="btn btn-cgs-primary shadow-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Visit cybercrime.gov.in
                            </a>
                            <a href="/anveshan" class="btn btn-cgs-outline">
                                <i class="bi bi-folder-plus me-1"></i> Preserve Evidence in ANVESHAN
                            </a>
                        </div>
                    </div>

                    <div class="p-3 rounded bg-light-subtle border small text-muted">
                        <strong>Legal Notice:</strong> Complaints registered on cybercrime.gov.in are forwarded directly to the respective State/UT Cyber Police Commissionerates for formal First Information Report (FIR) registration and investigation under the Information Technology Act, 2000 and Bharatiya Nyaya Sanhita (BNS), 2023.
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cgs-card mb-4 border-2 border-danger">
                    <span class="small text-danger fw-bold text-uppercase d-block mb-1">National Emergency</span>
                    <h4 class="fw-bold text-danger mb-2"><i class="bi bi-telephone-fill me-1"></i> Dial 1930</h4>
                    <p class="small text-muted mb-3">Toll-free Citizen Financial Cyber Fraud Helpline available 24/7 across all Indian States and Union Territories.</p>
                    <a href="/raksha/helpline-1930" class="btn btn-sm btn-outline-danger w-100 fw-bold">1930 Guide & Instructions</a>
                </div>

                <div class="cgs-card">
                    <h6 class="fw-bold mb-2"><i class="bi bi-building me-1"></i> Need Local Police Cell?</h6>
                    <p class="small text-muted mb-3">Look up specific addresses and nodal officers for Agra, Lucknow, Delhi, and other districts.</p>
                    <a href="/raksha/state-directory" class="btn btn-sm btn-cgs-outline w-100">Open Cyber Cell Directory</a>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
