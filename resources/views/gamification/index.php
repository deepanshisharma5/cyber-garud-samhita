<?php
$pageTitle = "Quizzes & Gamification | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-trophy-fill text-warning me-2"></i> Cyber Challenges & Achievements</h3>
                <span class="text-muted small">Earn security badges, maintain your learning streak, and generate completion certificates.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="/gamification/certificate" class="btn btn-sm btn-cgs-accent">
                    <i class="bi bi-patch-check-fill me-1"></i> Generate Completion Certificate
                </a>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Total Security Points</span>
                    <h2 class="fw-bold text-primary mb-0"><i class="bi bi-stars text-warning me-1"></i> <?= $totalPoints ?> pts</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Completed Academy Lessons</span>
                    <h2 class="fw-bold text-success mb-0"><i class="bi bi-mortarboard-fill me-1"></i> <?= $completedLessons ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Active Learning Streak</span>
                    <h2 class="fw-bold text-danger mb-0"><i class="bi bi-fire me-1"></i> <?= $streakDays ?> Days</h2>
                </div>
            </div>
        </div>

        <!-- Badges Grid -->
        <h5 class="fw-bold mb-3"><i class="bi bi-award text-primary me-2"></i> Earned & Available Badges</h5>
        <div class="row g-3 mb-4">
            <?php foreach ($allBadges as $b): 
                $isEarned = !empty($b['earned_at']);
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="cgs-card p-4 h-100 border text-center <?= $isEarned ? 'border-primary shadow-sm' : 'opacity-50 bg-light-subtle' ?>">
                        <div class="p-3 rounded-circle d-inline-flex align-items-center justify-content-center mb-3 <?= $isEarned ? 'bg-primary text-white shadow' : 'bg-secondary-subtle text-muted' ?>" style="width: 56px; height: 56px; font-size: 1.5rem;">
                            <i class="bi <?= htmlspecialchars($b['icon']) ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($b['name']) ?></h6>
                        <p class="small text-muted mb-3" style="font-size: 0.78rem;"><?= htmlspecialchars($b['description']) ?></p>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <span class="badge bg-warning-subtle text-dark"><i class="bi bi-gem me-1"></i> <?= $b['points'] ?> pts</span>
                            <?php if ($isEarned): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle-fill"></i> Unlocked</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-muted">Locked</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
