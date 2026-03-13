<?php

error_reporting(E_ALL);

ini_set("display_errors", 1);



if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    // Required fields check

    if (

        empty($_POST['name']) || 

        empty($_POST['email']) || 

        empty($_POST['phone']) || 

        empty($_POST['services']) || 

        empty($_POST['message']) ||

        empty($_POST['residence_city']) ||   // <-- Added

        empty($_POST['destination'])         // <-- Added

    ) {

        echo "All fields are required.";

        exit;

    }



    // Captcha empty check

    if (empty($_POST['g-recaptcha-response'])) {

        echo "Please complete the CAPTCHA.";

        exit;

    }



    // Verify CAPTCHA

    $recaptchaSecret = "6Lffaw0sAAAAAJa5ReBnXwTq52593B-Avi8mkWMN";

    $captcha = $_POST['g-recaptcha-response'];

    $verifyURL = "https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$captcha";



    $response = file_get_contents($verifyURL);

    $responseData = json_decode($response, true);



    if (!$responseData['success']) {

        echo "Captcha verification failed. Please try again.";

        exit;

    }



    // ---------------------------

    // SEND EMAIL (HTML TABLE)

    // ---------------------------



    $to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";

    //$to = "vinodwebdev10@gmail.com";

    $subject = "Glocal Opportunities - Website Enquiry";



    $name = $_POST['name'];

    $email = $_POST['email'];

    $phone = $_POST['phone'];

    $services = $_POST['services'];

    $messageText = $_POST['message'];

    $residence_city = $_POST['residence_city'];   // <-- Added

    $destination = $_POST['destination'];         // <-- Added

    $ip = $_SERVER['REMOTE_ADDR'];



    // HTML table email body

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

            th { background: #f5f5f5; }

        </style>

    </head>

    <body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->



    <h2>New Website Enquiry</h2>



    <table>

        <tr>

            <th>Name</th>

            <td>$name</td>

        </tr>

        <tr>

            <th>Email</th>

            <td>$email</td>

        </tr>

        <tr>

            <th>Phone</th>

            <td>$phone</td>

        </tr>

        <tr>

            <th>Services</th>

            <td>$services</td>

        </tr>

        <tr>

            <th>Residence City</th>

            <td>$residence_city</td>

        </tr>

        <tr>

            <th>Destination</th>

            <td>$destination</td>

        </tr>

        <tr>

            <th>Message</th>

            <td>$messageText</td>

        </tr>

        <tr>

            <th>IP Address</th>

            <td>$ip</td>

        </tr>

    </table>



    </body>

    </html>

    ";



    // Email Headers (required for HTML email)

    $headers  = "MIME-Version: 1.0\r\n";

    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    $headers .= "From: info@glocalopportunities.com\r\n";

    $headers .= "Reply-To: $email\r\n";



    mail($to, $subject, $body, $headers);



    echo "SUCCESS";

    exit;

}

?>

