// Sticky header with changing appearance
document.addEventListener('DOMContentLoaded', function () {
  var header = document.querySelector('.site-header');
  var logo = header.querySelector('.header-image');
  var logoUrl = logo.getAttribute('src');

  if (!header) return;

  // threshold: when page has scrolled beyond header height
  var threshold = header.offsetHeight || 64;

  // efficient scroll handler
  function onScroll() {
    if (window.scrollY > threshold) {
      logo.src = "https://dev.flshsc.com/wp-content/uploads/2025/09/FLS_logo_clr.png";
      header.classList.add('sticky');
    } else {
      header.classList.remove('sticky');
      logo.src = logoUrl;
    }
  }

  // init and listen
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
});


