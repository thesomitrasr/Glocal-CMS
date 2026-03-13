<!DOCTYPE html>
<html <?php language_attributes(); ?>>
   <head>
      <!-- Google Tag Manager -->
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-MQPLJR4K');</script>
      <!-- End Google Tag Manager -->
      <meta charset="<?php bloginfo('charset'); ?>">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
      <!-- Stylesheets -->
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/bootstrap.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/responsive.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/fontawesome-all.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/flaticon.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/scrollbar.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.2/css/font-awesome.css" rel="stylesheet">
      <link href="<?php echo get_template_directory_uri(); ?>/assets/css/animate.css" rel="stylesheet">
       <?php wp_head(); ?>
   </head>
   <body <?php body_class(); ?>>
      <!-- Google Tag Manager (noscript) -->
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
      <!-- End Google Tag Manager (noscript) -->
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
                              <li><a href="https://glocalopportunities.com/about.php">About Us</a></li>
                              <li><a href="https://glocalopportunities.com/news/"> Global News</a></li>
                              <li> <a href="https://glocalopportunities.com/life-at-glocal.php">Life at Glocal</a></li>
                              <li><a href="https://glocalopportunities.com/blogs/">Blogs</a></li>
                              <li><a href="https://glocalopportunities.com/contact.php">Contact us</a></li>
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
                                 <a href="https://glocalopportunities.com/"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/colour-logo.png"></a>
                              </div>
                              <!--Mobile Navigation Toggler-->
                              <div class="mobile-nav-toggler"><span class="icon fal fa-bars"></span></div>
                              <!-- Main Menu -->
                              <nav class="main-menu navbar-expand-md navbar-light">
                               <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                  <ul class="navigation clearfix">
                            
                                     <li><a href="https://glocalopportunities.com/">Home</a></li>
                            
                                     <li class="dropdown">
                                        <a href="https://glocalopportunities.com/webflow-progressive-form.php">Overseas Education</a>
                                        <ul>
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Explore by Country</a>
                                              <ul>
                            
                                                 <li><a href="https://glocalopportunities.com/study/canada/canada-study-visa.php">Study in Canada</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/japan/japan-study-visa.php">Study in Japan</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/usa/usa-study-visa.php">Study in USA</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/south-korea/south-korea-study-visa.php">Study in South Korea</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/ireland/ireland-study-visa.php">Study in Ireland</a></li>
                            
                                                 <li class="dropdown">
                                                    <a href="javascript:void(0)">Study in Germany</a>
                                                    <ul>
                                                       <li><a href="https://glocalopportunities.com/study/germany/germany-study-visa.php">Study in Germany</a></li>
                                                       <li><a href="https://glocalopportunities.com/ausbildung.php">Ausbildung</a></li>
                                                    </ul>
                                                 </li>
                            
                                                 <li><a href="https://glocalopportunities.com/study/australia/australia-study-visa.php">Study in Australia</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/uk/uk-study-visa.php">Study in UK</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/new-zealand/new-zealand-study-visa.php">Study in New Zealand</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/dubai/dubai-study-visa.php">Study in Dubai</a></li>
                                                 <li><a href="https://glocalopportunities.com/study/switzerland/switzerland-study-visa.php">Study in Switzerland</a></li>
                            
                                              </ul>
                                           </li>
                                        </ul>
                                     </li>
                            
                                     <li class="dropdown">
                                        <a href="https://glocalopportunities.com/progressive-form-for-skilled-pr.php">Skilled PR</a>
                                        <ul>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Australia</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/australia-pr-visa.php">Australia PR Visa</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/australia-pr-points-calculator.php">Australia PR Points Calculator</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/migrate-to-australia-from-india.php">Australia Immigration from India</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/australia-immigration.php">Australia Visa | General Skilled Migration</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/skilled-occupation-list-australia.php">Skilled Occupation List Australia</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/australia-immigration.php">Australia Immigration</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/subclass-482-visa-australia.php">482 Visa Australia</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/australia/anzsco-code-australia.php">ANZSCO Code</a></li>
                                              </ul>
                                           </li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Canada</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/skilled/canada/canada-pr-visa.php">Canada PR</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/canada/canada-pr-visa-benefits.php">Canada PR Benefits</a></li>
                                                 <li><a href="https://glocalopportunities.com/skilled/canada/canada-express-entry-program.php">Canada PR Express Entry</a></li>
                            
                                                 <li class="dropdown">
                                                    <a href="javascript:void(0)">Provincial Nominee Program (PNP)</a>
                                                    <ul>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/yukon-nominee-program.php">Yukon PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/quebec-pnp-program.php">Quebec PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/ontario-immigrant-nominee-program.php">OINP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/british-columbia-pnp-program.php">BC PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/alberta-pnp-program.php">Alberta PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/nova-scotia-pnp-program.php">Nova Scotia PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/manitoba-provincial-nominee-program.php">Manitoba PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/saskatchewan-pnp-program.php">Saskatchewan PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/newfoundland-and-labrador-pnp-program.php">NLPNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/new-brunswick-pnp-program.php">New Brunswick PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/prince-edward-island-pnp-program.php">PEI PNP</a></li>
                                                       <li><a href="https://glocalopportunities.com/skilled/canada/atlantic-immigration-program.php">Atlantic Immigration Program</a></li>
                                                    </ul>
                                                 </li>
                            
                                                 <li><a href="https://glocalopportunities.com/skilled/canada/post-graduate-work-permit-canada.php">PGWP Canada</a></li>
                                              </ul>
                                           </li>
                            
                                           <li><a href="https://glocalopportunities.com/skilled/new-zealand/new-zealand-pr-visa.php">New Zealand</a></li>
                                           <li><a href="https://glocalopportunities.com/skilled/uk/uk-pr-visa.php">UK PR</a></li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Germany</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/skilled/germany/germany-opportunity-card.php">Germany Opportunity Card</a></li>
                                                 <li><a href="https://glocalopportunities.com/germany-opportunity-card-points-calculator.php">Opportunity Card Calculator</a></li>
                                              </ul>
                                           </li>
                            
                                        </ul>
                                     </li>
                            
                                     <li class="header_desktop_logo">
                                        <div class="header_logo">
                                           <a href="https://glocalopportunities.com/">
                                              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/colour-logo.png">
                                           </a>
                                        </div>
                                     </li>
                            
                                     <li class="dropdown">
                                        <a href="https://glocalopportunities.com/pr-through-investment.php">PR Through Investment</a>
                                        <ul>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Real Estate</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/business/greece/greece-golden-visa.php">Greece Golden Visa</a></li>
                                                 <li><a href="https://glocalopportunities.com/business/dubai/dubai-golden-visa.php">Dubai Golden Visa</a></li>
                                              </ul>
                                           </li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Business Ideas</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/business/us/us-eb5-visa.php">EB-5 Visa</a></li>
                                                 <li><a href="https://glocalopportunities.com/business/us/l-1-visa-usa.php">L-1 Visa USA</a></li>
                                                 <li><a href="https://glocalopportunities.com/business/us/c-11-visa-usa.php">C-11 Program</a></li>
                                                 <li><a href="https://glocalopportunities.com/business/uk/uk-self-sponsorship-visa.php">UK Self-Sponsorship Visa</a></li>
                                              </ul>
                                           </li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Bonds</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/business/portugal/portugal-golden-visa.php">Portugal Golden Visa</a></li>
                                              </ul>
                                           </li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Startup</a>
                                              <ul>
                                                 <li><a href="https://glocalopportunities.com/business/canada/canada-startup-visa.php">Canada Startup Visa</a></li>
                                                 <li><a href="https://glocalopportunities.com/business/portugal/portugal-startup-visa.php">Portugal Startup Visa</a></li>
                                              </ul>
                                           </li>
                            
                                        </ul>
                                     </li>
                            
                                     <li class="dropdown">
                                        <a href="javascript:void(0)">Visa Services</a>
                                        <ul>
                                           <li><a href="https://glocalopportunities.com/tourist-visa.php">Tourist Visa</a></li>
                                        </ul>
                                     </li>
                            
                                     <li class="dropdown">
                                        <a href="javascript:void(0)">Additional Services</a>
                                        <ul>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Exam Prep</a>
                                              <ul class="additional_service_nav">
                                                 <li><a href="https://glocalopportunities.com/coaching/ielts-coaching">IELTS Coaching</a></li>
                                              </ul>
                                           </li>
                            
                                           <li class="dropdown">
                                              <a href="javascript:void(0)">Language Prep</a>
                                              <ul class="additional_service_nav">
                                                 <li><a href="https://glocalopportunities.com/learn-japanese-language.php">Learn Japanese</a></li>
                                                 <li><a href="https://glocalopportunities.com/learn-german-language.php">Learn German</a></li>
                                                 <li><a href="https://glocalopportunities.com/french-language-course.php">French Language Course</a></li>
                                              </ul>
                                           </li>
                            
                                        </ul>
                                     </li>
                            
                                  </ul>
                               </div>
                            </nav>

                              <!-- Main Menu End-->
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!--End Header Upper-->
         <!-- Sticky Header  -->
         <div class="sticky-header">
            <div class="container clearfix">
               <!--Logo-->
               <div class="logo pull-left">
                  <a href="https://glocalopportunities.com/" title=""><img src="<?php echo get_template_directory_uri(); ?>/assets/images/colour-logo.png" alt="" title=""></a>
               </div>
               <!--Right Col-->
               <div class="pull-right">
                  <!-- Main Menu -->
                  <nav class="main-menu clearfix">
                     <!--Keep This Empty / Menu will come through Javascript-->
                  </nav>
                  <!-- Main Menu End-->
               </div>
            </div>
         </div>
         <!-- End Sticky Menu -->
         <!-- Mobile Menu  -->
         <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon flaticon-cancel"></span></div>
            <nav class="menu-box">
               <div class="nav-logo"><a href="https://glocalopportunities.com/"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/colour-logo.png" alt="" title=""></a></div>
               <div class="menu-outer">
                  <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
               </div>
               <!--Social Links-->
               <div class="social-links" style="display:none;">
                  <ul class="clearfix">
                     <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                     <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                     <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                     <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                     <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                  </ul>
               </div>
            </nav>
         </div>
         <!-- End Mobile Menu -->
      </header>