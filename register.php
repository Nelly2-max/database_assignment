<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config/database.php';

function backWithErrors(array $errors, array $old = []): never {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = (string)($_POST['csrf_token'] ?? '');
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(400);
    exit('Invalid form request. Please go back and try again.');
}

$fields = ['full_name', 'email', 'phone', 'gender', 'date_of_birth', 'department', 'study_level'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim((string)($_POST[$field] ?? ''));
}
$password = (string)($_POST['password'] ?? '');
$confirmPassword = (string)($_POST['confirm_password'] ?? '');

$errors = [];

if ($data['full_name'] === '' || mb_strlen($data['full_name']) > 120) {
    $errors[] = 'Enter your full name (maximum 120 characters).';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 190) {
    $errors[] = 'Enter a valid email address.';
}
if ($data['phone'] === '' || !preg_match('/^[0-9+\s().-]{7,30}$/', $data['phone'])) {
    $errors[] = 'Enter a valid phone number.';
}
if (!in_array($data['gender'], ['Male','Female','Other','Prefer not to say'], true)) {
    $errors[] = 'Select a valid gender option.';
}
$dob = DateTime::createFromFormat('Y-m-d', $data['date_of_birth']);
if (!$dob || $dob->format('Y-m-d') !== $data['date_of_birth'] || $dob > new DateTime('today')) {
    $errors[] = 'Enter a valid date of birth that is not in the future.';
}
if ($data['department'] === '' || mb_strlen($data['department']) > 100) {
    $errors[] = 'Enter your department or programme (maximum 100 characters).';
}
if (!in_array($data['study_level'], ['Year 1','Year 2','Year 3','HND 1','HND 2','Bachelor','Master','Other'], true)) {
    $errors[] = 'Select a valid study level.';
}
if (strlen($password) < 8) {
    $errors[] = 'Your password must contain at least 8 characters.';
}
if ($password !== $confirmPassword) {
    $errors[] = 'The passwords do not match.';
}

if ($errors) {
    backWithErrors($errors, $data);
}

try {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO students
        (full_name, email, phone, gender, date_of_birth, department, study_level, password_hash)
        VALUES
        (:full_name, :email, :phone, :gender, :date_of_birth, :department, :study_level, :password_hash)'
    );
    $stmt->execute([
        ':full_name' => $data['full_name'],
        ':email' => strtolower($data['email']),
        ':phone' => $data['phone'],
        ':gender' => $data['gender'],
        ':date_of_birth' => $data['date_of_birth'],
        ':department' => $data['department'],
        ':study_level' => $data['study_level'],
        ':password_hash' => $passwordHash,
    ]);

    unset($_SESSION['csrf_token']);
    header('Location: success.php');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        backWithErrors(['This email address is already registered. Use another email.'], $data);
    }
    error_log($e->getMessage());
    http_response_code(500);
    exit('Registration could not be completed. Please try again later.');
}
