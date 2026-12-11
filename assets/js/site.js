/* Child's Play GTA — public site behaviour (jQuery) */
(function ($) {
  'use strict';
  var CFG = window.CPG || {};
  var CONSENT_KEY = 'cpg_consent';
  var ATTR_KEY = 'cpg_attr';

  function store(key, val) { try { localStorage.setItem(key, val); } catch (e) {} }
  function read(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }

  /* ---------------- Attribution (first touch + latest campaign) ---------------- */
  function captureAttribution() {
    var params = new URLSearchParams(window.location.search);
    var keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];
    var current = {};
    keys.forEach(function (k) { if (params.get(k)) current[k] = params.get(k).slice(0, 100); });
    var ref = params.get('ref') || params.get('referral');
    if (ref) current.referral_code = ref.slice(0, 50);

    var saved = {};
    try { saved = JSON.parse(read(ATTR_KEY) || '{}') || {}; } catch (e) { saved = {}; }
    if (!saved.landing_page) {
      saved.landing_page = (window.location.pathname + window.location.search).slice(0, 255);
      var r = document.referrer || '';
      if (r && r.indexOf(window.location.host) === -1) saved.referrer = r.slice(0, 255);
    }
    // A new campaign click overrides older UTM values.
    if (Object.keys(current).length) $.extend(saved, current);
    store(ATTR_KEY, JSON.stringify(saved));
    return saved;
  }
  var attribution = captureAttribution();

  /* ---------------- Consent-gated analytics ---------------- */
  var trackingLoaded = false;
  function loadTracking() {
    if (trackingLoaded) return;
    trackingLoaded = true;
    if (CFG.gaId) {
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(CFG.gaId);
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', CFG.gaId, { anonymize_ip: true });
    }
    if (CFG.pixelId) {
      /* Meta Pixel base code */
      !function (f, b, e, v, n, t, s) { if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); }; if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = []; t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s); }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
      window.fbq('init', CFG.pixelId);
      window.fbq('track', 'PageView');
    }
  }

  function initConsent() {
    if (!CFG.gaId && !CFG.pixelId) return; // nothing optional to consent to
    var choice = read(CONSENT_KEY);
    var $banner = $('#consentBanner');
    $('#cookieSettings').prop('hidden', false).on('click', function () { $banner.prop('hidden', false); });
    if (choice === 'accept') loadTracking();
    else if (choice !== 'deny') $banner.prop('hidden', false);
    $banner.on('click', '[data-consent]', function () {
      var val = $(this).data('consent');
      store(CONSENT_KEY, val);
      $banner.prop('hidden', true);
      if (val === 'accept') loadTracking();
    });
  }

  /** Conversion events → GA4 + Meta (only if consented & loaded). */
  var META_STANDARD = { interest_form_submitted: 'Lead', contact_submitted: 'Contact', program_viewed: 'ViewContent' };
  function track(name, params) {
    params = params || {};
    if (window.gtag && CFG.gaId) window.gtag('event', name, params);
    if (window.fbq && CFG.pixelId) {
      if (META_STANDARD[name]) window.fbq('track', META_STANDARD[name], params);
      else window.fbq('trackCustom', name, params);
    }
  }
  window.cpgTrack = track;

  /* ---------------- Reveal on scroll ---------------- */
  function initReveal() {
    var els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      els.forEach(function (el) { el.classList.add('in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    els.forEach(function (el) { io.observe(el); });
  }

  /* ---------------- Forms ---------------- */
  function fillAttribution($form) {
    $.each(attribution, function (k, v) {
      var $f = $form.find('input[name="' + k + '"]');
      if ($f.length) $f.val(v);
    });
  }

  function showErrors($form, errors) {
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('.is-invalid-group').removeClass('is-invalid-group');
    $form.find('.invalid-msg').remove();
    var first = null;
    $.each(errors || {}, function (field, msg) {
      var $input = $form.find('[name="' + field + '"], [name="' + field + '[]"]');
      var $group = $input.closest('[data-group]');
      var $msg = $('<div class="invalid-msg" role="alert"></div>').text(msg);
      if ($group.length) { $group.addClass('is-invalid-group').append($msg); }
      else { $input.addClass('is-invalid').attr('aria-invalid', 'true').last().after($msg); }
      if (!first) first = $input.get(0);
    });
    if (first) { first.focus({ preventScroll: true }); $('html,body').animate({ scrollTop: $(first).offset().top - 140 }, 250); }
  }

  function ajaxForm($form, eventName, onSuccess) {
    var started = false;
    $form.on('focusin change', 'input, select, textarea', function () {
      if (!started && eventName === 'interest_form_submitted') { started = true; track('interest_form_started'); }
    });
    $form.on('submit', function (e) {
      e.preventDefault();
      var $btn = $form.find('[type=submit]');
      var $alert = $form.find('.form-alert');
      $alert.addClass('d-none');
      $btn.prop('disabled', true).data('label', $btn.html()).html('Sending…');
      $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      }).done(function (res) {
        if (res && res.ok) {
          track(eventName, res.track || {});
          onSuccess(res);
        } else {
          showErrors($form, res.errors);
          $alert.removeClass('d-none').text((res && res.message) || 'Please check the highlighted fields.');
        }
      }).fail(function (xhr) {
        var res = xhr.responseJSON || {};
        if (res.errors) showErrors($form, res.errors);
        $alert.removeClass('d-none').text(res.message || 'Something went wrong. Please try again in a moment.');
      }).always(function () {
        $btn.prop('disabled', false).html($btn.data('label'));
      });
    });
  }

  $(function () {
    document.documentElement.classList.remove('no-js');
    initReveal();
    initConsent();

    $(document).on('click', '[data-track]', function () {
      track($(this).data('track'), { label: $(this).data('track-label') || '' });
    });

    // Program viewed (programs page / program cards in view)
    $('[data-program-view]').each(function () {
      var el = this, sent = false;
      if (!('IntersectionObserver' in window)) return;
      var io = new IntersectionObserver(function (en) {
        if (en[0].isIntersecting && !sent) { sent = true; track('program_viewed', { program: $(el).data('program-view') }); io.disconnect(); }
      }, { threshold: 0.5 });
      io.observe(el);
    });

    var $join = $('#priorityForm');
    if ($join.length) {
      fillAttribution($join);
      $join.find('input[name="ts"]').val(Math.floor(Date.now() / 1000));
      $join.find('[name="heard_about"]').on('change', function () {
        $('#heardOtherWrap').toggleClass('d-none', $(this).val() !== 'other');
      }).trigger('change');
      ajaxForm($join, 'interest_form_submitted', function (res) {
        $('#priorityFormWrap').addClass('d-none');
        var $ok = $('#prioritySuccess').removeClass('d-none');
        if (res.first_name) $ok.find('[data-first-name]').text(res.first_name);
        $('html,body').animate({ scrollTop: $ok.offset().top - 120 }, 250);
        $ok.attr('tabindex', '-1').focus();
      });
    }

    var $contact = $('#contactForm');
    if ($contact.length) {
      $contact.find('input[name="ts"]').val(Math.floor(Date.now() / 1000));
      ajaxForm($contact, 'contact_submitted', function () {
        $contact.addClass('d-none');
        $('#contactSuccess').removeClass('d-none').attr('tabindex', '-1').focus();
      });
    }
  });
})(jQuery);
