(function () {
  var btn = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.main-nav');
  if (!btn || !nav) { return; }
  btn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();

Array.prototype.forEach.call(document.querySelectorAll('.hero-slider, .banner-slider, .site-bg'), function (root) {
  var slides = root.querySelectorAll('.slide');
  if (slides.length < 2) { return; }
  var dots = root.querySelectorAll('.dot');
  var i = 0, timer = null;
  var bar = root.querySelector('.slider-progress span');
  function restartProgress() {
    if (!bar) { return; }
    bar.style.animation = 'none';
    void bar.offsetWidth;
    bar.style.animation = '';
  }
  function show(n) {
    slides[i].classList.remove('is-active');
    if (dots[i]) { dots[i].classList.remove('is-active'); }
    i = (n + slides.length) % slides.length;
    slides[i].classList.add('is-active');
    if (dots[i]) { dots[i].classList.add('is-active'); }
    restartProgress();
  }
  function stop() { if (timer) { clearInterval(timer); timer = null; } }
  function start() {
    stop();
    restartProgress();
    timer = setInterval(function () { show(i + 1); }, 6000);
  }
  var prev = root.querySelector('.slider-arrow.prev');
  var next = root.querySelector('.slider-arrow.next');
  if (prev) { prev.addEventListener('click', function () { show(i - 1); start(); }); }
  if (next) { next.addEventListener('click', function () { show(i + 1); start(); }); }
  Array.prototype.forEach.call(dots, function (d, idx) {
    d.addEventListener('click', function () { show(idx); start(); });
  });
  document.addEventListener('visibilitychange', function () { if (document.hidden) { stop(); } else { start(); } });
  start();
});

/* Gallery: reveal on scroll + lightbox */
(function () {
  var grid = document.getElementById('gallery-grid');
  if (!grid) { return; }
  var items = Array.prototype.slice.call(grid.querySelectorAll('.g-item'));
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -40px 0px' });
    items.forEach(function (it) { io.observe(it); });
  } else { items.forEach(function (it) { it.classList.add('in'); }); }

  var box = document.createElement('div');
  box.className = 'lb'; box.setAttribute('role', 'dialog'); box.setAttribute('aria-modal', 'true'); box.hidden = true;
  box.innerHTML = '<button class="lb-x" aria-label="Close">&times;</button><button class="lb-p" aria-label="Previous">&#10094;</button><figure><img alt=""><figcaption></figcaption></figure><button class="lb-n" aria-label="Next">&#10095;</button><span class="lb-c"></span>';
  document.body.appendChild(box);
  var img = box.querySelector('img'), cap = box.querySelector('figcaption'), cnt = box.querySelector('.lb-c');
  var cur = 0;
  function show(n) {
    cur = (n + items.length) % items.length;
    var a = items[cur];
    img.src = a.getAttribute('href');
    img.alt = a.getAttribute('data-caption') || '';
    cap.textContent = a.getAttribute('data-caption') || '';
    cnt.textContent = (cur + 1) + ' / ' + items.length;
  }
  function open(n) { show(n); box.hidden = false; document.body.classList.add('lb-open'); box.querySelector('.lb-x').focus(); }
  function close() { box.hidden = true; document.body.classList.remove('lb-open'); img.src = ''; }
  items.forEach(function (a, i) { a.addEventListener('click', function (e) { e.preventDefault(); open(i); }); });
  box.querySelector('.lb-x').addEventListener('click', close);
  box.querySelector('.lb-p').addEventListener('click', function () { show(cur - 1); });
  box.querySelector('.lb-n').addEventListener('click', function () { show(cur + 1); });
  box.addEventListener('click', function (e) { if (e.target === box) { close(); } });
  document.addEventListener('keydown', function (e) {
    if (box.hidden) { return; }
    if (e.key === 'Escape') { close(); } else if (e.key === 'ArrowLeft') { show(cur - 1); } else if (e.key === 'ArrowRight') { show(cur + 1); }
  });
  var sx = null;
  box.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  box.addEventListener('touchend', function (e) {
    if (sx === null) { return; }
    var dx = e.changedTouches[0].clientX - sx; sx = null;
    if (Math.abs(dx) > 50) { show(cur + (dx < 0 ? 1 : -1)); }
  });
})();


/* Scroll reveal for feature pages */
(function () {
  var els = document.querySelectorAll('.reveal');
  if (!els.length) { return; }
  if (!('IntersectionObserver' in window)) { Array.prototype.forEach.call(els, function (e) { e.classList.add('in'); }); return; }
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -40px 0px' });
  Array.prototype.forEach.call(els, function (e) { io.observe(e); });
})();
