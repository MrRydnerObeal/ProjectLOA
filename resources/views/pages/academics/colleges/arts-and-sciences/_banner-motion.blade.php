{{--
    Banner entrance and pennant motion for the college pages (Arts and Sciences, Accountancy, Business Administration,
    Computer Studies).
    Include it right after the banner <section>. Hooks, all inside that section:
      data-banner          the section            data-banner-photo   background photo
      data-banner-art      decorative line art    data-banner-crumb   breadcrumb
      data-banner-title    the <h1>               data-banner-rule    gold rule under the title
      data-pennant         pennant frame          data-pennant-roll   wrapper around the pennant <img>
    Plays when the page loader lifts, then the pennant stays alive: breeze, shimmer, reactions to scrolling and the pointer,
    and the banner scrolls in three depths (photo, line art, content).
    No text is added or changed (the title is wrapped per word only while it rises, then restored exactly).
    Reduced motion: a plain fade, no movement.
--}}
<style>
    [data-pennant] { transform-origin: 50% 0; }
    [data-pennant-roll] { transform-origin: 50% 0; }
    [data-banner-rule] { transform-origin: 0 50%; }

    /* Start states, only while the entrance is waiting to play (set by the script below, removed when it plays). */
    [data-banner-armed] [data-pennant-roll] { clip-path: inset(0 0 100% 0); }
    [data-banner-armed] [data-banner-crumb],
    [data-banner-armed] [data-banner-art] { opacity: 0; }
    [data-banner-armed] [data-banner-rule] { transform: scaleX(0); }
    [data-banner-armed] .banner-word > span { transform: translateY(120%); }
    /* Reduced motion: the pennant and title only fade in, so only their opacity waits. */
    [data-banner-fade] [data-pennant],
    [data-banner-fade] [data-banner-title] { opacity: 0; }

    /* Title words rise out of a mask. The padding (cancelled by the negative margin, so the layout is unchanged)
       gives the letters room on every side, so no edge of a letter is ever cut. */
    .banner-word { display: inline-block; overflow: hidden; vertical-align: top; padding: 0 0.1em 0.12em; margin: 0 -0.1em -0.12em; }
    .banner-word > span { display: inline-block; transform-origin: 0 100%; }

    /* Light streak: a white silhouette of the pennant (so it never lights the empty corners),
       visible only inside a moving diagonal band. */
    .pennant-glint {
        pointer-events: none;
        filter: brightness(0) invert(1);
        opacity: 0.6;
        -webkit-mask-image: linear-gradient(105deg, transparent 43%, #000 49%, #000 51%, transparent 57%);
        mask-image: linear-gradient(105deg, transparent 43%, #000 49%, #000 51%, transparent 57%);
        -webkit-mask-size: 300% 100%;
        mask-size: 300% 100%;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-position: 100% 0;
        mask-position: 100% 0;
    }
</style>

<script>
    (() => {
        const banner = document.querySelector('[data-banner]');
        const pennant = banner?.querySelector('[data-pennant]');
        const roll = pennant?.querySelector('[data-pennant-roll]');
        if (!roll || typeof roll.animate !== 'function') return;

        const pick = (hook) => banner.querySelector(`[data-${hook}]`);
        const photo = pick('banner-photo');
        const art = pick('banner-art');
        const crumb = pick('banner-crumb');
        const title = pick('banner-title');
        const rule = pick('banner-rule');
        const paths = art ? [...art.querySelectorAll('path')] : [];

        const EASE_OUT = 'cubic-bezier(0.22, 1, 0.36, 1)';    // the site's academics-rise curve
        const EASE_UNROLL = 'cubic-bezier(0.32, 0.72, 0, 1)'; // drawer-like: fast drop, long soft landing
        const EASE_IN_OUT = 'cubic-bezier(0.77, 0, 0.175, 1)';
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
        let played = false;
        let alive = false;   // after the entrance: breeze, shimmer and scroll reactions are on
        let visible = true;  // banner on screen (updated by an IntersectionObserver)

        // Damped pendulum, sampled: the top edge stays put and the tip swings (a shear, like cloth on a rod).
        // Added on top of whatever the pennant is already doing, so it never jumps.
        const swing = (amplitude, { period = 1150, decay = 650, duration = 3000, delay = 0 } = {}) => {
            const steps = 72;
            const frames = [];
            for (let i = 0; i <= steps; i++) {
                const t = (i / steps) * duration;
                const angle = amplitude * Math.exp(-t / decay) * Math.sin((2 * Math.PI * t) / period);
                frames.push({ transform: `skewX(${angle.toFixed(3)}deg)` });
            }
            return pennant.animate(frames, { duration, delay, easing: 'linear', composite: 'add' });
        };

        // Brightened copy of the pennant image for the light streak (same position classes, so it lines up exactly).
        // The mask is 3x the pennant's width: 90% to 10% moves the band from just off its left edge to just off its right.
        let glint = null;
        const shine = (delay = 0) => glint?.animate(
            [{ maskPosition: '90% 0', webkitMaskPosition: '90% 0' }, { maskPosition: '10% 0', webkitMaskPosition: '10% 0' }],
            { duration: 1000, delay, easing: EASE_IN_OUT }
        );

        // Title: one masked span per word while it rises; afterwards the original text node goes back exactly as it was.
        const words = [];
        let titleNodes = [];
        const splitTitle = () => {
            titleNodes = [...title.childNodes];
            const text = title.textContent.trim();
            title.textContent = '';
            text.split(/\s+/).forEach((word, i) => {
                if (i) title.append(' ');
                const mask = document.createElement('span');
                mask.className = 'banner-word';
                const inner = document.createElement('span');
                inner.textContent = word;
                mask.append(inner);
                title.append(mask);
                words.push(inner);
            });
        };

        const play = () => {
            if (played) return;
            played = true;

            if (reduce) {
                pennant.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 500, easing: EASE_OUT });
                title?.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 500, easing: EASE_OUT });
                banner.removeAttribute('data-banner-fade');
                return;
            }

            const hold = { fill: 'backwards' }; // keep the start state during each delay, then hand back to the page's own styles

            // Added on top of the scroll parallax below, so the opening zoom and the parallax never fight.
            photo?.animate([{ transform: 'scale(1.12)' }, { transform: 'scale(1)' }], { duration: 2600, easing: EASE_OUT, composite: 'add' });
            crumb?.animate([{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: 80, easing: EASE_OUT, ...hold });

            const wordGap = Math.min(80, 420 / Math.max(1, words.length)); // whole cascade stays under half a second
            const rises = words.map((word, i) => word.animate(
                [{ transform: 'translateY(120%) rotate(6deg)' }, { transform: 'none' }],
                { duration: 950, delay: 160 + i * wordGap, easing: EASE_OUT, ...hold }
            ));
            if (rises.length) Promise.all(rises.map((rise) => rise.finished)).then(() => title.replaceChildren(...titleNodes), () => {});
            rule?.animate([{ transform: 'scaleX(0)' }, { transform: 'none' }], { duration: 800, delay: 700, easing: EASE_OUT, ...hold });

            // Pennant: unfurls from the top edge, stretches as it reaches full length, then swings and settles.
            // The stretch is on the whole pennant, so its outline (and pointed tip) stretches with the cloth.
            roll.animate([{ clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0 0 0% 0)' }], { duration: 1050, delay: 250, easing: EASE_UNROLL, ...hold });
            pennant.animate(
                [{ transform: 'scaleY(1)' }, { transform: 'scaleY(1.035)', offset: 0.3 }, { transform: 'scaleY(1)' }],
                { duration: 750, delay: 900, easing: EASE_OUT, composite: 'add' }
            );
            swing(9, { delay: 950 });
            shine(1900);

            // Line art draws itself in, cell by cell.
            if (art) {
                art.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 400, delay: 300, easing: EASE_OUT, ...hold });
                const gap = Math.min(45, 700 / Math.max(1, paths.length));
                paths.forEach((path, i) => {
                    const draw = path.animate([{ strokeDashoffset: 1 }, { strokeDashoffset: 0 }], { duration: 1600, delay: 300 + i * gap, easing: EASE_OUT, ...hold });
                    path.style.strokeDashoffset = '0';
                    // Drawn: drop the dash so every corner joins cleanly, as in the original drawing.
                    draw.finished.then(() => {
                        path.style.strokeDasharray = '';
                        path.style.strokeDashoffset = '';
                        path.removeAttribute('pathLength');
                    }, () => {});
                });
            }

            // From here on it stays alive: a breeze built from three slow waves at different speeds (so it never reads
            // as a plain back-and-forth), a shimmer every few seconds, and the scroll reactions below.
            // Every wave starts and ends at zero, so the loop is seamless and the breeze fades in without a jump.
            const breezeFrames = [];
            for (let i = 0; i <= 96; i++) {
                const p = (i / 96) * 2 * Math.PI;
                const sway = 1.6 * Math.sin(2 * p) + 0.6 * Math.sin(5 * p);
                const turn = 3.5 * Math.sin(3 * p);
                breezeFrames.push({ transform: `rotateY(${turn.toFixed(3)}deg) skewX(${sway.toFixed(3)}deg)` });
            }
            const breeze = pennant.animate(breezeFrames, { duration: 12000, delay: 3600, iterations: Infinity, easing: 'linear', composite: 'add' });
            setInterval(() => { if (visible && !document.hidden) shine(); }, 9000);

            // Everything rests while the banner is scrolled out of view, and picks up again when it comes back.
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(([entry]) => {
                    visible = entry.isIntersecting;
                    if (visible) breeze.play();
                    else breeze.pause();
                }).observe(banner);
            }

            alive = true;
            banner.removeAttribute('data-banner-armed');
        };

        if (reduce) {
            banner.setAttribute('data-banner-fade', '');
        } else {
            // Arm before the first paint (the page loader covers the page until then).
            if (title) splitTitle();
            paths.forEach((path) => {
                path.setAttribute('pathLength', '1');
                path.style.strokeDasharray = '1';
                path.style.strokeDashoffset = '1';
            });
            const image = roll.querySelector('img');
            if (image) {
                glint = image.cloneNode();
                glint.alt = '';
                glint.setAttribute('aria-hidden', 'true');
                glint.removeAttribute('fetchpriority');
                glint.classList.add('pennant-glint');
                // Pages that place the pennant image in normal flow (Computer Studies): lay the copy over it.
                if (getComputedStyle(image).position === 'static') Object.assign(glint.style, { position: 'absolute', inset: '0' });
                roll.append(glint);
            }
            banner.setAttribute('data-banner-armed', '');

            // Live motion on top of the animations above, in one loop so the parts add up instead of fighting:
            // - desktop: the pennant turns toward the pointer in 3D and the line art drifts the other way;
            // - everywhere: scrolling, a click or a brush of the pointer pushes two springs, a flap toward/away from you
            //   and a sideways sway, which bounce a few times and settle (as cloth does). Pushes add to the motion
            //   already there and are capped, so however fast they come the pennant never swings too far.
            // The loop only runs while something is still moving.
            const live = { tiltX: 0, tiltY: 0, aimX: 0, aimY: 0, flap: 0, flapV: 0, sway: 0, swayV: 0 };
            const clamp = (value, limit) => Math.max(-limit, Math.min(limit, value));
            let frame = 0;
            let lastTime = 0;
            const tick = (now) => {
                const dt = Math.min(0.034, lastTime ? (now - lastTime) / 1000 : 1 / 60);
                lastTime = now;
                const follow = 1 - Math.pow(0.91, dt * 60); // same feel at 60 Hz and 120 Hz
                live.tiltX += (live.aimX - live.tiltX) * follow;
                live.tiltY += (live.aimY - live.tiltY) * follow;
                live.flapV += (-70 * live.flap - 4.2 * live.flapV) * dt;
                live.flap = clamp(live.flap + live.flapV * dt, 18);
                live.swayV += (-40 * live.sway - 3.2 * live.swayV) * dt;
                live.sway = clamp(live.sway + live.swayV * dt, 8);

                pennant.style.transform = `perspective(900px) rotateX(${(live.tiltY + live.flap).toFixed(2)}deg) rotateY(${live.tiltX.toFixed(2)}deg) skewX(${live.sway.toFixed(2)}deg)`;
                if (art && finePointer.matches) art.style.transform = `translate3d(${(-live.tiltX * 1.4).toFixed(2)}px, ${(live.tiltY * 0.8).toFixed(2)}px, 0)`;

                const stillMoving = Math.abs(live.aimX - live.tiltX) + Math.abs(live.aimY - live.tiltY)
                    + Math.abs(live.flap) + Math.abs(live.sway) + (Math.abs(live.flapV) + Math.abs(live.swayV)) * 0.1 > 0.02;
                frame = stillMoving ? requestAnimationFrame(tick) : 0;
                if (!frame) lastTime = 0;
            };
            const wake = () => {
                if (!frame) frame = requestAnimationFrame(tick);
            };
            // A push adds speed to a spring, but only as much as keeps its swing within `reach` degrees (the energy
            // left at its current angle), so rapid pushes keep it lively without ever slamming it against a limit.
            const push = (angle, speed, change, stiffness, reach) => {
                const room = Math.sqrt(Math.max(0, stiffness * (reach * reach - live[angle] * live[angle])));
                const next = live[speed] + change;
                live[speed] = Math.abs(next) <= room ? next : Math.sign(next) * Math.max(room, Math.min(Math.abs(next), Math.abs(live[speed])));
            };
            const kick = (sway, flap = 0) => {
                push('sway', 'swayV', sway, 40, 7);
                if (flap) push('flap', 'flapV', flap, 70, 12);
                wake();
            };
            pennant.style.transform = 'perspective(900px)'; // depth for the 3D breeze, tilt and flap

            // Brush past it and it sways away from the pointer; click (or tap) it and it swings away from where it was
            // pushed, tips back a little and catches the light.
            const sideOf = (event) => {
                const box = pennant.getBoundingClientRect();
                return event.clientX < box.left + box.width / 2 ? 1 : -1;
            };
            pennant.addEventListener('pointerenter', (event) => {
                if (alive && finePointer.matches) kick(sideOf(event) * 22);
            });
            pennant.addEventListener('click', (event) => {
                if (!alive) return;
                kick(sideOf(event) * 45, -40);
                shine(150);
            });

            // Scroll parallax in three depths: the photo (farthest) moves at 65% of the page's speed, the line art
            // (middle) at 82%, the title and pennant (front) with the page. The banner starts right under the sticky
            // header, so the photo's top edge only ever moves up behind the header and no gap shows.
            const header = document.querySelector('[data-navbar]');
            const artLayers = art ? [...art.children] : [];
            let reach = 0;   // scroll position where the banner's top meets the header's bottom
            let range = 0;   // scroll distance until the banner is fully behind the header
            let shift = -1;
            let depthFrame = 0;
            const depth = () => {
                depthFrame = 0;
                const scrolled = Math.max(0, Math.min(window.scrollY - reach, range));
                if (scrolled === shift) return; // nothing to move, e.g. while reading further down the page
                shift = scrolled;
                // At the very top nothing is offset, so the banner renders exactly as it was designed (a GPU layer there
                // would change how the title's letters are smoothed on phones); the layers only exist while scrolled.
                const offset = (rate) => (scrolled ? `translate3d(0, ${(scrolled * rate).toFixed(1)}px, 0)` : '');
                if (photo) photo.style.transform = offset(0.35);
                artLayers.forEach((layer) => { layer.style.transform = offset(0.18); });
            };
            const measure = () => {
                const headerHeight = header?.offsetHeight ?? 0;
                reach = banner.getBoundingClientRect().top + window.scrollY - headerHeight;
                range = banner.offsetHeight + headerHeight;
                shift = -1;
                depth();
            };
            measure();
            // Measure again whenever the banner or header changes size (window resize, phone rotation, fonts loading).
            if ('ResizeObserver' in window) {
                const resized = new ResizeObserver(measure);
                resized.observe(banner);
                if (header) resized.observe(header);
            } else {
                window.addEventListener('resize', measure, { passive: true });
            }

            let lastScroll = window.scrollY;
            window.addEventListener('scroll', () => {
                if (!depthFrame) depthFrame = requestAnimationFrame(depth);
                const delta = window.scrollY - lastScroll;
                lastScroll = window.scrollY;
                if (!alive || !visible) return;
                const nudge = clamp(delta, 60);
                kick(nudge * 0.9, nudge * 1.6);
            }, { passive: true });

            if (finePointer.matches) {
                banner.addEventListener('pointermove', (event) => {
                    const box = pennant.getBoundingClientRect();
                    live.aimX = clamp((event.clientX - (box.left + box.width / 2)) / (banner.clientWidth / 2), 1) * 12;
                    live.aimY = clamp((event.clientY - (box.top + box.height / 2)) / banner.clientHeight, 1) * -7;
                    wake();
                });
                banner.addEventListener('pointerleave', () => {
                    live.aimX = 0;
                    live.aimY = 0;
                    wake();
                });
            }
        }

        // Start as the page loader lifts; never leave the banner waiting if the load event is slow.
        const start = () => setTimeout(play, 120);
        if (document.readyState === 'complete') start();
        else window.addEventListener('load', start, { once: true });
        setTimeout(play, 5000);
    })();
</script>
