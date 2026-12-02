(function () {
  'use strict';

  /* Menu mobile */
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('siteNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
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

  /* Lightbox da galeria */
  var lightbox = document.getElementById('lightbox');
  if (lightbox) {
    var lbImg = document.getElementById('lightboxImg');
    var lbCaption = document.getElementById('lightboxCaption');
    var close = function () { lightbox.hidden = true; };
    document.querySelectorAll('a.lightbox').forEach(function (link) {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        lbImg.src = link.getAttribute('href');
        lbCaption.textContent = link.getAttribute('data-caption') || '';
        lightbox.hidden = false;
      });
    });
    document.getElementById('lightboxClose').addEventListener('click', close);
    lightbox.addEventListener('click', function (event) {
      if (event.target === lightbox) { close(); }
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { close(); }
    });
  }
})();
