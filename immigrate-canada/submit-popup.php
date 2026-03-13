<?php
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

/* =======================
   reCAPTCHA VERIFICATION
======================= */

$secretKey = "6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN";
$recaptcha = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptcha)) {
    echo json_encode(["status" => "error", "message" => "reCAPTCHA required"]);
    exit;
}

$verify = file_get_contents(
    "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptcha}"
);

$response = json_decode($verify);

if (!$response->success) {
    echo json_encode(["status" => "error", "message" => "reCAPTCHA verification failed"]);
    exit;
}

/* =======================
   REQUIRED FIELDS CHECK
======================= */

$required = ['name','email','phone','state','service','qualification','experience','occupation'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }
}

/* =======================
   SAFE VARIABLES
======================= */

$name         = htmlspecialchars($_POST['name']);
$email        = htmlspecialchars($_POST['email']);
$phone        = htmlspecialchars($_POST['phone']);
$state        = htmlspecialchars($_POST['state']);
$service      = htmlspecialchars($_POST['service']);
$qualification= htmlspecialchars($_POST['qualification']);
$experience   = htmlspecialchars($_POST['experience']);
$occupation   = htmlspecialchars($_POST['occupation']);
$ip           = $_SERVER['REMOTE_ADDR'];

/* =======================
   ADMIN EMAIL (TABLE)
======================= */

$adminMessage = "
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
body{font-family:Arial;background:#f4f6f8;padding:20px}
.box{max-width:600px;margin:auto;background:#fff;border-radius:8px;overflow:hidden}
.header{background:#0d6efd;color:#fff;text-align:center;padding:15px}
.header img{max-width:150px;margin-bottom:8px}
table{width:100%;border-collapse:collapse}
td{padding:10px;border-bottom:1px solid #eee;font-size:14px}
td.label{background:#f8f9fa;font-weight:bold;width:40%}
.footer{text-align:center;font-size:12px;color:#777;padding:10px}
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class='box'>
  <div class='header'>
    <img src='https://glocalopportunities.com/assets/img/logo.png'>
    <div>Immigrate Canada ”“ New Enquiry</div>
  </div>

  <table>
    <tr><td class='label'>Name</td><td>{$name}</td></tr>
    <tr><td class='label'>Email</td><td>{$email}</td></tr>
    <tr><td class='label'>Phone</td><td>{$phone}</td></tr>
    <tr><td class='label'>State</td><td>{$state}</td></tr>
    <tr><td class='label'>Service</td><td>{$service}</td></tr>
    <tr><td class='label'>Qualification</td><td>{$qualification}</td></tr>
    <tr><td class='label'>Experience</td><td>{$experience}</td></tr>
    <tr><td class='label'>Occupation</td><td>{$occupation}</td></tr>
    <tr><td class='label'>IP Address</td><td>{$ip}</td></tr>
  </table>

  <div class='footer'>
    Â© ".date('Y')." Glocal Opportunities
  </div>
</div>

</body>
</html>
";

$adminHeaders  = "MIME-Version: 1.0\r\n";
$adminHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
$adminHeaders .= "From: Glocal Opportunities <info@glocalopportunities.com>\r\n";
$adminHeaders .= "Reply-To: {$email}\r\n";

mail(
    "info@glocalopportunities.com, opportunitiesglocal@gmail.com",
    "Immigrate Canada Form Enquiry - Glocal Opportunities",
    $adminMessage,
    $adminHeaders
);

/* =======================
   USER THANK YOU EMAIL
======================= */

$userMessage = "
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
body{font-family:Arial;background:#f4f6f8;padding:20px}
.box{max-width:600px;margin:auto;background:#fff;border-radius:8px;padding:20px;text-align:center}
h2{color:#0d6efd}
p{font-size:14px;color:#444}
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class='box'>
  <img src='https://www.glocalopportunities.com/images/glocalopportunities-logo.png' style='max-width:150px'>
  <h2>Thank You for Contacting Us</h2>

  <p>Dear <strong>{$name}</strong>,</p>

  <p>
    Thank you for your enquiry regarding <b>Immigrate Canada</b>.  
    Our team will contact you shortly.
  </p>

  <p>
    ðŸŒ www.glocalopportunities.com
  </p>

  <p style='font-size:12px;color:#777'>
    This is an auto-generated email. Please do not reply.
  </p>
</div>

</body>
</html>
";

$userHeaders  = "MIME-Version: 1.0\r\n";
$userHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
$userHeaders .= "From: Glocal Opportunities <info@glocalopportunities.com>\r\n";

mail(
    $email,
    "Thank You ”“ Glocal Opportunities",
    $userMessage,
    $userHeaders
);

/* =======================
   FINAL RESPONSE
======================= */

echo json_encode(["status" => "success"]);
exit;
?>
