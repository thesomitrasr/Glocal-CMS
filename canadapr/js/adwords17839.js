

$(document).ready(function() {
			
    "use strict";



// FAQ's JS Start

$(document).ready(function() {
    $(".set > a").on("click", function() {
      if ($(this).hasClass("active")) {
        $(this).removeClass("active");
        $(this)
          .siblings(".contentt")
          .slideUp(200);
        $(".set > a i")
          .removeClass("fa-minus")
          .addClass("fa-plus");
      } else {
        $(".set > a i")
          .removeClass("fa-minus")
          .addClass("fa-plus");
        $(this)
          .find("i")
          .removeClass("fa-plus")
          .addClass("fa-minus");
        $(".set > a").removeClass("active");
        $(this).addClass("active");
        $(".contentt").slideUp(200);
        $(this)
          .siblings(".contentt")
          .slideDown(200);
      }
    });
  });









// Australia Immigration Form Validation start

$("#australia_pr_visa").validate({
  rules: {
    name: "required",
    email: {
      required: true,
      email: true
    },
    phone: {
      required: true,
      digits: true,
      minlength: 10, // Ensures at least 10 digits
      maxlength: 10  // Ensures no more than 10 digits
    },

    state: "required",
    source: "required",
    subsource: "required",
    pagesource: "required",
    latitude: "required",
    longitude: "required",
  },

  phone: {
    required: "Please enter your Phone number",
    digits: "Only digits are allowed",
    minlength: "Please enter a 10-digit mobile number",
    maxlength: "Please enter a 10-digit mobile number"
  },

  messages:{
    name: "Full name is required",
    email: "Email id is Required",
  }
});

// Australia Immigration Form Validation End



// Right Click Disabled on Full Website 

// Disabled Source Code View and F12 & I & C & J & U
document.addEventListener("contextmenu", function(e) {
  e.preventDefault();
  alert("Right-click is disabled on this page.");
});

// Disable specific key combinations
document.onkeydown = function(e) {
  // Disable F12 key
  if (e.keyCode === 123) {
    e.preventDefault();
    alert("Developer tools are disabled on this page.");
  }
  // Disable Ctrl+Shift+I
  if (e.ctrlKey && e.shiftKey && e.keyCode === 73) {
    e.preventDefault();
    alert("Developer tools are disabled on this page.");
  }
  // Disable Ctrl+Shift+C
  if (e.ctrlKey && e.shiftKey && e.keyCode === 67) {
    e.preventDefault();
    alert("Developer tools are disabled on this page.");
  }
  // Disable Ctrl+Shift+J
  if (e.ctrlKey && e.shiftKey && e.keyCode === 74) {
    e.preventDefault();
    alert("Developer tools are disabled on this page.");
  }
  // Disable Ctrl+U (View Source)
  if (e.ctrlKey && e.keyCode === 85) {
    e.preventDefault();
    alert("Viewing source is disabled on this page.");
  }
};



// Google Adword Form Validation End



//OWL Carousel on Lonading Webpage

$(document).ready(function(){
  $("#clients-review-owl-carousel").owlCarousel({
      loop:false,
      margin:10,
      autoplay:false,
      nav:false,
      responsive:{
          0:{
              items:1
          },
          600:{
              items:1
          },
          1000:{
              items:1
          }
      }
  });

});


    const videos = [
        document.getElementById('video1'),
        document.getElementById('video2'),
        document.getElementById('video3')
        // Add more videos to this array as needed
    ];

    let currentVideoIndex = 0;

    function playNextVideo() {
        if (currentVideoIndex < videos.length) {
            // Hide the current video
            if (currentVideoIndex > 0) {
                videos[currentVideoIndex - 1].style.display = 'none';
            }
            // Show and play the current video
            const currentVideo = videos[currentVideoIndex];
            currentVideo.style.display = 'block';
            currentVideo.play();
            currentVideoIndex++;

            // When the current video ends, play the next one
            currentVideo.onended = playNextVideo;
        } else {
            // Reset to the first video if desired
            currentVideoIndex = 0;
        }
    }

    // Start playing the first video on page load
    window.onload = function() {
        playNextVideo();
    };








});




// FAQ'S JS End

