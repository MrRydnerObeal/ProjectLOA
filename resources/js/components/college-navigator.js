/**
 * Academics > Colleges Directory: switches the college on show without reloading the page.
 * The server already renders the college named in ?college=slug, so links, Back/Forward and refresh all agree.
 */
const root = document.querySelector('[data-college-navigator]');

if (root) {
    const links = [...root.querySelectorAll('[data-college-link]')];
    const panels = [...root.querySelectorAll('[data-college-panel]')];
    const select = root.querySelector('[data-college-select]');
    const status = root.querySelector('[data-college-status]');
    const container = root.querySelector('[data-college-panels]');

    const show = (slug) => {
        panels.forEach((panel) => { panel.hidden = panel.dataset.collegePanel !== slug; });
        links.forEach((link) => {
            if (link.dataset.collegeLink === slug) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
        select.value = slug;
    };

    const choose = (slug) => {
        show(slug);
        status.textContent = panels.find((panel) => !panel.hidden).querySelector('h2').textContent;
        const url = new URL(window.location.href);
        url.searchParams.set('college', slug);
        url.hash = '';
        if (url.href !== window.location.href) window.history.pushState(null, '', url);
        // Further down a long college, go back up to the start of the new one.
        if (container.getBoundingClientRect().top < 0) container.scrollIntoView();
    };

    const fromUrl = () => {
        const slug = new URL(window.location.href).searchParams.get('college');
        return panels.some((panel) => panel.dataset.collegePanel === slug) ? slug : panels[0].dataset.collegePanel;
    };

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            choose(link.dataset.collegeLink);
        });
    });
    select.addEventListener('change', () => choose(select.value));
    window.addEventListener('popstate', () => show(fromUrl()));

    // Older links to this page point at a college by its anchor (#college-of-accountancy).
    const anchored = panels.find((panel) => panel.id === window.location.hash.slice(1));
    show(anchored ? anchored.dataset.collegePanel : fromUrl());
}
