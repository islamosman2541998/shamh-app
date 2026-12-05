/* Shamh public site — nav, mobile menu, scroll reveal, booking forms. No framework. */
(function () {
  var nav = document.getElementById('nav');

  // nav: transparent over the hero image, solid after scroll
  function onScroll() { nav.classList.toggle('scrolled', window.scrollY > 60); }
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  // mobile menu
  var burger = document.getElementById('burger'), mnavBg = document.getElementById('mnavBg');
  function setMenu(open) {
    nav.classList.toggle('open', open);
    document.body.classList.toggle('menu-open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? burger.dataset.close : burger.dataset.open);
  }
  burger.addEventListener('click', function () { setMenu(!nav.classList.contains('open')); });
  mnavBg.addEventListener('click', function () { setMenu(false); });
  document.querySelectorAll('#mnav a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  window.addEventListener('resize', function () { if (window.innerWidth > 760) setMenu(false); });

  // scroll reveal
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('show'); io.unobserve(e.target); } });
    }, { threshold: .15, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('show'); });
  }

  // services page: highlight the category in the sticky sub-menu
  var sub = document.querySelector('.subnav');
  if (sub && 'IntersectionObserver' in window) {
    var links = sub.querySelectorAll('a');
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (!e.isIntersecting) return;
        links.forEach(function (l) {
          var on = l.getAttribute('href') === '#' + e.target.id;
          l.classList.toggle('on', on);
          if (on && window.innerWidth <= 760) {
            var box = l.parentNode;
            box.scrollTo({ left: box.scrollLeft + (l.getBoundingClientRect().left - box.getBoundingClientRect().left) - (box.clientWidth - l.offsetWidth) / 2, behavior: 'smooth' });
          }
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    links.forEach(function (l) { var t = document.getElementById(l.getAttribute('href').slice(1)); if (t) so.observe(t); });
  }

  // booking forms: chips → hidden inputs, live preview, save request then open WhatsApp
  document.querySelectorAll('form[data-booking]').forEach(function (form) {
    var preview = form.querySelector('.msg'), note = form.querySelector('.form-note'), send = form.querySelector('.send');
    var t = form.dataset;

    function picked(group) {
      return [].slice.call(form.querySelectorAll('[data-group="' + group + '"] [aria-pressed="true"]'));
    }
    function syncHidden() {
      form.querySelectorAll('.chips').forEach(function (g) {
        var name = g.dataset.name;
        g.querySelectorAll('input[type=hidden]').forEach(function (i) { i.remove(); });
        picked(g.dataset.group).forEach(function (b) {
          var i = document.createElement('input');
          i.type = 'hidden'; i.name = name; i.value = b.dataset.value || b.textContent.trim();
          g.appendChild(i);
        });
      });
    }
    function text(group) { return picked(group).map(function (b) { return b.textContent.trim(); }); }
    function buildPreview() {
      if (!preview) return;
      var lines;
      if (form.dataset.type === 'bride') {
        lines = [t.hello];
        var d = form.querySelector('[name=wedding_date]');
        if (d && d.value) lines.push(t.date + ' ' + new Date(d.value + 'T12:00:00').toLocaleDateString(document.documentElement.lang === 'ar' ? 'ar-u-ca-gregory-nu-arab' : 'en-GB', { day: 'numeric', month: 'long', year: 'numeric' }) + '.');
        var g = text('guests')[0]; if (g) lines.push(t.guests + ' ' + g + '.');
        var x = text('extras'); if (x.length) lines.push(t.extras + ' ' + x.join(t.and) + '.');
        preview.textContent = lines.join('\n');
      } else {
        var s = text('services'), day = text('day')[0], time = text('time')[0];
        preview.textContent = t.hello + ' ' + (s.length ? s.join(t.and) : t.appointment) + (day ? ' ' + t.day + ' ' + day : '') + (time ? ' ' + time : '') + '.';
      }
    }
    function clearErrors() {
      form.querySelectorAll('.err').forEach(function (e) { e.textContent = ''; });
      form.querySelectorAll('.invalid').forEach(function (e) { e.classList.remove('invalid'); });
      note.className = 'form-note'; note.textContent = '';
    }

    form.querySelectorAll('.chips').forEach(function (g) {
      var multi = g.hasAttribute('data-multi');
      g.addEventListener('click', function (e) {
        var b = e.target.closest('.chip'); if (!b) return;
        if (multi) { b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') === 'true' ? 'false' : 'true'); }
        else { g.querySelectorAll('.chip').forEach(function (c) { c.setAttribute('aria-pressed', 'false'); }); b.setAttribute('aria-pressed', 'true'); }
        syncHidden(); buildPreview();
      });
    });
    form.addEventListener('input', buildPreview);
    syncHidden(); buildPreview();

    form.addEventListener('submit', function (e) {
      if (!window.fetch) return; // plain POST fallback
      e.preventDefault();
      clearErrors(); syncHidden();
      send.setAttribute('aria-busy', 'true');
      var rc = form.querySelector('[data-recaptcha]');
      var ready = (rc && window.grecaptcha)
        ? new Promise(function (ok) { grecaptcha.ready(function () { grecaptcha.execute(rc.dataset.recaptcha, { action: 'booking' }).then(function (tok) { rc.value = tok; ok(); }, ok); }); })
        : Promise.resolve();
      ready.then(function () { return fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json' }, body: new FormData(form) }); })
        .then(function (r) { return r.json().then(function (body) { return { status: r.status, body: body }; }, function () { return { status: r.status, body: {} }; }); })
        .then(function (res) {
          send.removeAttribute('aria-busy');
          if (res.status === 201 && res.body.ok) {
            note.className = 'form-note ok';
            note.innerHTML = '';
            note.append(res.body.message + ' ');
            var a = document.createElement('a'); a.href = res.body.whatsapp_url; a.target = '_blank'; a.rel = 'noopener'; a.textContent = t.openWa;
            note.appendChild(a);
            setTimeout(function () { window.location.href = res.body.whatsapp_url; }, 700);
            return;
          }
          if (window.turnstile && form.querySelector('.cf-turnstile')) { try { window.turnstile.reset(form.querySelector('.cf-turnstile')); } catch (e) {} }
          if (res.status === 422 && res.body.errors) {
            Object.keys(res.body.errors).forEach(function (k) {
              var key = k.split('.')[0];
              var holder = form.querySelector('[data-err-for="' + key + '"]');
              if (holder) holder.textContent = res.body.errors[k][0];
              var field = form.querySelector('[name="' + key + '"]'); if (field) field.classList.add('invalid');
            });
            note.className = 'form-note bad'; note.textContent = t.fixErrors;
            return;
          }
          note.className = 'form-note bad';
          note.textContent = (res.body && res.body.message) || t.failed;
        })
        .catch(function () { send.removeAttribute('aria-busy'); note.className = 'form-note bad'; note.textContent = t.failed; });
    });
  });
})();
