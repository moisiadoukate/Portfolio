// Mobile menu
(function () {
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('menu');
  if (!toggle || !menu) return;
  toggle.addEventListener('click', function () {
    var open = menu.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  });
})();

// Contact form result (contact.php redirects back with ?sent=1 or ?error=1)
(function () {
  var params = new URLSearchParams(window.location.search);
  var ok = document.getElementById('form-ok');
  var err = document.getElementById('form-err');
  if (ok && params.get('sent') === '1') ok.hidden = false;
  if (err && params.get('error') === '1') err.hidden = false;
})();

// Static demo (no PHP on GitHub Pages): show the success message instead of posting
(function () {
  var form = document.querySelector('form.form');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    window.location.search = '?sent=1';
  });
})();

// Footer year
(function () {
  var y = document.getElementById('year');
  if (y) y.textContent = new Date().getFullYear();
})();

// Charts: grow-in when scrolled into view
(function () {
  var charts = document.querySelectorAll('.hbars, .timeline, .cells');
  if (!charts.length || !('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
    });
  }, { threshold: 0.3 });
  charts.forEach(function (c) { c.classList.add('js-anim'); io.observe(c); });
})();

// Charts: hover tooltip
(function () {
  var tip = document.createElement('div');
  tip.className = 'chart-tip';
  tip.hidden = true;
  document.body.appendChild(tip);
  document.addEventListener('mousemove', function (e) {
    var el = e.target.closest && e.target.closest('[data-tip]');
    if (!el) { tip.hidden = true; return; }
    tip.textContent = el.getAttribute('data-tip');
    tip.hidden = false;
    var x = Math.min(e.clientX + 14, window.innerWidth - tip.offsetWidth - 8);
    tip.style.left = x + 'px';
    tip.style.top = (e.clientY + 16) + 'px';
  });
})();
