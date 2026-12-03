<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old']);

function old(string $key, array $old): string {
    return htmlspecialchars((string)($old[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/validation.js" defer></script>
</head>
<body>
<main class="page">

    <section class="form-panel">
        <div class="form-heading">
            <p class="eyebrow">WELCOME</p>
            <h2>Student registration</h2>
            <p>Fields marked <span class="required">*</span> are required.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert error" role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="registrationForm" action="register.php" method="POST" novalidate>
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-grid">
                <div class="field full">
                    <label for="full_name">Full name <span class="required">*</span></label>
                    <input id="full_name" name="full_name" type="text" maxlength="120"
                           autocomplete="name" placeholder="e.g. Alex M. Tanyi"
                           value="<?= old('full_name', $old) ?>" required>
                    <small class="field-error" id="full_name_error"></small>
                </div>

                <div class="field">
                    <label for="email">Email address <span class="required">*</span></label>
                    <input id="email" name="email" type="email" maxlength="190"
                           autocomplete="email" placeholder="you@example.com"
                           value="<?= old('email', $old) ?>" required>
                    <small class="field-error" id="email_error"></small>
                </div>

                <div class="field">
                    <label for="phone">Phone number <span class="required">*</span></label>
                    <input id="phone" name="phone" type="tel" maxlength="30"
                           autocomplete="tel" placeholder="+237 6XX XXX XXX"
                           value="<?= old('phone', $old) ?>" required>
                    <small class="field-error" id="phone_error"></small>
                </div>

                <div class="field">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <?php foreach (['Male','Female','Other','Prefer not to say'] as $v): ?>
                            <option value="<?= $v ?>" <?= (($old['gender'] ?? '') === $v) ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="date_of_birth">Date of birth <span class="required">*</span></label>
                    <input id="date_of_birth" name="date_of_birth" type="date"
                           value="<?= old('date_of_birth', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="department">Department / programme <span class="required">*</span></label>
                    <input id="department" name="department" type="text" maxlength="100"
                           placeholder="e.g. Computer Engineering"
                           value="<?= old('department', $old) ?>" required>
                </div>

                <div class="field">
                    <label for="study_level">Study level <span class="required">*</span></label>
                    <select id="study_level" name="study_level" required>
                        <option value="">Choose level</option>
                        <?php foreach (['Year 1','Year 2','Year 3','HND 1','HND 2','Bachelor','Master','Other'] as $v): ?>
                            <option value="<?= $v ?>" <?= (($old['study_level'] ?? '') === $v) ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="password">Password <span class="required">*</span></label>
                    <input id="password" name="password" type="password" minlength="8"
                           autocomplete="new-password" placeholder="At least 8 characters" required>
                    <small class="hint">Use at least 8 characters.</small>
                    <small class="field-error" id="password_error"></small>
                </div>

                <div class="field">
                    <label for="confirm_password">Confirm password <span class="required">*</span></label>
                    <input id="confirm_password" name="confirm_password" type="password"
                           autocomplete="new-password" placeholder="Enter password again" required>
                    <small class="field-error" id="confirm_password_error"></small>
                </div>
            </div>

            <label class="check-row">
                <input type="checkbox" id="terms" required>
                <span>I confirm that the information provided is accurate.</span>
            </label>
            <small class="field-error" id="terms_error"></small>

            <button class="submit-btn" type="submit">Create student account <span aria-hidden="true">→</span></button>
            <p class="form-footer">Already registered? <a href="index.php">Return to this page</a></p>
        </form>
    </section>
</main>
</body>
</html>
