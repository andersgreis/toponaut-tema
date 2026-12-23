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

function toponautInitVideos() {
  if (typeof YT === 'undefined' || !YT.Player) {
    return;
  }
  document.querySelectorAll('.video-wrap iframe').forEach(function (frame) {
    if (!frame.id) {
      return;
    }
    var player = new YT.Player(frame.id, {
      events: {
        onReady: function (e) {
          try { e.target.setPlaybackRate(0.5); } catch (err) {}
          try { e.target.playVideo(); } catch (err) {}
        },
        onStateChange: function (e) {
          if (e.data === YT.PlayerState.PLAYING) {
            try { e.target.setPlaybackRate(0.5); } catch (err) {}
          }
        }
      }
    });
  });
}

if (window.YT && YT.Player) {
  toponautInitVideos();
} else {
  var ytTag = document.createElement('script');
  ytTag.src = 'https://www.youtube.com/iframe_api';
  document.head.appendChild(ytTag);
  window.onYouTubeIframeAPIReady = toponautInitVideos;
}

var menuToggle = document.querySelector('.menu-toggle');
var siteNav = document.getElementById('site-nav');
if (menuToggle && siteNav) {
  menuToggle.addEventListener('click', function () {
    var open = siteNav.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
}
