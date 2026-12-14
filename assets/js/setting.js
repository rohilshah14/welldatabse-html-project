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
document.addEventListener("DOMContentLoaded", function () {
  const items = document.querySelectorAll(".kf-item");
  const previewImg = document.getElementById("kf-preview-img");

  items.forEach(function (item) {
    const header = item.querySelector(".kf-header");
    header.addEventListener("click", function () {
      if (item.classList.contains("active")) return;

      items.forEach(function (el) {
        el.classList.remove("active");
        el.querySelector(".kf-header").setAttribute("aria-expanded", "false");
      });

      item.classList.add("active");
      header.setAttribute("aria-expanded", "true");

      const newSrc = item.getAttribute("data-image");
      if (newSrc && previewImg.src !== newSrc) {
        previewImg.classList.add("fading");
        setTimeout(function () {
          previewImg.src = newSrc;
          previewImg.classList.remove("fading");
        }, 180);
      }
    });
  });
});


jQuery(document).ready(function ($) {
  if ($(".teams-achieving-slider").length && !$(".teams-achieving-slider").hasClass("slick-initialized")) {
    $(".teams-achieving-slider").slick({
      slidesToShow: 2,
      slidesToScroll: 1,
      infinite: true,
      speed: 500,
      cssEase: "ease-in-out",
      swipeToSlide: true,
      draggable: true,
      arrows: false,
      dots: true,
      responsive: [
        {
          breakpoint: 991,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    });
  }
});
