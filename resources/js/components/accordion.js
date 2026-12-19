/*
 * Accordion: [data-accordion] holds [data-accordion-item]s, each with a
 * [data-accordion-trigger] button and a [data-accordion-panel].
 * An open item carries the data-open attribute; the markup styles itself from it
 * (gold bar, chevron, panel height), so this script only flips state.
 *
 * Keyboard: Enter/Space toggle (native button), Up/Down move between headers,
 * Home/End jump to the first/last header.
 */
document.querySelectorAll('[data-accordion]').forEach((accordion) => {
    const items = [...accordion.querySelectorAll('[data-accordion-item]')];
    const triggers = items.map((item) => item.querySelector('[data-accordion-trigger]'));

    const setOpen = (item, open) => {
        item.toggleAttribute('data-open', open);
        item.querySelector('[data-accordion-trigger]').setAttribute('aria-expanded', String(open));
        // inert keeps links in a closed panel out of the tab order.
        item.querySelector('[data-accordion-panel]').inert = !open;
    };

    items.forEach((item) => {
        const trigger = item.querySelector('[data-accordion-trigger]');
        setOpen(item, item.hasAttribute('data-open'));
        trigger.addEventListener('click', () => {
            const open = !item.hasAttribute('data-open');
            if (open && accordion.hasAttribute('data-exclusive')) {
                items.forEach((otherItem) => {
                    if (otherItem !== item) setOpen(otherItem, false);
                });
            }
            setOpen(item, open);
        });
    });

    accordion.addEventListener('keydown', (event) => {
        const index = triggers.indexOf(document.activeElement);
        if (index === -1) return;

        const last = triggers.length - 1;
        const next = {
            ArrowDown: index === last ? 0 : index + 1,
            ArrowUp: index === 0 ? last : index - 1,
            Home: 0,
            End: last,
        }[event.key];

        if (next === undefined) return;
        event.preventDefault();
        triggers[next].focus();
    });
});
