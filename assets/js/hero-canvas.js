/* ── Hero Network Canvas ── Animated IP network background */
(function () {
    'use strict';

    /* Respect user motion preferences */
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    var hero = document.querySelector('.hero_section');
    if (!hero) return;

    /* ── Create canvas ── */
    var canvas = document.createElement('canvas');
    canvas.id = 'hero-network-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    canvas.style.cssText =
        'position:absolute;inset:0;width:100%;height:100%;' +
        'pointer-events:none;z-index:1;opacity:0.52;';
    hero.insertBefore(canvas, hero.firstChild);

    var ctx = canvas.getContext('2d');
    var nodes = [];
    var raf;

    /* ── Config ── */
    var HUB_COUNT      = 9;      /* large routing nodes                */
    var REGULAR_COUNT  = 58;     /* small endpoint nodes               */
    var CONN_DIST      = 165;    /* max distance for regular links     */
    var HUB_CONN_DIST  = 250;    /* max distance for hub-to-hub routes */

    /* ── Sizing ── */
    function resize() {
        canvas.width  = hero.offsetWidth;
        canvas.height = hero.offsetHeight;
    }

    /* ── Node factory ── */
    function makeNode(isHub) {
        var speed = isHub ? 0.15 : 0.28;
        return {
            x:     Math.random() * canvas.width,
            y:     Math.random() * canvas.height,
            vx:    (Math.random() - 0.5) * speed * 2,
            vy:    (Math.random() - 0.5) * speed * 2,
            r:     isHub ? (Math.random() * 2 + 3) : (Math.random() * 1.4 + 0.8),
            isHub: isHub,
            pulse: Math.random() * Math.PI * 2   /* phase offset for hub glow pulse */
        };
    }

    /* ── Init ── */
    function init() {
        resize();
        nodes = [];
        for (var i = 0; i < HUB_COUNT;     i++) nodes.push(makeNode(true));
        for (var i = 0; i < REGULAR_COUNT; i++) nodes.push(makeNode(false));
    }

    /* ── Main draw loop ── */
    var frame = 0;
    function tick() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        frame++;

        var w = canvas.width, h = canvas.height;

        /* Move nodes — soft boundary wrap */
        for (var i = 0; i < nodes.length; i++) {
            var n = nodes[i];
            n.x += n.vx;
            n.y += n.vy;
            if (n.x < -30)   n.vx =  Math.abs(n.vx);
            if (n.x > w + 30) n.vx = -Math.abs(n.vx);
            if (n.y < -30)   n.vy =  Math.abs(n.vy);
            if (n.y > h + 30) n.vy = -Math.abs(n.vy);
        }

        /* Draw connections */
        for (var i = 0; i < nodes.length; i++) {
            for (var j = i + 1; j < nodes.length; j++) {
                var a = nodes[i], b = nodes[j];
                var dx = a.x - b.x, dy = a.y - b.y;
                var dist = Math.sqrt(dx * dx + dy * dy);
                var limit = (a.isHub && b.isHub) ? HUB_CONN_DIST : CONN_DIST;
                if (dist >= limit) continue;

                var t = 1 - dist / limit;
                var alpha, lw;

                if (a.isHub && b.isHub) {
                    /* Hub-to-hub routing path — thicker, more opaque */
                    alpha = t * 0.55;
                    lw    = 1.3;
                } else if (a.isHub || b.isHub) {
                    /* Spoke from hub */
                    alpha = t * 0.32;
                    lw    = 0.85;
                } else {
                    /* Regular endpoint link */
                    alpha = t * 0.18;
                    lw    = 0.55;
                }

                ctx.beginPath();
                ctx.strokeStyle = 'rgba(32,201,151,' + alpha + ')';
                ctx.lineWidth   = lw;
                ctx.moveTo(a.x, a.y);
                ctx.lineTo(b.x, b.y);
                ctx.stroke();
            }
        }

        /* Draw nodes */
        for (var i = 0; i < nodes.length; i++) {
            var n = nodes[i];

            if (n.isHub) {
                /* Outer pulsing ring for hubs */
                var pulseFactor = 0.5 + 0.5 * Math.sin(frame * 0.025 + n.pulse);
                var ringAlpha   = 0.12 + pulseFactor * 0.18;
                var ringRadius  = n.r + 4 + pulseFactor * 3;
                ctx.beginPath();
                ctx.arc(n.x, n.y, ringRadius, 0, Math.PI * 2);
                ctx.strokeStyle = 'rgba(52,211,153,' + ringAlpha + ')';
                ctx.lineWidth   = 1;
                ctx.stroke();

                /* Second inner ring */
                ctx.beginPath();
                ctx.arc(n.x, n.y, n.r + 1.5, 0, Math.PI * 2);
                ctx.strokeStyle = 'rgba(32,201,151,0.35)';
                ctx.lineWidth   = 0.8;
                ctx.stroke();
            }

            /* Core dot */
            ctx.beginPath();
            ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
            ctx.fillStyle = n.isHub
                ? 'rgba(52,211,153,0.9)'
                : 'rgba(32,201,151,0.52)';
            ctx.fill();
        }

        raf = requestAnimationFrame(tick);
    }

    /* ── Start ── */
    function start() {
        init();
        tick();
    }

    /* ── Resize handling (debounced) ── */
    var resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            cancelAnimationFrame(raf);
            start();
        }, 250);
    }, { passive: true });

    /* Boot after layout is ready */
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
