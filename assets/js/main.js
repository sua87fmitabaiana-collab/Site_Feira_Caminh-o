(function () {
  'use strict';

  /* Tela de carregamento ao abrir/recarregar a página */
  var preloader = document.getElementById('preloader');
  if (preloader) {
    var preloaderHidden = false;
    var hidePreloader = function () {
      if (preloaderHidden) { return; }
      preloaderHidden = true;
      preloader.classList.add('done');
      window.setTimeout(function () {
        if (preloader.parentNode) { preloader.parentNode.removeChild(preloader); }
      }, 650);
    };
    if (document.readyState === 'complete') {
      window.setTimeout(hidePreloader, 350);
    } else {
      window.addEventListener('load', function () { window.setTimeout(hidePreloader, 350); });
      window.setTimeout(hidePreloader, 3000);
    }
    window.addEventListener('pageshow', function (event) {
      if (event.persisted) { hidePreloader(); }
    });
  }

  /* Carregamento ao clicar no menu / links internos */
  var pageLoader = document.getElementById('pageLoader');
  if (pageLoader) {
    var hidePageLoader = function () { pageLoader.classList.remove('active'); };
    window.addEventListener('pageshow', hidePageLoader);
    document.addEventListener('click', function (event) {
      if (event.defaultPrevented || event.button !== 0) { return; }
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) { return; }
      var target = event.target;
      while (target && target !== document && target.nodeType === 1) {
        if (target.tagName === 'A') { break; }
        target = target.parentNode;
      }
      if (!target || target === document || target.tagName !== 'A') { return; }
      var link = target;
      var href = link.getAttribute('href') || '';
      if (href === '' || href.charAt(0) === '#') { return; }
      if (link.target === '_blank' || link.hasAttribute('download')) { return; }
      if (link.classList.contains('lightbox')) { return; }
      if (window.location.origin && link.origin !== window.location.origin) { return; }
      if (/\.(jpg|jpeg|png|webp|gif|pdf|zip|rar|mp4)(\?|#|$)/i.test(href)) { return; }
      pageLoader.classList.add('active');
    }, true);
  }

  /* Vídeos: clicar na capa troca pelo player incorporado */
  document.querySelectorAll('.video-card[data-youtube]').forEach(function (card) {
    var id = card.getAttribute('data-youtube');
    var thumb = card.querySelector('.video-thumb');
    if (!thumb || !id) { return; }
    thumb.addEventListener('click', function () {
      var iframe = document.createElement('iframe');
      iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) + '?autoplay=1&rel=0';
      iframe.title = 'Vídeo';
      iframe.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      iframe.classList.add('video-iframe');
      thumb.replaceWith(iframe);
    });
  });

  /* Menu mobile */
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('siteNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* Sombra do cabeçalho e botão "voltar ao topo" ao rolar */
  var header = document.getElementById('siteHeader');
  var backTop = document.getElementById('backTop');
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    if (header) { header.classList.toggle('scrolled', y > 10); }
    if (backTop) { backTop.classList.toggle('show', y > 500); }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (backTop) {
    backTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* Entrada suave dos elementos ao aparecer na tela */
  var revealed = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealed.length > 0) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealed.forEach(function (el) { observer.observe(el); });
  } else {
    revealed.forEach(function (el) { el.classList.add('visible'); });
  }

  /* Contadores animados da faixa de números */
  function animateCount(el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
    var duration = 1400;
    var start = null;
    function step(ts) {
      if (start === null) { start = ts; }
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target);
      if (progress < 1) { requestAnimationFrame(step); }
    }
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('[data-count]');
  if ('IntersectionObserver' in window && counters.length > 0) {
    var counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCount(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { counterObserver.observe(el); });
  } else {
    counters.forEach(function (el) { el.textContent = el.getAttribute('data-count'); });
  }

  /* Abas da programação */
  var tabs = document.querySelectorAll('#programTabs .tab');
  var panels = document.querySelectorAll('.tab-panel');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var day = tab.getAttribute('data-day');
      tabs.forEach(function (t) { t.classList.remove('active'); });
      panels.forEach(function (p) { p.classList.remove('active'); });
      tab.classList.add('active');
      var panel = document.querySelector('.tab-panel[data-day="' + day + '"]');
      if (panel) { panel.classList.add('active'); }
    });
  });

  /* Barra de progresso de leitura */
  var progress = document.getElementById('scrollProgress');
  if (progress) {
    function onProgress() {
      var doc = document.documentElement;
      var max = (doc.scrollHeight - window.innerHeight) || 1;
      progress.style.width = Math.min(100, ((window.scrollY || window.pageYOffset) / max) * 100) + '%';
    }
    window.addEventListener('scroll', onProgress, { passive: true });
    window.addEventListener('resize', onProgress);
    onProgress();
  }

  /* Contagem regressiva para a feira */
  var countdown = document.getElementById('countdown');
  if (countdown && countdown.getAttribute('data-target')) {
    var target = new Date(countdown.getAttribute('data-target')).getTime();
    var cdD = document.getElementById('cdD');
    var cdH = document.getElementById('cdH');
    var cdM = document.getElementById('cdM');
    var cdS = document.getElementById('cdS');
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
    function tick() {
      var diff = target - Date.now();
      if (diff <= 0) {
        countdown.hidden = true;
        return;
      }
      var days = Math.floor(diff / 86400000);
      var hours = Math.floor(diff / 3600000) % 24;
      var mins = Math.floor(diff / 60000) % 60;
      var secs = Math.floor(diff / 1000) % 60;
      if (cdD) { cdD.textContent = String(days); }
      if (cdH) { cdH.textContent = pad(hours); }
      if (cdM) { cdM.textContent = pad(mins); }
      if (cdS) { cdS.textContent = pad(secs); }
      setTimeout(tick, 1000);
    }
    tick();
  }

  /* Lightbox da galeria */
  var lightbox = document.getElementById('lightbox');
  if (lightbox) {
    var lbImg = document.getElementById('lightboxImg');
    var lbCaption = document.getElementById('lightboxCaption');
    var lbCount = document.getElementById('lightboxCount');
    var links = Array.prototype.slice.call(document.querySelectorAll('a.lightbox'));
    var current = 0;
    function show(index) {
      if (links.length === 0) { return; }
      current = (index + links.length) % links.length;
      var link = links[current];
      lbImg.src = link.getAttribute('href');
      lbImg.alt = link.getAttribute('data-caption') || '';
      lbCaption.textContent = link.getAttribute('data-caption') || '';
      if (lbCount) { lbCount.textContent = (current + 1) + ' / ' + links.length; }
      var single = links.length < 2;
      var prevBtn = document.getElementById('lightboxPrev');
      var nextBtn = document.getElementById('lightboxNext');
      if (prevBtn) { prevBtn.hidden = single; }
      if (nextBtn) { nextBtn.hidden = single; }
    }
    var open = function (index) { show(index); lightbox.hidden = false; document.body.style.overflow = 'hidden'; };
    var close = function () { lightbox.hidden = true; document.body.style.overflow = ''; };
    links.forEach(function (link, index) {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        open(index);
      });
    });
    var closeBtn = document.getElementById('lightboxClose');
    if (closeBtn) { closeBtn.addEventListener('click', close); }
    var prevBtn2 = document.getElementById('lightboxPrev');
    var nextBtn2 = document.getElementById('lightboxNext');
    if (prevBtn2) { prevBtn2.addEventListener('click', function () { show(current - 1); }); }
    if (nextBtn2) { nextBtn2.addEventListener('click', function () { show(current + 1); }); }
    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) { close(); }
    });
    document.addEventListener('keydown', function (event) {
      if (lightbox.hidden) { return; }
      if (event.key === 'Escape') { close(); }
      if (event.key === 'ArrowLeft') { show(current - 1); }
      if (event.key === 'ArrowRight') { show(current + 1); }
    });
  }
})();
