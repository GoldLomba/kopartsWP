/**
 * KO PARTS — интерактив темы (перенос React-логики на vanilla JS).
 * Корзина в localStorage ('koparts_cart'), формы через admin-ajax.
 */
(function () {
  'use strict';

  var CFG = window.KOPARTS || { ajaxUrl: '', homeUrl: '/', cartUrl: '/cart/', engines: [] };
  var CART_KEY = 'koparts_cart';

  /* ── Корзина (перенос CartContext.tsx) ─────────────────────────────── */

  function loadCart() {
    try {
      var raw = localStorage.getItem(CART_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      return [];
    }
  }

  function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
    updateCartBadges();
  }

  function cartCount() {
    return loadCart().reduce(function (sum, i) { return sum + i.quantity; }, 0);
  }

  function addCartItem(item) {
    var items = loadCart();
    var existing = items.find(function (i) { return i.slug === item.slug; });
    if (existing) {
      existing.quantity += 1;
    } else {
      item.quantity = 1;
      items.push(item);
    }
    saveCart(items);
  }

  function removeCartItem(slug) {
    saveCart(loadCart().filter(function (i) { return i.slug !== slug; }));
  }

  function updateCartQuantity(slug, quantity) {
    var items = loadCart();
    if (quantity <= 0) {
      items = items.filter(function (i) { return i.slug !== slug; });
    } else {
      items.forEach(function (i) { if (i.slug === slug) i.quantity = quantity; });
    }
    saveCart(items);
  }

  function clearCart() {
    saveCart([]);
  }

  function updateCartBadges() {
    var count = cartCount();
    document.querySelectorAll('[data-cart-badge]').forEach(function (badge) {
      badge.textContent = count;
      badge.classList.toggle('hidden', count === 0);
      badge.classList.toggle('flex', count > 0);
    });
  }

  function parsePrice(price) {
    var cleaned = String(price).replace(/[^\d]/g, '');
    return parseInt(cleaned, 10) || 0;
  }

  function formatPrice(value) {
    return value.toLocaleString('ru-RU') + ' ₽';
  }

  /* ── Мобильное меню ────────────────────────────────────────────────── */

  function initMobileMenu() {
    var burger = document.getElementById('kp-burger');
    var menu = document.getElementById('kp-mobile-menu');
    if (!burger || !menu) return;

    var open = false;

    function setOpen(value) {
      open = value;
      menu.classList.toggle('max-h-0', !open);
      menu.classList.toggle('opacity-0', !open);
      menu.classList.toggle('max-h-[500px]', open);
      menu.classList.toggle('opacity-100', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
      var svg = burger.querySelector('svg');
      svg.classList.toggle('rotate-90', open);
      svg.classList.toggle('rotate-0', !open);
      burger.querySelector('.kp-burger-open').classList.toggle('hidden', open);
      burger.querySelector('.kp-burger-close').classList.toggle('hidden', !open);
    }

    burger.addEventListener('click', function () { setOpen(!open); });

    document.addEventListener('mousedown', function (e) {
      if (open && !menu.contains(e.target) && !burger.contains(e.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && open) setOpen(false);
    });
    menu.querySelectorAll('.kp-menu-link').forEach(function (link) {
      link.addEventListener('click', function () { setOpen(false); });
    });
  }

  /* ── Sticky-бары (показ после 400px прокрутки) ─────────────────────── */

  function initStickyBars() {
    var bars = [document.getElementById('kp-sticky-cta'), document.getElementById('kp-engine-sticky')].filter(Boolean);
    if (!bars.length) return;

    function onScroll() {
      var visible = window.scrollY > 400;
      bars.forEach(function (bar) {
        bar.classList.toggle('translate-y-0', visible);
        bar.classList.toggle('translate-y-full', !visible);
      });
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ── Поиск по каталогу (перенос Products.tsx) ──────────────────────── */

  function initProductSearch() {
    var input = document.getElementById('kp-product-search');
    var clearBtn = document.getElementById('kp-product-search-clear');
    var countEl = document.getElementById('kp-product-search-count');
    var grid = document.getElementById('kp-products-grid');
    var empty = document.getElementById('kp-products-empty');
    if (!input || !grid) return;

    var cards = Array.prototype.slice.call(grid.querySelectorAll('article[data-search]'));

    function applyFilter() {
      var q = input.value.toLowerCase().trim();
      var found = 0;
      cards.forEach(function (card) {
        var match = !q || card.getAttribute('data-search').indexOf(q) !== -1;
        card.classList.toggle('hidden', !match);
        if (match) found++;
      });
      clearBtn.classList.toggle('hidden', !q);
      clearBtn.classList.toggle('flex', !!q);
      countEl.classList.toggle('hidden', !q);
      countEl.textContent = 'Найдено: ' + found + ' из ' + cards.length;
      empty.classList.toggle('hidden', found > 0);
      grid.classList.toggle('hidden', found === 0);
    }

    input.addEventListener('input', applyFilter);
    clearBtn.addEventListener('click', function () {
      input.value = '';
      applyFilter();
      input.focus();
    });
  }

  /* ── Проверка совместимости (перенос CompatibilityChecker.tsx) ─────── */

  function initCompatChecker() {
    var form = document.getElementById('kp-compat-form');
    var input = document.getElementById('kp-compat-input');
    var results = document.getElementById('kp-compat-results');
    var emptyTpl = document.getElementById('kp-compat-empty-tpl');
    if (!form || !input || !results) return;

    input.addEventListener('input', function () {
      results.classList.add('hidden');
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var q = input.value.toLowerCase().trim();
      if (q.length < 2) return;

      var matches = CFG.engines.filter(function (eng) {
        var inApps = (eng.applications || []).some(function (a) {
          return a.model.toLowerCase().indexOf(q) !== -1 || a.years.toLowerCase().indexOf(q) !== -1;
        });
        return inApps || eng.code.toLowerCase().indexOf(q) !== -1;
      });

      results.innerHTML = '';
      results.classList.remove('hidden');

      if (!matches.length) {
        results.appendChild(emptyTpl.content.cloneNode(true));
        return;
      }

      var heading = document.createElement('p');
      heading.className = 'text-sm font-semibold text-text';
      heading.textContent = 'Подходящие двигатели (' + matches.length + '):';
      var wrap = document.createElement('div');
      wrap.className = 'space-y-3';
      wrap.appendChild(heading);

      matches.forEach(function (m) {
        var link = document.createElement('a');
        link.href = m.url;
        link.className = 'flex items-center justify-between gap-4 bg-bg-light border border-border rounded-xl p-4 hover:border-primary hover:shadow-md transition';

        var left = document.createElement('div');
        var badge = document.createElement('span');
        badge.className = 'inline-block text-xs font-bold px-2 py-0.5 rounded-md mb-1.5';
        badge.style.backgroundColor = m.brandColor + '15';
        badge.style.color = m.brandColor;
        badge.textContent = m.brand;
        var name = document.createElement('p');
        name.className = 'font-extrabold text-text';
        name.textContent = m.code + ' — ' + m.title;
        left.appendChild(badge);
        left.appendChild(name);

        var right = document.createElement('div');
        right.className = 'text-right flex-shrink-0';
        var price = document.createElement('p');
        price.className = 'font-extrabold text-primary text-lg';
        price.textContent = m.price;
        var stock = document.createElement('span');
        stock.className = 'text-xs text-text-secondary';
        stock.textContent = 'в наличии';
        right.appendChild(price);
        right.appendChild(stock);

        link.appendChild(left);
        link.appendChild(right);
        wrap.appendChild(link);
      });

      results.appendChild(wrap);
    });
  }

  /* ── FAQ-аккордеон ─────────────────────────────────────────────────── */

  function initFaq() {
    document.querySelectorAll('.kp-faq-item').forEach(function (item) {
      var toggle = item.querySelector('.kp-faq-toggle');
      var answer = item.querySelector('.kp-faq-answer');
      var chevron = item.querySelector('.kp-faq-chevron');
      toggle.addEventListener('click', function () {
        var isOpen = !answer.classList.contains('hidden');
        // Закрыть все
        document.querySelectorAll('.kp-faq-answer').forEach(function (a) { a.classList.add('hidden'); });
        document.querySelectorAll('.kp-faq-chevron').forEach(function (c) { c.classList.remove('rotate-180'); });
        if (!isOpen) {
          answer.classList.remove('hidden');
          chevron.classList.add('rotate-180');
        }
      });
    });
  }

  /* ── Лайтбокс фото двигателя ───────────────────────────────────────── */

  function initLightbox() {
    document.querySelectorAll('[data-lightbox-src]').forEach(function (el) {
      el.addEventListener('click', function () {
        openLightbox(el.getAttribute('data-lightbox-src'), el.getAttribute('data-lightbox-alt') || '');
      });
    });

    function openLightbox(src, alt) {
      var overlay = document.createElement('div');
      overlay.className = 'fixed inset-0 z-[999] bg-black/90 flex items-center justify-center p-4';

      var closeBtn = document.createElement('button');
      closeBtn.type = 'button';
      closeBtn.setAttribute('aria-label', 'Закрыть');
      closeBtn.className = 'absolute top-4 right-4 w-10 h-10 flex items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 transition';
      closeBtn.innerHTML = '<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>';

      var img = document.createElement('img');
      img.src = src;
      img.alt = alt;
      img.className = 'max-w-full max-h-full object-contain rounded-xl';
      img.addEventListener('click', function (e) { e.stopPropagation(); });

      function close() {
        document.removeEventListener('keydown', onKey);
        overlay.remove();
      }
      function onKey(e) { if (e.key === 'Escape') close(); }

      overlay.addEventListener('click', close);
      closeBtn.addEventListener('click', close);
      document.addEventListener('keydown', onKey);

      overlay.appendChild(closeBtn);
      overlay.appendChild(img);
      document.body.appendChild(overlay);
    }
  }

  /* ── Социальные доказательства (перенос SocialProof из EnginePage) ─── */

  var RECENT_ORDERS = [
    'Иван, Краснодар — 2 ч. назад',
    'Алексей, Москва — 45 мин. назад',
    'Дмитрий, Казань — 3 ч. назад',
    'Сергей, СПб — 1 ч. назад',
    'Павел, Воронеж — 5 ч. назад',
    'Максим, Екатеринбург — вчера',
    'Руслан, Самара — 4 ч. назад',
    'Андрей, Новосибирск — 6 ч. назад',
    'Михаил, Уфа — сегодня утром',
    'Виктор, Ростов — 2 дня назад',
    'Олег, Пермь — 8 ч. назад',
    'Артём, Волгоград — вчера',
  ];

  var RU_MONTHS_GENITIVE = [
    'января', 'февраля', 'марта', 'апреля', 'мая', 'июня',
    'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря',
  ];

  function dailyIncrement(year, month, day) {
    var x = year * 10000 + (month + 1) * 100 + day;
    x = (x * 9301 + 49297) % 233280;
    return Math.floor((x / 233280) * 5) + 1;
  }

  function initSocialProof() {
    var countEl = document.getElementById('kp-sold-count');
    var dateEl = document.getElementById('kp-sold-date');
    var orderEl = document.getElementById('kp-recent-order');
    if (!countEl || !orderEl) return;

    var now = new Date();
    var count = 4;
    for (var d = 2; d <= now.getDate(); d++) {
      count += dailyIncrement(now.getFullYear(), now.getMonth(), d);
    }
    countEl.textContent = count + ' штук';
    dateEl.textContent = '· ' + now.getDate() + ' ' + RU_MONTHS_GENITIVE[now.getMonth()];

    var idx = 0;
    orderEl.textContent = RECENT_ORDERS[idx];
    setInterval(function () {
      orderEl.classList.add('opacity-0');
      orderEl.classList.remove('opacity-100');
      setTimeout(function () {
        idx = (idx + 1) % RECENT_ORDERS.length;
        orderEl.textContent = RECENT_ORDERS[idx];
        orderEl.classList.remove('opacity-0');
        orderEl.classList.add('opacity-100');
      }, 350);
    }, 3500);
  }

  /* ── Кнопка «В корзину» на странице двигателя ──────────────────────── */

  var ICON_CART = '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" /></svg>';
  var ICON_TRASH = '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>';

  function initCartToggle() {
    var btn = document.getElementById('kp-cart-toggle');
    if (!btn) return;

    var slug = btn.getAttribute('data-slug');
    var iconEl = document.getElementById('kp-cart-toggle-icon');
    var labelEl = document.getElementById('kp-cart-toggle-label');

    function render() {
      var inCart = loadCart().some(function (i) { return i.slug === slug; });
      btn.classList.toggle('bg-red-500', inCart);
      btn.classList.toggle('hover:bg-red-600', inCart);
      btn.classList.toggle('shadow-red-500/30', inCart);
      btn.classList.toggle('bg-green', !inCart);
      btn.classList.toggle('hover:bg-green-light', !inCart);
      btn.classList.toggle('shadow-green/30', !inCart);
      iconEl.innerHTML = inCart ? ICON_TRASH : ICON_CART;
      labelEl.textContent = inCart ? 'Убрать из корзины' : 'В корзину';
    }

    btn.addEventListener('click', function () {
      var inCart = loadCart().some(function (i) { return i.slug === slug; });
      if (inCart) {
        removeCartItem(slug);
      } else {
        addCartItem({
          slug: slug,
          code: btn.getAttribute('data-code'),
          title: btn.getAttribute('data-title'),
          brand: btn.getAttribute('data-brand'),
          price: btn.getAttribute('data-price'),
        });
      }
      render();
    });

    render();
  }

  /* ── Страница корзины (перенос CartPage.tsx) ───────────────────────── */

  function initCartPage() {
    var page = document.getElementById('kp-cart-page');
    if (!page) return;

    var emptyEl = document.getElementById('kp-cart-empty');
    var contentEl = document.getElementById('kp-cart-content');
    var itemsEl = document.getElementById('kp-cart-items');
    var totalEl = document.getElementById('kp-cart-total');
    var countNoteEl = document.getElementById('kp-cart-count-note');
    var tpl = document.getElementById('kp-cart-item-tpl');
    var form = document.getElementById('kp-cart-form');
    var errorEl = document.getElementById('kp-cart-error');
    var agree = document.getElementById('cart-agree');
    var submitBtn = document.getElementById('kp-cart-submit');
    var submitLabel = document.getElementById('kp-cart-submit-label');
    var clearBtn = document.getElementById('kp-cart-clear');
    var modal = document.getElementById('kp-clear-modal');

    function render() {
      var items = loadCart();
      var isEmpty = items.length === 0;
      emptyEl.classList.toggle('hidden', !isEmpty);
      contentEl.classList.toggle('hidden', isEmpty);
      if (isEmpty) return;

      itemsEl.innerHTML = '';
      var total = 0;
      var count = 0;

      items.forEach(function (item) {
        total += parsePrice(item.price) * item.quantity;
        count += item.quantity;

        var node = tpl.content.cloneNode(true);
        node.querySelector('[data-item-title]').textContent = item.title;
        node.querySelector('[data-item-meta]').textContent = item.brand + ' · ' + item.code;
        node.querySelector('[data-item-price]').textContent = item.price;
        node.querySelector('[data-item-qty]').textContent = item.quantity;
        node.querySelector('[data-item-remove]').addEventListener('click', function () {
          removeCartItem(item.slug);
          render();
        });
        node.querySelector('[data-item-minus]').addEventListener('click', function () {
          updateCartQuantity(item.slug, item.quantity - 1);
          render();
        });
        node.querySelector('[data-item-plus]').addEventListener('click', function () {
          updateCartQuantity(item.slug, item.quantity + 1);
          render();
        });
        itemsEl.appendChild(node);
      });

      totalEl.textContent = formatPrice(total);
      var word = count === 1 ? 'товар' : count < 5 ? 'товара' : 'товаров';
      countNoteEl.textContent = count + ' ' + word + ' · Доставка согласовывается с менеджером';
    }

    function showError(message) {
      errorEl.textContent = message;
      errorEl.classList.toggle('hidden', !message);
    }

    agree.addEventListener('change', function () {
      submitBtn.disabled = !agree.checked;
      showError('');
    });

    clearBtn.addEventListener('click', function () {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    });
    document.getElementById('kp-clear-cancel').addEventListener('click', function () {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    });
    document.getElementById('kp-clear-confirm').addEventListener('click', function () {
      clearCart();
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      render();
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      showError('');

      var name = document.getElementById('cart-name').value.trim();
      var phone = document.getElementById('cart-phone').value.trim();
      var city = document.getElementById('cart-city').value.trim();
      var delivery = document.getElementById('cart-delivery').value;
      var extras = document.getElementById('cart-extras').value.trim();

      if (!name) { showError('Введите имя'); return; }
      if (!phone) { showError('Введите телефон'); return; }
      if (!city) { showError('Введите город'); return; }
      if (!agree.checked) { showError('Необходимо согласие на обработку персональных данных'); return; }

      var items = loadCart();
      var total = items.reduce(function (sum, i) { return sum + parsePrice(i.price) * i.quantity; }, 0);
      var count = items.reduce(function (sum, i) { return sum + i.quantity; }, 0);

      submitBtn.disabled = true;
      submitLabel.textContent = 'Отправка...';

      fetch(CFG.ajaxUrl + '?action=koparts_send_order', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: name,
          phone: phone,
          city: city,
          delivery: delivery,
          extras: extras,
          items: items.map(function (i) {
            return { title: i.title, code: i.code, quantity: i.quantity, price: i.price };
          }),
          itemCount: count,
          totalPrice: formatPrice(total),
        }),
      })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (json.ok) {
            clearCart();
            document.getElementById('kp-cart-main').classList.add('hidden');
            document.getElementById('kp-cart-success').classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'instant' });
          } else {
            showError(json.error || 'Ошибка отправки. Напишите нам в Telegram.');
          }
        })
        .catch(function () {
          showError('Ошибка отправки. Напишите нам в Telegram.');
        })
        .finally(function () {
          submitBtn.disabled = !agree.checked;
          submitLabel.textContent = 'Отправить заявку';
        });
    });

    render();
  }

  /* ── Форма «Оставить заявку» (перенос RequestForm.tsx) ─────────────── */

  function initRequestForm() {
    var form = document.getElementById('kp-request-form');
    if (!form) return;

    var agree = document.getElementById('req-agree');
    var submitBtn = document.getElementById('kp-request-submit');
    var errorEl = document.getElementById('kp-request-error');

    agree.addEventListener('change', function () {
      submitBtn.disabled = !agree.checked;
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var phone = document.getElementById('req-phone').value.trim();
      if (!phone || !agree.checked) return;

      submitBtn.disabled = true;
      submitBtn.textContent = 'Отправка...';
      errorEl.classList.add('hidden');

      fetch(CFG.ajaxUrl + '?action=koparts_send_request', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: document.getElementById('req-name').value.trim(),
          phone: phone,
          comment: document.getElementById('req-comment').value.trim(),
        }),
      })
        .then(function (res) { return res.json(); })
        .then(function (json) {
          if (json.ok) {
            document.getElementById('kp-request-wrap').classList.add('hidden');
            document.getElementById('kp-request-success').classList.remove('hidden');
          } else {
            errorEl.textContent = json.error || 'Ошибка отправки. Попробуйте позже.';
            errorEl.classList.remove('hidden');
          }
        })
        .catch(function () {
          errorEl.textContent = 'Ошибка сети. Проверьте подключение и попробуйте снова.';
          errorEl.classList.remove('hidden');
        })
        .finally(function () {
          submitBtn.disabled = !agree.checked;
          submitBtn.textContent = 'Отправить заявку';
        });
    });
  }

  /* ── Запуск ────────────────────────────────────────────────────────── */

  document.addEventListener('DOMContentLoaded', function () {
    updateCartBadges();
    initMobileMenu();
    initStickyBars();
    initProductSearch();
    initCompatChecker();
    initFaq();
    initLightbox();
    initSocialProof();
    initCartToggle();
    initCartPage();
    initRequestForm();
  });
})();
