<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
      <!-- Stylesheets -->
      <link href="assets/css/bootstrap.css" rel="stylesheet">
      <link href="assets/css/style.css" rel="stylesheet">
      <link href="assets/css/responsive.css" rel="stylesheet">
      <link href="assets/css/fontawesome-all.css" rel="stylesheet">
      <link href="assets/css/flaticon.css" rel="stylesheet">
      <link href="assets/css/scrollbar.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.2/css/font-awesome.css" rel="stylesheet">
   </head>
   <body>
      <div class="window_load_popup">
         <div class="modal fade" id="window_load_popup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">Get in Touch! We're Here to Help</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <div class="modal-body">
                     <div class="contact-form">
                        <form action="submit.php" id="relcontact-formm-header" method="post">
                           <div class="row clearfix">
                              <div class="col-md-12 form-group">
                                 <input type="text" name="name" placeholder="Enter Your Name" required="">
                                 <input type="hidden" name="form_type" value="contactform">
                                 <i class="fas fa-user"></i>
                              </div>
                              <div class="col-md-12 form-group">
                                 <input type="email" name="email" placeholder="Enter Your email" required="">
                                 <i class="fas fa-envelope"></i>
                              </div>
                              <div class="col-md-12 form-group">
                                 <input type="tel" name="phone" placeholder="Enter Your Phone Number" maxlength="10" pattern="[0-9]{10}" required="">
                                 <i class="fas fa-mobile"></i>
                              </div>
                              <div class="col-md-12 form-group">
                                 <select name="service" id="service" class="form-control">
                                    <option selected="" disabled>Which services would you like to learn more about?</option>
                                    <option value="Overseas Education">Overseas Education</option>
                                    <option value="Skilled PR">Skilled PR</option>
                                    <option value="PR Through Investment">PR Through Investment</option>
                                    <option value="Visa Services">Visa Services</option>
                                    <option value="Exam Prep">Exam Prep</option>
                                 </select>
                              </div>
                              <div class="col-md-12 form-group">
                                 <textarea name="message" placeholder="Enter Your Details"></textarea>
                                 <i class="fas fa-edit"></i>
                              </div>
                              <!-- Add reCAPTCHA -->
                              <!-- Add reCAPTCHA -->
                              <div class="col-md-12 form-group">
                                 <div class="g-recaptcha" id="getin_Captcha" data-sitekey="6LecdL4qAAAAAC23BeJAiHF_rNFA3WanYVKD7qnF"></div>
                              </div>
                              <div class="col-md-12 form-group">
                                 <input type="submit" name="submitBtn" value="Send Message" class="btn_head_submit theme-btn btn-style-one">
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="top_header">
         <div class="container">
            <ul class="top_header_item">
               <li><a href="tel:+919958524200"><span class="icon fa fa-phone"></span>&nbsp;<span class="top_head_text">+91 9958 524 200</span></a></li>
               <li><a href="mailto:info@glocalopportunities.com"><span class="icon fa fa-envelope"></span>&nbsp;<span class="top_head_text">info@glocalopportunities.com</span></a></li>
               <li><a href="https://api.whatsapp.com/send?phone=+919958524200&amp;text=Hello" target="_blank" data-number="919958524200"><span class="top_head_text">Talk to us</span> <i class="fa fa-whatsapp" aria-hidden="true"></i></a></li>
            </ul>
         </div>
      </div>
      <header class="main-header">
         <!-- Header Top -->
         <div class="header-top top_nav_header_sec">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-xl-4 col-lg-4">
                     <div class="top-left">
                        <!--Logo-->
                        <div class="marquee_left">
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-5 col-lg-5">
                     <div class="top_header_nav">
                        <div class="top_header_scroll">
                           <ul class="list-unstyled">
                              <li><a href="about.php">About Us</a></li>
                              <li><a href="/news"> Global News</a></li>
                              <li> <a href="life-at-glocal.php">Life at Glocal</a></li>
                              <li><a href="blogs">Blogs</a></li>
                              <li><a href="contact.php">Contact us</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-3 col-lg-3">
                     <div class="top-right">
                        <a href="javascript:avoid(0)" class="theme-btn btn-style-two" data-toggle="modal" data-target="#myModal"><span class="btn-title">Book Consultation</span></a>&nbsp;&nbsp;
                        <a href="javascript:avoid(0)" class="theme-btn btn-style-two" data-toggle="modal" data-target="#pay_model"><span class="btn-title">Pay Now</span></a>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Header Upper -->
         <!-- Header Upper -->
         <div class="header-upper megha_menu_bar_sec">
            <div class="container-fluid">
               <div class="">
                  <!--Nav Box-->
                  <div class="nav-outer clearfix">
                     <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                           <div class="navigation_heder">
                              <div class="mobile_logos_header">
                                 <a href="index.php"><img src="assets/images/colour-logo.png"></a>
                              </div>
                              <!--Mobile Navigation Toggler-->
                              <div class="mobile-nav-toggler"><span class="icon fal fa-bars"></span></div>
                              <!-- Main Menu -->
                              <nav class="main-menu navbar-expand-md navbar-light">
                                 <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                       <li><a href="index.php">Home</a></li>
                                       <li class="dropdown">
                                          <a href="webflow-progressive-form.php">Overseas Education</a>
                                          <ul>
                                             <li class="dropdown">
                                                <a href="javascript:void(0)">Explore by Country</a>
                                                <ul>
                                                   <li><a href="study-in-canada.php">Study in Canada</a></li>
                                                   <li><a href="study-in-japan.php">Study in Japan</a></li>
                                                   <li><a href="study-in-usa.php">Study in USA</a></li>
                                                   <li><a href="study-in-south-korea.php">Study in South Korea</a></li>
                                                   <li><a href="study-in-ireland.php">Study in Ireland</a></li>
                                                   <li class="dropdown">
                                                      <a href="study-in-germany.php">Study in Germany</a>
                                                      <ul>
                                                         <li><a href="study-in-germany.php">Study in Germany</a></li>
                                                         <li><a href="ausbildung.php">Ausbildung</a></li>
                                                      </ul>
                