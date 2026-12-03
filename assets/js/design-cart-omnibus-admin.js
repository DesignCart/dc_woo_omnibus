/**
 * Design Cart Omnibus Price History for WooCommerce
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

(function () {
  'use strict';

  var cfg = window.design_cart_omnibus_admin || null;
  if (!cfg) return;

  var modal = document.getElementById('design-cart-omnibus-scan-modal');
  var btn = document.getElementById('design-cart-omnibus-scan-btn');
  var statusEl = document.getElementById('design-cart-omnibus-scan-status');
  var metaEl = document.getElementById('design-cart-omnibus-scan-meta');
  var barEl = document.getElementById('design-cart-omnibus-progress-bar');
  var progressEl = document.getElementById('design-cart-omnibus-progress');
  var loaderEl = document.getElementById('design-cart-omnibus-scan-loader');
  var closeBtn = document.getElementById('design-cart-omnibus-scan-close');

  if (!modal || !btn) return;

  var scanning = false;

  function t(key, vars) {
    var str = (cfg.i18n && cfg.i18n[key]) || key;
    if (!vars) return str;
    return Object.keys(vars).reduce(function (out, k) {
      return out.replace(new RegExp('\\{' + k + '\\}', 'g'), String(vars[k]));
    }, str);
  }

  function setProgress(done, total) {
    var pct = total > 0 ? Math.min(100, Math.round((done / total) * 100)) : 0;
    barEl.style.width = pct + '%';
    progressEl.setAttribute('aria-valuenow', String(pct));
    metaEl.textContent = t('progress', { done: done, total: total });
  }

  function openModal() {
    modal.hidden = false;
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('design-cart-omnibus-modal-open');
    closeBtn.disabled = true;
    loaderEl.classList.remove('is-done');
    loaderEl.setAttribute('aria-hidden', 'false');
    statusEl.textContent = t('preparing');
    metaEl.textContent = '';
    setProgress(0, 0);
  }

  function closeModal() {
    if (scanning) return;
    modal.hidden = true;
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('design-cart-omnibus-modal-open');
  }

  function finishScan(ok, message) {
    scanning = false;
    loaderEl.classList.add('is-done');
    loaderEl.setAttribute('aria-hidden', 'true');
    closeBtn.disabled = false;
    statusEl.textContent = message || (ok ? t('done') : t('error'));
  }

  function post(action, data) {
    var body = new FormData();
    body.append('action', action);
    body.append('nonce', cfg.nonce);
    Object.keys(data || {}).forEach(function (k) {
      body.append(k, data[k]);
    });

    return fetch(cfg.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      body: body,
    }).then(function (res) {
      return res.json().then(function (json) {
        if (!res.ok || !json || !json.success) {
          var err = new Error((json && json.data && json.data.message) || t('error'));
          throw err;
        }
        return json.data;
      });
    });
  }

  function runBatches(total, offset, loggedTotal) {
    if (offset >= total) {
      setProgress(total, total);
      finishScan(true, t('done') + ' ' + t('logged', { count: loggedTotal }));
      return;
    }

    statusEl.textContent = t('scanning');

    post('design_cart_omnibus_scan_batch', {
      offset: offset,
      limit: cfg.batchSize || 25,
    })
      .then(function (data) {
        var next = typeof data.processed === 'number' ? data.processed : offset + (data.batch || 0);
        var logged = loggedTotal + (data.logged || 0);
        setProgress(Math.min(next, total), total);

        if (data.done || next >= total || !(data.batch > 0)) {
          setProgress(total, total);
          finishScan(true, t('done') + ' ' + t('logged', { count: logged }));
          return;
        }

        runBatches(total, next, logged);
      })
      .catch(function () {
        finishScan(false, t('error'));
      });
  }

  function startScan() {
    if (scanning) return;
    scanning = true;
    openModal();

    post('design_cart_omnibus_scan_start')
      .then(function (data) {
        var total = data.total || 0;
        if (total < 1) {
          setProgress(0, 0);
          finishScan(true, t('empty'));
          return;
        }
        setProgress(0, total);
        runBatches(total, 0, 0);
      })
      .catch(function () {
        finishScan(false, t('error'));
      });
  }

  btn.addEventListener('click', startScan);

  modal.querySelectorAll('[data-design-cart-omnibus-close]').forEach(function (el) {
    el.addEventListener('click', closeModal);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
  });
})();
