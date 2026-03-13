<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['full_phone'] ?? $_POST['phone'] ?? '';
    $state = $_POST['state'] ?? '';
    
    // Study form specific fields
    $intake = $_POST['intake'] ?? '';
    $pursue = $_POST['pursue'] ?? '';
    $education = $_POST['education'] ?? '';
    $percentage = $_POST['percentage'] ?? '';
    $passport = $_POST['passport'] ?? '';
    $gradYear = $_POST['gradYear'] ?? '';
    $admit = $_POST['admit'] ?? '';
    $englishComp = $_POST['englishComp'] ?? '';
    
    $remoteIp = $_SERVER['REMOTE_ADDR'];

    // Google Recaptcha Verification
    if (isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])) {
        $secretKey = '6LeOVkcrAAAAAIxEvtZMjscWhCPU5eHCeRLxpZj_';
        $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret=' . $secretKey . '&response=' . $_POST['g-recaptcha-response']);
        $responseData = json_decode($verifyResponse);
        
        if (!$responseData->success) {
            echo "Captcha verification failed. Please try again.";
            exit;
        }
    } else {
        echo "Please click on the captcha box.";
        exit;
    }

    // Email recipients
    $to = "info@glocalopportunities.com, opportunitiesglocal@gmail.com";
    $subject = "Glocalopportunities - Master Study Form Enquiry";
    
    // Email message
    $message = "Name: $name\nEmail: $email\nPhone: $phone\nState: $state\n\n";
    $message .= "Preferred Intake: $intake\n";
    $message .= "Wish to Pursue: $pursue\n";
    $message .= "Highest Education: $education\n";
    $message .= "Percentage: $percentage\n";
    $message .= "Passport Status: $passport\n";
    $message .= "Graduation Year: $gradYear\n";
    $message .= "University Admit: $admit\n";
    $message .= "English Exam Status: $englishComp\n";
    $message .= "IP: $remoteIp";
    
    // Headers
    $headers = "From: info@glocalopportunities.com";

    // Send email
    if (mail($to, $subject, $message, $headers)) {
        // success
        $success = true;
    } else {
        // error
        $success = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
   <head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MQPLJR4K');</script>
<!-- End Google Tag Manager -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Study Abroad Consultants - Glocal Opportunities</title>
        <!-- Meta Description -->
        <meta name="description" content="Study Abroad with Glocal Opportunities. Expert guidance for admission, visa & scholarships. Check your eligibility now.">
     <link href="https://glocalopportunities.com/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.2/css/font-awesome.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link href="https://glocalopportunities.com/css/style.css" rel="stylesheet">
<link href="https://glocalopportunities.com/css/responsive.css" rel="stylesheet">
<link rel="shortcut icon" href="../../images/favicon.png" type="image/x-icon">
<script src="https://glocalopportunities.com/js/jquery.min.js"></script>
<script src="https://glocalopportunities.com/js/jquery.min.js"></script>
<style>
    /* Reusing styles from master_pr_form.php for consistency */
    body {
        font-family: 'Outfit', sans-serif;
        background-color: #f9f9f9;
        overflow-x: hidden;
    }
    
    /* Header */
    .custom-header {
        background: #fff;
        padding: 10px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .header-right {
        text-align: right;
        font-size: 18px;
        font-weight: 700;
        color: #000;
        display: flex;
        align-items: center;
    }
    .header-right span.highlight {
        color: #e91e63;
        margin-left: 5px;
        margin-right: 5px;
    }
    .header-right .phone {
        margin-left: 20px;
        font-size: 20px;
        color: #000;
    }

    /* Red Banner */
    .red-banner {
        background-color: #a40034; /* Deep Red */
        background: linear-gradient(90deg, #960030 0%, #c40040 100%);
        padding: 25px 0;
        color: #fff;
    }
    .banner-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .banner-left {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .banner-left i {
        font-size: 50px;
        margin-bottom: 5px;
    }
    .banner-left span {
        font-size: 18px;
        font-weight: 500;
        text-transform: capitalize;
    }
    
    .banner-text-right {
        font-size: 36px;
        font-weight: 800;
        background: linear-gradient(90deg, #FFC107 0%, #FFEB3B 50%, #FFC107 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #FFC107;
        text-transform: uppercase;
        max-width: 600px;
        text-align: right;
        line-height: 1.2;
    }

    /* Main Form Section */
    .main-form-section {
        padding: 50px 0 80px;
        background-color: #fdfdfd;
        position: relative;
    }
    .form-card {
        background: #fff;
        border-radius: 40px;
        box-shadow: 0 10px 50px rgba(0,0,0,0.1);
        padding: 40px 60px;
        max-width: 1000px;
        margin: 0 auto;
        position: relative;
        border: 1px solid #eee;
    }
    .form-heading {
        text-align: center;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 40px;
        color: #000;
    }
    .form-heading span {
        color: #e91e63;
    }
    
    /* Detailed Form Styles */
    .question-label {
        font-size: 15px;
        font-weight: 700;
        color: #000;
        margin-bottom: 10px;
        display: block;
    }
    .question-label span.req {
        color: #e91e63;
    }
    
    .radio-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .form-check {
        margin-right: 15px;
        margin-bottom: 5px;
    }
    .form-check-input:checked {
        background-color: #e91e63;
        border-color: #e91e63;
    }
    .form-check-label {
        font-size: 14px;
        color: #333;
        cursor: pointer;
    }

    .form-control, .form-select {
        height: 50px;
        border-radius: 5px;
        border: 1px solid #e0e0e0;
        padding: 10px 15px;
        font-size: 14px;
        background-color: #fff;
        margin-bottom: 5px; 
    }
    .form-control:focus, .form-select:focus {
        border-color: #e91e63;
        box-shadow: none;
    }
    .form-group {
        margin-bottom: 20px;
    }
    
    .submit-btn {
        background-color: #a40034;
        color: #fff;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 700;
        margin-top: 20px;
        transition: all 0.3s;
        width: 100%;
    }
    .submit-btn:hover {
        background-color: #800029;
        color: #fff;
    }
    
    .robot-box {
        margin-top: 10px;
        margin-bottom: 20px;
    }

    /* Migrate Banner */
    .migrate-banner {
        text-align: center;
        padding: 60px 0;
        background: #fff;
    }
    .migrate-heading {
        font-size: 50px;
        font-weight: 800;
        margin-bottom: 30px;
        color: #000;
    }
    .migrate-heading span {
        color: #e91e63;
        font-size: 90px; /* Larger CANADA text */
        display: block;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: -2px;
    }
    .apply-btn {
        background: #a40034;
        color: #fff;
        padding: 18px 80px;
        font-size: 24px;
        font-weight: 700;
        border-radius: 10px;
        text-decoration: none;
        display: inline-block;
    }
    .apply-btn:hover {
        background: #800029;
        color: #fff;
    }

    /* Custom Footer */
   .custom-footer {
       background: #e91e63;
       color: #fff;
       padding: 50px 0;
       position: relative;
   }
   
   .footer-map-row {
       display: flex;
       align-items: center;
       justify-content: space-between;
       margin-bottom: 40px;
   }
   
   .footer-heading-large {
       font-size: 55px;
       font-weight: 700;
       display: flex;
       align-items: center;
       margin-bottom: 0px;
       line-height: 1;
   }
   
   .footer-heading-large i {
       transform: rotate(-45deg);
       margin-left: 15px;
       font-size: 45px;
       margin-top: 10px;
   }
   
   .footer-map-container {
       width: 480px;
       height: 160px;
       border-radius: 20px;
       border: 3px solid #fff;
       overflow: hidden;
       box-shadow: 0 10px 20px rgba(0,0,0,0.2);
   }
   .footer-map-container iframe {
       width: 100%;
       height: 100%;
       border: 0;
   }
   
   .footer-divider-full {
       position: relative;
       border-top: 1px solid rgba(255,255,255,0.4);
       margin: 0 0 30px;
       text-align: center;
       width: 100%;
   }
   
   .footer-divider-full i {
       position: absolute;
       top: -24px;
       left: 50%;
       transform: translateX(-50%) rotate(-90deg);
       background: #e91e63;
       padding: 0 15px;
       font-size: 30px;
       color: #fff;
   }
   
   .footer-bottom-row {
       display: flex;
       justify-content: space-between;
       align-items: flex-end; 
       padding-top: 10px;
   }
   
   .footer-address-col {
       flex: 1;
       padding-right: 20px;
   }
   
   .address-block {
       display: flex;
       align-items: flex-start;
       margin-bottom: 20px;
   }
   
   .location-icon-big {
       font-size: 45px;
       margin-right: 15px;
       line-height: 1;
       margin-top: -5px; 
   }
   
   .footer-address-text {
       font-size: 16px;
       line-height: 1.4;
       font-weight: 500;
       max-width: 400px;
   }
   
   .city-tags-box {
       border: 1px solid #fff;
       border-radius: 12px;
       padding: 10px 20px;
       display: inline-block;
       font-weight: 600;
       font-size: 13px;
       line-height: 1.6;
   }
   
   .footer-contact-col {
       flex: 0 0 auto;
   }
   
   .contact-box-solid {
       background: rgba(255,255,255,0.25);
       border: 1px solid rgba(255,255,255,0.5);
       border-radius: 15px;
       padding: 15px 30px;
       min-width: 350px;
       backdrop-filter: blur(5px);
       text-align: left;
   }
   
   .contact-box-solid a.phone-link {
       display: flex;
       align-items: center;
       color: #fff;
       text-decoration: none;
       font-size: 32px;
       font-weight: 700;
       margin-bottom: 5px;
       line-height: 1;
   }
   
   .contact-box-solid a.phone-link i {
       margin-right: 10px;
       font-size: 28px;
   }
   
   .contact-box-solid .email-text {
       display: flex;
       align-items: center;
       font-size: 16px;
       font-weight: 500;
       margin-top: 5px;
   }
   
   .contact-box-solid .email-text i {
       margin-right: 10px;
       font-size: 18px;
   }

   /* Responsive */
   @media (max-width: 991px) {
       .banner-content { flex-direction: column; text-align: center; }
       .banner-text-right { text-align: center; font-size: 24px; max-width: 100%; margin-top: 20px;}
        .banner-left img { height: 120px; } /* Slightly smaller on tablet */
       
       .footer-map-row, .footer-bottom-row {
           flex-direction: column;
           align-items: center;
       }
       .footer-heading-large { font-size: 40px; margin-bottom: 20px; }
       .footer-map-container { width: 100%; max-width: 100%; height: 300px; }
       .footer-address-col { text-align: center; margin-bottom: 30px; padding-right: 0;}
       .address-block { justify-content: center; }
       .footer-address-text { text-align: left; }
       .form-card { padding: 30px 20px; border-radius: 20px; }
       
       .header-content { flex-direction: column; }
       .header-right { 
           margin-top: 15px; 
           flex-direction: column; 
           text-align: center;
           align-items: center;
       }
       .header-right .phone { margin-left: 0; margin-top: 5px; }
       
       .migrate-heading { font-size: 32px; }
       .migrate-heading span { font-size: 50px; }
       .apply-btn { padding: 15px 40px; font-size: 20px; }
   }

    /* Mobile Header */
    .mobile-header {
        background: linear-gradient(90deg, #960030 0%, #c40040 100%);
        padding: 15px 0;
        display: none;
    }
    .mobile-header-pill {
        background: #fff;
        border-radius: 50px;
        padding: 5px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 90%;
        margin: 0 auto;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .mobile-header-logo img {
        height: 67px;
    }
    .mobile-header-phone {
        display: flex;
        align-items: center;
        font-weight: 700;
        font-size: 18px;
        color: #000;
    }
    .mobile-header-phone i {
        margin-right: 8px;
        font-size: 20px;
        transform: rotate(90deg); /* Phone icon adjustment */
    }
    
    /* Form Heading Break on Mobile */
    .form-heading span {
        display: block;
        margin-top: 5px;
    }

    /* Study Banner Image Mobile */
    .banner-icon-single img {
        height: 6rem !important;
        width: auto;
    }

    /* Single Banner Icon */
    .banner-icon-single {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #fff;
        margin-bottom: 20px;
    }
    .banner-icon-single img {
        height: 12rem;
        width: auto;
        margin-bottom: 10px;
    }
    .banner-icon-single i {
        font-size: 80px; /* Large icon */
        margin-bottom: 10px;
        border: 2px solid #fff;
        border-radius: 15px;
        padding: 15px;
        width: 120px;
        height: 80px; /* Adjusted to look like a wide box or just auto */
        width: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    /* Specific adjustment to match the "wide" look of the cap in the image if needed, 
       but standard icon is square-ish. Let's try a wider container */
    .banner-icon-container {
        border: 2px solid #fff;
        border-radius: 15px;
        padding: 10px 20px;
        display: inline-block;
        margin-bottom: 10px;
    }
    .banner-icon-container i {
        font-size: 50px; 
        border: none;
        padding: 0;
        margin: 0;
    }
    
    .banner-icon-label {
        font-size: 24px;
        font-weight: 500;
        text-transform: capitalize;
    }

    /* Responsive Overrides */
    @media (max-width: 991px) {
        .custom-header { display: none; }
        .mobile-header { display: block; }
        
        .banner-text-right {
           text-align: center;
           margin-top: 20px;
           background: linear-gradient(90deg, #FFC107 0%, #FFEB3B 50%, #FFC107 100%);
           -webkit-background-clip: text;
           -webkit-text-fill-color: transparent;
           font-weight: 800;
           text-transform: uppercase;
           font-size: 28px;
           line-height: 1.3;
        }
    }
    
   @media (max-width: 480px) {
       .custom-header { padding: 15px 0; }
       .logo { width: 100%; text-align: center; }
       .logo img { height: 85px !important; width: auto !important; }
       
       .banner-text-right { font-size: 20px; }
       .banner-left img { height: 100px; } /* Optimized for mobile */
       
       .form-card { padding: 25px 15px; }
       .form-heading { font-size: 24px; margin-bottom: 20px; }
       
       .migrate-heading { font-size: 28px; }
       .migrate-heading span { font-size: 42px; letter-spacing: -1px; }
       
       .footer-heading-large { font-size: 32px; }
       .footer-heading-large i { font-size: 30px; }
       
       .contact-box-solid { min-width: 100%; padding: 15px; }
       .contact-box-solid a.phone-link { font-size: 24px; }
   }
    /* Animation Style */
    .migrate-heading span {
        transition: opacity 0.5s ease-in-out;
        opacity: 1;
    }
    .migrate-heading span.fade-out {
        opacity: 0;
    }
    
    /* Ensure mobile logo height is consistent in media queries if missed */
    @media (max-width: 480px) {
        .mobile-header-logo img {
            height: 67px !important;
        }
    }
    .iti {
        width: 100%;
        display: block;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<style>
/* Mobile Bottom Bar & Floating Buttons */
.mobile-bottom-bar {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background: #fff;
    box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.2);
    z-index: 9999;
    padding: 10px 0;
    padding-bottom: calc(10px + env(safe-area-inset-bottom));
    display: none;
    animation: slideUp 0.6s ease-out forwards;
}

@keyframes slideUp {
    from { transform: translateY(100%); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.mobile-bottom-bar .row { margin: 0; }
.mobile-bottom-bar .col-6 { padding: 0; text-align: center; border-right: 1px solid #eee; }
.mobile-bottom-bar .col-6:last-child { border-right: none; }
.mobile-bottom-bar a { text-decoration: none; color: #333; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 14px; font-weight: 500; }
.mobile-bottom-bar i { font-size: 24px; margin-bottom: 5px; color: #333; }

.desktop-floating-buttons {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.desktop-floating-buttons a {
    display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; border-radius: 50%; color: #fff; font-size: 30px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); transition: all 0.3s ease; text-decoration: none;
}

.desktop-floating-buttons a:hover { transform: translateY(-5px); box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2); }
.btn-call-float { background-color: #d81a5e; }
.btn-whatsapp-float { background-color: #25D366; }

@media screen and (max-width: 767px) {
    .mobile-bottom-bar { display: block; }
    .desktop-floating-buttons { display: none; }
    footer { padding-bottom: 100px; }
}

@media screen and (min-width: 768px) {
    .mobile-bottom-bar { display: none; }
    .desktop-floating-buttons { display: flex; }
}
</style>
   </head>
   <body>

<!-- Mobile Header -->
<div class="mobile-header">
    <div class="mobile-header-pill">
        <div class="mobile-header-logo">
           <img src="./logo.png" alt="Glocal Opportunities">
        </div>
        <div class="mobile-header-phone">
            <a href="tel:9958524200" style="color:inherit; text-decoration:none; display:flex; align-items:center;">
                <i class="bi bi-telephone-fill"></i> 9958524200
            </a>
        </div>
    </div>
</div>

<!-- Header -->
<div class="custom-header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                <img src="./logo.png" height="85" alt="Glocal Opportunities">
            </div>
            <div class="header-right">
                <div>Book Your FREE <span class="highlight">Immigration Consultation Now!</span></div>
                <div class="phone">9958524200</div>
            </div>
        </div>
    </div>
</div>

<!-- Red Banner -->
<div class="red-banner">
    <div class="container">
        <div class="banner-content">
            <div class="banner-icon-single">
                 <img src="./study.png" alt="Banner Icon">
            </div>
            <div class="banner-text-right">
                Study Abroad With India's #1 Certified <br>Multinational Corporate Entity
            </div>
        </div>
    </div>
</div>

<!-- Main Form Section -->
<div class="main-form-section">
    <div class="container">
        <div class="form-card">
            <h2 class="form-heading">Check Your Eligibility in <span>60 Seconds</span></h2>
            
            <form action="" method="post" id="studyContentForm" class="study-master-form">
                <input type="hidden" name="form_type" value="master_study_form">
                
                <!-- Detailed Form Fields -->
                
                <!-- Preferred Intake -->
                <div class="form-group">
                    <label class="question-label">What's your preferred intake? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="intake" id="intakeSum25" value="Summer 2025" required>
                          <label class="form-check-label" for="intakeSum25">Summer 2025</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="intake" id="intakeFall25" value="Fall 2025">
                          <label class="form-check-label" for="intakeFall25">Fall 2025</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="intake" id="intakeSpr26" value="Spring 2026">
                          <label class="form-check-label" for="intakeSpr26">Spring 2026</label>
                        </div>
                    </div>
                </div>

                <!-- Wish to pursue -->
                <div class="form-group">
                    <label class="question-label">What do you wish to pursue? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursuePG" value="PG Diploma" required>
                          <label class="form-check-label" for="pursuePG">PG Diploma</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursueMaster" value="Masters">
                          <label class="form-check-label" for="pursueMaster">Master's</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursueBach" value="Bachelors">
                          <label class="form-check-label" for="pursueBach">Bachelor's</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursueMBA" value="MBA">
                          <label class="form-check-label" for="pursueMBA">MBA</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursuePHD" value="PhD">
                          <label class="form-check-label" for="pursuePHD">PhD</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="pursue" id="pursueNone" value="Not Decided">
                          <label class="form-check-label" for="pursueNone">Not Decided</label>
                        </div>
                    </div>
                </div>

                 <!-- Highest Education -->
                <div class="form-group">
                    <label class="question-label">What's your highest level of education? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="education" id="edu10" value="10th Standard" required>
                          <label class="form-check-label" for="edu10">10th Standard</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="education" id="edu12" value="12th Standard">
                          <label class="form-check-label" for="edu12">12th Standard</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="education" id="eduBach" value="Bachelors Degree">
                          <label class="form-check-label" for="eduBach">Bachelor's Degree</label>
                        </div>
                         <div class="form-check">
                          <input class="form-check-input" type="radio" name="education" id="eduMast" value="Masters Degree">
                          <label class="form-check-label" for="eduMast">Master's Degree</label>
                        </div>
                         <div class="form-check">
                          <input class="form-check-input" type="radio" name="education" id="eduMBBS" value="MBBS / MD">
                          <label class="form-check-label" for="eduMBBS">MBBS / MD</label>
                        </div>
                    </div>
                </div>
                
                <!-- Percentage -->
                <div class="form-group row align-items-center">
                    <label class="col-sm-4 question-label mb-0">Expected or Gained Percentage :</label>
                    <div class="col-sm-4">
                        <input type="text" name="percentage" class="form-control" placeholder="Enter your Percentage" required>
                    </div>
                </div>

                 <!-- Passport -->
                <div class="form-group">
                    <label class="question-label">Do you have a valid Passport? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="passport" id="passYes" value="Yes" required>
                          <label class="form-check-label" for="passYes">Yes</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="passport" id="passApp" value="Applied">
                          <label class="form-check-label" for="passApp">Applied</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="passport" id="passNo" value="No">
                          <label class="form-check-label" for="passNo">No</label>
                        </div>
                    </div>
                </div>
                
                 <!-- Year of Graduation -->
                <div class="form-group">
                    <label class="question-label">Year of graduation? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="grad23" value="2023 or Later" required>
                          <label class="form-check-label" for="grad23">2023 or Later</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="grad22" value="2022">
                          <label class="form-check-label" for="grad22">2022</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="grad21" value="2021">
                          <label class="form-check-label" for="grad21">2021</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="grad20" value="2020">
                          <label class="form-check-label" for="grad20">2020</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="grad19" value="2019">
                          <label class="form-check-label" for="grad19">2019</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="gradYear" id="gradBefore" value="Before 2019">
                          <label class="form-check-label" for="gradBefore">Before 2019</label>
                        </div>
                    </div>
                </div>
                
                 <!-- Admit -->
                <div class="form-group">
                    <label class="question-label">Do you already have a university admit? <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="admit" id="admitYes" value="Yes" required>
                          <label class="form-check-label" for="admitYes">Yes</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="admit" id="admitNo" value="No">
                          <label class="form-check-label" for="admitNo">No</label>
                        </div>
                    </div>
                </div>
                
                 <!-- English Status -->
                <div class="form-group">
                    <label class="question-label">IELTS/TOEFL/PTE/Duolingo status <span class="req">*</span></label>
                    <div class="radio-group">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="englishComp" id="engNot" value="Not Decided" required>
                          <label class="form-check-label" for="engNot">Not Decided</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="englishComp" id="engGave" value="Already Gave the Exam">
                          <label class="form-check-label" for="engGave">Already Gave the Exam</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="englishComp" id="engBook" value="Booked My Exam">
                          <label class="form-check-label" for="engBook">Booked My Exam</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="englishComp" id="engPlan" value="Planning next 2 months">
                          <label class="form-check-label" for="engPlan">Planning to give my exam in next 2 months</label>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="margin-top: 30px;">
                    <!-- Row 1: Name, Email -->
                    <div class="col-md-6">
                        <div class="form-group">
                             <label class="form-label">Name *</label>
                             <input type="text" name="name" class="form-control" placeholder="Enter your Name" pattern="[a-zA-Z\s]+" title="Please enter alphabets only" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                             <label class="form-label">Email *</label>
                             <input type="email" name="email" class="form-control" placeholder="Enter your Email" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Row 2: State, Mobile -->
                    <div class="col-md-6">
                         <div class="form-group">
                             <label class="form-label">State *</label>
                             <select name="state" class="form-select" required>
                                <option value="" selected disabled>Select</option>
                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                <option value="Assam">Assam</option>
                                <option value="Bihar">Bihar</option>
                                <option value="Chhattisgarh">Chhattisgarh</option>
                                <option value="Goa">Goa</option>
                                <option value="Gujarat">Gujarat</option>
                                <option value="Haryana">Haryana</option>
                                <option value="Himachal Pradesh">Himachal Pradesh</option>
                                <option value="Jharkhand">Jharkhand</option>
                                <option value="Karnataka">Karnataka</option>
                                <option value="Kerala">Kerala</option>
                                <option value="Madhya Pradesh">Madhya Pradesh</option>
                                <option value="Maharashtra">Maharashtra</option>
                                <option value="Manipur">Manipur</option>
                                <option value="Meghalaya">Meghalaya</option>
                                <option value="Mizoram">Mizoram</option>
                                <option value="Nagaland">Nagaland</option>
                                <option value="Odisha">Odisha</option>
                                <option value="Punjab">Punjab</option>
                                <option value="Rajasthan">Rajasthan</option>
                                <option value="Sikkim">Sikkim</option>
                                <option value="Tamil Nadu">Tamil Nadu</option>
                                <option value="Telangana">Telangana</option>
                                <option value="Tripura">Tripura</option>
                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                <option value="Uttarakhand">Uttarakhand</option>
                                <option value="West Bengal">West Bengal</option>
                                <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                <option value="Chandigarh">Chandigarh</option>
                                <option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                <option value="Ladakh">Ladakh</option>
                                <option value="Lakshadweep">Lakshadweep</option>
                                <option value="Puducherry">Puducherry</option>
                             </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                             <label class="form-label">Phone *</label>
                             <input type="text" inputmode="tel" name="phone" id="phone" class="form-control" placeholder="Enter Your Mobile No." maxlength="20" required>
                        </div>
                    </div>
                </div>

                <!-- Google Recaptcha -->
                <div class="row">
                   <div class="col-md-12">
                        <div class="form-group">
                             <div class="g-recaptcha" data-sitekey="6LeOVkcrAAAAAJVq9sYKffILf5BVDrSJ5ZysxCsh"></div>
                       </div>
                   </div>
               </div>

                
                 <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="submit-btn" style="background-color: #8C1032;">Submit</button>
                    </div>
                </div>
                
            </form>
        </div>
    </div>
</div>

<!-- Migrate Banner -->
<div class="migrate-banner">
    <div class="container">
        <h2 class="migrate-heading">Ready to Migrate to <span id="dynamic-country">CANADA?</span></h2>
        <a href="#studyContentForm" class="apply-btn">Apply Now</a>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const countries = ["CANADA?", "AUSTRALIA?", "GERMANY?", "UK?"];
        let currentIndex = 0;
        const targetElement = document.getElementById("dynamic-country");

        setInterval(() => {
            // Fade out
            targetElement.classList.add("fade-out");

            setTimeout(() => {
                // Change text
                currentIndex = (currentIndex + 1) % countries.length;
                targetElement.textContent = countries[currentIndex];
                
                // Fade in
                targetElement.classList.remove("fade-out");
            }, 500); // Wait for fade out transition (0.5s matches CSS)

        }, 2500); // Change every 2.5 seconds
    });
</script>


<!-- Custom Footer -->
<div class="custom-footer">
    <div class="container">
        <div class="footer-map-row">
            <h2 class="footer-heading-large">Reach Us <i class="fa fa-plane"></i></h2>
            <div class="footer-map-container">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14013.916301344403!2d77.2115162!3d28.6270634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd36a3e6afbf%3A0x8e83b4b532980145!2sGlocal%20Opportunities!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        
        <div class="footer-divider-full"><i class="fa fa-plane"></i></div>
        
        <div class="footer-bottom-row">
            <div class="footer-address-col">
                <div class="address-block">
                     <div class="location-icon-big"><i class="bi bi-geo-alt-fill"></i></div>
                     <div class="footer-address-text">
                         809, 8th Floor Lè Meridien Commercial Towers<br>
                         Raisina Road Connaught Place New Delhi - 110001
                     </div>
                </div>
                <div class="city-tags-box">
                    Connaught Place | Nehru Place | Noida | Bangalore | <br>
                    Hyderabad | Germany | USA | United Kingdom
                </div>
            </div>
            
            <div class="footer-contact-col">
                <div class="contact-box-solid">
                    <a href="tel:9958524200" class="phone-link"><i class="fa fa-phone"></i> 9958524200</a>
                    <div class="email-text"><i class="fa fa-envelope"></i> info@glocalopportunities.com</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Animation Script for Banner
    document.addEventListener("DOMContentLoaded", function() {
        const countries = ["CANADA?", "AUSTRALIA?", "GERMANY?", "UK?"];
        let currentIndex = 0;
        const targetElement = document.getElementById("dynamic-country");

        if(targetElement) {
            setInterval(() => {
                // Fade out
                targetElement.classList.add("fade-out");

                setTimeout(() => {
                    // Change text
                    currentIndex = (currentIndex + 1) % countries.length;
                    targetElement.textContent = countries[currentIndex];
                    
                    // Fade in
                    targetElement.classList.remove("fade-out");
                }, 500); // Wait for fade out transition (0.5s matches CSS)

            }, 2500); // Change every 2.5 seconds
        }
    });
</script>

<!-- Thank You Popup -->
<div id="thankYouPopup" class="popup-overlay" style="display: none;">
    <div class="popup-content">
        <div class="popup-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h2>Thank You!</h2>
        <p>Your details have been submitted successfully. Our team will get back to you shortly.</p>
        <button onclick="closePopup()">Close</button>
    </div>
</div>

<style>
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        animation: fadeIn 0.3s ease-in-out;
    }
    .popup-content {
        background: #fff;
        padding: 40px;
        border-radius: 15px;
        text-align: center;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        animation: slideUp 0.3s ease-in-out;
    }
    .popup-icon {
        font-size: 60px;
        color: #28a745;
        margin-bottom: 20px;
    }
    .popup-content h2 {
        font-size: 28px;
        color: #333;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .popup-content p {
        font-size: 16px;
        color: #666;
        margin-bottom: 30px;
        line-height: 1.5;
    }
    .popup-content button {
        background: #a40034;
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    .popup-content button:hover {
        background: #800029;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>

<script>
    function closePopup() {
        document.getElementById('thankYouPopup').style.display = 'none';
        window.location.href = window.location.href; // Refresh text to clear form resubmission warning if needed, or just stay
    }

    // Check if form was submitted successfully via PHP
    <?php if (isset($success) && $success): ?>
        window.location.href="https://glocalopportunities.com/thank-you.html"
    <?php endif; ?>
</script>


<!-- Floating Buttons -->
<script>
  const input = document.querySelector("#phone");
  const iti = window.intlTelInput(input, {
    initialCountry: "in",
    separateDialCode: true,
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
  });

  document.getElementById("studyContentForm").addEventListener("submit", function() {
    const fullNumber = iti.getNumber();
    const hiddenInput = document.createElement("input");
    hiddenInput.type = "hidden";
    hiddenInput.name = "full_phone";
    hiddenInput.value = fullNumber;
    this.appendChild(hiddenInput);
  });
</script>
<!-- Mobile Bottom Bar -->
    <div class="mobile-bottom-bar">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <a href="tel:+919958524200">
                        <i class="bi bi-telephone"></i>
                        Call Us
                    </a>
                </div>
                <div class="col-6">
                    <a href="https://wa.me/919958524200" target="_blank">
                        <!-- Using explicit SVG for icon since bi-whatsapp might not be loaded if not in font file, but bi-telephone was there. 
                             Assuming bootstrap-icons is loaded as per head. -->
                        <i class="bi bi-whatsapp"></i>
                        Request a Call Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Floating Buttons -->
    <div class="desktop-floating-buttons">
        <a href="https://wa.me/919958524200" target="_blank" class="btn-whatsapp-float" title="WhatsApp Us">
            <i class="bi bi-whatsapp"></i>
        </a>
        <a href="tel:+919958524200" class="btn-call-float" title="Call Us">
            <i class="bi bi-telephone-fill"></i>
        </a>
    </div>

   </body>
</html>
