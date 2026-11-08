<?php
$pageTitle = "Cybersecurity Certification Hub | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-award-fill text-warning me-2"></i> Cybersecurity Certification & Learning Hub</h3>
                <span class="text-muted small">Curated directory of recognized Indian (ISEA, NIELIT, C-DAC) and International (Cisco, Google, CompTIA, IBM) certifications.</span>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="cgs-card p-3 mb-4">
            <form action="/certifications" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <label class="small fw-semibold text-muted mb-1">Difficulty Level</label>
                    <select name="level" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Levels</option>
                        <option value="Beginner" <?= ($level === 'Beginner') ? 'selected' : '' ?>>Beginner</option>
                        <option value="Intermediate" <?= ($level === 'Intermediate') ? 'selected' : '' ?>>Intermediate</option>
                        <option value="Advanced" <?= ($level === 'Advanced') ? 'selected' : '' ?>>Advanced</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-semibold text-muted mb-1">Cost Filter</label>
                    <select name="cost" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Costs</option>
                        <option value="free" <?= ($cost === 'free') ? 'selected' : '' ?>>Free / Financial Aid</option>
                        <option value="paid" <?= ($cost === 'paid') ? 'selected' : '' ?>>Paid / Commercial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-semibold text-muted mb-1">Provider Origin</label>
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Providers</option>
                        <option value="india" <?= ($providerType === 'india') ? 'selected' : '' ?>>Government / Indian</option>
                        <option value="international" <?= ($providerType === 'international') ? 'selected' : '' ?>>International</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-semibold text-muted mb-1">Search Courses</label>
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Search title or provider..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>
            </form>
        </div>

        <!-- Course Cards Grid -->
        <div class="row g-3">
            <?php if (empty($courses)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No courses found matching your selected filters.</p>
                </div>
            <?php else: ?>
                <?php foreach ($courses as $c): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="cgs-card cgs-card-hover mb-0 h-100 p-4 border d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.7rem;"><?= htmlspecialchars($c['country']) ?></span>
                                <span class="badge bg-primary-subtle text-primary" style="font-size: 0.7rem;"><?= htmlspecialchars($c['skill_level']) ?></span>
                            </div>

                            <h5 class="fw-bold mb-1"><?= htmlspecialchars($c['title']) ?></h5>
                            <span class="small text-muted d-block mb-3"><?= htmlspecialchars($c['provider_name']) ?></span>

                            <div class="d-flex flex-column gap-1 small mb-4 flex-grow-1" style="font-size: 0.8rem;">
                                <div><i class="bi bi-clock me-1 text-muted"></i> <strong>Duration:</strong> <?= htmlspecialchars($c['duration']) ?></div>
                                <div><i class="bi bi-tag me-1 text-muted"></i> <strong>Fee:</strong> <span class="badge bg-success-subtle text-success"><?= htmlspecialchars($c['cost_information']) ?></span></div>
                                <?php if (!empty($c['prerequisites']) && $c['prerequisites'] !== 'None'): ?>
                                    <div><i class="bi bi-info-circle me-1 text-muted"></i> <strong>Prerequisites:</strong> <?= htmlspecialchars($c['prerequisites']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="pt-3 border-top mt-auto">
                                <a href="<?= htmlspecialchars($c['official_url']) ?>" target="_blank" class="btn btn-sm btn-cgs-primary w-100">
                                    Official Enrollment Page <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="p-3 rounded bg-light-subtle border small text-muted mt-4">
            <strong>Disclaimer:</strong> Cyber Garud Samhita acts as an informational directory and does not charge fees or independently issue credentials on behalf of external universities or vendors. Verify current fees and schedules directly on provider portals.
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
