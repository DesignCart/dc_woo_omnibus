/**
 * Design Cart Omnibus Price History for WooCommerce
 *
 * Autor: Paweł Nosko
 * Firma: Design Cart
 * Adres strony firmowej: https://www.designcart.pl
 */

(function (global) {
  'use strict';

  function qsAll(sel, root) {
    return [...(root || document).querySelectorAll(sel)];
  }

  function setActive(el, on) {
    if (!el) return;
    el.classList.toggle('design-cart-active', on);
    el.classList.toggle('is-active', on);
    if (el.matches('[role="tab"]')) {
      el.setAttribute('aria-selected', on ? 'true' : 'false');
    }
  }

  function clearActive(selector, root) {
    qsAll(selector, root).forEach(function (el) { setActive(el, false); });
  }

  function findPanelContainer(group) {
    if (!group) return null;

    var explicit = group.getAttribute('data-design-cart-tab-panels') || group.getAttribute('data-sf-tab-panels');
    if (explicit) {
      var scope = group.closest('.design-cart-form-card, .design-cart-card, .design-cart-interface, .design-cart-page') || document;
      return scope.querySelector(explicit) || document.querySelector(explicit);
    }

    var parent = group.parentElement;
    if (!parent) return null;

    var panelsWrap = parent.querySelector(':scope > .design-cart-tab-panels, :scope > .design-cart-form-card__body, :scope > .design-cart-card__body');
    if (panelsWrap) return panelsWrap;

    if (parent.querySelector(':scope > .design-cart-tab-panel')) return parent;

    var sibling = group.nextElementSibling;
    while (sibling) {
      if (sibling.matches('.design-cart-tab-panels, .design-cart-form-card__body, .design-cart-card__body') || sibling.querySelector(':scope > .design-cart-tab-panel')) {
        return sibling;
      }
      sibling = sibling.nextElementSibling;
    }

    return parent.querySelector(':scope > .design-cart-form-card__body, :scope > .design-cart-card__body') || parent;
  }

  function setDirectPanelsActive(container, activeId) {
    if (!container) return null;

    var panels = [...container.children].filter(function (el) {
      return el.classList.contains('design-cart-tab-panel');
    });

    panels.forEach(function (p) { setActive(p, false); });

    var panel = container.querySelector('#' + CSS.escape(activeId));
    if (panel && panel.classList.contains('design-cart-tab-panel')) {
      setActive(panel, true);
    }
    return panel;
  }

  /* ── Tabs ── */
  function initTabs(root) {
    qsAll('[data-design-cart-tab], [data-sf-tab]', root).forEach(function (btn) {
      if (btn._designCartTabBound) return;
      btn._designCartTabBound = true;

      btn.addEventListener('click', function () {
        var id = this.getAttribute('data-design-cart-tab') || this.getAttribute('data-sf-tab');
        if (!id) return;

        var group = this.closest('.design-cart-tabs, .design-cart-nav, .design-cart-pills') || this.parentElement;
        if (group) {
          clearActive('[data-design-cart-tab], [data-sf-tab]', group);
        }

        setActive(this, true);
        setDirectPanelsActive(findPanelContainer(group), id);
      });
    });
  }

  /* ── Language / nested tabs ── */
  function initLangTabs(root) {
    qsAll('[data-design-cart-lang], [data-sf-lang]', root).forEach(function (btn) {
      if (btn._designCartLangBound) return;
      btn._designCartLangBound = true;

      btn.addEventListener('click', function () {
        var id = this.getAttribute('data-design-cart-lang') || this.getAttribute('data-sf-lang');
        var section = this.closest('.design-cart-section, .design-cart-section-card, .design-cart-interface') || document;
        if (!id) return;

        var group = this.closest('.design-cart-pills, .design-cart-lang-pills, .design-cart-tabs') || this.parentElement;
        if (group) {
          clearActive('[data-design-cart-lang], [data-sf-lang]', group);
        }

        setActive(this, true);
        qsAll('.design-cart-lang-panel', section).forEach(function (p) { setActive(p, false); });

        var panel = section.querySelector('#' + CSS.escape(id));
        if (panel) setActive(panel, true);
      });
    });
  }

  /* ── Accordion ── */
  function initAccordion(root) {
    qsAll('[data-design-cart-accordion-trigger]', root).forEach(function (trigger) {
      if (trigger._designCartAccBound) return;
      trigger._designCartAccBound = true;

      trigger.addEventListener('click', function () {
        var item = this.closest('.design-cart-accordion__item');
        if (!item) return;

        var accordion = this.closest('.design-cart-accordion');
        var single = accordion && accordion.hasAttribute('data-design-cart-accordion-single');

        if (single) {
          qsAll('.design-cart-accordion__item.design-cart-open', accordion).forEach(function (open) {
            if (open !== item) {
              open.classList.remove('design-cart-open');
              var t = open.querySelector('[data-design-cart-accordion-trigger]');
              if (t) t.setAttribute('aria-expanded', 'false');
            }
          });
        }

        var isOpen = item.classList.toggle('design-cart-open');
        this.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });
  }

  /* ── File drop zones ── */
  function initFileDrop(root) {
    qsAll('.design-cart-drop', root).forEach(function (zone) {
      if (zone._designCartDropBound) return;
      zone._designCartDropBound = true;

      var input = zone.querySelector('.design-cart-drop__input');
      var list = zone.querySelector('.design-cart-drop__files');
      if (!input) return;

      ['dragenter', 'dragover'].forEach(function (evt) {
        zone.addEventListener(evt, function (e) {
          e.preventDefault();
          zone.classList.add('design-cart-dragover');
        });
      });

      ['dragleave', 'drop'].forEach(function (evt) {
        zone.addEventListener(evt, function (e) {
          e.preventDefault();
          zone.classList.remove('design-cart-dragover');
        });
      });

      zone.addEventListener('drop', function (e) {
        input.files = e.dataTransfer.files;
        renderFiles(input.files, list);
      });

      input.addEventListener('change', function () {
        renderFiles(input.files, list);
      });
    });
  }

  function renderFiles(files, list) {
    if (!list) return;
    list.innerHTML = '';
    if (!files.length) {
      list.hidden = true;
      return;
    }
    list.hidden = false;
    [...files].forEach(function (file) {
      var item = document.createElement('div');
      item.className = 'design-cart-drop__file';
      item.innerHTML =
        '<span class="design-cart-drop__file-icon" aria-hidden="true">📄</span>' +
        '<span class="design-cart-drop__file-name">' + file.name + '</span>' +
        '<span class="design-cart-drop__file-size">' + formatSize(file.size) + '</span>';
      list.appendChild(item);
    });
  }

  function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  function initAll(root) {
    root = root || document;
    initTabs(root);
    initLangTabs(root);
    initAccordion(root);
    initFileDrop(root);
    if (global.DCColorPicker) {
      global.DCColorPicker.initAll('[data-design-cart-colorpicker]:not([data-manual])');
    }
    if (global.DCDimension) {
      global.DCDimension.initAll('[data-design-cart-dimension]:not([data-manual])');
    }
  }

  global.DCInterface = {
    init: initAll,
    initTabs: initTabs,
    initAccordion: initAccordion,
    initFileDrop: initFileDrop,
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initAll(); });
  } else {
    initAll();
  }
})(typeof window !== 'undefined' ? window : globalThis);
