<?php
$pageTitle = "GYAAN Academy | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-book-half text-primary me-2"></i> GYAAN – Cybersecurity Academy</h3>
                <span class="text-muted small">ज्ञान (Knowledge) • Structured cybersecurity lessons, educational videos, and assessments.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="/gyaan" class="btn btn-sm <?= ($selectedLevel === 0) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">All Levels</a>
                <a href="/gyaan?level=1" class="btn btn-sm <?= ($selectedLevel === 1) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">Level 1: Fundamentals</a>
                <a href="/gyaan?level=2" class="btn btn-sm <?= ($selectedLevel === 2) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">Level 2: Common Threats</a>
                <a href="/gyaan?level=3" class="btn btn-sm <?= ($selectedLevel === 3) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">Level 3: Advanced</a>
                <a href="/gyaan?level=4" class="btn btn-sm <?= ($selectedLevel === 4) ? 'btn-cgs-primary' : 'btn-outline-secondary' ?>">Level 4: Special Tracks</a>
            </div>
        </div>

        <!-- Four Levels Overview Cards -->
        <div class="row g-3 mb-4">
            <?php foreach ($modules as $mod): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="cgs-card mb-0 h-100 p-3 pillar-card pillar-gyaan">
                        <span class="badge bg-primary-subtle text-primary mb-1">Level <?= $mod['level'] ?></span>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($mod['title']) ?></h6>
                        <p class="text-muted small mb-2" style="font-size: 0.78rem;"><?= htmlspecialchars(substr($mod['description'], 0, 85)) ?>...</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="small text-muted" style="font-size: 0.72rem;"><i class="bi bi-layers me-1"></i> <?= $mod['lesson_count'] ?> lessons</span>
                            <a href="/gyaan?level=<?= $mod['level'] ?>" class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold">View &rarr;</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Lessons Grid -->
        <h5 class="fw-bold mb-3"><i class="bi bi-journal-check text-success me-2"></i> Available Learning Modules</h5>
        <div class="row g-3">
            <?php if (empty($lessons)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No lessons found matching your selected criteria.</p>
                </div>
            <?php else: ?>
                <?php foreach ($lessons as $l): ?>
                    <div class="col-md-6">
                        <div class="cgs-card cgs-card-hover mb-0 h-100 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-primary-subtle text-primary" style="font-size: 0.72rem;">Level <?= $l['module_level'] ?> • <?= htmlspecialchars($l['module_title']) ?></span>
                                <?php if ($l['user_status'] === 'completed'): ?>
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle-fill"></i> Completed</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary"><i class="bi bi-circle"></i> Incomplete</span>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($l['title']) ?></h5>
                            <p class="small text-muted mb-3 flex-grow-1"><?= htmlspecialchars($l['introduction']) ?></p>
                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                <span class="small text-muted"><i class="bi bi-clock me-1"></i> <?= $l['estimated_duration'] ?> mins reading</span>
                                <a href="/gyaan/lesson/<?= $l['id'] ?>" class="btn btn-sm btn-cgs-primary">
                                    Start Lesson <i class="bi bi-arrow-right ms-1"></i>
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
