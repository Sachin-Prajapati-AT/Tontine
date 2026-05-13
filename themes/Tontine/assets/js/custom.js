jQuery(document).ready(function($){

    var hasOpenedOnce = false;

    $('.slide-out-widget-area-toggle a').on('click', function() {

        if (!hasOpenedOnce) {
            $('body').addClass('has-opened');
            hasOpenedOnce = true;
        }

    });
  var hasOpenedOnce = false;

  $('#hamburger').on('click', function () {
    var isOpen = $('body').hasClass('side-widget-open');

    if (!isOpen) {
      // ── OPENING ──
      if (!hasOpenedOnce) {
        $('body').addClass('has-opened');
        hasOpenedOnce = true;
      }

      // Force reflow so animation re-triggers on 2nd, 3rd open
      $('header#top').addClass('line-reset');
      setTimeout(function () {
        $('header#top').removeClass('line-reset');
        $('body').addClass('side-widget-open');
      }, 20);

    } else {
      // ── CLOSING ──
      $('body').removeClass('side-widget-open');
    }
  });

  // Close on ESC
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $('body').hasClass('side-widget-open')) {
      $('body').removeClass('side-widget-open');
    }
  });

  $(".menu-btn").on("click", function () {
    $(this).toggleClass("active");
    $(".header-wrapper").toggleClass("active");
  });


  gsap.registerPlugin(ScrollTrigger);

    $(".image-card").each(function () {

        const image = $(this).find("img");

        gsap.fromTo(
            image,
            { clipPath: "inset(200px 0 0 0)" },
            {
                clipPath: "inset(0px 0 0 0)",
                ease: "none",
                scrollTrigger: {
                    trigger: this,
                    start: "top 80%",
                    end: "top 40%",
                    scrub: 1
                }
            }
        );

    });


  
 
    gsap.registerPlugin(ScrollTrigger);

    gsap.to(".text-wrapper .scroll-text", {
      backgroundPosition: "0 0%",
      ease: "none",

      scrollTrigger: {
        trigger: ".text-wrapper",

        // desktop vs mobile
        start: () =>
          window.innerWidth < 1000
            ? "top 80%"
            : "top 20%",

        // longer scroll distance for mobile
        end: () =>
          "+=" +
          (window.innerWidth < 1000
            ? window.innerHeight * 1
            : window.innerHeight * 1),

        scrub: true,
        invalidateOnRefresh: true
      }
});
        

        gsap.registerPlugin(ScrollTrigger);

    // smooth movement with scroll direction
    gsap.to(".img1", {
      y: 100,
      ease: "easeInOut",
      scrollTrigger: {
        trigger: ".animated-text-sec",
        start: "top bottom",
        end: "bottom top",
        scrub: 2.5
      }
    });

    gsap.to(".scroll-img2", {
      y: -100,
      ease: "easeInOut",
      scrollTrigger: {
        trigger: ".animated-text-sec",
        start: "top bottom",
        end: "bottom top",
        scrub: 2.5
      }
    });
      
});
