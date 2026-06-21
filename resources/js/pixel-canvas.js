/* -----------------------------------------------------------------------------
 * PIXEL RIPPLE CANVAS — vanilla port
 * Terjemahan dari referensi React "PixelHero" (PixelCanvas) ke JS biasa.
 * Dipakai sebagai background animasi di hero (resources/views/berita/index).
 *
 * Pakai: <div data-pixel-canvas data-colors="rgba(..),#hex" data-gap="6" data-speed="30"></div>
 * Hormati prefers-reduced-motion (langsung tampil tanpa animasi).
 * -------------------------------------------------------------------------- */

function createPixel(ctx, canvas, x, y, color, baseSpeed, delay) {
    const rand = (min, max) => Math.random() * (max - min) + min;

    const p = {
        x, y, color,
        speed: rand(0.08, 0.4) * baseSpeed,
        size: 0,
        sizeStep: rand(0.12, 0.28),
        minSize: 0.5,
        maxSizeInt: 2,
        maxSize: rand(0.5, 2),
        delay,
        counter: 0,
        counterStep: rand(1.8, 3.2) + (canvas.width + canvas.height) * 0.008,
        isIdle: false,
        isReverse: false,
        isShimmer: false,
        draw() {
            const offset = p.maxSizeInt * 0.5 - p.size * 0.5;
            ctx.fillStyle = p.color;
            ctx.fillRect(p.x + offset, p.y + offset, p.size, p.size);
        },
        appear() {
            p.isIdle = false;
            if (p.counter <= p.delay) {
                p.counter += p.counterStep;
                return;
            }
            if (p.size >= p.maxSize) p.isShimmer = true;
            if (p.isShimmer) p.shimmer();
            else p.size += p.sizeStep;
            p.draw();
        },
        shimmer() {
            if (p.size >= p.maxSize) p.isReverse = true;
            else if (p.size <= p.minSize) p.isReverse = false;
            if (p.isReverse) p.size -= p.speed;
            else p.size += p.speed;
        },
    };

    return p;
}

function mountPixelCanvas(wrap) {
    const colors = (wrap.dataset.colors || 'rgba(148,163,184,0.5)')
        .split(';')
        .map((c) => c.trim())
        .filter(Boolean);
    const gap = Number(wrap.dataset.gap || 6);
    const speed = Number(wrap.dataset.speed || 30);
    // Faktor sebar ripple: makin kecil = pixel muncul makin cepat (default 0.65).
    const delayFactor = Number(wrap.dataset.delay || 0.65);

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const canvas = document.createElement('canvas');
    canvas.className = 'block w-full h-full';
    wrap.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let pixels = [];
    let animationId = 0;
    let lastFrame = performance.now();

    const init = () => {
        const { width, height } = wrap.getBoundingClientRect();
        const w = Math.floor(width);
        const h = Math.floor(height);
        if (w === 0 || h === 0) return;

        canvas.width = w;
        canvas.height = h;
        canvas.style.width = `${w}px`;
        canvas.style.height = `${h}px`;

        const effectiveSpeed = reducedMotion ? 0 : Math.min(speed, 100) * 0.001;
        pixels = [];

        for (let x = 0; x < w; x += gap) {
            for (let y = 0; y < h; y += gap) {
                const color = colors[Math.floor(Math.random() * colors.length)];
                const dx = x - w / 2;
                const dy = y - h / 2;
                const delay = reducedMotion ? 0 : Math.sqrt(dx * dx + dy * dy) * delayFactor;
                pixels.push(createPixel(ctx, canvas, x, y, color, effectiveSpeed, delay));
            }
        }
    };

    const animate = () => {
        cancelAnimationFrame(animationId);
        const frameInterval = 1000 / 60;

        const loop = () => {
            animationId = requestAnimationFrame(loop);

            const now = performance.now();
            const elapsed = now - lastFrame;
            if (elapsed < frameInterval) return;
            lastFrame = now - (elapsed % frameInterval);

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (const pixel of pixels) pixel.appear();

            if (pixels.length && pixels.every((p) => p.isIdle)) {
                cancelAnimationFrame(animationId);
            }
        };

        animationId = requestAnimationFrame(loop);
    };

    init();
    animate();

    const ro = new ResizeObserver(() => {
        init();
        animate();
    });
    ro.observe(wrap);
}

export function initPixelCanvas() {
    document
        .querySelectorAll('[data-pixel-canvas]:not([data-pixel-mounted])')
        .forEach((wrap) => {
            wrap.setAttribute('data-pixel-mounted', '');
            mountPixelCanvas(wrap);
        });
}

if (document.readyState !== 'loading') initPixelCanvas();
else document.addEventListener('DOMContentLoaded', initPixelCanvas);
