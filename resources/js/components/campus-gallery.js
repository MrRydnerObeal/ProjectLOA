const galleryRoot = document.querySelector('[data-campus-gallery]');

if (galleryRoot) {
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const filterButtons = [...galleryRoot.querySelectorAll('[data-gallery-filter]')];
    const grid = galleryRoot.querySelector('[data-gallery-grid]');
    const items = [...galleryRoot.querySelectorAll('[data-gallery-item]')];
    const statusEl = galleryRoot.querySelector('[data-gallery-status]');

    const lightbox = galleryRoot.querySelector('[data-gallery-lightbox]');
    const lightboxImg = lightbox?.querySelector('[data-lightbox-img]');
    const lightboxPlaceholder = lightbox?.querySelector('[data-lightbox-placeholder]');
    const lightboxPlaceholderLabel = lightbox?.querySelector('[data-lightbox-placeholder-label]');
    const lightboxCategory = lightbox?.querySelector('[data-lightbox-category]');
    const lightboxCaption = lightbox?.querySelector('[data-lightbox-caption]');
    const lightboxCounter = lightbox?.querySelector('[data-lightbox-counter]');
    const lightboxClose = lightbox?.querySelector('[data-lightbox-close]');
    const lightboxPrev = lightbox?.querySelector('[data-lightbox-prev]');
    const lightboxNext = lightbox?.querySelector('[data-lightbox-next]');

    let activeCategory = 'All';
    let currentLightboxIndex = 0;

    // Top-layer discrete display probe (per Modern Web Guidance for Firefox/Safari exit transitions)
    let supportsDisplayTransition;
    const canTransitionDisplay = () => {
        if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
        if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
            return false;
        }
        const probe = document.createElement('div');
        probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
        document.body.appendChild(probe);
        getComputedStyle(probe).display;
        probe.style.display = 'none';
        supportsDisplayTransition = getComputedStyle(probe).display === 'block';
        probe.remove();
        return supportsDisplayTransition;
    };

    const supportsTopLayerExit = () =>
        Boolean(window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay());

    const closeTopLayer = async (dialog) => {
        if (!dialog || !dialog.open) return;

        if (!supportsTopLayerExit() && !reducedMotionQuery.matches) {
            dialog.setAttribute('data-closing', '');
            const animations = dialog.getAnimations({ subtree: true });
            if (animations.length > 0) {
                await Promise.race([
                    Promise.allSettled(animations.map((a) => a.finished)),
                    new Promise((resolve) => window.setTimeout(resolve, 400)),
                ]);
            }
            if (!dialog.hasAttribute('data-closing')) return;
            dialog.removeAttribute('data-closing');
        }

        dialog.close();
    };

    const getVisibleItems = () => items.filter((item) => !item.hidden);

    const applyFilter = (category) => {
        if (category === activeCategory) return;
        activeCategory = category;

        filterButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', String(btn.dataset.galleryFilter === category));
        });

        const updateDOM = () => {
            if (grid) {
                if (category === 'All') {
                    grid.removeAttribute('data-filtered');
                } else {
                    grid.setAttribute('data-filtered', 'true');
                }
            }

            let shownCount = 0;
            items.forEach((item) => {
                const matches = category === 'All' || item.dataset.category === category;
                item.hidden = !matches;
                if (matches) {
                    shownCount += 1;
                    if (!reducedMotionQuery.matches && !document.startViewTransition) {
                        item.classList.add('is-entering');
                        window.requestAnimationFrame(() => {
                            window.requestAnimationFrame(() => {
                                item.classList.remove('is-entering');
                            });
                        });
                    }
                }
            });

            if (statusEl) {
                const label = category === 'All' ? 'all categories' : category;
                statusEl.textContent = `Showing ${shownCount} ${shownCount === 1 ? 'photograph' : 'photographs'} in ${label}.`;
            }
        };

        if (typeof document.startViewTransition === 'function' && !reducedMotionQuery.matches) {
            document.startViewTransition(updateDOM);
        } else {
            updateDOM();
        }
    };

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            applyFilter(btn.dataset.galleryFilter || 'All');
        });
    });

    const renderLightboxItem = (visibleList, index) => {
        const item = visibleList[index];
        if (!item || !lightbox) return;

        currentLightboxIndex = index;
        const src = item.dataset.src;
        const alt = item.dataset.alt || item.dataset.caption || '';
        const label = item.dataset.label || '';
        const category = item.dataset.category || '';
        const caption = item.dataset.caption || '';

        if (src && lightboxImg && lightboxPlaceholder) {
            lightboxImg.src = src;
            lightboxImg.alt = alt;
            lightboxImg.classList.remove('hidden');
            lightboxPlaceholder.classList.add('hidden');
        } else if (lightboxImg && lightboxPlaceholder && lightboxPlaceholderLabel) {
            lightboxImg.src = '';
            lightboxImg.alt = '';
            lightboxImg.classList.add('hidden');
            lightboxPlaceholder.classList.remove('hidden');
            lightboxPlaceholder.setAttribute('aria-label', alt || label);
            lightboxPlaceholderLabel.textContent = label;
        }

        if (lightboxCategory) lightboxCategory.textContent = category;
        if (lightboxCaption) lightboxCaption.textContent = caption;
        if (lightboxCounter) lightboxCounter.textContent = `${index + 1} of ${visibleList.length}`;

        const showNav = visibleList.length > 1;
        lightboxPrev?.classList.toggle('hidden', !showNav);
        lightboxNext?.classList.toggle('hidden', !showNav);
    };

    const openLightboxForItem = (item) => {
        if (!lightbox) return;
        const visibleList = getVisibleItems();
        const index = visibleList.indexOf(item);
        if (index === -1) return;

        lightbox.removeAttribute('data-closing');
        renderLightboxItem(visibleList, index);
        if (!lightbox.open) {
            lightbox.showModal();
        }
    };

    const stepLightbox = (delta) => {
        const visibleList = getVisibleItems();
        if (visibleList.length <= 1) return;
        const nextIndex = (currentLightboxIndex + delta + visibleList.length) % visibleList.length;
        renderLightboxItem(visibleList, nextIndex);
    };

    items.forEach((item) => {
        const trigger = item.querySelector('[data-gallery-trigger]');
        trigger?.addEventListener('click', () => openLightboxForItem(item));
    });

    lightboxPrev?.addEventListener('click', () => stepLightbox(-1));
    lightboxNext?.addEventListener('click', () => stepLightbox(1));
    lightboxClose?.addEventListener('click', () => closeTopLayer(lightbox));

    if (lightbox) {
        // Backdrop click fallback for browsers without native closedby="any"
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeTopLayer(lightbox);
            }
        });

        lightbox.addEventListener('cancel', (event) => {
            event.preventDefault();
            closeTopLayer(lightbox);
        });

        lightbox.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                stepLightbox(-1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                stepLightbox(1);
            }
        });
    }
}
