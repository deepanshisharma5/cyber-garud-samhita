<?php
$pageTitle = "User Dashboard | Cyber Garud Samhita";
require __DIR__ . '/layouts/header.php';
require __DIR__ . '/layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Top Welcome Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars($user['name']) ?>!</h3>
                <span class="text-muted small">Your Cyber Garud Security Dashboard • Role: <strong class="text-capitalize text-primary"><?= htmlspecialchars($user['role']) ?></strong></span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <a href="/gyaan" class="btn btn-sm btn-cgs-primary"><i class="bi bi-play-circle me-1"></i> Continue Learning</a>
                <a href="/anveshan" class="btn btn-sm btn-cgs-outline"><i class="bi bi-plus-circle me-1"></i> New Case</a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card mb-0 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold">Learning Progress</span>
                        <div class="p-2 rounded bg-primary-subtle text-primary"><i class="bi bi-mortarboard-fill"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $progressPct ?>%</h3>
                    <div class="progress mb-2" style="height: 6px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $progressPct ?>%;"></div>
                    </div>
                    <span class="text-muted small" style="font-size: 0.78rem;"><?= $completedLessons ?> of <?= $totalLessons ?> lessons completed</span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card mb-0 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold">Quizzes & Assessment</span>
                        <div class="p-2 rounded bg-info-subtle text-info"><i class="bi bi-patch-question-fill"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $qStats['total'] ?></h3>
                    <span class="text-muted small" style="font-size: 0.78rem;">Average score: <strong><?= round($qStats['avg_score'], 1) ?>%</strong></span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card mb-0 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold">Active Cases</span>
                        <div class="p-2 rounded bg-success-subtle text-success"><i class="bi bi-folder2-open"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $activeCases ?></h3>
                    <span class="text-muted small" style="font-size: 0.78rem;">ANVESHAN digital evidence cases</span>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card mb-0 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-semibold">Security Badges</span>
                        <div class="p-2 rounded bg-warning-subtle text-warning"><i class="bi bi-trophy-fill"></i></div>
                    </div>
                    <h3 class="fw-bold mb-1"><?= $badges ?></h3>
                    <span class="text-muted small" style="font-size: 0.78rem;"><a href="/gamification" class="text-decoration-none">View earned badges &rarr;</a></span>
                </div>
            </div>
        </div>

        <!-- Quick Access to Four Pillars -->
        <h5 class="fw-bold mb-3"><i class="bi bi-grid-fill text-primary me-2"></i> Quick Access to Four Pillars</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <a href="/gyaan" class="text-decoration-none">
                    <div class="cgs-card cgs-card-hover mb-0 p-3 pillar-card pillar-gyaan">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-book-half fs-5 text-primary"></i>
                            <h6 class="fw-bold mb-0 text-dark">GYAAN</h6>
                        </div>
                        <p class="small text-muted mb-0">Cybersecurity Academy & 4 Levels of Awareness</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/drishti" class="text-decoration-none">
                    <div class="cgs-card cgs-card-hover mb-0 p-3 pillar-card pillar-drishti">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-eye-fill fs-5 text-purple"></i>
                            <h6 class="fw-bold mb-0 text-dark">DRISHTI</h6>
                        </div>
                        <p class="small text-muted mb-0">ThreatTrace Email, URL & IP Intelligence</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/raksha" class="text-decoration-none">
                    <div class="cgs-card cgs-card-hover mb-0 p-3 pillar-card pillar-raksha">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-shield-check fs-5 text-danger"></i>
                            <h6 class="fw-bold mb-0 text-dark">RAKSHA</h6>
                        </div>
                        <p class="small text-muted mb-0">India Cyber Help Desk & 1930 Guidelines</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="/anveshan" class="text-decoration-none">
                    <div class="cgs-card cgs-card-hover mb-0 p-3 pillar-card pillar-anveshan">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-cpu-fill fs-5 text-success"></i>
                            <h6 class="fw-bold mb-0 text-dark">ANVESHAN</h6>
                        </div>
                        <p class="small text-muted mb-0">Digital Forensics, SHA-256 Hashes & Reports</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Continue Learning -->
            <div class="col-lg-7">
                <div class="cgs-card mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-journal-text text-primary me-2"></i> Featured Lessons</h6>
                        <a href="/gyaan" class="small text-decoration-none">View All Lessons</a>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($lessons as $ls): ?>
                            <div class="list-group-item bg-transparent px-0 py-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary mb-1" style="font-size: 0.68rem;"><?= htmlspecialchars($ls['module_title']) ?></span>
                                    <h6 class="mb-1 fw-bold"><?= htmlspecialchars($ls['title']) ?></h6>
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i> <?= $ls['estimated_duration'] ?> mins</span>
                                </div>
                                <div class="ms-3 text-end">
                                    <?php if ($ls['progress_status'] === 'completed'): ?>
                                        <span class="badge bg-success mb-1 d-block"><i class="bi bi-check-circle-fill"></i> Done</span>
                                        <a href="/gyaan/lesson/<?= $ls['id'] ?>" class="btn btn-sm btn-outline-secondary py-1 px-2" style="font-size: 0.75rem;">Review</a>
                                    <?php else: ?>
                                        <a href="/gyaan/lesson/<?= $ls['id'] ?>" class="btn btn-sm btn-cgs-primary py-1 px-3">Start</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Recent Cases -->
                <div class="cgs-card mb-0">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-briefcase text-success me-2"></i> Recent Investigations</h6>
                        <a href="/anveshan" class="small text-decoration-none">All Cases</a>
                    </div>
                    <?php if (empty($recentCases)): ?>
                        <p class="text-muted small py-3 mb-0 text-center">No active investigations yet. Click "New Case" to register evidence.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm align-middle small mb-0">
                                <thead>
                                    <tr>
                                        <th>Case ID</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentCases as $rc): ?>
                                        <tr>
                                            <td class="font-monospace fw-bold"><?= htmlspecialchars($rc['public_id']) ?></td>
                                            <td><?= htmlspecialchars($rc['title']) ?></td>
                                            <td><span class="badge bg-success-subtle text-success text-capitalize"><?= htmlspecialchars($rc['status']) ?></span></td>
                                            <td><a href="/anveshan/case/<?= $rc['id'] ?>" class="btn btn-sm btn-cgs-outline py-0 px-2" style="font-size: 0.75rem;">Open</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Security Alerts & Assistant CTA -->
            <div class="col-lg-5">
                <!-- CyberSaathi Promo Card -->
                <div class="cgs-card mb-4" style="background: linear-gradient(135deg, rgba(22, 166, 161, 0.1) 0%, rgba(23, 74, 126, 0.05) 100%); border-left: 4px solid var(--cgs-accent);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-robot fs-4 text-accent"></i>
                        <h6 class="fw-bold mb-0">CyberSaathi Assistant Ready</h6>
                    </div>
                    <p class="small text-muted mb-3">
                        Have you received a suspicious WhatsApp call, SMS link, or electricity bill notice? Ask CyberSaathi to analyze it safely.
                    </p>
                    <a href="/cybersaathi" class="btn btn-sm btn-cgs-accent w-100">
                        <i class="bi bi-chat-text-fill me-1"></i> Start Conversation (English / हिन्दी)
                    </a>
                </div>

                <!-- Live Security Advisories -->
                <div class="cgs-card mb-0">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-shield-exclamation me-1"></i> Security Alerts</h6>
                        <a href="/alerts" class="small text-decoration-none">View All</a>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($alerts as $al): ?>
                            <div class="p-2 rounded border" style="background-color: var(--cgs-bg);">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <span class="badge badge-risk-<?= strtolower($al['severity']) === 'critical' ? 'critical' : 'high' ?>" style="font-size: 0.7rem;">
                                        <?= htmlspecialchars($al['severity']) ?>
                                    </span>
                                    <span class="small text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($al['source_name']) ?></span>
                                </div>
                                <h6 class="fw-bold small mb-1"><?= htmlspecialchars($al['title']) ?></h6>
                                <p class="text-muted small mb-1" style="font-size: 0.76rem;"><?= htmlspecialchars(substr($al['body'], 0, 110)) ?>...</p>
                                <a href="/alerts" class="text-decoration-none small fw-semibold" style="font-size: 0.72rem;">Read official advisory &rarr;</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
