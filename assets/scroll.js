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

document.querySelectorAll('.video-play').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var wrap = btn.closest('.video-wrap');
    if (wrap) {
      wrap.classList.add('playing');
    }
    btn.style.display = 'none';
  });
});

var ytTag = document.createElement('script');
ytTag.src = 'https://www.youtube.com/iframe_api';
document.head.appendChild(ytTag);

window.onYouTubeIframeAPIReady = function () {
  document.querySelectorAll('.video-wrap iframe').forEach(function (frame) {
    if (!frame.id || typeof YT === 'undefined') {
      return;
    }
    new YT.Player(frame.id, {
      events: {
        onReady: function (e) {
          e.target.setPlaybackRate(0.5);
        }
      }
    });
  });
};
