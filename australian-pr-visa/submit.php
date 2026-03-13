<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// do not replace this file.
// Hasibul Alam (02/02/2026)

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Something went wrong'
];

// Recaptcha
if (empty($_POST['g-recaptcha-response'])) {
    $response['message'] = 'reCAPTCHA verification failed';
    echo json_encode($response);
    exit;
}

$secretKey = '6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN';
$captcha   = $_POST['g-recaptcha-response'];
$remoteIp = $_SERVER['REMOTE_ADDR'];

$verify = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}&remoteip={$remoteIp}"
);

$captchaResult = json_decode($verify, true);

if (empty($captchaResult['success'])) {
    $response['message'] = 'Invalid reCAPTCHA';
    echo json_encode($response);
    exit;
}

// Form Data
$name          = trim($_POST['name'] ?? '');
$email         = trim($_POST['email'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$state         = trim($_POST['state'] ?? '');
$service       = trim($_POST['service'] ?? '');
$qualification = trim($_POST['qualification'] ?? '');
$experience    = trim($_POST['experience'] ?? '');
$occupation    = trim($_POST['occupation'] ?? '');
$visa_type     = trim($_POST['visa_type'] ?? '');

// Validation
if (!$name || !$email || !$phone) {
    $response['message'] = 'Name, Email, and Phone are required';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Invalid email address';
    echo json_encode($response);
    exit;
}

// Email
$to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";
$subject = "Glocalopportunities - Australia PR Visa Landing Page Enquiry";

$message = "Name: $name
Email: $email
Phone: $phone
State: $state
Service: $service
Qualification: $qualification
Experience: $experience
Occupation: $occupation";

if ($visa_type) {
    $message = "Visa Type: $visa_type\n" . $message;
}

$message .= "\nIP: $remoteIp";

$headers = "From: info@glocalopportunities.com\r\n";

if (!mail($to, $subject, $message, $headers)) {
    $response['message'] = 'Failed to send email';
    echo json_encode($response);
    exit;
}

// Success Message
$response['status'] = 'success';
$response['message'] = 'Form submitted successfully';

echo json_encode($response);
exit;