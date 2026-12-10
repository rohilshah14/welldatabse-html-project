$(document).ready(function () {
  $(".header-toggle").on("click", function () {
    const $this = $(this);
    const isActive = !$this.hasClass("active");
    $this.toggleClass("active", isActive);

    $(".header-right").toggleClass("menu-open", isActive);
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
    if (!$logos.length) return;
    if ($(window).width() <= 1440) {
      if (!$logos.hasClass("slick-initialized")) {
        $logos.slick({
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
    } else if ($logos.hasClass("slick-initialized")) {
      $logos.slick("unslick");
    }
  }

  initLogosSlider();
  $(window).on("resize", initLogosSlider);

  function toggleHeaderSticky() {
    $(".header-wrap").toggleClass("header-sticky", $(window).scrollTop() > 0);
  }
  toggleHeaderSticky();
  $(window).on("scroll", toggleHeaderSticky);
});
