<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

$old = pull_old_input();
$errors = pull_form_errors();

$pageTitle = 'Apply for admission';
$activeNav = 'apply';

$value = static fn (string $key, string $default = ''): string => e($old[$key] ?? $default);
$selected = static fn (string $key, string $option): string => (($old[$key] ?? '') === $option) ? 'selected' : '';
$invalid = static fn (string $key): string => isset($errors[$key]) ? ' is-invalid' : '';
$error = static fn (string $key): string => isset($errors[$key])
    ? '<div class="invalid-feedback d-block">' . e($errors[$key]) . '</div>'
    : '';

$intakeYear = admission_intake_year();
$maxDob = (new DateTimeImmutable('-15 years'))->format('Y-m-d');
$minDob = (new DateTimeImmutable('-80 years'))->format('Y-m-d');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="apply-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <div class="hero-copy">
                        <span class="eyebrow">Admissions <?= $intakeYear ?>/<?= $intakeYear + 1 ?></span>
                        <h1 class="hero-title">Your future starts <span class="accent tw-whitespace-nowrap">at DIT.</span></h1>
                        <p class="hero-lead">
                            Join a community of practical thinkers and industry-ready professionals.
                            Complete the form below to apply for the <?= $intakeYear ?>/<?= $intakeYear + 1 ?> academic year.
                        </p>
                        <div class="hero-chips">
                            <span class="hero-chip"><i class="bi bi-mortarboard"></i>Certificate, diploma &amp; degree</span>
                            <span class="hero-chip"><i class="bi bi-clock"></i>About 8 minutes</span>
                            <span class="hero-chip"><i class="bi bi-phone"></i>Mobile friendly</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <aside class="hero-panel" aria-label="Admissions at a glance">
                        <div class="hero-panel-top">
                            <div>
                                <span class="hero-panel-label">Applications open</span>
                                <p class="hero-panel-year"><?= $intakeYear ?>/<?= $intakeYear + 1 ?></p>
                            </div>
                            <span class="live-badge">Open</span>
                        </div>
                        <ul class="hero-panel-list">
                            <li>
                                <i class="bi bi-calendar3"></i>
                                <div>
                                    <strong>September intake</strong>
                                    <span>Classes begin in the next academic year</span>
                                </div>
                            </li>
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <strong>Dar es Salaam campus</strong>
                                    <span>Bibi Titi Mohamed Road, Tanzania</span>
                                </div>
                            </li>
                            <li>
                                <i class="bi bi-layers"></i>
                                <div>
                                    <strong>Flexible study modes</strong>
                                    <span>Full-time, evening and weekend options</span>
                                </div>
                            </li>
                        </ul>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <section class="apply-main" aria-label="Application form">
        <div class="container">
            <div class="row g-4 g-xl-5 align-items-start">
                <div class="col-lg-8">
                    <form class="form-card needs-validation" id="applicationForm" action="submit.php" method="post" enctype="multipart/form-data" novalidate>
                        <?= csrf_field() ?>

                        <div class="form-intro">
                            <div class="d-flex align-items-center gap-3">
                                <span class="icon-box" aria-hidden="true"><i class="bi bi-file-earmark-text"></i></span>
                                <div>
                                    <h2 class="form-intro-title">Application for admission</h2>
                                    <p>Fields marked <span class="req">*</span> are required.</p>
                                </div>
                            </div>
                            <span class="save-note"><i class="bi bi-shield-check"></i>Your information is handled securely</span>
                        </div>

                        <?php if ($errors): ?>
                            <div class="p-3 p-md-4 pb-0">
                                <div class="alert-dit" role="alert">
                                    <i class="bi bi-exclamation-octagon"></i>
                                    <div>
                                        <strong>Please correct <?= count($errors) ?> <?= count($errors) === 1 ? 'item' : 'items' ?> before submitting.</strong>
                                        <ul>
                                            <?php foreach (array_slice($errors, 0, 5, true) as $message): ?>
                                                <li><?= e($message) ?></li>
                                            <?php endforeach; ?>
                                            <?php if (count($errors) > 5): ?>
                                                <li>And <?= count($errors) - 5 ?> more. Check the highlighted fields below.</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <section class="form-section" aria-labelledby="section-personal">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">01</span>
                                <div>
                                    <h3 class="section-title" id="section-personal">Personal details</h3>
                                    <p class="section-desc">Tell us how you are officially registered.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label" for="first_name">First name <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('first_name') ?>" id="first_name" name="first_name" type="text" value="<?= $value('first_name') ?>" maxlength="80" autocomplete="given-name" placeholder="e.g. Amina" required>
                                    <?= $error('first_name') ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="middle_name">Middle name</label>
                                    <input class="form-control<?= $invalid('middle_name') ?>" id="middle_name" name="middle_name" type="text" value="<?= $value('middle_name') ?>" maxlength="80" autocomplete="additional-name" placeholder="Optional">
                                    <?= $error('middle_name') ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="last_name">Surname <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('last_name') ?>" id="last_name" name="last_name" type="text" value="<?= $value('last_name') ?>" maxlength="80" autocomplete="family-name" placeholder="e.g. Mushi" required>
                                    <?= $error('last_name') ?>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="gender">Gender <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('gender') ?>" id="gender" name="gender" required>
                                        <option value="">Select gender</option>
                                        <option value="Female" <?= $selected('gender', 'Female') ?>>Female</option>
                                        <option value="Male" <?= $selected('gender', 'Male') ?>>Male</option>
                                    </select>
                                    <?= $error('gender') ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="date_of_birth">Date of birth <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('date_of_birth') ?>" id="date_of_birth" name="date_of_birth" type="date" value="<?= $value('date_of_birth') ?>" min="<?= $minDob ?>" max="<?= $maxDob ?>" autocomplete="bday" required>
                                    <div class="form-text">Applicants must be at least 15 years old.</div>
                                    <?= $error('date_of_birth') ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="nationality">Nationality <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('nationality') ?>" id="nationality" name="nationality" type="text" value="<?= $value('nationality', 'Tanzanian') ?>" maxlength="80" autocomplete="country-name" required>
                                    <?= $error('nationality') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="national_id">National ID / NIDA number</label>
                                    <div class="input-group">
                                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-person-vcard"></i></span>
                                        <input class="form-control<?= $invalid('national_id') ?>" id="national_id" name="national_id" type="text" value="<?= $value('national_id') ?>" maxlength="50" placeholder="Optional">
                                    </div>
                                    <?= $error('national_id') ?>
                                </div>
                            </div>
                        </section>

                        <section class="form-section" aria-labelledby="section-contact">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">02</span>
                                <div>
                                    <h3 class="section-title" id="section-contact">Contact &amp; address</h3>
                                    <p class="section-desc">We will use these details to contact you about your application.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address <span class="req">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-envelope"></i></span>
                                        <input class="form-control<?= $invalid('email') ?>" id="email" name="email" type="email" value="<?= $value('email') ?>" maxlength="150" autocomplete="email" placeholder="you@example.com" required>
                                    </div>
                                    <?= $error('email') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Mobile number <span class="req">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                        <input class="form-control<?= $invalid('phone') ?>" id="phone" name="phone" type="tel" value="<?= $value('phone') ?>" maxlength="30" autocomplete="tel" placeholder="+255 712 345 678" pattern="[+0-9][0-9 ()-]{8,29}" required>
                                    </div>
                                    <?= $error('phone') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="region">Region <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('region') ?>" id="region" name="region" autocomplete="address-level1" required>
                                        <option value="">Select region</option>
                                        <?php foreach (region_list() as $region): ?>
                                            <option value="<?= e($region) ?>" <?= $selected('region', $region) ?>><?= e($region) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= $error('region') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="district">District / town <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('district') ?>" id="district" name="district" type="text" value="<?= $value('district') ?>" maxlength="80" autocomplete="address-level2" placeholder="e.g. Kinondoni" required>
                                    <?= $error('district') ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="postal_address">Postal address</label>
                                    <input class="form-control<?= $invalid('postal_address') ?>" id="postal_address" name="postal_address" type="text" value="<?= $value('postal_address') ?>" maxlength="255" autocomplete="street-address" placeholder="P.O. Box and street, optional">
                                    <?= $error('postal_address') ?>
                                </div>
                            </div>
                        </section>

                        <section class="form-section" aria-labelledby="section-programme">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">03</span>
                                <div>
                                    <h3 class="section-title" id="section-programme">Programme choice</h3>
                                    <p class="section-desc">Select the programme you want to join and how you want to study.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="entry_level">Entry level <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('entry_level') ?>" id="entry_level" name="entry_level" required>
                                        <option value="">Select entry level</option>
                                        <option value="Certificate" <?= $selected('entry_level', 'Certificate') ?>>Certificate</option>
                                        <option value="Diploma" <?= $selected('entry_level', 'Diploma') ?>>Diploma</option>
                                        <option value="Degree" <?= $selected('entry_level', 'Degree') ?>>Degree</option>
                                    </select>
                                    <?= $error('entry_level') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="study_mode">Study mode <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('study_mode') ?>" id="study_mode" name="study_mode" required>
                                        <option value="">Select study mode</option>
                                        <option value="Full-time" <?= $selected('study_mode', 'Full-time') ?>>Full-time</option>
                                        <option value="Evening" <?= $selected('study_mode', 'Evening') ?>>Evening</option>
                                        <option value="Weekend" <?= $selected('study_mode', 'Weekend') ?>>Weekend</option>
                                    </select>
                                    <?= $error('study_mode') ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="programme">Preferred programme <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('programme') ?>" id="programme" name="programme" required>
                                        <option value="">Choose a programme</option>
                                        <?php foreach (programmes() as $group => $items): ?>
                                            <optgroup label="<?= e($group) ?>">
                                                <?php foreach ($items as $programme): ?>
                                                    <option value="<?= e($programme) ?>" <?= $selected('programme', $programme) ?>><?= e($programme) ?></option>
                                                <?php endforeach; ?>
                                            </optgroup>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">You can compare all available programmes in the <a href="#programmes">programme list below</a>.</div>
                                    <?= $error('programme') ?>
                                </div>
                            </div>
                        </section>

                        <section class="form-section" aria-labelledby="section-academic">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">04</span>
                                <div>
                                    <h3 class="section-title" id="section-academic">Academic background</h3>
                                    <p class="section-desc">Share your most recent school or college results.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="previous_school">Previous school / college <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('previous_school') ?>" id="previous_school" name="previous_school" type="text" value="<?= $value('previous_school') ?>" maxlength="180" placeholder="Name of institution" required>
                                    <?= $error('previous_school') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="qualification">Highest qualification <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('qualification') ?>" id="qualification" name="qualification" required>
                                        <option value="">Select qualification</option>
                                        <option value="CSEE" <?= $selected('qualification', 'CSEE') ?>>CSEE (O-Level)</option>
                                        <option value="ACSEE" <?= $selected('qualification', 'ACSEE') ?>>ACSEE (A-Level)</option>
                                        <option value="Diploma" <?= $selected('qualification', 'Diploma') ?>>Diploma</option>
                                        <option value="Other" <?= $selected('qualification', 'Other') ?>>Other</option>
                                    </select>
                                    <?= $error('qualification') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="graduation_year">Year completed <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('graduation_year') ?>" id="graduation_year" name="graduation_year" type="number" value="<?= $value('graduation_year') ?>" min="1990" max="<?= date('Y') ?>" inputmode="numeric" placeholder="<?= date('Y') ?>" required>
                                    <?= $error('graduation_year') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="index_number">Index / registration number</label>
                                    <input class="form-control<?= $invalid('index_number') ?>" id="index_number" name="index_number" type="text" value="<?= $value('index_number') ?>" maxlength="50" placeholder="Optional">
                                    <?= $error('index_number') ?>
                                </div>
                            </div>
                        </section>

                        <section class="form-section" aria-labelledby="section-guardian">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">05</span>
                                <div>
                                    <h3 class="section-title" id="section-guardian">Parent or guardian</h3>
                                    <p class="section-desc">Provide an emergency contact or the person supporting your studies.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="guardian_name">Full name <span class="req">*</span></label>
                                    <input class="form-control<?= $invalid('guardian_name') ?>" id="guardian_name" name="guardian_name" type="text" value="<?= $value('guardian_name') ?>" maxlength="150" placeholder="Parent or guardian name" required>
                                    <?= $error('guardian_name') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="guardian_relationship">Relationship <span class="req">*</span></label>
                                    <select class="form-select<?= $invalid('guardian_relationship') ?>" id="guardian_relationship" name="guardian_relationship" required>
                                        <option value="">Select relationship</option>
                                        <?php foreach (['Parent', 'Father', 'Mother', 'Sibling', 'Sponsor', 'Other'] as $relationship): ?>
                                            <option value="<?= e($relationship) ?>" <?= $selected('guardian_relationship', $relationship) ?>><?= e($relationship) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= $error('guardian_relationship') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="guardian_phone">Phone number <span class="req">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" aria-hidden="true"><i class="bi bi-telephone"></i></span>
                                        <input class="form-control<?= $invalid('guardian_phone') ?>" id="guardian_phone" name="guardian_phone" type="tel" value="<?= $value('guardian_phone') ?>" maxlength="30" placeholder="+255 754 123 456" pattern="[+0-9][0-9 ()-]{8,29}" required>
                                    </div>
                                    <?= $error('guardian_phone') ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="guardian_occupation">Occupation</label>
                                    <input class="form-control<?= $invalid('guardian_occupation') ?>" id="guardian_occupation" name="guardian_occupation" type="text" value="<?= $value('guardian_occupation') ?>" maxlength="100" placeholder="Optional">
                                    <?= $error('guardian_occupation') ?>
                                </div>
                            </div>
                        </section>

                        <section class="form-section" aria-labelledby="section-supporting">
                            <div class="section-head">
                                <span class="section-number" aria-hidden="true">06</span>
                                <div>
                                    <h3 class="section-title" id="section-supporting">Supporting information</h3>
                                    <p class="section-desc">Help the admissions team get to know you a little better.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label" for="motivation">Why do you want to join this programme?</label>
                                    <textarea class="form-control<?= $invalid('motivation') ?>" id="motivation" name="motivation" maxlength="1200" rows="5" placeholder="Tell us about your goals and why this programme is a good fit (optional)."><?= $value('motivation') ?></textarea>
                                    <div class="form-text d-flex justify-content-between">
                                        <span>Optional, up to 1,200 characters.</span>
                                        <span id="motivationCount">0 / 1200</span>
                                    </div>
                                    <?= $error('motivation') ?>
                                </div>
                                <div class="col-md-5">
                                    <span class="form-label d-block">Passport photo</span>
                                    <label class="photo-upload" for="photo">
                                        <span class="photo-upload-icon" id="photoPreview" aria-hidden="true"><i class="bi bi-camera"></i></span>
                                        <span>
                                            <span class="photo-upload-title">Upload a recent photo</span>
                                            <span class="photo-upload-hint">JPG, PNG or WebP · max 2 MB</span>
                                        </span>
                                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-max-bytes="<?= MAX_PHOTO_BYTES ?>">
                                    </label>
                                    <?= $error('photo') ?>
                                </div>
                                <div class="col-12">
                                    <div class="declaration-box">
                                        <div class="form-check">
                                            <input class="form-check-input<?= $invalid('declaration') ?>" id="declaration" name="declaration" type="checkbox" value="1" <?= !empty($old['declaration']) ? 'checked' : '' ?> required>
                                            <label class="form-check-label" for="declaration">
                                                I declare that the information provided in this application is true and complete.
                                                I understand that false information may lead to my application being rejected or my admission being withdrawn. <span class="req">*</span>
                                            </label>
                                        </div>
                                        <?= $error('declaration') ?>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="form-actions">
                            <p class="form-actions-note">
                                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                                By submitting, you confirm that DIT may contact you using the details above about your application.
                            </p>
                            <button class="btn-dit" type="submit">
                                Submit application
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4">
                    <aside class="apply-aside" aria-label="Application help">
                        <div class="aside-card aside-card-dark">
                            <span class="aside-kicker">Application checklist</span>
                            <h2 class="aside-title">Before you start</h2>
                            <ul class="checklist">
                                <li><i class="bi bi-check-lg"></i><span>Your names exactly as they appear on your ID or certificate.</span></li>
                                <li><i class="bi bi-check-lg"></i><span>A working email address and phone number.</span></li>
                                <li><i class="bi bi-check-lg"></i><span>Your school, qualification and completion year.</span></li>
                                <li><i class="bi bi-check-lg"></i><span>A recent passport-size photo (optional).</span></li>
                            </ul>
                            <div class="aside-divider"></div>
                            <span class="aside-kicker">Application deadline</span>
                            <p class="deadline-date">30 September <?= $intakeYear ?></p>
                            <p class="deadline-note">Late applications may not be considered for the current intake.</p>
                        </div>

                        <div class="aside-card" id="help">
                            <span class="aside-kicker">Need help?</span>
                            <h2 class="aside-title">Admissions office</h2>
                            <div class="help-row">
                                <i class="bi bi-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <a href="mailto:admissions@dit.ac.tz">admissions@dit.ac.tz</a>
                                </div>
                            </div>
                            <div class="help-row">
                                <i class="bi bi-telephone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <a href="tel:+255222150000">+255 22 215 0000</a>
                                </div>
                            </div>
                            <div class="help-row">
                                <i class="bi bi-clock"></i>
                                <div>
                                    <strong>Office hours</strong>
                                    <span>Monday to Friday, 08:00–16:00</span>
                                </div>
                            </div>
                        </div>

                        <div class="aside-card">
                            <span class="aside-kicker">Your data</span>
                            <h2 class="aside-title">Stored securely</h2>
                            <p class="aside-note">
                                Your application is saved directly to the admissions database and is only visible to authorised staff.
                            </p>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    <section class="guide-section" id="guide">
        <div class="container">
            <div class="guide-head">
                <span class="eyebrow eyebrow-center">How it works</span>
                <h2>Three steps to join DIT</h2>
                <p>Submit your application online, then keep an eye on your email for the next steps.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-card-number">01</span>
                        <h3>Complete the form</h3>
                        <p>Fill in your personal, contact, programme and academic details. It takes about eight minutes.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-card-number">02</span>
                        <h3>Receive your number</h3>
                        <p>After submitting, you will immediately receive a unique DIT application number.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="step-card">
                        <span class="step-card-number">03</span>
                        <h3>Wait for review</h3>
                        <p>The admissions team will review your details and contact you using the email or phone number provided.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="guide-section programmes-guide" id="programmes">
        <div class="container">
            <div class="programme-panel">
                <div class="programme-panel-head">
                    <h3>Available programmes</h3>
                    <span>Admissions <?= $intakeYear ?>/<?= $intakeYear + 1 ?></span>
                </div>
                <div class="row g-0">
                    <?php foreach (programmes() as $group => $items): ?>
                        <div class="col-md-4">
                            <div class="programme-column">
                                <h4><?= e(str_replace(' programmes', '', $group)) ?></h4>
                                <ul class="programme-list">
                                    <?php foreach ($items as $programme): ?>
                                        <li><i class="bi bi-mortarboard" aria-hidden="true"></i><span><?= e($programme) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
