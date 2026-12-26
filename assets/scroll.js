document.documentElement.classList.add('js');

var heroWord = document.querySelector('.hero-word');
if (heroWord && 'IntersectionObserver' in window) {
  var heroObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      document.body.classList.toggle('past-hero', !entry.isIntersecting);
    });
  });
  heroObserver.observe(heroWord);
} else if (heroWord) {
  var checkHero = function () {
    var rect = heroWord.getBoundingClientRect();
    document.body.classList.toggle('past-hero', rect.bottom < 0);
  };
  window.addEventListener('scroll', checkHero, { passive: true });
  window.addEventListener('resize', checkHero);
  checkHero();
}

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

var ydelseModal = document.getElementById('ydelse-modal');
if (ydelseModal) {
  var modalTitle = document.getElementById('modal-title');
  var modalBody = document.getElementById('modal-body');
  var modalBook = document.getElementById('modal-book');
  function closeModal() {
    ydelseModal.hidden = true;
    document.body.style.overflow = '';
  }
  document.querySelectorAll('.ydelse-link').forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      modalTitle.textContent = link.getAttribute('data-title') || '';
      modalBody.textContent = link.getAttribute('data-text') || '';
      ydelseModal.hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  ydelseModal.querySelectorAll('[data-close]').forEach(function (el) {
    el.addEventListener('click', closeModal);
  });
  if (modalBook) {
    modalBook.addEventListener('click', closeModal);
  }
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !ydelseModal.hidden) {
      closeModal();
    }
  });
}

var menuToggle = document.querySelector('.menu-toggle');
var siteNav = document.getElementById('site-nav');
if (menuToggle && siteNav) {
  menuToggle.addEventListener('click', function () {
    var open = siteNav.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
}
