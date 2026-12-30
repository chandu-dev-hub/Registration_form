<?php
if (!isset($currentStep)) {
    $currentStep = 1;
}
$step1Done = !empty($_SESSION['internpulse']['step1_completed']);
$submitted = !empty($_SESSION['internpulse']['submitted']);
?>
<div class="ip-stepper no-print" aria-label="Internship Registration Steps">
    <div class="ip-step <?= $currentStep === 1 ? 'is-active' : ($step1Done ? 'is-done' : '') ?>">
        <span class="ip-step-num"><?= ($step1Done && $currentStep > 1) ? '&#10003;' : '1' ?></span>
        <div>
            <strong>Candidate Details</strong>
            <small>Identity &amp; contact</small>
        </div>
    </div>
    <div class="ip-step-line <?= $step1Done ? 'is-done' : '' ?>"></div>
    <div class="ip-step <?= $currentStep === 2 ? 'is-active' : ($submitted ? 'is-done' : '') ?>">
        <span class="ip-step-num"><?= ($submitted && $currentStep > 2) ? '&#10003;' : '2' ?></span>
        <div>
            <strong>Track &amp; Resume</strong>
            <small>Domain, college &amp; upload</small>
        </div>
    </div>
    <div class="ip-step-line <?= $submitted ? 'is-done' : '' ?>"></div>
    <div class="ip-step <?= $currentStep === 3 ? 'is-active is-done' : '' ?>">
        <span class="ip-step-num"><?= $currentStep === 3 ? '&#10003;' : '3' ?></span>
        <div>
            <strong>Confirmation Slip</strong>
            <small>Reference ID &amp; print</small>
        </div>
    </div>
</div>
