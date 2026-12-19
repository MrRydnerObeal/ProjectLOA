const hero = document.querySelector('[data-hero-banner]');

if (hero) {
    const SCROLL_DEADZONE_PX = 40;
    const SCROLL_RANGE_PX = 380;
    const EXPANDED_THRESHOLD_PX = 160;
    const IMMERSIVE_TOP_THRESHOLD_PX = 60;
    const SCROLL_IDLE_MS = 550;
    const INITIAL_IDLE_MS = 2800;

    const root = document.documentElement;
    const navbar = document.querySelector('[data-navbar]');
    const splash = document.querySelector('[data-splash]');
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const supportsScrollTimeline =
        typeof CSS !== 'undefined' &&
        CSS.supports('(animation-timeline: scroll()) and (animation-range: 0% 100%)');

    const video = hero.querySelector('[data-hero-video]');
    const heroContent = hero.querySelector('.hero-content');
    const toggleButton = hero.querySelector('[data-hero-media-toggle]');
    const toggleLabel = hero.querySelector('[data-hero-toggle-label]');
    const pauseIcon = hero.querySelector('[data-hero-icon-pause]');
    const playIcon = hero.querySelector('[data-hero-icon-play]');

    const saveData = Boolean(navigator.connection && navigator.connection.saveData);
    let isHeroVisible = true;
    let isExpandedState = window.scrollY <= EXPANDED_THRESHOLD_PX;
    let userPaused = false;
    let mediaFailed = false;
    let isPointerOnControls = false;
    let lastScrollY = window.scrollY;
    let rafId = 0;
    let idleTimerId = 0;

    const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

    const syncNavbarHeight = () => {
        if (!navbar) return;
        hero.style.setProperty('--hero-nav-height', `${navbar.offsetHeight}px`);
    };

    const isNavbarMenuOpen = () =>
        Boolean(navbar?.querySelector('[aria-expanded="true"]'));

    const isFocusInHeroOrNav = () => {
        const active = document.activeElement;
        if (!active || active === document.body) return false;
        return Boolean(navbar?.contains(active) || hero.contains(active));
    };

    const setImmersiveMode = (active) => {
        if (active && reducedMotionQuery.matches) return;
        root.classList.toggle('is-hero-immersive', active);
    };

    const clearIdleTimer = () => {
        if (idleTimerId) {
            window.clearTimeout(idleTimerId);
            idleTimerId = 0;
        }
    };

    const isSplashActive = () =>
        Boolean(
            splash &&
            !root.classList.contains('splash-seen') &&
            !splash.classList.contains('is-done') &&
            getComputedStyle(splash).display !== 'none'
        );

    const scheduleImmersiveIdle = (delayMs = SCROLL_IDLE_MS) => {
        clearIdleTimer();

        if (
            reducedMotionQuery.matches ||
            document.hidden ||
            window.scrollY > IMMERSIVE_TOP_THRESHOLD_PX ||
            isPointerOnControls ||
            isNavbarMenuOpen() ||
            isFocusInHeroOrNav() ||
            isSplashActive()
        ) {
            return;
        }

        idleTimerId = window.setTimeout(() => {
            idleTimerId = 0;
            if (
                !reducedMotionQuery.matches &&
                !document.hidden &&
                window.scrollY <= IMMERSIVE_TOP_THRESHOLD_PX &&
                !isPointerOnControls &&
                !isNavbarMenuOpen() &&
                !isFocusInHeroOrNav() &&
                !isSplashActive()
            ) {
                setImmersiveMode(true);
            }
        }, delayMs);
    };

    const updateFallbackProgress = () => {
        if (supportsScrollTimeline || reducedMotionQuery.matches) {
            hero.removeAttribute('data-hero-fallback');
            hero.style.removeProperty('--hero-progress');
            return;
        }

        hero.setAttribute('data-hero-fallback', '');
        const raw = Math.min(
            1,
            Math.max(0, (window.scrollY - SCROLL_DEADZONE_PX) / SCROLL_RANGE_PX)
        );
        hero.style.setProperty('--hero-progress', easeOutCubic(raw).toFixed(4));
    };

    const updateToggleUI = (isPlaying) => {
        if (!toggleButton || !toggleLabel) return;
        toggleLabel.textContent = isPlaying ? 'Pause video' : 'Play video';
        pauseIcon?.classList.toggle('hidden', !isPlaying);
        playIcon?.classList.toggle('hidden', isPlaying);
    };

    const syncVideoPlayback = () => {
        if (!video || mediaFailed) return;

        const canAutoPlay =
            isHeroVisible &&
            isExpandedState &&
            !userPaused &&
            !document.hidden &&
            !reducedMotionQuery.matches &&
            !saveData;

        if (canAutoPlay) {
            if (video.paused) {
                const playPromise = video.play();
                if (playPromise && typeof playPromise.then === 'function') {
                    playPromise
                        .then(() => updateToggleUI(true))
                        .catch(() => updateToggleUI(false));
                } else {
                    updateToggleUI(true);
                }
            } else {
                updateToggleUI(true);
            }
        } else {
            if (!video.paused) {
                video.pause();
            }
            updateToggleUI(false);
        }
    };

    const handleScroll = () => {
        const currentY = window.scrollY;
        const scrollingDown = currentY > lastScrollY + 1;
        lastScrollY = currentY;

        // Immediately restore layout as soon as the visitor scrolls downward or leaves top.
        if (scrollingDown || currentY > IMMERSIVE_TOP_THRESHOLD_PX) {
            setImmersiveMode(false);
        }

        clearIdleTimer();

        if (!rafId) {
            rafId = window.requestAnimationFrame(() => {
                rafId = 0;
                updateFallbackProgress();

                const nextExpanded = window.scrollY <= EXPANDED_THRESHOLD_PX;
                if (nextExpanded !== isExpandedState) {
                    isExpandedState = nextExpanded;
                    syncVideoPlayback();
                }
            });
        }

        if (currentY <= IMMERSIVE_TOP_THRESHOLD_PX) {
            scheduleImmersiveIdle(SCROLL_IDLE_MS);
        }
    };

    if (video) {
        const handleMediaFailure = () => {
            mediaFailed = true;
            video.classList.add('is-hidden');
            toggleButton?.classList.add('hidden');
        };

        video.addEventListener('error', handleMediaFailure);

        const sources = [...video.querySelectorAll('source')];
        if (sources.length > 0) {
            sources[sources.length - 1].addEventListener('error', handleMediaFailure);
        }

        video.addEventListener('play', () => updateToggleUI(true));
        video.addEventListener('pause', () => updateToggleUI(false));

        toggleButton?.addEventListener('click', () => {
            if (mediaFailed) return;
            if (video.paused) {
                userPaused = false;
                video.play()
                    .then(() => updateToggleUI(true))
                    .catch(() => updateToggleUI(false));
            } else {
                userPaused = true;
                video.pause();
                updateToggleUI(false);
            }
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    isHeroVisible = entries[0]?.isIntersecting ?? true;
                    syncVideoPlayback();
                },
                { threshold: 0.15 }
            );
            observer.observe(hero);
        }

        syncVideoPlayback();
    }

    // Track control hover/focus so UI never disappears under the visitor's cursor or keyboard focus.
    const interactiveRegions = [navbar, ...(heroContent ? heroContent.querySelectorAll('a, button') : []), toggleButton].filter(Boolean);
    interactiveRegions.forEach((el) => {
        el.addEventListener('mouseenter', () => {
            isPointerOnControls = true;
            clearIdleTimer();
        });
        el.addEventListener('mouseleave', () => {
            isPointerOnControls = false;
            scheduleImmersiveIdle(SCROLL_IDLE_MS);
        });
    });

    document.addEventListener('focusin', () => {
        if (isFocusInHeroOrNav()) {
            setImmersiveMode(false);
            clearIdleTimer();
        }
    });

    document.addEventListener('focusout', () => {
        window.requestAnimationFrame(() => {
            if (!isFocusInHeroOrNav() && window.scrollY <= IMMERSIVE_TOP_THRESHOLD_PX) {
                scheduleImmersiveIdle(SCROLL_IDLE_MS);
            }
        });
    });

    // Exit immersive mode on downward wheel intent, Escape key, or tap/click on the hero stage.
    window.addEventListener(
        'wheel',
        (event) => {
            if (event.deltaY > 0 && root.classList.contains('is-hero-immersive')) {
                setImmersiveMode(false);
                clearIdleTimer();
            }
        },
        { passive: true }
    );

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && root.classList.contains('is-hero-immersive')) {
            setImmersiveMode(false);
            clearIdleTimer();
        }
    });

    hero.addEventListener('click', (event) => {
        if (root.classList.contains('is-hero-immersive') && !event.target.closest('a, button')) {
            setImmersiveMode(false);
            scheduleImmersiveIdle(INITIAL_IDLE_MS);
        }
    });

    // If splash screen is active on first load, wait until it finishes before starting initial idle timer.
    if (splash && isSplashActive()) {
        const onSplashDone = () => scheduleImmersiveIdle(INITIAL_IDLE_MS);
        splash.addEventListener('animationend', (event) => {
            if (event.target === splash) onSplashDone();
        });
        splash.addEventListener('click', onSplashDone, { once: true });
        document.addEventListener('keydown', onSplashDone, { once: true });
    } else {
        scheduleImmersiveIdle(INITIAL_IDLE_MS);
    }

    syncNavbarHeight();
    if (navbar && 'ResizeObserver' in window) {
        new ResizeObserver(syncNavbarHeight).observe(navbar);
    } else {
        window.addEventListener('resize', syncNavbarHeight, { passive: true });
    }

    updateFallbackProgress();
    window.addEventListener('scroll', handleScroll, { passive: true });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            clearIdleTimer();
        } else {
            scheduleImmersiveIdle(SCROLL_IDLE_MS);
        }
        syncVideoPlayback();
    });

    reducedMotionQuery.addEventListener('change', () => {
        if (reducedMotionQuery.matches) {
            setImmersiveMode(false);
            clearIdleTimer();
        } else {
            scheduleImmersiveIdle(SCROLL_IDLE_MS);
        }
        updateFallbackProgress();
        syncVideoPlayback();
    });
}
