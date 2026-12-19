/**
 * Razex – รูปพื้นหลังเว็บ + เพลงพื้นหลัง (ตั้งค่าได้จาก admin.php (แท็บ พื้นหลัง & เพลง))
 * - ดึงค่าจาก services/music_config.php
 * - ใช้เฉพาะลิงก์วิดีโอ YouTube ผ่าน YouTube IFrame API แบบวนซ้ำ
 * - จำตำแหน่งเพลงข้ามหน้าด้วย localStorage
 * - เบราว์เซอร์บังคับให้คลิกก่อนเพลงจะเล่นได้: ระบบจะรอการคลิก/แตะครั้งแรกให้เอง
 */
(function () {
    'use strict';

    const CONFIG_URL = 'services/music_config.php';
    const KEY = { playing: 'bgm_playing', time: 'bgm_time', src: 'bgm_src' };
    function addAccountHud() {
        fetch('services/balance_status.php', { credentials: 'same-origin', cache: 'no-store' })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data || !data.authenticated) return;
                const amount = Number(data.balance);
                const formatted = (Number.isFinite(amount) ? amount : 0).toLocaleString('th-TH', {minimumFractionDigits:2, maximumFractionDigits:2});
                const navBalance = document.getElementById('navBalance');
                const nativeChipValue = document.querySelector('.nav-actions .site-balance-value');
                if (navBalance) navBalance.textContent = formatted;
                if (nativeChipValue) nativeChipValue.textContent = formatted;
                if (navBalance || nativeChipValue) return;

                let pill = document.querySelector('.site-wallet-pill');
                if (pill) {
                    const label = pill.querySelector('.site-wallet-amount');
                    if (label) label.textContent = '฿' + formatted;
                    return;
                }
                pill = document.createElement('a');
                pill.className = 'site-wallet-pill site-wallet-inline';
                pill.href = 'angpao.php';
                pill.setAttribute('aria-label', 'ยอดเงินคงเหลือ ' + formatted + ' บาท; ไปหน้าเติมเงิน');
                pill.innerHTML = '<svg class="site-wallet-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v3H6.5A2.5 2.5 0 0 0 4 9.5v-3zM3 9.5A2.5 2.5 0 0 1 5.5 7H21a1 1 0 0 1 1 1v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9.5zM16.5 12a1.5 1.5 0 1 0 0 3h3v-3h-3z"/></svg><strong class="site-wallet-amount">฿' + formatted + '</strong>';
                let host = document.querySelector('.nav-actions') || document.querySelector('.topbar-right');
                let legacyList = false;
                if (!host) {
                    host = document.querySelector('.navbar-nav.ms-auto');
                    legacyList = !!host;
                }
                if (host) {
                    const account = host.querySelector('.nav-user, .dropdown, .topbar-user, span, a[href="profile.php"]');
                    const target = account ? (legacyList ? account.closest('li') || account : account.closest('.dropdown') || account) : host.firstElementChild;
                    if (legacyList) {
                        const item = document.createElement('li');
                        item.className = 'nav-item site-wallet-nav-item';
                        item.appendChild(pill);
                        host.insertBefore(item, target || null);
                    } else if (target) host.insertBefore(pill, target);
                    else host.appendChild(pill);
                } else {
                    const nav = document.querySelector('.nav-wrap, .navbar');
                    if (nav) nav.appendChild(pill);
                    else { pill.classList.add('site-wallet-fallback'); document.body.insertBefore(pill, document.body.firstChild); }
                }
            }).catch(function () {});
    }
    addAccountHud();

    function applyTheme(cfg) {
        const validHex = value => typeof value === 'string' && /^#[0-9a-f]{6}$/i.test(value);
        const primary = validHex(cfg && cfg.color_primary) ? cfg.color_primary : '#39c3fe';
        const secondary = validHex(cfg && cfg.color_secondary) ? cfg.color_secondary : '#0d99ff';
        const rgb = hex => [parseInt(hex.slice(1,3),16),parseInt(hex.slice(3,5),16),parseInt(hex.slice(5,7),16)].join(', ');
        let style = document.getElementById('site-configured-theme');
        if (!style) { style = document.createElement('style'); style.id = 'site-configured-theme'; document.body.appendChild(style); }
        style.textContent = ':root{--main:'+primary+';--main-rgb:'+rgb(primary)+';--sub:'+secondary+';--sub-rgb:'+rgb(secondary)+';--main2:'+secondary+';--main-05:rgba(var(--main-rgb),.05);--main-10:rgba(var(--main-rgb),.10);--main-20:rgba(var(--main-rgb),.20);--main-30:rgba(var(--main-rgb),.30);--main-50:rgba(var(--main-rgb),.50)}.site-wallet-pill{color:var(--main)!important;border-color:rgba(var(--main-rgb),.24)!important;background:linear-gradient(180deg,#fff,rgba(var(--main-rgb),.06))!important}.site-wallet-icon{fill:currentColor}.site-wallet-fallback{position:fixed!important;top:8px;right:10px;z-index:1100;margin:0!important;width:auto!important}';
    }

    const SVG_PLAY  = '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/></svg>';
    const SVG_PAUSE = '<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>';

    // ป้องกันค่าแปลกปลอมก่อนนำไปใส่ใน CSS / src
    function safeBgUrl(u) {
        if (typeof u !== 'string') return '';
        return /^(https:\/\/[^\s"'()\\<>]+|uploads\/media\/[A-Za-z0-9_\-]+\.(jpg|jpeg|png|webp|gif))$/.test(u) ? u : '';
    }
    function safeMusicUrl(u) {
        if (typeof u !== 'string') return '';
        return /^https:\/\/(?:www\.)?(?:youtube\.com|youtu\.be)\/[^\s"'()\\<>]+$/i.test(u) ? u : '';
    }

    // ดึงรหัสวิดีโอ YouTube (11 ตัวอักษร) จากลิงก์ ถ้าไม่ใช่ YouTube คืนค่า ''
    function youtubeId(u) {
        const m = /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/.exec(u || '');
        return m ? m[1] : '';
    }

    // ---------- 1. รูปพื้นหลัง ----------
    function applyBackground(cfg) {
        const url = safeBgUrl(cfg.bg_url);
        if (!url || document.body.hasAttribute('data-no-site-bg')) return;
        const ov = Math.min(0.9, Math.max(0, Number(cfg.bg_overlay) || 0));
        const style = document.createElement('style');
        style.id = 'site-bg-style';
        style.textContent =
            'body{' +
            'background-image:linear-gradient(rgba(255,255,255,' + ov + '),rgba(255,255,255,' + ov + ')),url("' + url + '") !important;' +
            'background-size:cover !important;' +
            'background-position:center !important;' +
            'background-repeat:no-repeat !important;' +
            'background-attachment:fixed !important;' +
            '}' +
            // ปิดชั้นไล่สีทับพื้นหลังของธีมเดิม เพื่อให้เห็นรูปที่แอดมินตั้งไว้จริง
            'body::before{display:none !important;}';
        document.head.appendChild(style);
    }

    // ---------- ตัวเล่นเพลง (driver) ----------
    // ทุกตัวมี: play() -> Promise, pause(), isPaused(), setVolume(0..1), saveTime()/restoreTime(), on('play'|'pause'|'error')

    let ytApiPromise = null;
    function loadYouTubeApi() {
        if (window.YT && window.YT.Player) return Promise.resolve();
        if (ytApiPromise) return ytApiPromise;
        ytApiPromise = new Promise((resolve, reject) => {
            const prev = window.onYouTubeIframeAPIReady;
            window.onYouTubeIframeAPIReady = () => { if (prev) prev(); resolve(); };
            const s = document.createElement('script');
            s.src = 'https://www.youtube.com/iframe_api';
            s.async = true;
            s.onerror = () => { ytApiPromise = null; reject(new Error('โหลด YouTube API ไม่ได้')); };
            document.head.appendChild(s);
        });
        return ytApiPromise;
    }

    function youtubeDriver(id, volume) {
        const listeners = {};
        const emit = (e) => (listeners[e] || []).forEach(f => f());
        const holder = document.createElement('div');
        holder.id = 'bgm-yt-holder';
        // ซ่อนไว้ แต่ยังมีขนาด 1x1 เพื่อให้เบราว์เซอร์ยอมให้เล่นเสียง
        holder.style.cssText = 'position:fixed;width:1px;height:1px;left:-10px;top:-10px;opacity:0;pointer-events:none;overflow:hidden;';
        document.body.appendChild(holder);
        const inner = document.createElement('div');
        holder.appendChild(inner);

        let player = null;
        let ready = false;
        let lastState = -1;
        let playing = false;
        let pendingResolve = null;

        const onState = (ev) => {
            lastState = ev.data;
            if (ev.data === 1) { // PLAYING
                playing = true;
                if (pendingResolve) { pendingResolve(); pendingResolve = null; }
                emit('play');
            } else if (ev.data === 0) { // ENDED: วนซ้ำเองเผื่อ loop ของ playerVars ไม่ทำงาน
                player.seekTo(0, true);
                player.playVideo();
            } else if (ev.data === 2) { // PAUSED
                playing = false;
                emit('pause');
            }
        };

        const ready$ = loadYouTubeApi().then(() => new Promise((resolve, reject) => {
            player = new window.YT.Player(inner, {
                height: '1',
                width: '1',
                videoId: id,
                playerVars: { autoplay: 0, controls: 0, loop: 1, playlist: id, playsinline: 1, rel: 0 },
                events: {
                    onReady: () => {
                        ready = true;
                        player.setVolume(Math.round(volume * 100));
                        resolve();
                    },
                    onStateChange: onState,
                    onError: () => { emit('error'); reject(new Error('เล่นวิดีโอ YouTube ไม่ได้')); }
                }
            });
        }));

        return {
            kind: 'youtube',
            play() {
                return ready$.then(() => new Promise((resolve, reject) => {
                    pendingResolve = resolve;
                    player.playVideo();
                    // ถ้าเบราว์เซอร์บล็อกการเล่นอัตโนมัติ จะไม่ขึ้นสถานะ PLAYING จึงให้ reject เพื่อรอการคลิก
                    setTimeout(() => {
                        if (pendingResolve === resolve) { pendingResolve = null; reject(new Error('autoplay blocked')); }
                    }, 2500);
                }));
            },
            pause() { if (ready) player.pauseVideo(); },
            isPaused() { return !playing; },
            setVolume(v) { if (ready) player.setVolume(Math.round(v * 100)); },
            currentTime() { try { return ready && player ? Number(player.getCurrentTime()) || 0 : 0; } catch (e) { return 0; } },
            restoreTime(t) {
                const seconds = Math.max(0, Number(t) || 0);
                if (!seconds) return;
                ready$.then(() => {
                    const duration = Number(player.getDuration()) || 0;
                    if (!duration || seconds < duration - 2) player.seekTo(seconds, true);
                }).catch(() => {});
            },
            on: (e, f) => { (listeners[e] = listeners[e] || []).push(f); }
        };
    }

    // ---------- 2. เพลงพื้นหลัง ----------
    function startMusic(cfg) {
        const raw = safeMusicUrl(cfg.url);
        if (!raw) return;
        const title = (cfg.title || 'เพลงพื้นหลัง').toString().slice(0, 80);
        const volume = Math.min(1, Math.max(0, Number(cfg.volume)));

        const ytId = youtubeId(raw);
        if (!ytId) return;
        // ปุ่มเล่น/หยุด
        const btn = document.createElement('button');
        btn.id = 'bgm-toggle-btn';
        btn.type = 'button';
        btn.title = title;
        btn.setAttribute('aria-label', 'เพลงพื้นหลัง: ' + title);
        btn.style.cssText =
            'position:fixed;bottom:24px;left:24px;z-index:999999;width:52px;height:52px;border-radius:50%;' +
            'border:2px solid #fff;background:#94a3b8;color:#fff;display:flex;align-items:center;justify-content:center;' +
            'box-shadow:0 6px 18px rgba(0,0,0,.25);cursor:pointer;transition:transform .2s ease,background .2s ease;outline:none;padding:0;';
        btn.innerHTML = SVG_PLAY;
        btn.addEventListener('mouseenter', () => btn.style.transform = 'scale(1.1)');
        btn.addEventListener('mouseleave', () => btn.style.transform = 'scale(1)');
        document.body.appendChild(btn);

        // ป้ายชื่อเพลง (แสดงเฉพาะหน้าจอกว้าง)
        const label = document.createElement('div');
        label.id = 'bgm-title-chip';
        label.textContent = title;
        label.style.cssText =
            'position:fixed;bottom:40px;left:86px;z-index:999998;max-width:240px;white-space:nowrap;overflow:hidden;' +
            'text-overflow:ellipsis;padding:6px 12px;border-radius:999px;background:rgba(14,17,22,.75);color:#fff;' +
            'font-size:13px;font-family:Kanit,sans-serif;opacity:0;transform:translateX(-8px);transition:opacity .3s,transform .3s;pointer-events:none;';
        document.body.appendChild(label);
        const showLabel = on => {
            label.style.opacity = on && window.innerWidth >= 768 ? '1' : '0';
            label.style.transform = on ? 'translateX(0)' : 'translateX(-8px)';
        };

        const player = youtubeDriver(ytId, volume);
        const trackKey = 'yt:' + ytId;

        // เจตนาของผู้ใช้: ค่าเริ่มต้น = เล่นเอง (ยกเว้นผู้ใช้เคยกดหยุดเอง)
        const userWantsMusic = localStorage.getItem(KEY.playing) !== 'false';
        const savedSrc = localStorage.getItem(KEY.src);
        const savedTime = parseFloat(localStorage.getItem(KEY.time)) || 0;
        if (savedSrc === trackKey && savedTime > 0) player.restoreTime(savedTime);
        

        const setUI = playing => {
            btn.innerHTML = playing ? SVG_PAUSE : SVG_PLAY;
            btn.style.background = playing ? '#8b5cf6' : '#94a3b8';
            showLabel(playing);
        };

        const saveState = () => {
            localStorage.setItem(KEY.src, trackKey);
            localStorage.setItem(KEY.time, String(player.currentTime()));
        };
        let saveTimer = null;
        player.on('play', () => {
            setUI(true);
            clearInterval(saveTimer);
            saveTimer = setInterval(saveState, 1000);
        });
        // ไม่บันทึก "หยุด" จากเหตุการณ์ pause เพราะเบราว์เซอร์จะ pause ตอนเปลี่ยนหน้า
        player.on('pause', () => {
            setUI(false);
            clearInterval(saveTimer);
            saveState();
        });
        player.on('error', () => {
            setUI(false);
            btn.title = 'เล่นเพลงไม่ได้ กรุณาตรวจสอบลิงก์ YouTube ในหน้าแอดมิน';
        });
        window.addEventListener('pagehide', saveState);

        // เริ่มเล่นอัตโนมัติ ถ้าเบราว์เซอร์บล็อกเสียงอัตโนมัติ จะรอการกดหรือเลื่อนหน้าครั้งแรกแทน
        const tryPlay = () => player.play().catch(() => armFirstInteraction());
        const armFirstInteraction = () => {
            const events = ['pointerdown', 'keydown', 'touchstart', 'wheel'];
            const go = e => {
                events.forEach(ev => document.removeEventListener(ev, go, true));
                if (e && e.target && btn.contains(e.target)) return; // ปุ่มจัดการเอง
                player.play().catch(() => {});
            };
            events.forEach(ev => document.addEventListener(ev, go, true));
        };

        setUI(false);
        if (userWantsMusic) tryPlay();

        btn.addEventListener('click', e => {
            e.stopPropagation();
            if (player.isPaused()) {
                localStorage.setItem(KEY.playing, 'true');
                player.play().catch(() => {});
            } else {
                localStorage.setItem(KEY.playing, 'false');
                player.pause();
            }
        });
    }

    // ---------- เริ่มทำงาน ----------
    function init(cfg) {
        applyTheme(cfg || {});
        if (!document.body.hasAttribute('data-no-site-bg')) applyBackground(cfg);
        if (cfg && cfg.enabled && !document.body.hasAttribute('data-no-site-music')) startMusic(cfg);
    }

    fetch(CONFIG_URL, { cache: 'no-store' })
        .then(r => r.json())
        .then(init)
        .catch(() => { /* ตั้งค่าไม่ถูกต้อง/โหลดไม่ได้ ก็ให้เว็บทำงานต่อได้ตามปกติ */ });
})();
