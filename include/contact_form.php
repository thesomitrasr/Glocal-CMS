<section class="check_your_Eligibility_sec" id="contactForm" style="background-image:url('images/Check-Your-Eligibility.webp')">
    <div class="container">
    <div class="check_your_Eligibilit_head text-center mb-5">
        <h3 class="default_heading">Check Your <span>Eligibility</span></h3>
    </div>
    <div class="check_your_Eligibility_form">
        <form id="eligibilityForm" action="submit.php" method="post">
            <div class="row">
                <div class="col-md-6">
                <div class="form_group">
                    <label>Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                </div>
                <div class="col-md-6">
                <div class="form_group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                </div>
                <div class="col-md-6">
                <div class="form_group">
                    <label>Mobile Number *</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                </div>
                <div class="col-md-6">
                <div class="form_group">
                    <label>State *</label>
                    <select name="state" class="form-control form-select" required="required">
                        <option value="" selected disabled>Select State</option>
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
                <div class="form_group">
                    <label>Which Service would you like to learn more about? *</label>
                    <select name="service" class="form-select" required>
                        <option value="" selected disabled>Select Service</option>
                        <option value="Overseas Education">Overseas Education</option>
                        <option value="Skilled PR">Skilled PR</option>
                        <option value="PR Through Investment">PR Through Investment</option>
                        <option value="Exam Prep">Exam Prep</option>
                        <option value="Visa Services">Visa Services</option>
                    </select>
                </div>
                </div>
                <div class="col-md-6">
                <div class="form_group">
                    <label>Highest Qualification *</label>
                    <select name="qualification" class="form-select" required>
                        <option value="" selected disabled>Select Qualification</option>
                        <option value="PHD/Doctorate">PHD/Doctorate</option>
                        <option value="Masters">Masters</option>
                        <option value="Post Graduation">Post Graduation</option>
                        <option value="Graduation">Graduation</option>
                        <option value="Intermediate/ 12th">Intermediate/ 12th</option>
                        <option value="Matriculation/ 10th">Matriculation/ 10th</option>
                        <option value="Diploma 3 years">Diploma 3 years</option>
                    </select>
                </div>
                </div>
                <div class="col-md-12">
                <div class="form_group">
                    <label>Work Experience *</label>
                    <select name="experience" class="form-select" required>
                        <option value="" selected disabled>Select Experience</option>
                        <option value="0-1 Year">0-1 Year</option>
                        <option value="1-3 Years">1-3 Years</option>
                        <option value="3-5 Years">3-5 Years</option>
                        <option value="5+ Years">5+ Years</option>
                    </select>
                </div>
                </div>
                <div class="col-md-12">
                <div class="form_group">
                    <label>Occupation *</label>
                    <input type="text" name="occupation" class="form-control" required>
                </div>
                </div>
                <!-- reCAPTCHA -->
                <div class="col-md-12 mt-3">
                <div class="form_group">
                    <div class="g-recaptcha" id="recaptchaMain"></div>
                </div>
                </div>
                <!-- Button -->
                <div class="col-md-12 mt-3">
                <button type="submit" class="btn_submit" id="submitBtn">
                <span class="btn-text">Submit</span>
                <span class="spinner-border spinner-border-sm d-none" id="loader"></span>
                </button>
                </div>
            </div>
        </form>
    </div>
    </div>
</section>
