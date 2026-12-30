<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle  = 'InternPulse — Launch Your Industry Internship Journey';
$activePage = 'home';

$step1Done = !empty($_SESSION['internpulse']['step1_completed']);
$submitted = !empty($_SESSION['internpulse']['submitted']);

require_once __DIR__ . '/includes/header.php';
?>
<main>
    <!-- Centered Editorial Hero -->
    <section class="ip-hero">
        <div class="container ip-hero-inner">
            <span class="ip-pill">Internship Intake <?= date('Y') ?>–<?= date('y') + 1 ?> &bull; Online Registration Open</span>
            <h1>Launch Your Industry <span class="text-teal">Internship Journey.</span></h1>
            <p class="ip-hero-lead">
                Welcome to <strong>InternPulse</strong>. Register for engineering internships and technical training tracks in three guided, PHP-session-protected steps — submit your candidate profile, choose your internship domain, upload your resume or marksheet, and print an instant confirmation receipt.
            </p>

            <div class="ip-hero-cta">
                <?php if ($submitted): ?>
                    <a href="confirmation.php" class="btn btn-teal btn-lg">View Registration Receipt &rarr;</a>
                    <form action="reset-session.php" method="post" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">
                        <button type="submit" class="btn btn-outline btn-lg">Start New Registration</button>
                    </form>
                <?php elseif ($step1Done): ?>
                    <a href="academic-details.php" class="btn btn-teal btn-lg">Continue to Internship Track &rarr;</a>
                    <a href="personal-details.php" class="btn btn-outline btn-lg">Review Candidate Info</a>
                <?php else: ?>
                    <a href="personal-details.php" class="btn btn-teal btn-lg" id="startApplicationBtn">Start Internship Registration &rarr;</a>
                    <a href="#stages" class="btn btn-outline btn-lg">Explore 3-Step Process</a>
                <?php endif; ?>
            </div>

            <!-- Horizontal 3-Stage Process Ribbon -->
            <div class="ip-ribbon" id="stages">
                <div class="ribbon-item">
                    <span class="ribbon-num">01</span>
                    <div>
                        <h3>Candidate Information</h3>
                        <p>Full name, DOB, valid email, 10-digit Indian mobile, gender &amp; nationality.</p>
                    </div>
                </div>
                <div class="ribbon-item">
                    <span class="ribbon-num">02</span>
                    <div>
                        <h3>Track, Academics &amp; Resume</h3>
                        <p>Internship domain choice, qualification, college details &amp; optional 2 MB PDF/PNG/JPG upload.</p>
                    </div>
                </div>
                <div class="ribbon-item">
                    <span class="ribbon-num">03</span>
                    <div>
                        <h3>Instant Registration Slip</h3>
                        <p>Unique PHP-generated reference number &amp; clean print-ready internship summary.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Bento Grid -->
    <section class="ip-section ip-section-muted">
        <div class="container">
            <div class="ip-sec-head">
                <span class="ip-eyebrow">Portal Benefits</span>
                <h2>Built for Smooth Internship Onboarding</h2>
            </div>

            <div class="bento-2x2">
                <article class="ip-card">
                    <div class="ip-card-badge">Validation</div>
                    <h3>Dual-Layer Form Accuracy</h3>
                    <p>jQuery 3.7.1 checks formats immediately in the browser while PHP 8+ validates every field on the server and preserves values on error.</p>
                </article>
                <article class="ip-card">
                    <div class="ip-card-badge">Sessions</div>
                    <h3>Protected Step Guards</h3>
                    <p>PHP Sessions track registration progress so applicants cannot jump ahead to later pages without completing Step 1.</p>
                </article>
                <article class="ip-card">
                    <div class="ip-card-badge">Resume Vault</div>
                    <h3>MIME-Checked Upload Security</h3>
                    <p>Supports optional resume or marksheet uploads (PDF, JPG, JPEG, PNG up to 2 MB) with random naming and execution protection.</p>
                </article>
                <article class="ip-card">
                    <div class="ip-card-badge">Confirmation</div>
                    <h3>One-Click Print Summary</h3>
                    <p>Generates an <code>IP-2026-...</code> registration code and formats a distraction-free printable slip via Post-Redirect-Get.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Coordinator Contact Card -->
    <section class="ip-section">
        <div class="container">
            <div class="ip-support-box">
                <div>
                    <span class="ip-eyebrow">Internship Cell Helpdesk</span>
                    <h2>Need Help Selecting a Domain?</h2>
                    <p>Reach the Training &amp; Placement Support Desk Monday through Saturday, 9:00 AM – 5:30 PM IST.</p>
                </div>
                <div class="ip-support-details">
                    <div><span>Email</span><strong><a href="mailto:internships@internpulse.edu.in">internships@internpulse.edu.in</a></strong></div>
                    <div><span>Phone</span><strong>+91 80 4155 6200</strong></div>
                    <div><span>Location</span><strong>Bengaluru, Karnataka</strong></div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
