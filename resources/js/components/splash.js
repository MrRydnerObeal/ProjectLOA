const splash = document.querySelector('[data-splash]');

if (splash) {
    try {
        sessionStorage.setItem('loa-splash-seen', '1');
    } catch (e) {
        // Storage blocked: the splash just shows again next time.
    }

    const hide = () => splash.classList.add('is-done');

    splash.addEventListener('animationend', (event) => {
        if (event.target === splash) hide();
    });
    splash.addEventListener('click', hide);
    document.addEventListener('keydown', hide, { once: true });
}
