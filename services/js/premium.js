/**
 * Razex – Premium enhancements
 * - โหมดสว่าง/มืด (จำค่าไว้ในเบราว์เซอร์)
 * - ปุ่มกลับขึ้นบนสุด
 * - แถบความคืบหน้าการเลื่อนหน้า
 * - แอนิเมชันเข้าหน้าให้องค์ประกอบ .reveal (และการ์ดสินค้า) ค่อย ๆ ปรากฏ
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var KEY = 'razex_theme';

    // ---------- โหมดสว่าง / มืด ----------
    function applyTheme(mode) {
        if (mode === 'dark') root.setAttribute('data-theme', 'dark');
        else root.removeAttribute('data-theme');
        var btn = document.getElementById('pmThemeToggle');
        if (btn) {
            btn.innerHTML = mode === 'dark' ? '&#9728;' : '&#9790;';
            btn.setAttribute('aria-label', mode === 'dark' ? 'เปลี่ยนเป็นโหมดสว่าง' : 'เปลี่ยนเป็นโหมดมืด');
            btn.title = btn.getAttribute('aria-label');
        }
    }

    function currentTheme() {
        try {
            var saved = localStorage.getItem(KEY);
            if (saved === 'dark' || saved === 'light') return saved;
        } catch (e) { /* ปิดการเก็บค่าได้ */ }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function buildUi() {
        // ปุ่มสลับโหมด
        var toggle = document.createElement('button');
        toggle.id = 'pmThemeToggle';
        toggle.className = 'pm-theme-toggle';
        toggle.type = 'button';
        toggle.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            try { localStorage.setItem(KEY, next); } catch (e) {}
            applyTheme(next);
        });
        document.body.appendChild(toggle);

        // ปุ่มกลับขึ้นบนสุด
        var top = document.createElement('button');
        top.className = 'pm-to-top';
        top.type = 'button';
        top.setAttribute('aria-label', 'กลับขึ้นด้านบน');
        top.innerHTML = '&#8593;';
        top.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        document.body.appendChild(top);

        // แถบความคืบหน้า
        var bar = document.createElement('div');
        bar.className = 'pm-progress';
        document.body.appendChild(bar);

        var ticking = false;
        function onScroll() {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(function () {
                var y = window.scrollY || root.scrollTop;
                var max = root.scrollHeight - root.clientHeight;
                bar.style.width = max > 0 ? ((y / max) * 100) + '%' : '0%';
                top.classList.toggle('is-show', y > 480);
                ticking = false;
            });
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ---------- แอนิเมชันเข้าหน้า ----------
    function setupReveal() {
        var targets = document.querySelectorAll('.card, .bento-card, .section-head, .section-title, .card-item');
        targets.forEach(function (el, i) {
            if (el.closest('.reveal')) return;
            el.classList.add('reveal');
            el.style.transitionDelay = Math.min(i % 6, 5) * 60 + 'ms';
        });

        if (!('IntersectionObserver' in window)) {
            document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
    }

    function init() {
        applyTheme(currentTheme());
        buildUi();
        setupReveal();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
