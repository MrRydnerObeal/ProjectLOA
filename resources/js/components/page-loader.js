const loader = document.querySelector('#page-loader');

if (loader) {
    const hideLoader = () => {
        loader.classList.add('is-hidden');
        loader.setAttribute('aria-hidden', 'true');
    };

    const showLoader = () => {
        loader.classList.remove('is-hidden');
        loader.setAttribute('aria-hidden', 'false');
    };

    window.addEventListener('load', hideLoader, { once: true });
    if (document.readyState === 'complete') hideLoader();

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented
            || event.button !== 0
            || event.metaKey
            || event.ctrlKey
            || event.shiftKey
            || event.altKey
        ) return;

        const target = event.target;
        if (!(target instanceof Element)) return;

        const link = target.closest('a[href]');
        if (!link || link.hasAttribute('download')) return;
        if (link.target && link.target.toLowerCase() !== '_self') return;

        const destination = new URL(link.href);
        const current = new URL(window.location.href);
        if (destination.origin !== current.origin) return;
        if (
            destination.pathname === current.pathname
            && destination.search === current.search
        ) return;

        showLoader();
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) hideLoader();
    });
}
