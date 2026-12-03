<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    redirect('applications.php');
}

$pdo = db();
$statuses = ['Pending', 'Under Review', 'Accepted', 'Rejected'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $newStatus = (string) ($_POST['status'] ?? '');

    if (!verify_csrf()) {
        flash_set('admin_notice', ['type' => 'error', 'message' => 'Your session expired. Please update the status again.']);
    } elseif (!in_array($newStatus, $statuses, true)) {
        flash_set('admin_notice', ['type' => 'error', 'message' => 'Select a valid application status.']);
    } else {
        $update = $pdo->prepare('UPDATE applications SET status = :status WHERE id = :id');
        $update->execute([':status' => $newStatus, ':id' => $id]);
        flash_set('admin_notice', ['type' => 'success', 'message' => 'Application status updated to “' . $newStatus . '”.']);
    }

    redirect('application.php?id=' . $id);
}

$statement = $pdo->prepare('SELECT * FROM applications WHERE id = :id LIMIT 1');
$statement->execute([':id' => $id]);
$application = $statement->fetch();

if (!$application) {
    flash_set('admin_notice', ['type' => 'error', 'message' => 'That application could not be found.']);
    redirect('applications.php');
}

$notice = flash_get('admin_notice');
$photoUrl = application_photo_url($application['photo_path']);
$fullName = trim($application['first_name'] . ' ' . ($application['middle_name'] ?? '') . ' ' . $application['last_name']);
$pageTitle = 'Application ' . ($application['application_number'] ?? '#' . $id);
$layout = 'admin';
$activeNav = 'dashboard';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="admin-main">
    <div class="container">
        <div class="admin-page-head">
            <div>
                <a class="page-kicker detail-back" href="applications.php">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>All applications
                </a>
                <h1><?= e($fullName) ?></h1>
                <p><?= e($application['application_number'] ?? '—') ?> · Submitted <?= e(format_date($application['created_at'], 'd M Y \a\t H:i')) ?></p>
            </div>
            <div class="detail-actions">
                <button class="btn-dit-outline" type="button" data-print>
                    <i class="bi bi-printer" aria-hidden="true"></i>Print application
                </button>
            </div>
        </div>

        <?php if (is_array($notice) && !empty($notice['message'])): ?>
            <div class="alert-dit <?= ($notice['type'] ?? '') === 'success' ? 'alert-dit-success' : '' ?> mb-4" role="status">
                <i class="bi <?= ($notice['type'] ?? '') === 'success' ? 'bi-check-circle' : 'bi-info-circle' ?>"></i>
                <div><?= e($notice['message']) ?></div>
            </div>
        <?php endif; ?>

        <div class="detail-grid">
            <aside class="profile-card">
                <div class="profile-photo">
                    <?php if ($photoUrl !== null): ?>
                        <img src="<?= e($photoUrl) ?>" alt="Passport photo of <?= e($fullName) ?>">
                    <?php else: ?>
                        <?= e(initials($application['first_name'], $application['last_name'])) ?>
                    <?php endif; ?>
                </div>
                <div class="profile-body">
                    <h2><?= e($fullName) ?></h2>
                    <p><?= e($application['email']) ?></p>
                    <span class="profile-number"><?= e($application['application_number'] ?? '—') ?></span>
                    <div class="mt-3">
                        <span class="status-pill <?= e(status_badge_class($application['status'])) ?>"><?= e($application['status']) ?></span>
                    </div>
                </div>
                <div class="profile-meta">
                    <div>
                        <span>Phone</span>
                        <strong><?= e($application['phone']) ?></strong>
                    </div>
                    <div>
                        <span>Location</span>
                        <strong><?= e($application['district'] . ', ' . $application['region']) ?></strong>
                    </div>
                    <div>
                        <span>Submitted</span>
                        <strong><?= e(format_date($application['created_at'], 'd M Y, H:i')) ?></strong>
                    </div>
                </div>
            </aside>

            <div>
                <section class="detail-panel" aria-labelledby="detail-programme">
                    <div class="detail-panel-head">
                        <h2 id="detail-programme">Application details</h2>
                        <span class="status-pill <?= e(status_badge_class($application['status'])) ?>"><?= e($application['status']) ?></span>
                    </div>
                    <dl class="detail-list">
                        <div>
                            <dt>Programme</dt>
                            <dd><?= e($application['programme']) ?></dd>
                        </div>
                        <div>
                            <dt>Entry level</dt>
                            <dd><?= e($application['entry_level']) ?></dd>
                        </div>
                        <div>
                            <dt>Study mode</dt>
                            <dd><?= e($application['study_mode']) ?></dd>
                        </div>
                        <div>
                            <dt>Application number</dt>
                            <dd><?= e($application['application_number'] ?? '—') ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel" aria-labelledby="detail-personal">
                    <div class="detail-panel-head">
                        <h2 id="detail-personal">Personal information</h2>
                    </div>
                    <dl class="detail-list">
                        <div>
                            <dt>Full name</dt>
                            <dd><?= e($fullName) ?></dd>
                        </div>
                        <div>
                            <dt>Gender</dt>
                            <dd><?= e($application['gender']) ?></dd>
                        </div>
                        <div>
                            <dt>Date of birth</dt>
                            <dd><?= e(format_date($application['date_of_birth'])) ?></dd>
                        </div>
                        <div>
                            <dt>Nationality</dt>
                            <dd><?= e($application['nationality']) ?></dd>
                        </div>
                        <div>
                            <dt>National ID / NIDA</dt>
                            <dd><?= e($application['national_id'] ?: 'Not provided') ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel" aria-labelledby="detail-contact">
                    <div class="detail-panel-head">
                        <h2 id="detail-contact">Contact information</h2>
                    </div>
                    <dl class="detail-list">
                        <div>
                            <dt>Email</dt>
                            <dd><a href="mailto:<?= e($application['email']) ?>"><?= e($application['email']) ?></a></dd>
                        </div>
                        <div>
                            <dt>Phone</dt>
                            <dd><a href="tel:<?= e($application['phone']) ?>"><?= e($application['phone']) ?></a></dd>
                        </div>
                        <div>
                            <dt>Region</dt>
                            <dd><?= e($application['region']) ?></dd>
                        </div>
                        <div>
                            <dt>District / town</dt>
                            <dd><?= e($application['district']) ?></dd>
                        </div>
                        <div class="span-2">
                            <dt>Postal address</dt>
                            <dd><?= e($application['postal_address'] ?: 'Not provided') ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel" aria-labelledby="detail-academic">
                    <div class="detail-panel-head">
                        <h2 id="detail-academic">Academic background</h2>
                    </div>
                    <dl class="detail-list">
                        <div>
                            <dt>Previous school / college</dt>
                            <dd><?= e($application['previous_school']) ?></dd>
                        </div>
                        <div>
                            <dt>Highest qualification</dt>
                            <dd><?= e($application['qualification']) ?></dd>
                        </div>
                        <div>
                            <dt>Year completed</dt>
                            <dd><?= e((string) $application['graduation_year']) ?></dd>
                        </div>
                        <div>
                            <dt>Index / registration number</dt>
                            <dd><?= e($application['index_number'] ?: 'Not provided') ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel" aria-labelledby="detail-guardian">
                    <div class="detail-panel-head">
                        <h2 id="detail-guardian">Parent or guardian</h2>
                    </div>
                    <dl class="detail-list">
                        <div>
                            <dt>Full name</dt>
                            <dd><?= e($application['guardian_name']) ?></dd>
                        </div>
                        <div>
                            <dt>Relationship</dt>
                            <dd><?= e($application['guardian_relationship']) ?></dd>
                        </div>
                        <div>
                            <dt>Phone</dt>
                            <dd><a href="tel:<?= e($application['guardian_phone']) ?>"><?= e($application['guardian_phone']) ?></a></dd>
                        </div>
                        <div>
                            <dt>Occupation</dt>
                            <dd><?= e($application['guardian_occupation'] ?: 'Not provided') ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="detail-panel" aria-labelledby="detail-motivation">
                    <div class="detail-panel-head">
                        <h2 id="detail-motivation">Motivation</h2>
                    </div>
                    <?php if (!empty($application['motivation'])): ?>
                        <p class="detail-list motivation-text mb-0"><?= e($application['motivation']) ?></p>
                    <?php else: ?>
                        <p class="detail-note">The applicant did not provide a motivation statement.</p>
                    <?php endif; ?>
                </section>

                <section class="detail-panel print-hide" aria-labelledby="detail-status">
                    <div class="detail-panel-head">
                        <h2 id="detail-status">Admissions decision</h2>
                    </div>
                    <form class="status-form" method="post" action="application.php?id=<?= (int) $application['id'] ?>">
                        <?= csrf_field() ?>
                        <div>
                            <label class="form-label" for="status">Application status</label>
                            <select class="form-select" id="status" name="status" required>
                                <?php foreach ($statuses as $option): ?>
                                    <option value="<?= e($option) ?>" <?= $application['status'] === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button class="btn-toolbar" type="submit">
                            <i class="bi bi-check2 me-1" aria-hidden="true"></i>Update status
                        </button>
                    </form>
                </section>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
