<?php
$pageTitle = htmlspecialchars($quiz['title']) . " | Assessment";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';

$res = $_SESSION['quiz_result_' . $quiz['id']] ?? null;
unset($_SESSION['quiz_result_' . $quiz['id']]);
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Result Banner if submitted -->
                <?php if ($res): ?>
                    <div class="cgs-card p-4 text-center mb-4 border-2 <?= ($res['score'] >= $quiz['passing_score']) ? 'border-success' : 'border-warning' ?>">
                        <div class="mb-2">
                            <i class="bi bi-<?= ($res['score'] >= $quiz['passing_score']) ? 'trophy-fill text-warning' : 'exclamation-circle-fill text-warning' ?> display-4"></i>
                        </div>
                        <h3 class="fw-bold mb-1">Score: <?= $res['score'] ?>%</h3>
                        <p class="text-muted small mb-3">
                            <?= ($res['score'] >= $quiz['passing_score']) 
                                ? '🎉 Congratulations! You have successfully passed this assessment.' 
                                : 'You did not achieve the passing score. Review the explanations below and try again.' ?>
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="/gyaan" class="btn btn-sm btn-cgs-outline">Back to Academy</a>
                            <a href="/gamification" class="btn btn-sm btn-cgs-primary">Check Badges</a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="cgs-card p-4 p-md-5">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <div>
                            <span class="badge bg-primary-subtle text-primary mb-1"><?= htmlspecialchars($quiz['module_title']) ?></span>
                            <h3 class="fw-bold mb-0"><?= htmlspecialchars($quiz['title']) ?></h3>
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary">Pass: <?= $quiz['passing_score'] ?>%</span>
                    </div>
                    <p class="text-muted small mb-4"><?= htmlspecialchars($quiz['description']) ?></p>

                    <form action="/gyaan/quiz/<?= $quiz['id'] ?>/submit" method="POST">
                        <?php foreach ($questions as $idx => $q): 
                            $opts = json_decode($q['options_json'], true) ?: [];
                            $qFeedback = $res['feedback'][$q['id']] ?? null;
                        ?>
                            <div class="p-3 rounded-3 mb-4 border <?= $qFeedback ? ($qFeedback['correct'] ? 'border-success bg-success-subtle' : 'border-danger bg-danger-subtle') : '' ?>" style="background-color: var(--cgs-bg);">
                                <h6 class="fw-bold mb-3">Question <?= $idx + 1 ?>: <?= htmlspecialchars($q['question_text']) ?></h6>
                                <div class="d-flex flex-column gap-2 mb-2">
                                    <?php foreach ($opts as $key => $optVal): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="question_<?= $q['id'] ?>" id="opt_<?= $q['id'] ?>_<?= $key ?>" value="<?= $key ?>" required <?= ($qFeedback && $qFeedback['correct_option'] === $key) ? 'checked' : '' ?>>
                                            <label class="form-check-label small" for="opt_<?= $q['id'] ?>_<?= $key ?>">
                                                <strong><?= $key ?>.</strong> <?= htmlspecialchars($optVal) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <?php if ($qFeedback): ?>
                                    <div class="pt-2 mt-2 border-top small">
                                        <?php if ($qFeedback['correct']): ?>
                                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Correct!</span>
                                        <?php else: ?>
                                            <span class="text-danger fw-bold"><i class="bi bi-x-circle-fill"></i> Incorrect. Correct option was (<?= $qFeedback['correct_option'] ?>).</span>
                                        <?php endif; ?>
                                        <p class="text-muted mt-1 mb-0"><?= htmlspecialchars($qFeedback['explanation']) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <a href="/gyaan" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-cgs-primary px-4"><i class="bi bi-send-check me-1"></i> Submit Assessment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
