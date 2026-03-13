$(document).ready(function () {
         $(window).scroll(reOrder);
         $(window).resize(reOrder);
         reOrder(); // Run on page load
         
         function reOrder() {
         var mq = window.matchMedia("(min-width: 992px)");
         if (mq.matches) {
         var $rightChild = $(".right-child");
         $rightChild.addClass("customm");
         $rightChild.find("h2").text("Scroll");
         
         if ($(".one_scroll").length && $(".left").length) {
         var scroll = $(window).scrollTop(),
         topContent = $(".one_scroll").offset().top - 25,
         sectionHeight = $(".left").height(),
         rightHeight = $rightChild.height(),
         bottomContent = topContent + sectionHeight - rightHeight - 10;
         
         console.log({ scroll, topContent, bottomContent });
         
         if (scroll > topContent && scroll < bottomContent) {
         $rightChild.removeClass("posAbs").addClass("posFix");
         } else if (scroll > bottomContent) {
         $rightChild.removeClass("posFix").addClass("posAbs");
         } else if (scroll < topContent) {
         $rightChild.removeClass("posFix posAbs");
         }
         }
         } else {
         $(".right-child").removeClass("customm posAbs posFix");
         $(".right-child h2").text("fixed");
         }
         }
         });