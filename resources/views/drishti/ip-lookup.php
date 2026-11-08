<?php
$pageTitle = "IP Intelligence & Geolocation | DRISHTI";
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
                <li class="breadcrumb-item active">IP Intelligence</li>
            </ol>
        </nav>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="cgs-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt-fill text-secondary me-2"></i> IP Intelligence Lookup</h5>
                    <p class="small text-muted mb-4">
                        Extract network routing details, Autonomous System Number (ASN), and approximate ISP regional infrastructure.
                    </p>

                    <form action="/drishti/ip" method="POST">
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-hdd-network"></i></span>
                            <input type="text" name="ip_address" class="form-control" placeholder="e.g. 103.27.8.42" required value="<?= htmlspecialchars($_POST['ip_address'] ?? '') ?>">
                            <button type="submit" class="btn btn-cgs-primary px-4"><i class="bi bi-search me-1"></i> Lookup IP</button>
                        </div>
                    </form>
                </div>

                <?php if ($result): ?>
                    <div class="cgs-card p-4 border-2" style="border-top: 4px solid var(--cgs-secondary);">
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <div>
                                <span class="badge bg-secondary-subtle text-secondary font-monospace"><?= htmlspecialchars($result['risk_status']) ?></span>
                                <h4 class="fw-bold font-monospace mb-0 mt-1"><?= htmlspecialchars($result['ip']) ?></h4>
                            </div>
                            <span class="badge bg-primary text-uppercase"><?= htmlspecialchars($result['country']) ?></span>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">Approximate Region:</span>
                                    <strong><?= htmlspecialchars($result['region']) ?> (<?= htmlspecialchars($result['city']) ?>)</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">ISP & Network Operator:</span>
                                    <strong><?= htmlspecialchars($result['isp']) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">Autonomous System (ASN):</span>
                                    <strong class="font-monospace"><?= htmlspecialchars($result['asn']) ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">Approximate Coordinates:</span>
                                    <span class="font-monospace"><?= $result['latitude'] ?>, <?= $result['longitude'] ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Important Disclaimer Notice -->
                        <div class="p-3 rounded bg-warning-subtle border border-warning small text-dark">
                            <strong><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Technical Limitation & Legal Caveat:</strong>
                            <p class="mb-0 mt-1" style="font-size: 0.8rem;">
                                <?= htmlspecialchars($result['disclaimer']) ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
