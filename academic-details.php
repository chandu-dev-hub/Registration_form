<?php
require_once __DIR__ . '/includes/init.php';
require_step1();

$pageTitle   = 'Step 2: Internship Track & Academics — InternPulse';
$activePage  = 'academic';
$currentStep = 2;

$saved = $_SESSION['internpulse']['academic'] ?? [];

$values = [
    'course'          => $saved['course'] ?? '',
    'qualification'   => $saved['qualification'] ?? '',
    'institution'     => $saved['institution'] ?? '',
    'passing_year'    => $saved['passing_year'] ?? '',
    'address'         => $saved['address'] ?? '',
    'additional_info' => $saved['additional_info'] ?? '',
    'declaration'     => !empty($saved['declaration']),
];

$existingDoc = $saved['original_filename'] ?? '';
$errors      = [];
$currentYear = (int)date('Y');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors['general'] = 'Session security token expired. Please submit again.';
    } else {
        $values['course']          = trim((string)($_POST['course'] ?? ''));
        $values['qualification']   = trim((string)($_POST['qualification'] ?? ''));
        $values['institution']     = trim((string)($_POST['institution'] ?? ''));
        $values['passing_year']    = trim((string)($_POST['passing_year'] ?? ''));
        $values['address']         = trim((string)($_POST['address'] ?? ''));
        $values['additional_info'] = trim((string)($_POST['additional_info'] ?? ''));
        $values['declaration']     = isset($_POST['declaration']) && $_POST['declaration'] === '1';

        if (!in_array($values['course'], INTERNPULSE_TRACKS, true)) {
            $errors['course'] = 'Please select your preferred internship domain.';
        }

        if (!in_array($values['qualification'], INTERNPULSE_QUALIFICATIONS, true)) {
            $errors['qualification'] = 'Please select your highest/current qualification.';
        }

        if ($values['institution'] === '' || mb_strlen($values['institution']) < 3) {
            $errors['institution'] = 'Please enter your college or polytechnic name.';
        }

        if (!preg_match('/^\d{4}$/', $values['passing_year'])) {
            $errors['passing_year'] = 'Enter a 4-digit graduation/passing year.';
        } else {
            $yr = (int)$values['passing_year'];
            if ($yr < 2000 || $yr > $currentYear + 5) {
                $errors['passing_year'] = 'Year must be between 2000 and ' . ($currentYear + 5) . '.';
            }
        }

        if ($values['address'] === '' || mb_strlen($values['address']) < 10) {
            $errors['address'] = 'Please provide a complete residential address (min 10 characters).';
        }

        if (!$values['declaration']) {
            $errors['declaration'] = 'You must accept the candidate declaration before submitting.';
        }

        $uploadedMeta = [
            'original_filename' => $saved['original_filename'] ?? '',
            'saved_filename'    => $saved['saved_filename'] ?? '',
            'mime_type'         => $saved['mime_type'] ?? '',
            'file_size'         => $saved['file_size'] ?? 0,
        ];

        $newFileProvided = false;
        $tmpUploadPath   = '';

        if (isset($_FILES['supporting_doc']) && $_FILES['supporting_doc']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['supporting_doc'];

            if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
                $errors['supporting_doc'] = 'Uploaded file exceeds the 2 MB limit.';
            } elseif ($file['error'] !== UPLOAD_ERR_OK) {
                $errors['supporting_doc'] = 'File upload failed with error code ' . (int)$file['error'] . '.';
            } elseif ($file['size'] <= 0 || $file['size'] > INTERNPULSE_UPLOAD_MAX_BYTES) {
                $errors['supporting_doc'] = 'File size must be greater than 0 bytes and at most 2 MB.';
            } else {
                $origName = basename((string)$file['name']);
                $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                $allowedMime = [
                    'pdf'  => ['application/pdf'],
                    'jpg'  => ['image/jpeg'],
                    'jpeg' => ['image/jpeg'],
                    'png'  => ['image/png'],
                ];

                if (!array_key_exists($ext, $allowedMime)) {
                    $errors['supporting_doc'] = 'Invalid file format. Only PDF, JPG, JPEG, and PNG files are allowed.';
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $detected = (string)$finfo->file($file['tmp_name']);
                    if (!in_array($detected, $allowedMime[$ext], true)) {
                        $errors['supporting_doc'] = 'File MIME verification failed (' . $detected . ').';
                    } else {
                        $newFileProvided = true;
                        $tmpUploadPath   = $file['tmp_name'];
                        $uploadedMeta = [
                            'original_filename' => $origName,
                            'saved_filename'    => 'resume_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext,
                            'mime_type'         => $detected,
                            'file_size'         => (int)$file['size'],
                        ];
                    }
                }
            }
        }

        if (empty($errors) && $newFileProvided) {
            if (!is_dir(INTERNPULSE_UPLOAD_DIR)) {
                mkdir(INTERNPULSE_UPLOAD_DIR, 0755, true);
            }
            $dest = INTERNPULSE_UPLOAD_DIR . '/' . $uploadedMeta['saved_filename'];
            if (!move_uploaded_file($tmpUploadPath, $dest)) {
                $errors['supporting_doc'] = 'Could not store the uploaded file on the server.';
            } else {
                @chmod($dest, 0644);
                if (!empty($saved['saved_filename']) && $saved['saved_filename'] !== $uploadedMeta['saved_filename']) {
                    $oldPath = INTERNPULSE_UPLOAD_DIR . '/' . basename($saved['saved_filename']);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
            }
        }

        if (empty($errors)) {
            $_SESSION['internpulse']['academic'] = array_merge($values, $uploadedMeta);

            if (empty($_SESSION['internpulse']['submitted']) || empty($_SESSION['internpulse']['reference_number'])) {
                $_SESSION['internpulse']['reference_number'] = generate_reference_number();
            }
            $_SESSION['internpulse']['submitted']    = true;
            $_SESSION['internpulse']['submitted_at'] = date('d M Y, h:i A');

            header('Location: confirmation.php');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<main class="ip-page-main">
    <div class="container ip-narrow">
        <?php require_once __DIR__ . '/includes/stepper.php'; ?>

        <section class="ip-form-card" aria-labelledby="step2Title">
            <div class="ip-form-head">
                <span class="ip-step-chip">Step 2 of 3</span>
                <h1 id="step2Title">Internship Domain &amp; Academic Details</h1>
                <p>Select your internship track, academic details, and optionally attach your Resume or Marks Card.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="ip-alert ip-alert-error" role="alert">
                    <div>
                        <strong>Please correct the errors highlighted below.</strong>
                        <?php if (!empty($errors['general'])): ?>
                            <p><?= e($errors['general']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="academic-details.php" method="post" enctype="multipart/form-data" id="academicForm" class="ip-form" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">

                <div class="ip-grid-2">
                    <div class="ip-field ip-col-2 <?= isset($errors['course']) ? 'has-error' : '' ?>">
                        <label for="course">Internship Domain / Track Applying For <span class="req">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">-- Select Internship Track --</option>
                            <?php foreach (INTERNPULSE_TRACKS as $track): ?>
                                <option value="<?= e($track) ?>" <?= $values['course'] === $track ? 'selected' : '' ?>>
                                    <?= e($track) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="ip-err"><?= isset($errors['course']) ? e($errors['course']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['qualification']) ? 'has-error' : '' ?>">
                        <label for="qualification">Highest / Current Qualification <span class="req">*</span></label>
                        <select id="qualification" name="qualification" required>
                            <option value="">-- Select Qualification --</option>
                            <?php foreach (INTERNPULSE_QUALIFICATIONS as $qual): ?>
                                <option value="<?= e($qual) ?>" <?= $values['qualification'] === $qual ? 'selected' : '' ?>>
                                    <?= e($qual) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="ip-err"><?= isset($errors['qualification']) ? e($errors['qualification']) : '' ?></small>
                    </div>

                    <div class="ip-field <?= isset($errors['passing_year']) ? 'has-error' : '' ?>">
                        <label for="passing_year">Expected Graduation / Passing Year <span class="req">*</span></label>
                        <input
                            type="number"
                            id="passing_year"
                            name="passing_year"
                            value="<?= e($values['passing_year']) ?>"
                            placeholder="<?= e((string)($currentYear + 1)) ?>"
                            min="2000"
                            max="<?= e((string)($currentYear + 5)) ?>"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['passing_year']) ? e($errors['passing_year']) : '' ?></small>
                    </div>

                    <div class="ip-field ip-col-2 <?= isset($errors['institution']) ? 'has-error' : '' ?>">
                        <label for="institution">College / Polytechnic Institution Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="institution"
                            name="institution"
                            value="<?= e($values['institution']) ?>"
                            placeholder="e.g., Sir M. Visvesvaraya Institute of Technology, Bengaluru"
                            maxlength="160"
                            required
                        >
                        <small class="ip-err"><?= isset($errors['institution']) ? e($errors['institution']) : '' ?></small>
                    </div>

                    <div class="ip-field ip-col-2 <?= isset($errors['address']) ? 'has-error' : '' ?>">
                        <label for="address">Residential Address <span class="req">*</span></label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Street, Area, City, State, PIN Code"
                            maxlength="350"
                            required
                        ><?= e($values['address']) ?></textarea>
                        <small class="ip-err"><?= isset($errors['address']) ? e($errors['address']) : '' ?></small>
                    </div>

                    <div class="ip-field ip-col-2">
                        <label for="additional_info">Technical Skills &amp; Availability Notes <span class="opt">(Optional)</span></label>
                        <textarea
                            id="additional_info"
                            name="additional_info"
                            rows="2"
                            placeholder="Key skills (Python, Java, AI/ML, MySQL, OS, Networks), USN, or preferred start month..."
                            maxlength="300"
                        ><?= e($values['additional_info']) ?></textarea>
                    </div>

                    <div class="ip-field ip-col-2 <?= isset($errors['supporting_doc']) ? 'has-error' : '' ?>">
                        <label for="supporting_doc">Resume / Supporting Document Upload <span class="opt">(Optional &bull; PDF, JPG, JPEG, PNG &bull; Max 2 MB)</span></label>
                        <label class="ip-upload-box" for="supporting_doc" id="uploadBox">
                            <input
                                type="file"
                                id="supporting_doc"
                                name="supporting_doc"
                                accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                            >
                            <span class="ip-upload-icon">&#128206;</span>
                            <span class="ip-upload-text" id="selectedFileText">
                                <?php if ($existingDoc !== ''): ?>
                                    Uploaded previously: <?= e($existingDoc) ?> (select file to replace)
                                <?php else: ?>
                                    Click to choose your Resume or Academic Document
                                <?php endif; ?>
                            </span>
                            <small>Allowed: PDF, JPG, JPEG, PNG up to 2 MB</small>
                        </label>
                        <small class="ip-err"><?= isset($errors['supporting_doc']) ? e($errors['supporting_doc']) : '' ?></small>
                    </div>

                    <div class="ip-field ip-col-2 <?= isset($errors['declaration']) ? 'has-error' : '' ?>">
                        <label class="ip-checkbox">
                            <input type="checkbox" id="declaration" name="declaration" value="1" <?= $values['declaration'] ? 'checked' : '' ?> required>
                            <span>I declare that the candidate details and internship preferences provided above are genuine and accurate. <span class="req">*</span></span>
                        </label>
                        <small class="ip-err"><?= isset($errors['declaration']) ? e($errors['declaration']) : '' ?></small>
                    </div>
                </div>

                <div class="ip-form-actions">
                    <a href="personal-details.php" class="btn btn-muted">&larr; Back to Personal</a>
                    <button type="submit" class="btn btn-teal">Submit Internship Registration &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
