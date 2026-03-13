<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);

define('RECAPTCHA_SECRET', '6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN');
define('API_URL', 'https://headfieldstaging.com/NewCRM/website/create-lead');
define('API_KEY', 'HzyQ4ohXiz4ig4Dr30j72jIzww8yCz8be9C85/EmTH8=');
define('ADMIN_EMAIL', 'info@glocalopportunities.com');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request method');
}

// Helper Functions
function verifyRecaptchaToken(string $token): bool
{
    $response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?' . http_build_query([
        'secret'   => RECAPTCHA_SECRET,
        'response' => $token
    ]));

    if (!$response) return false;

    $result = json_decode($response, true);
    return !empty($result['success']);
}

function submitLeadToCRM(array $data): array
{
    $payload = json_encode($data);

    $ch = curl_init(API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Accept: application/json',
            'API-KEY: ' . API_KEY
        ],
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    // Check for curl errors
    if ($error) {
        return ['success' => false, 'error' => 'CURL Error: ' . $error];
    }

    // Check HTTP status code
    if ($httpCode < 200 || $httpCode >= 300) {
        return [
            'success' => false, 
            'error' => "HTTP Error {$httpCode}: " . substr($response, 0, 200)
        ];
    }

    // Check for empty response
    if (!$response) {
        return ['success' => false, 'error' => 'Empty response from API'];
    }

    // Decode JSON
    $result = json_decode($response, true);

    // Check for JSON decode errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [
            'success' => false, 
            'error' => 'Invalid JSON response: ' . json_last_error_msg() . ' | Raw: ' . substr($response, 0, 200)
        ];
    }

    // Check API-specific success status
    if (!isset($result['status']) || $result['status'] !== true) {
        return [
            'success' => false, 
            'error' => $result['message'] ?? 'Unknown API error',
            'raw_result' => $result
        ];
    }

    return ['success' => true, 'message' => $result['message'] ?? 'Success', 'data' => $result['data'] ?? []];
}

function sendLeadEmail(array $data): void
{
    $to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";
    // $to = "yesitlabs.hasibul@gmail.com";
    $email = $data['email'] ?? '';

    $subject = 'Glocal Opportunities - Website Enquiry';

    $body = "
    <html>
    <body>
        <noscript><iframe src='https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K'
        height='0' width='0' style='display:none;visibility:hidden'></iframe></noscript>
        <h2>New Website Enquiry</h2>
        <table border='1' cellpadding='8' cellspacing='0' width='100%'>
            <tr><th>Name</th><td>" . ($data['name'] ?? '') . "</td></tr>
            <tr><th>Email</th><td>" . ($data['email'] ?? '') . "</td></tr>
            <tr><th>Phone</th><td>" . ($data['phone'] ?? '') . "</td></tr>
            <tr><th>Services</th><td>" . ($data['product_name'] ?? '') . "</td></tr>
            <tr><th>Residence City</th><td>" . ($data['residence_city'] ?? '') . "</td></tr>
            <tr><th>Destination</th><td>" . ($data['country_name'] ?? '') . "</td></tr>
            <tr><th>Message</th><td>" . ($data['message'] ?? '') . "</td></tr>
            <tr><th>IP Address</th><td>" . ($data['ip_address'] ?? '') . "</td></tr>
        </table>
    </body>
    </html>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: info@glocalopportunities.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    mail($to, $subject, $body, $headers);
}

// Main Processing
// Step 1: Validate required fields (form validation errors - show to user)
$requiredFields = ['name', 'email', 'phone', 'state', 'services', 'qualification', 'experience', 'occupation', 'g-recaptcha-response'];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        exit('All fields are required.');
    }
}

// Step 2: Validate email format
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    exit('Invalid email address.');
}

// Step 3: Verify captcha
if (!verifyRecaptchaToken($_POST['g-recaptcha-response'])) {
    exit('Captcha verification failed.');
}

$payload = [
    'name'           => trim($_POST['name'] ?? ''),
    'email'          => trim($_POST['email'] ?? ''),
    'phone'          => trim($_POST['phone'] ?? ''),
    'state'          => trim($_POST['state'] ?? ''),
    'services'       => trim($_POST['services']  ?? ''),
    'qualification'  => trim($_POST['qualification'] ?? ''),
    'experience'     => trim($_POST['experience'] ?? ''),
    'occupation'     => trim($_POST['occupation'] ?? ''),
    'destination'   => trim($_POST['destination'] ?? ''),
    'message'        => trim($_POST['message'] ?? ''),
    'ip_address'     => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
    'department_id'  => 12
];

// Step 6: Try to submit to CRM API
$result = submitLeadToCRM($payload);

if (!$result['success']) {
    sendLeadEmail($payload);
    echo 'SUCCESS';
    exit;
}

// Step 8: API success - no email needed
echo 'SUCCESS';
exit;