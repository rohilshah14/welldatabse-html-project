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
});
