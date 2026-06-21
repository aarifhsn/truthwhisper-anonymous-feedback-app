// TruthWhisper — client interactions (no framework)
(function () {
    'use strict';

    /* ---------- Dark mode ---------- */
    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var isDark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('tw-theme', isDark ? 'dark' : 'light'); } catch (e) {}
        });
    });

    /* ---------- Mobile menu ---------- */
    var menuBtn = document.querySelector('[data-menu-toggle]');
    var menu = document.querySelector('[data-mobile-menu]');
    if (menuBtn && menu) {
        menuBtn.addEventListener('click', function () {
            menu.classList.toggle('hidden');
        });
    }

    /* ---------- Toasts ---------- */
    var toastRoot = document.querySelector('[data-toast-root]');
    function toast(message, type) {
        if (!toastRoot) return;
        var colors = {
            success: 'bg-emerald-600',
            error: 'bg-rose-600',
            info: 'bg-slate-800'
        };
        var el = document.createElement('div');
        el.className = 'pointer-events-auto rounded-lg px-4 py-2.5 text-sm font-medium text-white shadow-lg ' + (colors[type] || colors.info);
        el.style.transition = 'opacity .3s, transform .3s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(8px)';
        el.textContent = message;
        toastRoot.appendChild(el);
        requestAnimationFrame(function () {
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        });
        setTimeout(function () {
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';
            setTimeout(function () { el.remove(); }, 300);
        }, 2600);
    }
    window.twToast = toast;

    // Surface a flash message passed via ?flash=&type=
    var params = new URLSearchParams(window.location.search);
    if (params.get('flash')) {
        toast(params.get('flash'), params.get('type') || 'info');
    }

    /* ---------- Copy-to-clipboard ---------- */
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');
            var done = function () { toast('Link copied to clipboard', 'success'); };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(fallback);
            } else {
                fallback();
            }
            function fallback() {
                var ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); done(); } catch (e) { toast('Copy failed', 'error'); }
                ta.remove();
            }
        });
    });

    /* ---------- Delete confirmation ---------- */
    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    /* ---------- Live search filter ---------- */
    var search = document.querySelector('[data-search]');
    if (search) {
        var emptyHint = document.querySelector('[data-search-empty]');
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            var items = document.querySelectorAll('[data-feedback-item]');
            var shown = 0;
            items.forEach(function (item) {
                var text = (item.getAttribute('data-text') || '').toLowerCase();
                var match = text.indexOf(q) !== -1;
                item.classList.toggle('hidden', !match);
                if (match) shown++;
            });
            if (emptyHint) emptyHint.classList.toggle('hidden', shown !== 0);
        });
    }

    /* ---------- Character counter ---------- */
    var textarea = document.querySelector('[data-char-count]');
    if (textarea) {
        var counter = document.querySelector('[data-char-counter]');
        var max = parseInt(textarea.getAttribute('maxlength') || '2000', 10);
        var update = function () {
            if (counter) counter.textContent = textarea.value.length + ' / ' + max;
        };
        textarea.addEventListener('input', update);
        update();
    }
})();
