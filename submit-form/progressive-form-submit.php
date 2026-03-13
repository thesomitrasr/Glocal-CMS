<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    /* -----------------------------------------
       1. VALIDATE GOOGLE RECAPTCHA
    ----------------------------------------- */

    if (empty($_POST['g-recaptcha-response'])) {
        echo "Please complete the CAPTCHA.";
        exit;
    }

    $recaptchaSecret = "6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN";
    $captcha         = $_POST['g-recaptcha-response'];

    $verifyURL = "https://www.google.com/recaptcha/api/siteverify";
    $data = [
        'secret'   => $recaptchaSecret,
        'response' => $captcha
    ];

    // CURL is more reliable than file_get_contents()
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $verifyURL);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $responseData = json_decode($response, true);

    if (!$responseData['success']) {
        echo "Captcha verification failed.";
        exit;
    }

    /* -----------------------------------------
       2. COLLECT FORM FIELDS SAFELY
    ----------------------------------------- */

    function clean($val) {
        return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
    }

    $country_flags      = clean($_POST['country_flags'] ?? '');
    $preferred_month    = clean($_POST['preferred_month'] ?? '');
    $Diploma            = clean($_POST['Diploma'] ?? '');
    $highest_education  = clean($_POST['highest_education'] ?? '');
    $grades             = clean($_POST['grades'] ?? '');
    $valid_passport     = clean($_POST['valid_passport'] ?? '');
    $Year_of_graduation = clean($_POST['Year_of_graduation'] ?? '');
    $iel                = clean($_POST['iel'] ?? '');
    $university_admit   = clean($_POST['university_admit'] ?? '');

    $howLeapHelp = !empty($_POST['howLeapHelp'])
        ? implode(", ", array_map('clean', $_POST['howLeapHelp']))
        : '';

    $name  = clean($_POST['completename'] ?? '');
    $email = clean($_POST['completeemail'] ?? '');
    $phone = clean($_POST['completephone'] ?? '');
    $ip    = $_SERVER['REMOTE_ADDR'];

    /* -----------------------------------------
       3. EMAIL SENDING
    ----------------------------------------- */

     //$to      = "vinodwebdev10@gmail.com"; 
    $to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";
    $subject = "New Glocal Opportunities - Progressive Form Enquiry";

    $body = "
    <html>
    <head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MQPLJR4K');</script>
<!-- End Google Tag Manager -->
        <style>
            table { 
                width: 100%; 
                border-collapse: collapse; 
                font-family: Arial; 
                font-size: 14px;
            }
            th, td { 
                border: 1px solid #ccc; 
                padding: 8px; 
                text-align: left;
            }
        </style>
    </head>
    <body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <h2>New Enquiry - Progressive Form</h2>
    <table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>
        <tr><th>Preferred Country</th><td>$country_flags</td></tr>
        <tr><th>Preferred Intake</th><td>$preferred_month</td></tr>
        <tr><th>Program Interested</th><td>$Diploma</td></tr>
        <tr><th>Highest Education</th><td>$highest_education</td></tr>
        <tr><th>Grades (%)</th><td>$grades</td></tr>
        <tr><th>Valid Passport</th><td>$valid_passport</td></tr>
        <tr><th>Year of Graduation</th><td>$Year_of_graduation</td></tr>
        <tr><th>Language Test Status</th><td>$iel</td></tr>
        <tr><th>University Admit</th><td>$university_admit</td></tr>
        <tr><th>How Glocal Should Help</th><td>$howLeapHelp</td></tr>
        <tr><th>Name</th><td>$name</td></tr>
        <tr><th>Email</th><td>$email</td></tr>
        <tr><th>Phone</th><td>$phone</td></tr>
        <tr><th>IP Address</th><td>$ip</td></tr>
    </table>
    </body></html>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Glocal Opportunities <info@glocalopportunities.com>\r\n"; 
    $headers .= "Reply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "SUCCESS";
    } else {
        echo "ERROR: Unable to send email";
    }

    exit;
}
?>
