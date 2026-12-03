<?php
$pageTitle = $pageTitle ?? APP_NAME;
$layout = $layout ?? 'public';
$activeNav = $activeNav ?? '';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apply online for admission to the Dar es Salaam Institute of Technology.">
    <title><?= e($pageTitle) ?> · DIT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            prefix: 'tw-',
            corePlugins: { preflight: false },
            theme: {
                extend: {
                    colors: {
                        dit: { navy: '#0b2545', gold: '#d9a441', sand: '#f5f2ea' }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Sora', 'system-ui', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body class="layout-<?= e($layout) ?> <?= e($bodyClass) ?>">
<a class="skip-link" href="#main-content">Skip to content</a>

<?php if ($layout === 'public'): ?>
    <header class="site-header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand brand-lockup" href="index.php" aria-label="DIT home">
                    <span class="brand-mark" aria-hidden="true">DIT</span>
                    <span class="brand-copy">
                        <span class="brand-name">Dar es Salaam Institute of Technology</span>
                        <span class="brand-sub">Admissions Portal</span>
                    </span>
                </a>

                <button class="navbar-toggler nav-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="nav-toggle-lines" aria-hidden="true"><span></span><span></span><span></span></span>
                </button>

                <div class="collapse navbar-collapse" id="publicNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item">
                            <a class="nav-link <?= $activeNav === 'apply' ? 'active' : '' ?>" href="index.php">Apply online</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#guide">Application guide</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#help">Contact</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-nav-outline" href="login.php">
                                <i class="bi bi-shield-lock me-2"></i>Staff login
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
<?php elseif ($layout === 'admin'): ?>
    <header class="admin-header">
        <div class="container admin-header-inner">
            <a class="brand-lockup brand-lockup-light" href="applications.php">
                <span class="brand-mark" aria-hidden="true">DIT</span>
                <span class="brand-copy">
                    <span class="brand-name">Admissions Office</span>
                    <span class="brand-sub">Application manager</span>
                </span>
            </a>

            <nav class="admin-nav" aria-label="Admin navigation">
                <a class="<?= $activeNav === 'dashboard' ? 'active' : '' ?>" href="applications.php">
                    <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
                </a>
                <a href="index.php" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i><span>Public form</span>
                </a>
                <form class="admin-logout-form" method="post" action="logout.php">
                    <?= csrf_field() ?>
                    <button class="admin-logout" type="submit">
                        <i class="bi bi-box-arrow-right"></i><span>Sign out</span>
                    </button>
                </form>
            </nav>
        </div>
    </header>
<?php endif; ?>
