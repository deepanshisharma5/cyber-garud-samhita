<?php
$pageTitle = "Administration Control Panel | साइबर गरुड़ संहिता";
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/../layouts/navbar.php';
?>

<div class="dashboard-layout">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="cgs-main-content">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-sliders text-primary me-2"></i> Administration Control Panel</h3>
                <span class="text-muted small">Platform governance • User role management, lesson publishing, resource verification, and audit logs.</span>
            </div>
            <div class="d-flex gap-2 mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-cgs-primary" data-bs-toggle="modal" data-bs-target="#newLessonModal">
                    <i class="bi bi-plus-circle me-1"></i> Publish New Lesson
                </button>
            </div>
        </div>

        <!-- Metrics Row -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Total Registered Users</span>
                    <h3 class="fw-bold text-primary mb-0"><?= $userCount ?></h3>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Digital Forensics Cases</span>
                    <h3 class="fw-bold text-success mb-0"><?= $caseCount ?></h3>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Published Lessons</span>
                    <h3 class="fw-bold text-info mb-0"><?= $lessonCount ?></h3>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="cgs-card p-3 mb-0 text-center">
                    <span class="text-muted small d-block mb-1">Security Advisories</span>
                    <h3 class="fw-bold text-danger mb-0"><?= $alertCount ?></h3>
                </div>
            </div>
        </div>

        <!-- User Role Management Table -->
        <div class="cgs-card p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-people-fill text-primary me-2"></i> User Access & Role Administration</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th>Current Role</th>
                            <th>Registered On</th>
                            <th class="text-end">Assign Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="font-monospace fw-bold"><?= $u['id'] ?></td>
                                <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="badge bg-primary text-uppercase"><?= htmlspecialchars($u['role_name'] ?: 'registered_user') ?></span></td>
                                <td class="text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td class="text-end">
                                    <form action="/admin/roles/update" method="POST" class="d-inline-flex gap-1">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <select name="role" class="form-select form-select-sm" style="width: 140px; font-size: 0.75rem;">
                                            <option value="registered_user" <?= ($u['role_name'] === 'registered_user') ? 'selected' : '' ?>>User</option>
                                            <option value="analyst" <?= ($u['role_name'] === 'analyst') ? 'selected' : '' ?>>Analyst</option>
                                            <option value="investigation_manager" <?= ($u['role_name'] === 'investigation_manager') ? 'selected' : '' ?>>Investigator</option>
                                            <option value="content_manager" <?= ($u['role_name'] === 'content_manager') ? 'selected' : '' ?>>Content Mgr</option>
                                            <option value="administrator" <?= ($u['role_name'] === 'administrator') ? 'selected' : '' ?>>Admin</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.72rem;">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Security Audit Logs -->
        <div class="cgs-card p-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-shield-shaded text-danger me-2"></i> Immutable Security Audit Trail</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle small mb-0 font-monospace" style="font-size: 0.75rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Timestamp</th>
                            <th>Action</th>
                            <th>Actor Email</th>
                            <th>Resource</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($auditLogs as $log): ?>
                            <tr>
                                <td><?= date('d M Y, H:i:s', strtotime($log['occurred_at'])) ?></td>
                                <td><span class="badge bg-secondary-subtle text-dark"><?= htmlspecialchars($log['action']) ?></span></td>
                                <td><?= htmlspecialchars($log['user_email'] ?: 'System / Anonymous') ?></td>
                                <td><?= htmlspecialchars($log['resource_type'] ? "{$log['resource_type']} #{$log['resource_id']}" : 'N/A') ?></td>
                                <td><span class="text-success"><i class="bi bi-check-circle-fill"></i> Logged</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal: New Lesson -->
<div class="modal fade" id="newLessonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content cgs-card p-0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-book-plus text-primary me-2"></i> Publish New GYAAN Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/lessons/create" method="POST">
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Parent Module Level</label>
                            <select name="module_id" class="form-select form-select-sm">
                                <option value="1">Level 1: Fundamentals</option>
                                <option value="2">Level 2: Common Threats</option>
                                <option value="3">Level 3: Advanced Forensics</option>
                                <option value="4">Level 4: Special Awareness</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Publication Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="published">Published</option>
                                <option value="draft">Draft (Under Review)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Lesson Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="e.g. Deepfake Threats & AI Fraud Detection" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Short Introduction</label>
                        <input type="text" name="introduction" class="form-control form-control-sm" placeholder="Brief summary of learning objectives...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Official Educational Video Embed URL</label>
                        <input type="url" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/embed/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Educational Content (Markdown / Text)</label>
                        <textarea name="content" rows="6" class="form-control form-control-sm" placeholder="Detailed lesson explanation, attack vectors, and defenses..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-cgs-primary"><i class="bi bi-cloud-arrow-up me-1"></i> Publish Lesson</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
