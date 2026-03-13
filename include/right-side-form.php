<div class="quick_inquiry_form">
    <span class="spacer40"></span>
   <h4>Quick Enquiry</h4>
   <form action="https://glocalopportunities.com/submit-form/inner-form-submit.php" method="post" id="contactForm" class="sidebar-form" enctype="multipart/form-data">
      <div class="form-group">
         <input type="text" name="name" class="form-control" placeholder="Name*" required="required"> 
         <input type="hidden" name="form_type" value="sidebarformcom"> 
      </div>
      <div class="form-group">
         <input type="email" name="email" class="form-control" placeholder="Email Id*" required="required"> 
      </div>
      <div class="form-group">
         <input type="tel" name="phone" class="form-control" placeholder="Mobile No*" maxlength="10" pattern="[0-9]{10}" required="required"> 
      </div>
      <div class="form-group">
         <select name="state" class="form-select" required="required">
            <option value="" selected="" disabled="">Your Residence State*</option>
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
      <div class="form-group">
         <select name="services" id="service" class="form-select" required="required">
            <option value="" selected="" disabled="">Which Service would you like to learn more about?*</option>
            <option value="Overseas Education">Overseas Education</option>
            <option value="Skilled PR">Skilled PR</option>
            <option value="PR Through Investment">PR Through Investment</option>
            <option value="Exam Prep">Exam Prep</option>
            <option value="Visa Services">Visa Services</option>
         </select>
      </div>
      <div class="form-group">
         <select name="qualification" class="form-select" required="required">
            <option value="" selected="" disabled="">Highest Qualification*</option>
            <option value="PHD/Doctorate">PHD/Doctorate</option>
            <option value="Masters">Masters</option>
            <option value="Post Graduation">Post Graduation</option>
            <option value="Graduation">Graduation</option>
            <option value="Intermediate/ 12th">Intermediate/ 12th</option>
            <option value="Matriculation/ 10th">Matriculation/ 10th</option>
            <option value="Diploma 3 years">Diploma 3 years</option>
         </select>
      </div>
      <div class="form-group">
         <select name="experience" class="form-select" required="required">
            <option value="" selected="" disabled="">Work Experience*</option>
            <option value="0–1 Year">0–1 Year</option>
            <option value="1–3 Years">1–3 Years</option>
            <option value="3–5 Years">3–5 Years</option>
            <option value="5+ Years">5+ Years</option>
         </select>
      </div>
      <div class="form-group">
         <input type="text" name="occupation" class="form-control" placeholder="Occupation*" required="required"> 
      </div>
      <div class="form-group">
         <!-- GOOGLE RECAPTCHA -->
         <div class="g-recaptcha" data-sitekey="6Lffaw0sAAAAAJ6-iD0TRlmhI78s-HOeB6tjTn8K"></div>
         <div id="formError" style="color:red; margin-top:5px;"></div>
      </div>
      <!-- Add reCAPTCHA -->
      <div class="study_form_submit">
         <input type="submit" name="submitBtn" class="Schedule_submit_btn" value="Submit">
      </div>
   </form>
</div>

<script>
document.getElementById("contactForm").addEventListener("submit", function (e) {
  e.preventDefault(); // Prevent form reload

  let form = this;
  let formData = new FormData(form);

  fetch("https://glocalopportunities.com/submit-form/inner-form-submit.php", {
        method: "POST",
        body: formData
     })
     .then(res => res.text())
     .then(data => {
        if (data.trim() === "SUCCESS") {
           window.location.href = "https://glocalopportunities.com/thank-you.php";
        } else {
           document.getElementById("formError").innerHTML = data; // ERROR BELOW CAPTCHA
        }
     })
     .catch(err => {
        document.getElementById("formError").innerHTML = "Something went wrong!";
     });
});
</script>