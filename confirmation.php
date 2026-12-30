<?php
require_once __DIR__ . '/includes/init.php';
require_submitted();

$pageTitle   = 'Step 3: Internship Confirmation — InternPulse';
$activePage  = 'confirmation';
$currentStep = 3;

$personal = $_SESSION['internpulse']['personal'] ?? [];
$academic = $_SESSION['internpulse']['academic'] ?? [];
$refNo    = $_SESSION['internpulse']['reference_number'] ?? '';
$subTime  = $_SESSION['internpulse']['submitted_at'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>
<main class="ip-page-main">
    <div class="container ip-narrow">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ip-form-card ip-receipt-card" aria-labelledby="confirmTitle">
            <div class="ip-success-head">
                <div class="ip-check-ring" aria-hidden="true">&#10003;</div>
                <div>
                    <span class="ip-step-chip">Internship Application Submitted</span>
                    <h1 id="confirmTitle">Congratulations, <?= e($personal['full_name'] ?? 'Candidate') ?>!</h1>
                    <p>Your internship registration has been saved in your active PHP session.</p>
                </div>
            </div>

            <div class="ip-ref-banner">
                <div>
                    <span>Internship Reference Number</span>
                    <strong><?= e($refNo) ?></strong>
                </div>
                <div>
                    <span>Timestamp</span>
                    <strong><?= e($subTime) ?></strong>
                </div>
            </div>

            <div class="ip-summary-grid">
                <div class="ip-summary-card">
                    <h2>Candidate Personal Details</h2>
                    <dl class="ip-dl">
                        <div><dt>Full Name</dt><dd><?= e($personal['full_name'] ?? '') ?></dd></div>
                        <div><dt>Date of Birth</dt><dd><?= e($personal['dob'] ?? '') ?></dd></div>
                        <div><dt>Email Address</dt><dd><?= e($personal['email'] ?? '') ?></dd></div>
                        <div><dt>Mobile Number</dt><dd>+91 <?= e($personal['mobile'] ?? '') ?></dd></div>
                        <div><dt>Gender</dt><dd><?= e($personal['gender'] ?? '') ?></dd></div>
                        <div><dt>Nationality</dt><dd><?= e($personal['nationality'] ?? '') ?></dd></div>
                    </dl>
                </div>

                <div class="ip-summary-card">
                    <h2>Internship Track &amp; Academic Details</h2>
                    <dl class="ip-dl">
                        <div><dt>Internship Domain</dt><dd><?= e($academic['course'] ?? '') ?></dd></div>
                        <div><dt>Qualification</dt><dd><?= e($academic['qualification'] ?? '') ?></dd></div>
                        <div><dt>College / Institution</dt><dd><?= e($academic['institution'] ?? '') ?></dd></div>
                        <div><dt>Graduation / Year</dt><dd><?= e($academic['passing_year'] ?? '') ?></dd></div>
                        <div><dt>Residential Address</dt><dd><?= nl2br(e($academic['address'] ?? '')) ?></dd></div>
                        <?php if (!empty($academic['additional_info'])): ?>
                            <div><dt>Skills &amp; Notes</dt><dd><?= nl2br(e($academic['additional_info'])) ?></dd></div>
                        <?php endif; ?>
                        <div>
                            <dt>Resume / Document</dt>
                            <dd>
                                <?php if (!empty($academic['original_filename'])): ?>
                                    <?= e($academic['original_filename']) ?>
                                    (<?= e(format_bytes((int)($academic['file_size'] ?? 0))) ?>)
                                    &mdash; <code><?= e($academic['saved_filename'] ?? '') ?></code>
                                <?php else: ?>
                                    No document uploaded (Optional)
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="ip-session-notice">
                <strong>Session-Only Storage Notice:</strong> As specified by the VTU BCSL504 lab assignment, this portal stores candidate data temporarily in PHP <code>$_SESSION</code> rather than a permanent SQL database. Please print or save a PDF copy before ending your session.
            </div>

            <div class="ip-form-actions no-print">
                <a href="academic-details.php" class="btn btn-muted">&larr; Edit Track Details</a>
                <div class="ip-btn-group">
                    <button type="button" id="printApplicationBtn" class="btn btn-dark">&#128424; Print Application</button>
                    <form action="reset-session.php" method="post" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                        <button type="submit" class="btn btn-teal">Start New Registration</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
