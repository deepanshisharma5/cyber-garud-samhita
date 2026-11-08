<?php
$pageTitle = "State-wise Cyber Cell Directory | RAKSHA";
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
                <li class="breadcrumb-item active">State Cyber Cell Directory</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-geo-alt-fill text-danger me-2"></i> State & District Cyber Cell Directory</h3>
                <span class="text-muted small">Verified official contact numbers, addresses, and portals for Indian Cyber Crime Police Stations.</span>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="cgs-card p-3 mb-4">
            <form action="/raksha/state-directory" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <label class="small fw-semibold text-muted mb-1">Filter by State / UT</label>
                    <select name="state_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="0">All States</option>
                        <?php foreach ($states as $st): ?>
                            <option value="<?= $st['id'] ?>" <?= ($selectedState === $st['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st['state_name']) ?> (<?= htmlspecialchars($st['state_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="small fw-semibold text-muted mb-1">Search District / Unit (e.g. Agra, Noida)</label>
                    <input type="text" name="district" class="form-control form-control-sm" placeholder="Search by district name..." value="<?= htmlspecialchars($_GET['district'] ?? '') ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-cgs-primary w-100 mt-md-4">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Cells List -->
        <div class="row g-3">
            <?php if (empty($cells)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No cyber cells found for the selected state and district criteria.</p>
                </div>
            <?php else: ?>
                <?php foreach ($cells as $cl): ?>
                    <div class="col-md-6">
                        <div class="cgs-card mb-0 h-100 p-4 border-start border-4 border-primary">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($cl['state_name']) ?> • <?= htmlspecialchars($cl['district']) ?></span>
                                <span class="badge bg-success-subtle text-success small"><i class="bi bi-check-circle-fill me-1"></i> Verified</span>
                            </div>
                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($cl['name']) ?></h5>
                            <span class="d-block small text-muted mb-3"><?= htmlspecialchars($cl['department']) ?></span>

                            <div class="d-flex flex-column gap-2 small mb-3">
                                <div><i class="bi bi-geo-alt text-danger me-2"></i> <strong>Address:</strong> <?= htmlspecialchars($cl['address']) ?></div>
                                <div><i class="bi bi-telephone-fill text-success me-2"></i> <strong>Helpline / Contact:</strong> <span class="fw-bold font-monospace"><?= htmlspecialchars($cl['contact_number']) ?></span></div>
                                <?php if (!empty($cl['email'])): ?>
                                    <div><i class="bi bi-envelope text-primary me-2"></i> <strong>Official Email:</strong> <code><?= htmlspecialchars($cl['email']) ?></code></div>
                                <?php endif; ?>
                            </div>

                            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="text-muted" style="font-size: 0.72rem;">Last verified: <?= date('d M Y', strtotime($cl['last_verified_at'])) ?></span>
                                <a href="<?= htmlspecialchars($cl['official_website']) ?>" target="_blank" class="btn btn-sm btn-cgs-outline py-1 px-3">
                                    Official Portal <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
