<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

if (is_admin()) {
    redirect('applications.php');
}

$loginError = flash_get('login_error');
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verify_csrf()) {
        $loginError = 'Your session expired. Please try signing in again.';
    } elseif ($username === '' || $password === '') {
        $loginError = 'Enter both your username and password.';
    } elseif (!hash_equals(ADMIN_USERNAME, $username) || !password_verify($password, ADMIN_PASSWORD_HASH)) {
        $loginError = 'The username or password is incorrect.';
    } else {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        unset($_SESSION['csrf_token']);
        redirect('applications.php');
    }
}

$pageTitle = 'Staff sign in';
$layout = 'auth';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="auth-page">
    <div class="auth-shell">
        <section class="auth-visual" aria-label="Admissions office information">
            <a class="brand-lockup brand-lockup-light" href="index.php">
                <span class="brand-mark" aria-hidden="true">DIT</span>
                <span class="brand-copy">
                    <span class="brand-name">Dar es Salaam Institute of Technology</span>
                    <span class="brand-sub">Admissions Office</span>
                </span>
            </a>

            <div class="auth-headline">
                <span class="eyebrow">Staff workspace</span>
                <h1>Every application, in one clear view.</h1>
                <p>Review applications, keep track of admissions decisions and make sure every applicant gets a timely response.</p>
            </div>

            <div class="auth-meta">
                <span>Authorised staff only</span>
                <span>Admissions cycle <?= e(academic_year()) ?></span>
                <span>Dar es Salaam, Tanzania</span>
            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-card">
                <span class="brand-mark" aria-hidden="true">DIT</span>
                <h2>Staff sign in</h2>
                <p>Use your admissions office account to continue.</p>

                <?php if ($loginError): ?>
                    <div class="alert-dit mb-4" role="alert">
                        <i class="bi bi-exclamation-octagon"></i>
                        <div><strong>Sign-in failed</strong><?= e($loginError) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                            <input class="form-control" id="username" name="username" type="text" value="<?= e($username) ?>" autocomplete="username" placeholder="Enter username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter password" required>
                        </div>
                    </div>

                    <button class="btn-dit" type="submit">
                        Sign in to dashboard
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <div class="auth-demo">
                    Demo credentials: <code>admin</code> / <code>admin123</code>.
                    Change these in <code>config.php</code> before using the site outside XAMPP.
                </div>

                <a class="auth-back" href="index.php">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>Back to application form
                </a>
            </div>
        </section>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
