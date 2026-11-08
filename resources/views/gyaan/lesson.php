<?php
$pageTitle = htmlspecialchars($lesson['title']) . " | GYAAN Academy";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/gyaan">GYAAN Academy</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($lesson['title']) ?></li>
            </ol>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cgs-card p-4 p-md-5 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-primary-subtle text-primary">Level <?= $lesson['module_level'] ?> • <?= htmlspecialchars($lesson['module_title']) ?></span>
                        <span class="small text-muted"><i class="bi bi-clock me-1"></i> <?= $lesson['estimated_duration'] ?> min read</span>
                    </div>

                    <h2 class="fw-bold mb-3"><?= htmlspecialchars($lesson['title']) ?></h2>
                    <p class="lead fs-6 text-muted mb-4 border-bottom pb-3"><?= htmlspecialchars($lesson['introduction']) ?></p>

                    <!-- Video Resource Embed (if available) -->
                    <?php if (!empty($lesson['video_url'])): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-youtube text-danger me-1"></i> Official Video Resource</h6>
                            <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm border">
                                <iframe src="<?= htmlspecialchars($lesson['video_url']) ?>" title="<?= htmlspecialchars($lesson['title']) ?>" allowfullscreen></iframe>
                            </div>
                            <span class="d-block small text-muted mt-1" style="font-size: 0.72rem;">Curated from verified cybersecurity awareness channels (ISEA / CERT-In / NCERT).</span>
                        </div>
                    <?php endif; ?>

                    <!-- Lesson Body Content -->
                    <div class="lesson-content mb-4" style="line-height: 1.8;">
                        <?= nl2br(htmlspecialchars($lesson['content'])) ?>
                    </div>

                    <!-- Do's and Don'ts -->
                    <?php if (!empty($lesson['dos_donts'])): 
                        $items = explode('|', $lesson['dos_donts']);
                    ?>
                        <div class="p-3 rounded-3 mb-4" style="background-color: var(--cgs-bg); border-left: 4px solid var(--cgs-primary);">
                            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-check2-circle me-1"></i> Best Practices & Do's and Don'ts</h6>
                            <ul class="list-unstyled mb-0 small">
                                <?php foreach ($items as $it): 
                                    $isDont = str_starts_with(trim($it), 'DON\'T');
                                ?>
                                    <li class="mb-2 d-flex align-items-start gap-2">
                                        <i class="bi bi-<?= $isDont ? 'x-circle-fill text-danger' : 'check-circle-fill text-success' ?> mt-1"></i>
                                        <span><?= htmlspecialchars(trim($it)) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Safety Checklist -->
                    <?php if (!empty($lesson['safety_checklist'])): 
                        $checks = explode('|', $lesson['safety_checklist']);
                    ?>
                        <div class="p-3 rounded-3 mb-4 border">
                            <h6 class="fw-bold mb-2"><i class="bi bi-card-checklist text-accent me-1"></i> Quick Action Checklist</h6>
                            <div class="d-flex flex-column gap-2 small">
                                <?php foreach ($checks as $chk): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="chk_<?= md5($chk) ?>">
                                        <label class="form-check-label text-muted" for="chk_<?= md5($chk) ?>">
                                            <?= htmlspecialchars(trim($chk)) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Completion Action -->
                    <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <form action="/gyaan/lesson/<?= $lesson['id'] ?>/complete" method="POST">
                            <?php if ($lesson['user_status'] === 'completed'): ?>
                                <button type="button" class="btn btn-success disabled"><i class="bi bi-check-circle-fill me-1"></i> Lesson Completed</button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-cgs-primary"><i class="bi bi-check2-square me-1"></i> Mark Lesson as Completed</button>
                            <?php endif; ?>
                        </form>

                        <?php if ($nextLesson): ?>
                            <a href="/gyaan/lesson/<?= $nextLesson['id'] ?>" class="btn btn-cgs-outline">
                                Next: <?= htmlspecialchars(substr($nextLesson['title'], 0, 30)) ?>... <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        <?php else: ?>
                            <a href="/gyaan" class="btn btn-cgs-outline">Return to Academy</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar: Knowledge Check & Assistant -->
            <div class="col-lg-4">
                <?php if ($quiz): ?>
                    <div class="cgs-card mb-4 border-2" style="border-top: 4px solid var(--cgs-accent);">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-patch-question-fill fs-4 text-accent"></i>
                            <h6 class="fw-bold mb-0">Module Assessment</h6>
                        </div>
                        <p class="small text-muted mb-3"><?= htmlspecialchars($quiz['title']) ?> (Passing score: <?= $quiz['passing_score'] ?>%)</p>
                        <a href="/gyaan/quiz/<?= $quiz['id'] ?>" class="btn btn-sm btn-cgs-accent w-100">
                            <i class="bi bi-pencil-square me-1"></i> Take Knowledge Assessment
                        </a>
                    </div>
                <?php endif; ?>

                <div class="cgs-card">
                    <h6 class="fw-bold mb-2"><i class="bi bi-robot text-primary me-2"></i> Unclear About This Topic?</h6>
                    <p class="small text-muted mb-3">
                        CyberSaathi AI is trained on this lesson and can clarify concepts in English or हिन्दी.
                    </p>
                    <a href="/cybersaathi" class="btn btn-sm btn-cgs-outline w-100">
                        <i class="bi bi-chat-dots-fill me-1"></i> Ask CyberSaathi
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
