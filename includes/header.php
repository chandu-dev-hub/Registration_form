<?php
if (!isset($pageTitle)) {
    $pageTitle = 'InternPulse — Student Internship Registration Portal';
}
if (!isset($activePage)) {
    $activePage = 'home';
}
$step1Done = !empty($_SESSION['internpulse']['step1_completed']);
$submitted = !empty($_SESSION['internpulse']['submitted']);
$flash     = consume_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="InternPulse — Student Internship Registration Portal built with HTML5, CSS3, JavaScript, jQuery 3.7.1, and PHP 8+.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="ip-body">
    <header class="ip-header no-print">
        <div class="container ip-nav-bar">
            <a href="index.php" class="ip-brand">
                <img src="assets/images/logo.svg" alt="InternPulse Logo" width="38" height="38">
                <div>
                    <span class="ip-brand-name">InternPulse</span>
                    <span class="ip-brand-sub">Internship Portal</span>
                </div>
            </a>

            <button type="button" class="ip-burger" id="ipBurger" aria-label="Toggle Menu" aria-expanded="false" aria-controls="ipNav">
                <span></span><span></span><span></span>
            </button>

            <nav class="ip-nav" id="ipNav" aria-label="Main Navigation">
                <a href="index.php" class="ip-nav-link <?= $activePage === 'home' ? 'is-active' : '' ?>">Home</a>
                <a href="personal-details.php" class="ip-nav-link <?= $activePage === 'personal' ? 'is-active' : '' ?>">Personal</a>
                <?php if ($step1Done): ?>
                    <a href="academic-details.php" class="ip-nav-link <?= $activePage === 'academic' ? 'is-active' : '' ?>">Internship &amp; Academics</a>
                <?php else: ?>
                    <span class="ip-nav-link is-locked" title="Complete Step 1 first">Internship &amp; Academics</span>
                <?php endif; ?>
                <?php if ($submitted): ?>
                    <a href="confirmation.php" class="ip-nav-link <?= $activePage === 'confirmation' ? 'is-active' : '' ?>">Confirmation</a>
                <?php endif; ?>
                <?php if ($step1Done || $submitted): ?>
                    <a href="reset-session.php" class="ip-nav-reset">Reset Session</a>
                <?php else: ?>
                    <a href="personal-details.php" class="ip-nav-cta">Register Now</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container ip-flash-wrap no-print">
            <div class="ip-alert ip-alert-<?= e($flash['type']) ?>" role="status">
                <span><?= e($flash['message']) ?></span>
                <button type="button" class="ip-alert-close" aria-label="Dismiss">&times;</button>
            </div>
        </div>
    <?php endif; ?>
