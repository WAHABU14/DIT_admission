<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
require_admin();

$statuses = ['Pending', 'Under Review', 'Accepted', 'Rejected'];

$q = trim((string) ($_GET['q'] ?? ''));
if ($q !== '' && strlen($q) > 100) {
    $q = substr($q, 0, 100);
}

$programme = trim((string) ($_GET['programme'] ?? ''));
if (!in_array($programme, programme_list(), true)) {
    $programme = '';
}

$status = trim((string) ($_GET['status'] ?? ''));
if (!in_array($status, $statuses, true)) {
    $status = '';
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = $page !== false && $page !== null ? max(1, $page) : 1;
$perPage = 10;

$where = [];
$params = [];
$like = DB_DRIVER === 'pgsql' ? 'ILIKE' : 'LIKE';

if ($q !== '') {
    $where[] = '(first_name ' . $like . ' :search OR middle_name ' . $like . ' :search OR last_name ' . $like . ' :search OR email ' . $like . ' :search OR application_number ' . $like . ' :search OR phone ' . $like . ' :search)';
    $params[':search'] = '%' . $q . '%';
}

if ($programme !== '') {
    $where[] = 'programme = :programme';
    $params[':programme'] = $programme;
}

if ($status !== '') {
    $where[] = 'status = :status';
    $params[':status'] = $status;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$pdo = db();

$countStatement = $pdo->prepare('SELECT COUNT(*) FROM applications' . $whereSql);
$countStatement->execute($params);
$totalFiltered = (int) $countStatement->fetchColumn();

$totalPages = max(1, (int) ceil($totalFiltered / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$listStatement = $pdo->prepare(
    'SELECT * FROM applications' . $whereSql . ' ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $listStatement->bindValue($key, $value, PDO::PARAM_STR);
}

$listStatement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStatement->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStatement->execute();
$applications = $listStatement->fetchAll();

$thisMonthSql = DB_DRIVER === 'pgsql'
    ? "COALESCE(SUM(CASE WHEN created_at >= DATE_TRUNC('month', CURRENT_DATE) THEN 1 ELSE 0 END), 0)"
    : "COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) THEN 1 ELSE 0 END), 0)";

$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END), 0) AS pending,
        COALESCE(SUM(CASE WHEN status = 'Accepted' THEN 1 ELSE 0 END), 0) AS accepted,
        " . $thisMonthSql . " AS this_month
     FROM applications"
)->fetch();

$notice = flash_get('admin_notice');
$hasFilters = $q !== '' || $programme !== '' || $status !== '';

$pageLink = static function (int $targetPage) use ($q, $programme, $status): string {
    $query = array_filter([
        'q' => $q,
        'programme' => $programme,
        'status' => $status,
        'page' => $targetPage,
    ], static fn ($value) => $value !== '');

    return 'applications.php?' . http_build_query($query);
};

$pageTitle = 'Applications dashboard';
$layout = 'admin';
$activeNav = 'dashboard';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="admin-main">
    <div class="container">
        <div class="admin-page-head">
            <div>
                <span class="page-kicker">Admissions <?= e(academic_year()) ?></span>
                <h1>Applications</h1>
                <p>Review, search and manage every application submitted to DIT.</p>
            </div>
            <a class="btn-dit" href="index.php" target="_blank" rel="noopener">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>Open application form
            </a>
        </div>

        <?php if (is_array($notice) && !empty($notice['message'])): ?>
            <div class="alert-dit <?= ($notice['type'] ?? '') === 'success' ? 'alert-dit-success' : '' ?> mb-4" role="status">
                <i class="bi <?= ($notice['type'] ?? '') === 'success' ? 'bi-check-circle' : 'bi-info-circle' ?>"></i>
                <div><?= e($notice['message']) ?></div>
            </div>
        <?php endif; ?>

        <div class="stat-grid">
            <article class="stat-card">
                <span class="stat-icon icon-navy"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
                <div>
                    <span class="stat-value"><?= number_format((int) $stats['total']) ?></span>
                    <span class="stat-label">Total applications</span>
                </div>
            </article>
            <article class="stat-card">
                <span class="stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                <div>
                    <span class="stat-value"><?= number_format((int) $stats['pending']) ?></span>
                    <span class="stat-label">Pending review</span>
                </div>
            </article>
            <article class="stat-card">
                <span class="stat-icon icon-green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                <div>
                    <span class="stat-value"><?= number_format((int) $stats['accepted']) ?></span>
                    <span class="stat-label">Accepted</span>
                </div>
            </article>
            <article class="stat-card">
                <span class="stat-icon icon-blue"><i class="bi bi-calendar-week" aria-hidden="true"></i></span>
                <div>
                    <span class="stat-value"><?= number_format((int) $stats['this_month']) ?></span>
                    <span class="stat-label">This month</span>
                </div>
            </article>
        </div>

        <section class="panel" aria-labelledby="applications-title">
            <div class="panel-head">
                <h2 class="panel-title" id="applications-title">
                    All applications
                    <span class="panel-count"><?= number_format($totalFiltered) ?></span>
                </h2>

                <form class="toolbar" method="get" action="applications.php" role="search">
                    <div class="search-wrap">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, number…" aria-label="Search applications">
                    </div>

                    <select class="form-select" name="programme" aria-label="Filter by programme">
                        <option value="">All programmes</option>
                        <?php foreach (programme_list() as $option): ?>
                            <option value="<?= e($option) ?>" <?= $programme === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select class="form-select" name="status" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <?php foreach ($statuses as $option): ?>
                            <option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e($option) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <button class="btn-toolbar" type="submit">Filter</button>
                    <?php if ($hasFilters): ?>
                        <a class="btn-toolbar btn-toolbar-reset" href="applications.php">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($applications): ?>
                <div class="table-responsive">
                    <table class="table table-applications">
                        <thead>
                            <tr>
                                <th scope="col">Applicant</th>
                                <th scope="col">Application no.</th>
                                <th scope="col">Programme</th>
                                <th scope="col">Level / mode</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Status</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $application): ?>
                                <?php $photoUrl = application_photo_url($application['photo_path']); ?>
                                <tr>
                                    <td>
                                        <div class="applicant">
                                            <span class="avatar">
                                                <?php if ($photoUrl !== null): ?>
                                                    <img src="<?= e($photoUrl) ?>" alt="">
                                                <?php else: ?>
                                                    <?= e(initials($application['first_name'], $application['last_name'])) ?>
                                                <?php endif; ?>
                                            </span>
                                            <span>
                                                <span class="applicant-name"><?= e($application['first_name'] . ' ' . $application['last_name']) ?></span>
                                                <span class="applicant-email"><?= e($application['email']) ?></span>
                                            </span>
                                        </div>
                                    </td>
                                    <td><span class="app-number"><?= e($application['application_number'] ?? '—') ?></span></td>
                                    <td><span class="programme-cell" title="<?= e($application['programme']) ?>"><?= e($application['programme']) ?></span></td>
                                    <td><?= e($application['entry_level']) ?> · <?= e($application['study_mode']) ?></td>
                                    <td><?= e(format_date($application['created_at'], 'd M Y')) ?></td>
                                    <td><span class="status-pill <?= e(status_badge_class($application['status'])) ?>"><?= e($application['status']) ?></span></td>
                                    <td>
                                        <a class="btn-view" href="application.php?id=<?= (int) $application['id'] ?>">
                                            View <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    <span>
                        Showing <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $perPage, $totalFiltered)) ?>
                        of <?= number_format($totalFiltered) ?>
                    </span>
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Application pages">
                            <?php if ($page > 1): ?>
                                <a class="page-link" href="<?= e($pageLink($page - 1)) ?>" aria-label="Previous page"><i class="bi bi-chevron-left"></i></a>
                            <?php endif; ?>

                            <?php for ($pageNumber = max(1, $page - 2); $pageNumber <= min($totalPages, $page + 2); $pageNumber++): ?>
                                <a class="page-link <?= $pageNumber === $page ? 'active' : '' ?>" href="<?= e($pageLink($pageNumber)) ?>" <?= $pageNumber === $page ? 'aria-current="page"' : '' ?>>
                                    <?= $pageNumber ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a class="page-link" href="<?= e($pageLink($page + 1)) ?>" aria-label="Next page"><i class="bi bi-chevron-right"></i></a>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <span class="empty-state-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                    <h2><?= $hasFilters ? 'No matching applications' : 'No applications yet' ?></h2>
                    <p>
                        <?= $hasFilters
                            ? 'Try a different search term or clear the filters to see all applications.'
                            : 'Applications will appear here as soon as candidates submit the online form.' ?>
                    </p>
                    <?php if ($hasFilters): ?>
                        <a class="btn-dit-outline mt-3" href="applications.php">Clear filters</a>
                    <?php else: ?>
                        <a class="btn-dit-outline mt-3" href="index.php" target="_blank" rel="noopener">Open application form</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
