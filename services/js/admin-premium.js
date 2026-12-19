/**
 * Razex Admin – เครื่องมือเพิ่มเติม
 * - Ctrl+K / ⌘K : เมนูค้นหาเร็ว (กระโดดไปยังทุกหน้าในแอดมิน)
 * - ปุ่ม ⬇ CSV ในทุกตารางของแต่ละหน้า
 * - ตัวเลขสถิติวิ่งขึ้นตอนโหลด (count-up)
 * - ปุ่มเมนูบนมือถือ
 * - ระบบแจ้งเตือนมุมจอ window.apToast(msg, 'ok'|'bad'|'')
 */
(function () {
    'use strict';

    // ---------- Toast ----------
    var wrap = document.createElement('div');
    wrap.className = 'ap-toasts';
    document.addEventListener('DOMContentLoaded', function () { document.body.appendChild(wrap); });
    window.apToast = function (msg, type) {
        var t = document.createElement('div');
        t.className = 'ap-toast ' + (type || '');
        t.textContent = msg;
        wrap.appendChild(t);
        setTimeout(function () { t.style.transition = 'opacity .4s'; t.style.opacity = '0'; }, 2800);
        setTimeout(function () { t.remove(); }, 3300);
    };

    function ready(fn) {
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
        else fn();
    }

    ready(function () {
        document.body.appendChild(wrap);

        // ---------- Command palette ----------
        var links = Array.prototype.slice.call(document.querySelectorAll('.admin-sidebar a[onclick*="showSec"]'));
        var items = links.map(function (a) {
            var m = (a.getAttribute('onclick') || '').match(/showSec\(event,'([^']+)'/);
            return { name: a.textContent.trim(), key: m ? m[1] : '', el: a, icon: (a.querySelector('i') || {}).className || '' };
        }).filter(function (i) { return i.key; });

        var bg = document.createElement('div');
        bg.className = 'ap-palette-bg';
        bg.innerHTML =
            '<div class="ap-palette" role="dialog" aria-label="ค้นหาเมนู">' +
            '<input type="text" placeholder="พิมพ์เพื่อค้นหาเมนู เช่น สินค้า, คำสั่งซื้อ..." autocomplete="off">' +
            '<ul></ul><div class="hint">↑ ↓ เลือก · Enter เปิด · Esc ปิด</div></div>';
        document.body.appendChild(bg);

        var input = bg.querySelector('input');
        var list = bg.querySelector('ul');
        var idx = 0, shown = [];

        function render() {
            var q = input.value.trim().toLowerCase();
            shown = items.filter(function (i) { return !q || i.name.toLowerCase().indexOf(q) !== -1; });
            idx = 0;
            list.innerHTML = shown.map(function (i, n) {
                return '<li data-n="' + n + '" class="' + (n === 0 ? 'sel' : '') + '"><i class="' + i.icon + '"></i>' +
                    i.name.replace(/[<>&]/g, '') + '</li>';
            }).join('') || '<li style="cursor:default">ไม่พบเมนู</li>';
        }
        function open() { bg.classList.add('open'); input.value = ''; render(); setTimeout(function () { input.focus(); }, 30); }
        function close() { bg.classList.remove('open'); }
        function go(n) {
            var it = shown[n];
            if (!it) return;
            close();
            it.el.click();
        }
        function move(d) {
            var lis = list.querySelectorAll('li[data-n]');
            if (!lis.length) return;
            idx = (idx + d + lis.length) % lis.length;
            lis.forEach(function (l, n) { l.classList.toggle('sel', n === idx); });
            lis[idx].scrollIntoView({ block: 'nearest' });
        }

        input.addEventListener('input', render);
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); move(1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); move(-1); }
            else if (e.key === 'Enter') { e.preventDefault(); go(idx); }
            else if (e.key === 'Escape') close();
        });
        list.addEventListener('click', function (e) {
            var li = e.target.closest('li[data-n]');
            if (li) go(parseInt(li.getAttribute('data-n'), 10));
        });
        bg.addEventListener('click', function (e) { if (e.target === bg) close(); });

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); bg.classList.contains('open') ? close() : open(); }
            else if (e.key === 'Escape' && bg.classList.contains('open')) close();
        });

        // ปุ่มค้นหาในแถบบน
        var topRight = document.querySelector('.admin-topbar .topbar-right');
        if (topRight) {
            var sb = document.createElement('button');
            sb.type = 'button';
            sb.className = 'ap-search-btn';
            sb.innerHTML = '<i class="fa-solid fa-magnifying-glass"></i><span>ค้นหาเมนู</span><kbd>Ctrl K</kbd>';
            sb.addEventListener('click', open);
            topRight.insertBefore(sb, topRight.firstChild);
        }

        // ---------- ปุ่มเมนูมือถือ ----------
        var sidebar = document.querySelector('.admin-sidebar');
        var topbar = document.querySelector('.admin-topbar');
        if (sidebar && topbar) {
            var burger = document.createElement('button');
            burger.type = 'button';
            burger.className = 'ap-burger';
            burger.innerHTML = '<i class="fa-solid fa-bars"></i>';
            burger.addEventListener('click', function () { sidebar.classList.toggle('open'); });
            topbar.insertBefore(burger, topbar.firstChild);
            // ปิดเมนูเมื่อเลือกหน้า
            sidebar.addEventListener('click', function (e) { if (e.target.closest('a')) sidebar.classList.remove('open'); });
        }

        // ---------- Count-up สถิติ ----------
        document.querySelectorAll('.stat-num').forEach(function (el) {
            var raw = el.textContent.replace(/[^\d.]/g, '');
            var end = parseFloat(raw);
            if (!isFinite(end) || end === 0 || el.dataset.counted) return;
            el.dataset.counted = '1';
            var prefix = el.textContent.match(/^\D*/)[0] || '';
            var suffix = el.textContent.match(/\D*$/)[0] || '';
            var start = null, dur = 900;
            var isInt = raw.indexOf('.') === -1;
            function step(ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / dur, 1);
                var v = end * (1 - Math.pow(1 - p, 3));
                el.textContent = prefix + (isInt ? Math.round(v).toLocaleString('en-US') : v.toLocaleString('en-US', { maximumFractionDigits: 2 })) + suffix;
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });

        // ---------- ปุ่มส่งออก CSV ----------
        function csvEscape(v) {
            v = (v || '').replace(/\s+/g, ' ').trim();
            return /[",\n]/.test(v) ? '"' + v.replace(/"/g, '""') + '"' : v;
        }
        function exportTable(table, name) {
            var rows = [];
            table.querySelectorAll('tr').forEach(function (tr) {
                var cells = Array.prototype.slice.call(tr.querySelectorAll('th,td'))
                    .filter(function (c) { return !c.querySelector('button,.no-export'); })
                    .map(function (c) { return csvEscape(c.innerText); });
                if (cells.length) rows.push(cells.join(','));
            });
            var blob = new Blob(['\ufeff' + rows.join('\n')], { type: 'text/csv;charset=utf-8' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = name + '_' + new Date().toISOString().slice(0, 10) + '.csv';
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(function () { URL.revokeObjectURL(a.href); }, 1000);
            window.apToast('ส่งออก CSV แล้ว', 'ok');
        }
        document.querySelectorAll('.admin-section').forEach(function (sec) {
            var table = sec.querySelector('table.admin-table');
            if (!table) return;
            var head = sec.querySelector('.card-header, .section-head, h2, h3, h4');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ap-export';
            btn.innerHTML = '<i class="fa-solid fa-file-csv"></i>ส่งออก CSV';
            btn.addEventListener('click', function () {
                exportTable(table, (table.id || sec.id || 'export').replace(/^(tbl-|sec-)/, ''));
            });
            if (head && head.parentNode) head.parentNode.insertBefore(btn, head.nextSibling);
            else sec.insertBefore(btn, sec.firstChild);
        });
    });
})();
