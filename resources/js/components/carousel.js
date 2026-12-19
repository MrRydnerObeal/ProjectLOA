const carousels = [...document.querySelectorAll('[data-carousel]')];

if (carousels.length > 0) {
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const supportsSiblingCount =
        typeof CSS !== 'undefined' && CSS.supports('order: sibling-count()');
    const supportsScrollEnd = 'onscrollend' in window;

    const initCarousel = (carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        if (!track) return;

        const slides = [...track.children];
        const slideCount = slides.length;
        if (slideCount === 0) return;

        const canLoop = track.dataset.loop === 'true' && slideCount >= 3;
        const intervalMs = Number(carousel.dataset.interval) || 4500;
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        const markersNav = carousel.querySelector('[data-carousel-markers]');
        const statusEl = carousel.querySelector('[data-carousel-status]');
        const autoplayBtn = carousel.querySelector('[data-carousel-autoplay-toggle]');
        const autoplayLabel = carousel.querySelector('[data-carousel-autoplay-label]');
        const pauseIcon = carousel.querySelector('[data-carousel-pause-icon]');
        const playIcon = carousel.querySelector('[data-carousel-play-icon]');

        if (canLoop && !supportsSiblingCount) {
            track.style.setProperty('--children-count', String(slideCount));
        }

        // Build pagination markers from slide data-marker-name attributes.
        const markers = [];
        if (markersNav && slideCount > 1) {
            slides.forEach((slide, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className =
                    'carousel-marker-btn inline-flex min-h-7 min-w-7 cursor-pointer touch-manipulation items-center justify-center rounded-full p-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-700';
                btn.setAttribute('aria-label', slide.dataset.markerName || `Go to slide ${index + 1}`);
                btn.dataset.slideIndex = String(index);

                const dot = document.createElement('span');
                dot.className = 'carousel-marker-dot block';
                dot.setAttribute('aria-hidden', 'true');
                btn.appendChild(dot);

                markersNav.appendChild(btn);
                markers.push(btn);
            });
        }

        let currentIndex = 0;
        let settledIndex = 0;
        let pendingTargetIndex = null;
        let ignoreSettleAtLeft = null;
        let isMarkerTrip = false;
        let queuedStep = 0;
        let rafScrollId = 0;
        let settleDebounceId = 0;
        let autoplayTimerId = 0;
        let isCarouselVisible = true;
        let isHovering = false;
        let isFocusWithin = false;
        let userPaused = false;

        const getOrderedSlides = () =>
            slides
                .map((el, domIndex) => ({
                    el,
                    domIndex,
                    order: Number(getComputedStyle(el).order) || 0,
                }))
                .sort((a, b) => (a.order !== b.order ? a.order - b.order : a.domIndex - b.domIndex));

        const getNearestSlideIndex = () => {
            const trackCenter = track.scrollLeft + track.clientWidth / 2;
            let bestIndex = 0;
            let bestDistance = Infinity;

            slides.forEach((slide, index) => {
                const slideCenter = slide.offsetLeft + slide.offsetWidth / 2;
                const dist = Math.abs(slideCenter - trackCenter);
                if (dist < bestDistance) {
                    bestDistance = dist;
                    bestIndex = index;
                }
            });

            return bestIndex;
        };

        const updateMarkers = (activeIndex) => {
            markers.forEach((btn, idx) => {
                if (idx === activeIndex) {
                    btn.setAttribute('aria-current', 'true');
                } else {
                    btn.removeAttribute('aria-current');
                }
            });
        };

        const updateEdgeButtons = (activeIndex) => {
            if (canLoop || slideCount <= 1) return;
            const atStart = activeIndex <= 0;
            const atEnd = activeIndex >= slideCount - 1;

            if (prevBtn) {
                const hadFocus = document.activeElement === prevBtn;
                prevBtn.disabled = atStart;
                if (atStart && hadFocus) nextBtn?.focus();
            }
            if (nextBtn) {
                const hadFocus = document.activeElement === nextBtn;
                nextBtn.disabled = atEnd;
                if (atEnd && hadFocus) prevBtn?.focus();
            }
        };

        const announceSlide = (index) => {
            if (!statusEl) return;
            statusEl.textContent = `Slide ${index + 1} of ${slideCount}`;
        };

        const applyParking = (targetIndex, { skipOverflowLock = false } = {}) => {
            if (!canLoop) return;
            const prevCurrent = track.style.getPropertyValue('--current');
            const nextCurrent = String(targetIndex);
            if (prevCurrent === nextCurrent) return;

            const anchorSlide = slides[targetIndex];
            const beforeLeft = anchorSlide.offsetLeft;
            const prevSnap = track.style.scrollSnapType;
            const prevBehavior = track.style.scrollBehavior;

            track.style.scrollSnapType = 'none';
            track.style.scrollBehavior = 'auto';
            if (!skipOverflowLock) {
                track.style.overflowX = 'hidden';
            }

            track.style.setProperty('--current', nextCurrent);
            const delta = anchorSlide.offsetLeft - beforeLeft;
            if (delta !== 0) {
                track.scrollLeft += delta;
            }

            track.style.scrollSnapType = prevSnap;
            track.style.scrollBehavior = prevBehavior;

            if (!skipOverflowLock) {
                window.requestAnimationFrame(() => {
                    window.requestAnimationFrame(() => {
                        track.style.removeProperty('overflow-x');
                    });
                });
            }
        };

        const scrollToSlideElement = (slideEl, targetIndex) => {
            const targetLeft =
                slideEl.offsetLeft - (track.clientWidth - slideEl.offsetWidth) / 2;
            const delta = targetLeft - track.scrollLeft;

            if (Math.abs(delta) < 1) {
                pendingTargetIndex = null;
                return;
            }

            ignoreSettleAtLeft = Math.round(track.scrollLeft);
            pendingTargetIndex = targetIndex;
            updateMarkers(targetIndex);

            track.scrollBy({
                left: delta,
                behavior: reducedMotionQuery.matches ? 'auto' : 'smooth',
            });
        };

        const navigateBy = (step) => {
            if (slideCount <= 1) return;

            if (isMarkerTrip) {
                queuedStep += step;
                return;
            }

            const baseIndex = pendingTargetIndex ?? getNearestSlideIndex();
            const ordered = getOrderedSlides();
            const visualPos = ordered.findIndex((item) => item.domIndex === baseIndex);
            if (visualPos === -1) return;

            let nextVisualPos = visualPos + step;
            if (nextVisualPos < 0 || nextVisualPos >= ordered.length) {
                if (!canLoop) return;
                nextVisualPos = (nextVisualPos + ordered.length) % ordered.length;
            }

            const target = ordered[nextVisualPos];
            scrollToSlideElement(target.el, target.domIndex);
        };

        const navigateToMarker = (targetIndex) => {
            if (targetIndex === currentIndex && pendingTargetIndex === null) return;

            if (canLoop) {
                isMarkerTrip = true;
                const anchorSlide = slides[getNearestSlideIndex()];
                const beforeLeft = anchorSlide.offsetLeft;
                const prevSnap = track.style.scrollSnapType;
                const prevBehavior = track.style.scrollBehavior;

                track.style.scrollSnapType = 'none';
                track.style.scrollBehavior = 'auto';
                track.style.removeProperty('--current');

                const delta = anchorSlide.offsetLeft - beforeLeft;
                if (delta !== 0) {
                    track.scrollLeft += delta;
                }

                track.style.scrollSnapType = prevSnap;
                track.style.scrollBehavior = prevBehavior;
            }

            scrollToSlideElement(slides[targetIndex], targetIndex);
        };

        const handleSettle = () => {
            if (
                ignoreSettleAtLeft !== null &&
                Math.round(track.scrollLeft) === ignoreSettleAtLeft
            ) {
                return;
            }
            ignoreSettleAtLeft = null;

            const nearest = getNearestSlideIndex();
            if (pendingTargetIndex !== null && nearest !== pendingTargetIndex) {
                // Another scroll may still be settling toward pendingTargetIndex; sync to actual position if stopped.
                pendingTargetIndex = null;
            } else {
                pendingTargetIndex = null;
            }

            currentIndex = nearest;
            updateMarkers(currentIndex);
            updateEdgeButtons(currentIndex);

            const wasMarkerTrip = isMarkerTrip;
            isMarkerTrip = false;
            applyParking(currentIndex, { skipOverflowLock: wasMarkerTrip && queuedStep !== 0 });

            if (currentIndex !== settledIndex) {
                settledIndex = currentIndex;
                announceSlide(currentIndex);
            }

            if (queuedStep !== 0) {
                const stepToReplay = queuedStep;
                queuedStep = 0;
                window.requestAnimationFrame(() => navigateBy(stepToReplay));
            }
        };

        const updateAutoplayUI = (running) => {
            if (!autoplayBtn || !autoplayLabel) return;
            autoplayLabel.textContent = running ? 'Pause slideshow' : 'Play slideshow';
            pauseIcon?.classList.toggle('hidden', !running);
            playIcon?.classList.toggle('hidden', running);
        };

        const stopAutoplay = () => {
            if (autoplayTimerId) {
                window.clearInterval(autoplayTimerId);
                autoplayTimerId = 0;
            }
        };

        const startAutoplay = () => {
            stopAutoplay();
            const canAutoAdvance =
                slideCount > 1 &&
                isCarouselVisible &&
                !userPaused &&
                !isHovering &&
                !isFocusWithin &&
                !document.hidden &&
                !reducedMotionQuery.matches;

            updateAutoplayUI(!userPaused && !reducedMotionQuery.matches);

            if (!canAutoAdvance) return;

            autoplayTimerId = window.setInterval(() => {
                navigateBy(1);
            }, intervalMs);
        };

        prevBtn?.addEventListener('click', () => {
            navigateBy(-1);
            startAutoplay();
        });

        nextBtn?.addEventListener('click', () => {
            navigateBy(1);
            startAutoplay();
        });

        markers.forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.dataset.slideIndex);
                navigateToMarker(idx);
                startAutoplay();
            });
        });

        autoplayBtn?.addEventListener('click', () => {
            userPaused = !userPaused;
            startAutoplay();
        });

        track.addEventListener(
            'scroll',
            () => {
                if (!rafScrollId && pendingTargetIndex === null) {
                    rafScrollId = window.requestAnimationFrame(() => {
                        rafScrollId = 0;
                        const nearest = getNearestSlideIndex();
                        if (nearest !== currentIndex) {
                            currentIndex = nearest;
                            updateMarkers(currentIndex);
                        }
                    });
                }

                if (!supportsScrollEnd) {
                    window.clearTimeout(settleDebounceId);
                    settleDebounceId = window.setTimeout(handleSettle, 140);
                }
            },
            { passive: true }
        );

        if (supportsScrollEnd) {
            track.addEventListener('scrollend', handleSettle);
        }

        carousel.addEventListener('mouseenter', () => {
            isHovering = true;
            stopAutoplay();
        });
        carousel.addEventListener('mouseleave', () => {
            isHovering = false;
            startAutoplay();
        });

        carousel.addEventListener('focusin', () => {
            isFocusWithin = true;
            stopAutoplay();
        });
        carousel.addEventListener('focusout', () => {
            window.requestAnimationFrame(() => {
                if (!carousel.contains(document.activeElement)) {
                    isFocusWithin = false;
                    startAutoplay();
                }
            });
        });

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(
                (entries) => {
                    isCarouselVisible = entries[0]?.isIntersecting ?? true;
                    startAutoplay();
                },
                { threshold: 0.25 }
            ).observe(carousel);
        }

        document.addEventListener('visibilitychange', startAutoplay);
        reducedMotionQuery.addEventListener('change', startAutoplay);

        // Initial silent sync (keep status region empty on page load; park neighbor without moving off slide 1).
        if (canLoop) {
            applyParking(0, { skipOverflowLock: true });
        }
        updateMarkers(0);
        updateEdgeButtons(0);
        startAutoplay();
    };

    carousels.forEach(initCarousel);
}
