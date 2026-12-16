jQuery(document).ready(function ($) {
  $(".header-toggle").on("click", function () {
    const $this = $(this);
    const isActive = !$this.hasClass("active");

    $this.toggleClass("active", isActive);
    $this.attr("aria-expanded", isActive ? "true" : "false");
    $(".header-right").toggleClass("menu-open", isActive);
    $("body").toggleClass("no-scroll", isActive);
  });

  $(document).on("click", function (e) {
    if (
      $(".header-right").hasClass("menu-open") &&
      !$(e.target).closest(".header-right, .header-toggle").length
    ) {
      $(".header-toggle").removeClass("active").attr("aria-expanded", "false");
      $(".header-right").removeClass("menu-open");
      $("body").removeClass("no-scroll");
    }
  });

  $(".has-submenu > a").on("click", function (e) {
    if ($(window).width() <= 991) {
      e.preventDefault();

      const $parent = $(this).closest(".has-submenu");

      $parent.toggleClass("open");
      $parent.children(".sub-menu").stop(true, true).slideToggle(300);
    }
  });

  const $logos = $(".logos");

  function initLogosSlider() {
    if (!$logos.length || typeof $.fn.slick !== "function") return;

    if (!$logos.hasClass("slick-initialized")) {
      $logos.slick({
        accessibility: false,
        slidesToShow: 6,
        slidesToScroll: 1,
        infinite: true,
        arrows: false,
        dots: false,
        autoplay: true,
        autoplaySpeed: 0,
        speed: 5000,
        cssEase: "linear",
        pauseOnHover: false,
        pauseOnFocus: false,
        responsive: [
          {
            breakpoint: 1200,
            settings: {
              slidesToShow: 5,
            },
          },
          {
            breakpoint: 991,
            settings: {
              slidesToShow: 4,
            },
          },
          {
            breakpoint: 767,
            settings: {
              slidesToShow: 3,
            },
          },
          {
            breakpoint: 575,
            settings: {
              slidesToShow: 2,
            },
          },
        ],
      });
    }
  }

  initLogosSlider();

  function toggleHeaderSticky() {
    $(".header-wrap").toggleClass("header-sticky", $(window).scrollTop() > 0);
  }

  toggleHeaderSticky();

  $(window).on("scroll", toggleHeaderSticky);

  const $items = $(".kf-item");
  const $previewImg = $("#kf-preview-img");

  $items.find(".kf-header").on("click", function () {
    const $header = $(this);
    const $item = $header.closest(".kf-item");

    if ($item.hasClass("active") || !$previewImg.length) return;

    $items.removeClass("active");
    $items.find(".kf-header").attr("aria-expanded", "false");

    $item.addClass("active");
    $header.attr("aria-expanded", "true");

    const newSrc = $item.attr("data-image");

    if (newSrc && $previewImg.attr("src") !== newSrc) {
      $previewImg.addClass("fading");

      setTimeout(function () {
        $previewImg.attr("src", newSrc);
        $previewImg.removeClass("fading");
      }, 180);
    }
  });

  const $teamsSlider = $(".teams-achieving-right .teams-slider");

  if (
    $teamsSlider.length &&
    typeof $.fn.slick === "function" &&
    !$teamsSlider.hasClass("slick-initialized")
  ) {
    $teamsSlider.on("init", function (event, slick) {
      const $dots = $(this).find(".slick-dots");
      $dots.css({
        "--dot-count": slick.slideCount,
        "--dot-index": slick.currentSlide || 0,
      });
    });

    $teamsSlider.on("beforeChange", function (event, slick, currentSlide, nextSlide) {
      $(this).find(".slick-dots").css("--dot-index", nextSlide);
    });

    $teamsSlider.slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      variableWidth: true,
      infinite: true,
      speed: 500,
      cssEase: "ease-in-out",
      swipeToSlide: true,
      draggable: true,
      arrows: false,
      dots: true,
      responsive: [
        {
          breakpoint: 575,
          settings: {
            variableWidth: false,
            slidesToShow: 1,
          },
        },
      ],
    });
  }
  const $section = $(".data-trust-wrap");

  if ($section.length) {
    let counted = false;

    function startCounters() {
      if (counted) return;

      counted = true;

      $section.find(".data-trust ul h3").each(function () {
        const $el = $(this);
        const raw = $.trim($el.text());
        const match = raw.match(/^([\d,]+)(.*)$/);

        if (!match) return;

        const target = parseInt(match[1].replace(/,/g, ""), 10);
        const suffix = match[2] || "";
        const duration = 1500;
        const startTime = $.now();

        function animateCounter() {
          const progress = Math.min(($.now() - startTime) / duration, 1);

          const eased = 1 - Math.pow(1 - progress, 3);
          const current = Math.floor(eased * target);

          $el.text(current.toLocaleString() + suffix);

          if (progress < 1) {
            requestAnimationFrame(animateCounter);
          } else {
            $el.text(target.toLocaleString() + suffix);
          }
        }

        requestAnimationFrame(animateCounter);
      });
    }

    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(
        function (entries) {
          $.each(entries, function (index, entry) {
            if (entry.isIntersecting) {
              startCounters();
              observer.disconnect();
            }
          });
        },
        {
          threshold: 0.25,
        },
      );

      observer.observe($section[0]);
    } else {
      startCounters();
    }
  }
  let resizeTimer;

  $(window).on("resize", function () {
    clearTimeout(resizeTimer);

    resizeTimer = setTimeout(function () {
      initLogosSlider();
    }, 150);
  });
});

if (typeof AOS !== "undefined") {
  AOS.init({
    duration: 800,
    once: true,
    offset: 50,
  });
}
