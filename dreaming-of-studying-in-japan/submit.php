<?php  #error_reporting(E_ALL);
 #ini_set('display_errors', '1');
 
 #print_r($_POST);die;

if (isset($_POST['submitBtn']) || isset($_POST)) {
    // Check reCAPTCHA response
    if (empty($_POST['g-recaptcha-response'])) {
        header("Location: index.php?captcha=fail");
        exit;
    }
    $secretKey = '6LeOVkcrAAAAAIxEvtZMjscWhCPU5eHCeRLxpZj_'; // Your Google secret key
    $captcha = $_POST['g-recaptcha-response'];
    $remoteIp = $_SERVER['REMOTE_ADDR'];
    #echo "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$captcha&remoteip=$remoteIp";die;
    // Verify CAPTCHA with Google
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$captcha&remoteip=$remoteIp");
    $responseKeys = json_decode($response, true);

    if (!$responseKeys["success"]) {
        header("Location: index.php?captcha=fail");
        exit;
    }

    // Process form
   $name          = trim($_POST['name'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $phone         = trim($_POST['phone'] ?? '');
    $city          = trim($_POST['city'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience    = trim($_POST['experience'] ?? '');
    $occupation    = trim($_POST['occupation'] ?? '');
    $visa_type     = trim($_POST['visa_type'] ?? ''); // ab warning nahi aayegi

    
    if(!empty($visa_type))
    {
        #echo $name .'&&'. $email.'&&'. $phone .'&&'. $qualification .'&&'. $experience;die;
        if ($name && $email && $phone && $experience) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "Invalid email address.";
                exit;
            }
    
            //$to = "vinodwebdev10@gmail.com";
            $to ="info@glocalopportunities.com, opportunitiesglocal@gmail.com";
            $subject = "Glocalopportunities - Study in Japan Landing Page Enquiry";
            $message = "Name: $name\nEmail: $email\nPhone Number: $phone\nCity: $city\nQualification: $qualification\nExperience: $experience\nOccupation: $occupation\nIP: $remoteIp";
            $headers = "From: info@glocalopportunities.com";
    
            if (mail($to, $subject, $message, $headers)) {
                header("Location: thank-you.html");
                exit;
            } else {
                echo "Error sending email.";
            }
        } else {
            echo "All fields are required.";
        }
    }else{
        if ($name && $email && $phone && $city && $qualification && $experience && $occupation) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "Invalid email address.";
                exit;
            }
    
            //$to = "vinodwebdev10@gmail.com";
            $to ="info@glocalopportunities.com, opportunitiesglocal@gmail.com";
            $subject = "Glocalopportunities - Study in Japan Landing Page Enquiry";
            $message = "Name: $name\nEmail: $email\nPhone Number: $phone\nCity: $city\nQualification: $qualification\nExperience: $experience\nOccupation: $occupation\nIP: $remoteIp";
            $headers = "From: info@glocalopportunities.com";
    
            if (mail($to, $subject, $message, $headers)) {
                header("Location: thank-you.html");
                exit;
            } else {
                echo "Error sending email.";
            }
        } else {
            echo "All fields are required.";
        }
    }
    
}
?>
