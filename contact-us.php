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
      <title></title>
      <?php include('include/css.php');?>
     
   </head>
   <body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MQPLJR4K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
      <?php include('include/header.php');?>
      <div class="defautl_header_banner background_bg" data-overlay-dark="65" style="background-image:url('images/Contact-Us-banner.jpg')">
         <div class="container">
            <div class="defautl_header_banner_box">
               <div class="defautl_header_banner_text">
                  <h2 class="hero-title text-white">Contact Us</h2>
                  <p class="text-white">
                  </p>
               </div>
            </div>
         </div>
      </div>
      <section class="contact_us_form_sec">
         <div class="container">
            <div class="sec-title">
               <div class="sub-title">Write Here</div>
               <h2 class="hero-title">Get In Touch</h2>
            </div>
            <div class="row">
               <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                  <div class="contact_form_box">
                     <form id="contactForm" action="submit-form/contact-submit.php" method="post">
                        <div class="form-goup">
                           <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>
                        </div>
                        <div class="form-goup">
                           <input type="email" name="email" class="form-control" placeholder="Enter Your email" required>
                        </div>
                        <div class="form-goup">
                           <input type="tel" name="phone" class="form-control" placeholder="Enter Your Phone Number" required>
                        </div>
                        <div class="form-goup">
                           <select name="services" id="service" class="form-select" required>
                              <option value="" selected="" disabled="">Which services would you like to learn more about?</option>
                              <option value="Overseas Education">Overseas Education</option>
                              <option value="Skilled PR">Skilled PR</option>
                              <option value="PR Through Investment">PR Through Investment</option>
                              <option value="Visa Services">Visa Services</option>
                              <option value="Exam Prep">Exam Prep</option>
                           </select>
                        </div>
                        <div class="form-goup">
                           <textarea name="message" class="form-control" rows="3" placeholder="Enter Your Details"></textarea>
                        </div>
                        <div class="form-goup">
                            <!-- GOOGLE RECAPTCHA -->
                           <div class="g-recaptcha" data-sitekey="6Lffaw0sAAAAAJ6-iD0TRlmhI78s-HOeB6tjTn8K"></div>
                           <div id="formError" style="color:red; margin-top:5px;"></div>
                        </div>
                        <div class="form_submit">
                           <input type="submit" name="submitBtn" class="contact_submit" value="Submit">
                        </div>
                        
                     </form>
                  </div>
               </div>
               <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                   <div class="mb-3">
                      <label>Country</label>
                      <input type="text" id="country" class="form-control" placeholder="Enter country">
                    </div>
                    
                    <div class="mb-3">
                      <label>Capital</label>
                      <input type="text" id="capital" class="form-control" placeholder="Capital auto filled" readonly>
                    </div>

                   <script>
const countries = {
  "India": "New Delhi",
  "United States": "Washington, D.C.",
  "United Kingdom": "London",
  "Canada": "Ottawa",
  "Australia": "Canberra",
  "Germany": "Berlin",
  "France": "Paris",
  "Japan": "Tokyo"
};

const countryInput = document.getElementById("country");
const capitalInput = document.getElementById("capital");

countryInput.addEventListener("input", function () {
  const country = countryInput.value.trim();
  capitalInput.value = countries[country] || "";
});
</script>

                   
                  <div class="contact_info_box">
                     <ul class="list-unstyled">
                        <li>
                           <span><i class="fa fa-envelope-o" aria-hidden="true"></i></span> 
                           <div class="contact_info_deta">
                              <h6>Email Address</h6>
                              <a href="">info@glocalopportunities.com</a>
                           </div>
                        </li>
                        <li>
                           <span><i class="fa fa-mobile" aria-hidden="true"></i></span> 
                           <div class="contact_info_deta">
                              <h6>Phone Number</h6>
                              <a href="">+91 9958 524 200</a>
                           </div>
                        </li>
                        <li>
                           <span><i class="fa fa-map-marker" aria-hidden="true"></i> </span> 
                           <div class="contact_info_deta">
                              <h6>Office Address</h6>
                              <a href="">809, 8th Floor LÃ¨ Meridien Commercial Towers Raisina Road 110001 Landmark: Le Meridien</a>
                           </div>
                        </li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </section>
       <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d4858.6596814936465!2d77.21800705243334!3d28.618326414361697!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce323bb3b538f%3A0xca7dfc4a81df1036!2sGlocal%20Opportunities!5e0!3m2!1sen!2sin!4v1732509985286!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <?php include('include/footer.php');?>
      <?php include('include/js.php');?>
      <script src="js/form-sticky.js"></script>
     <script>
      document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();  // Prevent form reload

    let form = this;
    let formData = new FormData(form);

    fetch("submit-form/contact-submit.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        if (data.trim() === "SUCCESS") {
            window.location.href = "thank-you.php";
        } else {
            document.getElementById("formError").innerHTML = data; // ERROR BELOW CAPTCHA
        }
    })
    .catch(err => {
        document.getElementById("formError").innerHTML = "Something went wrong!";
    });
});
</script>



   <style>
/* CSS for the popup */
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
  z-index: 10000;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.5s ease;
}
.popup-overlay.active {
  opacity: 1;
  visibility: visible;
}
.popup-content {
  position: relative;
  max-width: 90%;
  max-height: 90%;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
.popup-content img {
  width: 100%;
  height: auto;
  display: block;
}
.popup-close {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 30px;
  font-weight: bold;
  color: #fff;
  cursor: pointer;
  text-shadow: 0 0 5px rgba(0,0,0,0.5);
  line-height: 1;
  z-index: 10;
}
.popup-close:hover {
  color: #ccc;
}
</style>

<div id="eventPopup" class="popup-overlay" onclick="closePopup(event)">
  <div class="popup-content">
    <span class="popup-close" onclick="closePopupDisplay()">&times;</span>
    <a href="https://docs.google.com/forms/d/e/1FAIpQLSddXvNxQbaVu4Q1Y2GdIXuvQ3BK950U-z7Gwkhw_gtpmpcqcg/viewform" target="_blank">
      <img src="./bsb_event_popup.png" alt="Event Popup">
    </a>
  </div>
</div>

<script>
// Show popup after 2 seconds
window.addEventListener('load', function() {
  setTimeout(function() {
    document.getElementById('eventPopup').classList.add('active');
  }, 2000);
});

function closePopupDisplay() {
  document.getElementById('eventPopup').classList.remove('active');
}

function closePopup(event) {
  if (event.target === document.getElementById('eventPopup')) {
    closePopupDisplay();
  }
}
</script>
<style>
/* Contact Buttons */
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
    /* Adjust for iPhone home indicator */
    display: none;
    /* Hidden by default, shown in media query */
    animation: slideUp 0.6s ease-out forwards;
}

@keyframes slideUp {
    from {
        transform: translateY(100%);
        opacity: 0;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.mobile-bottom-bar .row {
    margin: 0;
}

.mobile-bottom-bar .col-6 {
    padding: 0;
    text-align: center;
    border-right: 1px solid #eee;
}

.mobile-bottom-bar .col-6:last-child {
    border-right: none;
}

.mobile-bottom-bar a {
    text-decoration: none;
    color: #333;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 500;
}

.mobile-bottom-bar i {
    font-size: 24px;
    margin-bottom: 5px;
    color: #333;
    /* Default color */
}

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
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    color: #fff;
    font-size: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    text-decoration: none;
}

.desktop-floating-buttons a:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

.btn-call-float {
    background-color: #d81a5e;
    /* Brand color */
}

.btn-whatsapp-float {
    background-color: #25D366;
    /* WhatsApp color */
}

@media screen and (max-width: 767px) {
    .mobile-bottom-bar {
        display: block;
    }

    .desktop-floating-buttons {
        display: none;
    }

    footer {
        padding-bottom: 100px;
        /* Add space for bottom bar */
    }
}

@media screen and (min-width: 768px) {
    .mobile-bottom-bar {
        display: none;
    }

    .desktop-floating-buttons {
        display: flex;
    }
}
</style>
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