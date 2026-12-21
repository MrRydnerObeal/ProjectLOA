/**
 * Section links of the college items (Arts and Sciences, Accountancy) in the navbar's Academics panel
 * (markup: views/components/cas-submenu.blade.php). Opening and closing the panel itself stays in navbar.js.
 * Only one college's links are open at a time.
 */
const submenus = [];

document.querySelectorAll('[data-cas-item]').forEach((item) => {
    const navbar = item.closest('[data-navbar]');
    const panel = item.closest('[data-dropdown-menu]');
    const link = item.querySelector('a');
    const toggle = item.querySelector('[data-cas-toggle]');
    const list = item.querySelector('[data-cas-list]');
    const desktop = window.matchMedia('(min-width: 80rem)');
    let timer;
    let hoverOpenedAt = -Infinity;

    // The header is sticky, so on a phone a menu longer than the screen cannot be reached by scrolling the page:
    // the open Academics list then scrolls inside the space that is left.
    const fitPanel = () => {
        panel.style.maxHeight = panel.style.overflowY = '';
        if (desktop.matches || panel.classList.contains('hidden')) return;
        const { top, bottom } = panel.getBoundingClientRect();
        if (bottom <= window.innerHeight) return;
        panel.style.maxHeight = `max(8rem, calc(100dvh - ${Math.round(top)}px - 0.75rem))`;
        panel.style.overflowY = 'auto';
    };

    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';
    const anotherIsOpen = () => submenus.some((other) => other.item !== item && other.isOpen());

    // reveal: on small screens, scroll the list so the expanded item is at the top.
    const setOpen = (open, reveal = true) => {
        clearTimeout(timer);
        timer = undefined;
        if (open === isOpen()) return;
        if (open) submenus.forEach((other) => other.item !== item && other.setOpen(false));
        toggle.setAttribute('aria-expanded', String(open));
        list.classList.toggle('hidden', !open);
        panel.toggleAttribute('data-cas-open', open);
        const scrolled = panel.scrollTop;
        fitPanel();
        panel.scrollTop = open && reveal && !desktop.matches
            ? scrolled + item.getBoundingClientRect().top - panel.getBoundingClientRect().top
            : scrolled;
    };

    const setOpenSoon = (open, delay) => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            timer = undefined;
            if (open && !isOpen()) hoverOpenedAt = performance.now();
            setOpen(open, false);
        }, delay);
    };

    const cancel = () => {
        clearTimeout(timer);
        timer = undefined;
    };

    submenus.push({ item, isOpen, setOpen });

    // Mouse: resting on the item opens the links; passing over it does not. While another college's links are open,
    // the pointermove handler below decides when to switch (on small screens the arrow does, so nothing jumps).
    item.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse' && !isOpen() && !anotherIsOpen()) setOpenSoon(true, 80);
    });
    item.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse' && !isOpen()) cancel();
    });

    // Once open, the middle column closes only when the mouse settles on another college. Crossing the colleges below
    // on the way to a link does not count, and the columns never move while the mouse is in the other two.
    // Below 1280px the links sit inside the list and stay until the arrow or the menu closes them, so nothing jumps.
    panel.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse' || !desktop.matches || !isOpen()) return;
        const college = [...item.parentElement.children].find((child) => child.contains(event.target));
        if (!college || college === item) {
            cancel();
            return;
        }
        const headingToLinks = event.movementX < 0 && event.clientY <= list.getBoundingClientRect().bottom;
        if (!headingToLinks && timer) return;
        clearTimeout(timer);
        timer = setTimeout(() => {
            timer = undefined;
            // Settled on another college: show its links if it has any, otherwise just close these.
            const next = submenus.find((other) => other.item !== item && other.item.matches(':hover'));
            next ? next.setOpen(true, false) : setOpen(false);
        }, 350);
    });

    // A mouse click on the arrow comes right after hovering has opened the links, so that click must not close them.
    toggle.addEventListener('click', (event) => {
        const keepOpen = event.pointerType === 'mouse' && (desktop.matches || performance.now() - hoverOpenedAt < 600);
        setOpen(keepOpen || !isOpen());
    });

    // Keyboard: opens when focus arrives from outside the item, closes when focus leaves it.
    item.addEventListener('focusin', (event) => {
        if (desktop.matches && !item.contains(event.relatedTarget) && event.target.matches(':focus-visible')) setOpen(true);
    });
    item.addEventListener('focusout', (event) => {
        if (desktop.matches && event.relatedTarget && !item.contains(event.relatedTarget)) setOpen(false);
    });

    // The first Esc closes the links only; the next one reaches the navbar's own handler.
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !isOpen()) return;
        event.stopPropagation();
        if (list.contains(document.activeElement)) link.focus();
        setOpen(false);
    }, true);

    // On the college page itself a link only scrolls, so close the menus (through their own buttons) to show the section.
    list.addEventListener('click', (event) => {
        const target = event.target.closest('a');
        if (!target || target.pathname !== window.location.pathname || event.ctrlKey || event.metaKey || event.shiftKey) return;
        setOpen(false);
        panel.closest('[data-dropdown]').querySelector('[data-dropdown-toggle][aria-expanded="true"]')?.click();
        navbar.querySelector('[data-menu-toggle][aria-expanded="true"]')?.click();
    });

    // Start closed again whenever the Academics panel closes or the layout switches.
    new MutationObserver(() => {
        if (panel.classList.contains('hidden')) setOpen(false);
        fitPanel();
    }).observe(panel, { attributes: true, attributeFilter: ['class'] });
    desktop.addEventListener('change', () => {
        setOpen(false);
        fitPanel();
    });
});
