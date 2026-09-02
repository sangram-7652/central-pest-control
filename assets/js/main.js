/* Central Pest Control (India) — vanilla JS. No dependencies. */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------------------------------------------------------------- */
  /*  Mobile menu                                                     */
  /* ---------------------------------------------------------------- */
  var toggle = document.getElementById('menu-toggle');
  var menu = document.getElementById('mobile-menu');

  function setMenu(open) {
    if (!toggle || !menu) return;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    menu.hidden = !open;
  }

  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      setMenu(menu.hidden);
    });
    menu.querySelectorAll('[data-mobile-link]').forEach(function (link) {
      link.addEventListener('click', function () { setMenu(false); });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !menu.hidden) { setMenu(false); toggle.focus(); }
    });
    document.addEventListener('click', function (e) {
      if (menu.hidden) return;
      if (!menu.contains(e.target) && !toggle.contains(e.target)) setMenu(false);
    });
  }

  /* ---------------------------------------------------------------- */
  /*  Sticky header shadow                                            */
  /* ---------------------------------------------------------------- */
  var header = document.getElementById('site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------------------------------------------------------------- */
  /*  Scroll reveal                                                   */
  /* ---------------------------------------------------------------- */
  var revealEls = document.querySelectorAll('.reveal');
  if (reduceMotion || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('is-in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  /* ---------------------------------------------------------------- */
  /*  FAQ accordion                                                   */
  /* ---------------------------------------------------------------- */
  var faqList = document.getElementById('faq-list');
  if (faqList) {
    faqList.addEventListener('click', function (e) {
      var btn = e.target.closest('.faq-trigger');
      if (!btn) return;
      var item = btn.closest('.faq-item');
      var open = item.getAttribute('data-open') === 'true';
      item.setAttribute('data-open', String(!open));
      btn.setAttribute('aria-expanded', String(!open));
    });
  }

  /* ---------------------------------------------------------------- */
  /*  Lead form                                                       */
  /* ---------------------------------------------------------------- */
  var form = document.getElementById('lead-form-el');
  if (!form) return;

  var statusBox = form.querySelector('[data-form-status]');
  var submitBtn = form.querySelector('[data-submit]');
  var spinner = form.querySelector('[data-spinner]');
  var label = form.querySelector('[data-label]');
  var submitting = false;

  var messages = {
    name: 'Please enter your name.',
    phone: 'Please enter a valid mobile number (10–15 digits).',
    pest: 'Please choose the pest problem.',
    property: 'Please choose your property type.'
  };

  function fieldError(name, msg) {
    var input = form.querySelector('[name="' + name + '"]');
    var note = form.querySelector('.form-error[data-for="f-' + name + '"]');
    if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (note) {
      note.textContent = msg || '';
      note.classList.toggle('hidden', !msg);
    }
  }

  function validPhone(v) {
    var digits = (v || '').replace(/\D/g, '');
    return digits.length >= 10 && digits.length <= 15;
  }

  function validate() {
    var ok = true;
    var data = new FormData(form);
    ['name', 'phone', 'pest', 'property'].forEach(function (key) {
      var value = (data.get(key) || '').toString().trim();
      var invalid = key === 'phone' ? !validPhone(value) : value === '';
      fieldError(key, invalid ? messages[key] : '');
      if (invalid && ok) {
        ok = false;
        var el = form.querySelector('[name="' + key + '"]');
        if (el) el.focus();
      }
    });
    return ok;
  }

  form.querySelectorAll('input, select').forEach(function (el) {
    el.addEventListener('blur', function () {
      var key = el.name;
      if (!messages[key]) return;
      var value = (el.value || '').trim();
      var invalid = key === 'phone' ? !validPhone(value) : value === '';
      fieldError(key, invalid ? messages[key] : '');
    });
  });

  function setStatus(type, msg) {
    if (!statusBox) return;
    statusBox.classList.remove('hidden');
    var cls = type === 'ok'
      ? 'rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3'
      : 'rounded-lg bg-brand-red-50 border border-brand-red/20 text-brand-red-700 px-4 py-3';
    statusBox.innerHTML = '<p class="' + cls + '">' + msg + '</p>';
  }

  function setLoading(on) {
    submitting = on;
    submitBtn.disabled = on;
    spinner.classList.toggle('hidden', !on);
    if (label) label.textContent = on ? 'Sending…' : 'Request a Consultation';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (submitting) return;
    if (!validate()) {
      setStatus('error', 'Please check the highlighted fields and try again.');
      return;
    }
    setLoading(true);
    if (statusBox) statusBox.classList.add('hidden');

    fetch(form.action, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'fetch' },
      body: new FormData(form)
    })
      .then(function (r) { return r.json().catch(function () { return { ok: r.ok }; }); })
      .then(function (res) {
        if (res && res.ok) {
          form.reset();
          setStatus('ok', 'Thanks — your enquiry has been received. We’ll be in touch about the next step.');
          submitBtn.disabled = true;
          if (label) label.textContent = 'Enquiry sent';
          spinner.classList.add('hidden');
        } else {
          throw new Error((res && res.error) || 'failed');
        }
      })
      .catch(function () {
        setLoading(false);
        setStatus('error', 'We could not send your enquiry just now. Please call or WhatsApp us on 9530347603.');
      });
  });
})();
