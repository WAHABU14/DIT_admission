<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

$applicationId = (int) ($_SESSION['last_application_id'] ?? 0);

if ($applicationId <= 0) {
    redirect('index.php');
}

$statement = db()->prepare('SELECT * FROM applications WHERE id = :id LIMIT 1');
$statement->execute([':id' => $applicationId]);
$application = $statement->fetch();

if (!$application) {
    unset($_SESSION['last_application_id']);
    redirect('index.php');
}

$fullName = trim($application['first_name'] . ' ' . ($application['middle_name'] ?? '') . ' ' . $application['last_name']);
$pageTitle = 'Application submitted';
$activeNav = 'apply';
$layout = 'public';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="success-main">
    <div class="container">
        <div class="success-card">
            <div class="success-top">
                <div class="success-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></div>
                <h1>Application received</h1>
                <p>Thank you, <?= e($application['first_name']) ?>. Your application has been submitted successfully and is now with the DIT admissions team.</p>
            </div>

            <div class="success-body">
                <div class="application-number-card">
                    <div>
                        <span>Your application number</span>
                        <strong id="applicationNumber"><?= e($application['application_number']) ?></strong>
                    </div>
                    <button class="btn-dit-outline" type="button" data-copy-target="applicationNumber">
                        <i class="bi bi-copy" aria-hidden="true"></i>Copy number
                    </button>
                </div>

                <div class="summary-grid">
                    <div class="summary-item">
                        <span>Applicant</span>
                        <strong><?= e($fullName) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Programme</span>
                        <strong><?= e($application['programme']) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Entry level &amp; mode</span>
                        <strong><?= e($application['entry_level']) ?> · <?= e($application['study_mode']) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Submitted</span>
                        <strong><?= e(format_date($application['created_at'], 'd M Y, H:i')) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Email</span>
                        <strong><?= e($application['email']) ?></strong>
                    </div>
                    <div class="summary-item">
                        <span>Current status</span>
                        <strong><span class="status-pill <?= e(status_badge_class($application['status'])) ?>"><?= e($application['status']) ?></span></strong>
                    </div>
                </div>

                <div class="success-note">
                    <i class="bi bi-info-circle" aria-hidden="true"></i>
                    <div>
                        Keep your application number safe. The admissions team will use the email address and phone number you provided to contact you about the next steps. You do not need to submit the form again.
                    </div>
                </div>

                <div class="success-actions">
                    <button class="btn-dit" type="button" data-print>
                        <i class="bi bi-printer" aria-hidden="true"></i>Print confirmation
                    </button>
                    <a class="btn-dit-outline" href="index.php">
                        <i class="bi bi-house" aria-hidden="true"></i>Back to home
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
