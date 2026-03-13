<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $secretKey = "6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN";
    $recaptcha = $_POST['g-recaptcha-response'];

    $verify = file_get_contents(
        "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptcha"
    );

    $response = json_decode($verify);

    if (!$response->success) {
        echo json_encode(["status" => "error", "message" => "reCAPTCHA verification failed"]);
        exit;
    }

    // Required fields
    $required = ['name','email','phone','state','service','qualification','experience','occupation'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            echo json_encode(["status" => "error", "message" => "All fields are required"]);
            exit;
        }
    }

    $to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";
    $subject = "Immigrate Canada Form Enquiry - Glocal Opportunities";

    $message = "
    Name: {$_POST['name']}
    Email: {$_POST['email']}
    Phone: {$_POST['phone']}
    State: {$_POST['state']}
    Service: {$_POST['service']}
    Qualification: {$_POST['qualification']}
    Experience: {$_POST['experience']}
    Occupation: {$_POST['occupation']}
    IP: {$_SERVER['REMOTE_ADDR']}
        ";

    $headers = "From: Glocal Opportunities <info@glocalopportunities.com>\r\n";
    $headers .= "Reply-To: {$_POST['email']}\r\n";

    mail($to, $subject, $message, $headers);

    echo json_encode(["status" => "success"]);
}
?>
