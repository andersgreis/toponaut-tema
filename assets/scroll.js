document.documentElement.classList.add('js');

function toponautScroll() {
  var logo = document.querySelector('.site-logo');
  if (!logo) {
    return;
  }
  if (window.scrollY > window.innerHeight * 0.55) {
    logo.classList.add('scrolled');
  } else {
    logo.classList.remove('scrolled');
  }
}

window.addEventListener('scroll', toponautScroll, { passive: true });
window.addEventListener('resize', toponautScroll);
toponautScroll();
