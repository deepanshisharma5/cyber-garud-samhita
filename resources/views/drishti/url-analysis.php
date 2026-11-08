<?php
$pageTitle = "Suspicious URL Analyser | DRISHTI";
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
                <li class="breadcrumb-item active">URL Analyser</li>
            </ol>
        </nav>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="cgs-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-link-45deg text-accent me-2"></i> Inspect Suspicious Link (Safe Mode)</h5>
                    <p class="small text-muted mb-4">
                        Perform static syntactic and reputation analysis on website URLs without executing code or exposing your browser to drive-by malware.
                    </p>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger small p-2 mb-3"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="/drishti/url" method="POST">
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-transparent text-muted"><i class="bi bi-globe2"></i></span>
                            <input type="text" name="url" class="form-control" placeholder="https://example-bank-login.xyz/update" required value="<?= htmlspecialchars($_POST['url'] ?? '') ?>">
                            <button type="submit" class="btn btn-cgs-accent px-4"><i class="bi bi-search me-1"></i> Scan Link</button>
                        </div>
                    </form>
                </div>

                <?php if ($result): 
                    $riskLevel = $result['risk_level'] ?? 'Low';
                ?>
                    <div class="cgs-card p-4 border-2" style="border-top: 5px solid <?= $riskLevel === 'Critical' ? '#DC2626' : ($riskLevel === 'High' ? '#D97706' : '#15803D') ?>;">
                        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                            <div>
                                <span class="badge badge-risk-<?= strtolower($riskLevel) ?> mb-1">
                                    <?= htmlspecialchars($riskLevel) ?> Risk (Score: <?= $result['risk_score'] ?? 0 ?>/100)
                                </span>
                                <h5 class="fw-bold font-monospace mb-0 text-break"><?= htmlspecialchars($result['url'] ?? '') ?></h5>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">Domain Host:</span>
                                    <strong class="font-monospace"><?= htmlspecialchars($result['domain'] ?? 'N/A') ?></strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 border rounded small" style="background-color: var(--cgs-bg);">
                                    <span class="text-muted d-block">Protocol:</span>
                                    <strong class="text-uppercase"><?= htmlspecialchars($result['scheme'] ?? 'N/A') ?></strong>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($result['indicators'])): ?>
                            <h6 class="fw-bold text-danger mb-2">Detected Indicators:</h6>
                            <ul class="list-group list-group-flush small mb-4 border rounded">
                                <?php foreach ($result['indicators'] as $ind): ?>
                                    <li class="list-group-item d-flex align-items-center justify-content-between py-2">
                                        <span><span class="badge bg-secondary-subtle text-dark me-2"><?= htmlspecialchars($ind['type']) ?></span> <?= htmlspecialchars($ind['value']) ?></span>
                                        <span class="badge badge-risk-<?= strtolower($ind['severity']) ?>"><?= htmlspecialchars($ind['severity']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <div class="p-3 rounded bg-light-subtle border small">
                            <strong>Recommendation:</strong>
                            <p class="mb-0 text-muted mt-1"><?= htmlspecialchars($result['recommendation'] ?? '') ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
