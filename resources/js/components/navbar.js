const navbar = document.querySelector('[data-navbar]');

if (navbar) {
    const menuToggle = navbar.querySelector('[data-menu-toggle]');
    const menu = navbar.querySelector('[data-menu]');
    const dropdowns = [...navbar.querySelectorAll('[data-dropdown]')];

    const setDropdown = (dropdown, open) => {
        dropdown.querySelector('[data-dropdown-toggle]').setAttribute('aria-expanded', String(open));
        dropdown.querySelector('[data-dropdown-menu]').classList.toggle('hidden', !open);
    };

    const isOpen = (dropdown) =>
        dropdown.querySelector('[data-dropdown-toggle]').getAttribute('aria-expanded') === 'true';

    const closeAll = () => dropdowns.forEach((dropdown) => setDropdown(dropdown, false));

    menuToggle.addEventListener('click', () => {
        const open = menuToggle.getAttribute('aria-expanded') !== 'true';
        menuToggle.setAttribute('aria-expanded', String(open));
        menu.classList.toggle('hidden', !open);
        menu.classList.toggle('flex', open);
    });

    dropdowns.forEach((dropdown) => {
        dropdown.querySelector('[data-dropdown-toggle]').addEventListener('click', () => {
            const open = !isOpen(dropdown);
            closeAll();
            setDropdown(dropdown, open);
        });
    });

    document.addEventListener('click', (event) => {
        if (!navbar.contains(event.target)) closeAll();
    });

    navbar.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !navbar.contains(event.relatedTarget)) closeAll();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const opened = dropdowns.find(isOpen);
        if (!opened) return;
        closeAll();
        opened.querySelector('[data-dropdown-toggle]').focus();
    });
}
