<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'Security token invalid. Please try resetting again.');
        header('Location: index.php');
        exit;
    }

    reset_internpulse_session();
    set_flash('success', 'Your internship registration session has been cleared.');
    header('Location: index.php');
    exit;
}

$pageTitle  = 'Clear Session — InternPulse';
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';
?>
<main class="ip-page-main">
    <div class="container ip-narrow">
        <section class="ip-form-card">
            <span class="ip-step-chip">Session Control</span>
            <h1>Clear Internship Session?</h1>
            <p>Confirm below to wipe your temporary session details and uploaded document so you can start a fresh internship application.</p>

            <form action="reset-session.php" method="post" class="ip-form-actions">
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                <a href="index.php" class="btn btn-muted">Keep Current Session</a>
                <button type="submit" class="btn btn-teal">Confirm Clear Session</button>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
