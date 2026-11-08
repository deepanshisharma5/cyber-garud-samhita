<?php
$pageTitle = "Search Results: " . htmlspecialchars($query) . " | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';

$hasResults = !empty($results['gyaan']) || !empty($results['raksha']) || !empty($results['alerts']) || !empty($results['courses']);
?>

<div class="container py-5">
    <div class="mb-4 pb-2 border-bottom">
        <h3 class="fw-bold mb-1"><i class="bi bi-search text-primary me-2"></i> Central Ecosystem Search</h3>
        <span class="text-muted small">Search query: <strong>"<?= htmlspecialchars($query) ?>"</strong></span>
    </div>

    <?php if (!$hasResults): ?>
        <div class="cgs-card p-5 text-center text-muted">
            <i class="bi bi-search display-4 d-block mb-3 opacity-50"></i>
            <h5>No matching resources found for "<?= htmlspecialchars($query) ?>"</h5>
            <p class="small">Try searching for keywords like <em>"UPI", "phishing", "forensics", "1930", "passwords"</em>, or ask CyberSaathi directly.</p>
            <a href="/cybersaathi" class="btn btn-sm btn-cgs-accent mt-2"><i class="bi bi-robot me-1"></i> Ask CyberSaathi AI</a>
        </div>
    <?php else: ?>
        <!-- GYAAN Results -->
        <?php if (!empty($results['gyaan'])): ?>
            <div class="cgs-card p-4 mb-4 border-start border-4 border-primary">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-book-half me-2"></i> GYAAN Academy Lessons</h5>
                <div class="row g-3">
                    <?php foreach ($results['gyaan'] as $g): ?>
                        <div class="col-md-6">
                            <div class="p-3 rounded border h-100" style="background-color: var(--cgs-bg);">
                                <span class="badge bg-primary-subtle text-primary mb-1"><?= htmlspecialchars($g['module_title']) ?></span>
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($g['title']) ?></h6>
                                <p class="small text-muted mb-2"><?= htmlspecialchars(substr($g['introduction'], 0, 90)) ?>...</p>
                                <a href="/gyaan/lesson/<?= $g['id'] ?>" class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold">Open Lesson &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- RAKSHA Results -->
        <?php if (!empty($results['raksha'])): ?>
            <div class="cgs-card p-4 mb-4 border-start border-4 border-danger">
                <h5 class="fw-bold text-danger mb-3"><i class="bi bi-shield-check me-2"></i> RAKSHA Emergency Assistance Guides</h5>
                <div class="row g-3">
                    <?php foreach ($results['raksha'] as $r): ?>
                        <div class="col-md-6">
                            <div class="p-3 rounded border h-100" style="background-color: var(--cgs-bg);">
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($r['name']) ?></h6>
                                <p class="small text-muted mb-2"><?= htmlspecialchars(substr($r['description'], 0, 90)) ?>...</p>
                                <a href="/raksha/category/<?= $r['slug'] ?>" class="btn btn-sm btn-link text-danger p-0 text-decoration-none fw-semibold">View Emergency Steps &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Alerts Results -->
        <?php if (!empty($results['alerts'])): ?>
            <div class="cgs-card p-4 mb-4 border-start border-4 border-warning">
                <h5 class="fw-bold text-warning mb-3"><i class="bi bi-bell-fill me-2"></i> Relevant Security Advisories</h5>
                <div class="list-group list-group-flush small">
                    <?php foreach ($results['alerts'] as $al): ?>
                        <div class="list-group-item bg-transparent px-0 py-2">
                            <span class="badge bg-warning-subtle text-dark me-2"><?= htmlspecialchars($al['severity']) ?></span>
                            <strong><?= htmlspecialchars($al['title']) ?></strong>
                            <span class="text-muted d-block mt-1"><?= htmlspecialchars(substr($al['body'], 0, 110)) ?>...</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Courses Results -->
        <?php if (!empty($results['courses'])): ?>
            <div class="cgs-card p-4 border-start border-4 border-info">
                <h5 class="fw-bold text-info mb-3"><i class="bi bi-award-fill me-2"></i> Certification Hub Matches</h5>
                <div class="row g-3">
                    <?php foreach ($results['courses'] as $cr): ?>
                        <div class="col-md-6">
                            <div class="p-3 rounded border h-100" style="background-color: var(--cgs-bg);">
                                <span class="badge bg-secondary-subtle text-muted mb-1"><?= htmlspecialchars($cr['provider_name']) ?></span>
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($cr['title']) ?></h6>
                                <a href="<?= htmlspecialchars($cr['official_url']) ?>" target="_blank" class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold">Course Portal &rarr;</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
