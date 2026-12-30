<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle   = 'Step 1: Candidate Information — InternPulse';
$activePage  = 'personal';
$currentStep = 1;

$saved = $_SESSION['internpulse']['personal'] ?? [];

$values = [
    'full_name'   => $saved['full_name'] ?? '',
    'dob'         => $saved['dob'] ?? '',
    'email'       => $saved['email'] ?? '',
    'mobile'      => $saved['mobile'] ?? '',
    'gender'      => $saved['gender'] ?? '',
    'nationality' => $saved['nationality'] ?? 'Indian',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Session security token mismatch. Please resubmit the form.';
    } else {
        $values['full_name']   = trim((string)($_POST['full_name'] ?? ''));
        $values['dob']         = trim((string)($_POST['dob'] ?? ''));
        $values['email']       = trim((string)($_POST['email'] ?? ''));
        $values['mobile']      = trim((string)($_POST['mobile'] ?? ''));
        $values['gender']      = trim((string)($_POST['gender'] ?? ''));
        $values['nationality'] = trim((string)($_POST['nationality'] ?? ''));

        if ($values['full_name'] === '' || mb_strlen($values['full_name']) < 2) {
            $errors['full_name'] = 'Please enter your full name (at least 2 characters).';
        } elseif (!preg_match('/^[\p{L}\s.\'-]+$/u', $values['full_name'])) {
            $errors['full_name'] = 'Full name may only contain letters, spaces, periods, hyphens, and apostrophes.';
        }

        if ($values['dob'] === '') {
            $errors['dob'] = 'Please enter your date of birth.';
        } else {
            $dobObj = DateTimeImmutable::createFromFormat('Y-m-d', $values['dob']);
            $dobErr = DateTimeImmutable::getLastErrors();
            $hasErr = is_array($dobErr) && ($dobErr['warning_count'] > 0 || $dobErr['error_count'] > 0);
            if (!$dobObj || $hasErr || $dobObj->format('Y-m-d') !== $values['dob']) {
                $errors['dob'] = 'Please enter a valid date in YYYY-MM-DD format.';
            } else {
                $today = new DateTimeImmutable('today');
                if ($dobObj >= $today) {
                    $errors['dob'] = 'Date of birth cannot be today or in the future.';
                } else {
                    $age = $dobObj->diff($today)->y;
                    if ($age < 15 || $age > 70) {
                        $errors['dob'] = 'Candidate age for internship must be between 15 and 70 years.';
                    }
                }
            }
        }

        if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if (!preg_match('/^\d{10}$/', $values['mobile'])) {
            $errors['mobile'] = 'Enter an exact 10-digit Indian mobile number.';
        }

        if (!in_array($values['gender'], INTERNPULSE_GENDERS, true)) {
            $errors['gender'] = 'Please select a gender option.';
        }

        if ($values['nationality'] === '' || mb_strlen($values['nationality']) < 2) {
            $errors['nationality'] = 'Please enter your nationality.';
        } elseif (!preg_match('/^[\p{L}\s-]+$/u', $values['nationality'])) {
            $errors['nationality'] = 'Nationality may only contain letters, spaces, and hyphens.';
        }

        if (empty($errors)) {
            $_SESSION['internpulse']['personal']        = $values;
            $_SESSION['internpulse']['step1_completed'] = true;

            header('Location: academic-details.php');
            exit;
        }
    }
}

$maxDob = date('Y-m-d', strtotime('-15 years'));
$minDob = date('Y-m-d', strtotime('-70 years'));

require_once __DIR__ . '/includes/header.php';
?>
<main class="ip-page-main">
    <div class="container ip-narrow">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ip-form-card" aria-labelledby="step1Title">
            <div class="ip-form-head">
                <span class="ip-step-chip">Step 1 of 3</span>
                <h1 id="step1Title">Candidate Personal Information</h1>
                <p>Enter your verified candidate details below. Fields marked <span class="req">*</span> are required.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="ip-alert ip-alert-error" role="alert">
                    <div>
                        <strong>Please resolve the errors below before continuing:</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?= e($errors['general']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="personal-details.php" method="post" id="personalForm" class="ip-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">

                <div class="ip-grid-2">
                    <div class="ip-field ip-col-2 <?= isset($errors['full_name']) ? 'has-error' : '' ?>">
                        <label for="full_name">Full Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="<?= e($values['full_name']) ?>"
                            placeholder="e.g., Chandrashekhar P Pujari"
                            maxlength="100"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['full_name']) ? e($errors['full_name']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['dob']) ? 'has-error' : '' ?>">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            value="<?= e($values['dob']) ?>"
                            min="<?= e($minDob) ?>"
                            max="<?= e($maxDob) ?>"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['dob']) ? e($errors['dob']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['nationality']) ? 'has-error' : '' ?>">
                        <label for="nationality">Nationality <span class="req">*</span></label>
                        <input
                            type="text"
                            id="nationality"
                            name="nationality"
                            value="<?= e($values['nationality']) ?>"
                            placeholder="Indian"
                            maxlength="60"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['nationality']) ? e($errors['nationality']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($values['email']) ?>"
                            placeholder="chandupujari858@gmail.com"
                            maxlength="120"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['email']) ? e($errors['email']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['mobile']) ? 'has-error' : '' ?>">
                        <label for="mobile">Mobile Number (10 digits) <span class="req">*</span></label>
                        <div class="ip-tel-group">
                            <span>+91</span>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                value="<?= e($values['mobile']) ?>"
                                placeholder="7337673770"
                                inputmode="numeric"
                                maxlength="10"
                                required
                            >
                        </div>
                        <small class="ip-err"><?= isset($errors['mobile']) ? e($errors['mobile']) : '' ?></small>
                    </div>

                    <div class="ip-field ip-col-2 <?= isset($errors['gender']) ? 'has-error' : '' ?>">
                        <span class="ip-radio-label">Gender <span class="req">*</span></span>
                        <div class="ip-radio-group">
                            <?php foreach (INTERNPULSE_GENDERS as $g): ?>
                                <label class="ip-radio-pill">
                                    <input
                                        type="radio"
                                        name="gender"
                                        value="<?= e($g) ?>"
                                        <?= $values['gender'] === $g ? 'checked' : '' ?>
                                        required
                                    >
                                    <span><?= e($g) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <small class="ip-err"><?= isset($errors['gender']) ? e($errors['gender']) : '' ?></small>
                    </div>
                </div>

                <div class="ip-form-actions">
                    <a href="index.php" class="btn btn-muted">&larr; Back to Home</a>
                    <button type="submit" class="btn btn-teal">Save &amp; Choose Internship Track &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
