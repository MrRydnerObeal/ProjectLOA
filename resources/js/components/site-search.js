// Site search (navbar). Markup: resources/views/components/site-search.blade.php. Entries: resources/data/search-index.php.
//
// How a result is chosen, so the same words always give the same list in the same order:
// - Every word typed must match the entry (small words such as "of" and "the" are ignored).
// - A word matches a whole word, or the start of one, in the title or the hidden search words.
//   Words under 3 letters ("it", "hr") must match a whole word, so they do not catch everything that starts with them.
// - The entry's location (e.g. the college name) can complete a match, but never make one on its own:
//   "business mission" finds the Business Administration MISSION section; "business" alone does not list every section.
// - Only when nothing matches exactly is one wrong, missing or extra letter forgiven (words of 4 letters or more).
// - Ties keep the index order, so results never shuffle between visits.

const dialog = document.querySelector('[data-site-search]');
const openers = [...document.querySelectorAll('[data-search-open]')];

if (dialog && openers.length) {
    const input = dialog.querySelector('[data-search-input]');
    const list = dialog.querySelector('[data-search-results]');
    const heading = dialog.querySelector('[data-search-heading]');
    const empty = dialog.querySelector('[data-search-empty]');
    const term = dialog.querySelector('[data-search-term]');
    const status = dialog.querySelector('[data-search-status]');
    const body = dialog.querySelector('[data-search-body]');
    const { entries, suggested } = JSON.parse(dialog.querySelector('[data-search-index]').textContent);

    const MAX_RESULTS = 12;
    const STOP_WORDS = new Set(['a', 'an', 'and', 'at', 'for', 'in', 'of', 'on', 'the', 'to', 'ng', 'sa']);

    // Lower case, no accents or apostrophes ("Registrar’s" -> "registrars"), "&" read as "and", other symbols as spaces.
    const normalize = (text) => text
        .normalize('NFKD').replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .replace(/['’‘`]/g, '')
        .replace(/&/g, ' and ')
        .replace(/[^a-z0-9]+/g, ' ')
        .trim();
    const words = (text) => normalize(text).split(' ').filter(Boolean);

    const index = entries.map((entry, order) => ({
        ...entry,
        order,
        titleNorm: normalize(entry.t),
        titleWords: words(entry.t),
        keyWords: words(entry.k || ''),
        groupWords: words(entry.g || ''),
    }));

    // Edit distance with swapped neighbours counted once, stopping early past the limit.
    const closeEnough = (a, b, limit) => {
        if (Math.abs(a.length - b.length) > limit) return false;
        let prev2 = null;
        let prev = Array.from({ length: b.length + 1 }, (_, j) => j);
        for (let i = 1; i <= a.length; i++) {
            const row = [i];
            let best = i;
            for (let j = 1; j <= b.length; j++) {
                const cost = a[i - 1] === b[j - 1] ? 0 : 1;
                let value = Math.min(prev[j] + 1, row[j - 1] + 1, prev[j - 1] + cost);
                if (prev2 && i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) value = Math.min(value, prev2[j - 2] + 1);
                row.push(value);
                best = Math.min(best, value);
            }
            if (best > limit) return false;
            prev2 = prev;
            prev = row;
        }
        return prev[b.length] <= limit;
    };

    // 3 whole word, 2 start of a word or plural of it ("colleges" -> "college"), 1 near miss (only when fuzzy), 0 none.
    const wordScore = (token, list, fuzzy) => {
        const singular = token.length > 3 && token.endsWith('s') ? token.slice(0, -1) : null;
        let best = 0;
        for (const word of list) {
            if (word === token) return 3;
            if ((token.length >= 3 && word.startsWith(token)) || word === singular) best = Math.max(best, 2);
            else if (fuzzy && best === 0 && token.length >= 4) {
                const limit = token.length >= 8 ? 2 : 1;
                // Compare with the whole word, or with its start while the word is still being typed.
                if (closeEnough(token, word, limit) || (word.length > token.length && closeEnough(token, word.slice(0, token.length), limit))) best = 1;
            }
        }
        return best;
    };

    const scoreEntry = (entry, tokens, query, fuzzy) => {
        let score = 0;
        let ownMatch = false;
        let titleHits = 0;
        let groupHit = false;
        for (const token of tokens) {
            const inTitle = wordScore(token, entry.titleWords, fuzzy);
            const inKeys = wordScore(token, entry.keyWords, fuzzy);
            const inGroup = wordScore(token, entry.groupWords, fuzzy);
            const best = Math.max(inTitle * 10, inKeys * 7, inGroup * 3);
            if (best === 0) return 0; // every word must match
            if (inTitle || inKeys) ownMatch = true;
            if (inTitle) titleHits++;
            if (inGroup) groupHit = true;
            score += best;
        }
        if (!ownMatch) return 0;
        // A college section ("VISION", "DIRECTORY") only counts as an exact hit once its college is named too;
        // otherwise "directory" would put ten college sections above the Colleges Directory page.
        if (entry.r !== 3 || groupHit) {
            if (entry.titleNorm === query) score += 200;
            else if (entry.titleNorm.startsWith(query)) score += 80;
        }
        if (titleHits === tokens.length) score += 40;
        return score - entry.r; // rank group only breaks ties
    };

    const search = (raw) => {
        const query = normalize(raw);
        const tokens = query.split(' ').filter((token) => token && !STOP_WORDS.has(token));
        if (!tokens.length) return { tokens, results: [] };
        const run = (fuzzy) => index
            .map((entry) => ({ entry, score: scoreEntry(entry, tokens, query, fuzzy) }))
            .filter((result) => result.score > 0)
            .sort((a, b) => b.score - a.score || a.entry.order - b.entry.order)
            .slice(0, MAX_RESULTS)
            .map((result) => result.entry);
        const exact = run(false);
        return { tokens, results: exact.length ? exact : run(true) };
    };

    // Title with the typed words marked (built from text nodes, so nothing typed is read as HTML).
    const highlighted = (title, tokens) => {
        const fragment = document.createDocumentFragment();
        const pattern = tokens.length
            ? new RegExp(`(^|[^a-z0-9])(${tokens.map((t) => t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')).join('|')})`, 'gi')
            : null;
        let last = 0;
        if (pattern) {
            for (const match of title.matchAll(pattern)) {
                const start = match.index + match[1].length;
                fragment.append(title.slice(last, start));
                const mark = document.createElement('mark');
                mark.className = 'bg-amber-100 text-inherit rounded-[2px]';
                mark.textContent = match[2];
                fragment.append(mark);
                last = start + match[2].length;
            }
        }
        fragment.append(title.slice(last));
        return fragment;
    };

    let active = -1;
    let current = [];

    const options = () => [...list.querySelectorAll('[role="option"]')];

    // next < 0 clears the selection; otherwise it wraps around the list.
    const setActive = (next) => {
        const all = options();
        active = all.length && next >= 0 ? next % all.length : -1;
        if (active < 0) input.removeAttribute('aria-activedescendant');
        all.forEach((option, i) => {
            const selected = i === active;
            option.setAttribute('aria-selected', String(selected));
            option.classList.toggle('bg-indigo-50', selected);
        });
        if (active < 0) return;
        input.setAttribute('aria-activedescendant', all[active].id);
        all[active].scrollIntoView({ block: 'nearest' });
    };

    const render = () => {
        const raw = input.value;
        const typed = normalize(raw) !== '';
        const { tokens = [], results = [] } = typed ? search(raw) : {};
        current = typed ? results : suggested.map((url) => index.find((entry) => entry.u === url)).filter(Boolean);

        list.replaceChildren(...current.map((entry, i) => {
            const option = document.createElement('li');
            option.id = `site-search-option-${i}`;
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');
            option.dataset.url = entry.u;
            option.className = 'group flex cursor-pointer items-start gap-3 rounded-sm px-3 py-2.5 transition-colors hover:bg-indigo-50 sm:px-4';

            const marker = document.createElement('span');
            marker.setAttribute('aria-hidden', 'true');
            marker.className = 'mt-[0.55rem] h-[3px] w-3 shrink-0 bg-amber-400';

            const text = document.createElement('span');
            text.className = 'min-w-0 flex-1';
            const title = document.createElement('span');
            title.className = 'block leading-snug font-medium text-indigo-950';
            title.append(highlighted(entry.t, tokens));
            const where = document.createElement('span');
            where.className = 'mt-0.5 block text-xs text-slate-500';
            where.textContent = entry.g;
            text.append(title, where);

            option.append(marker, text);
            return option;
        }));

        heading.hidden = typed;
        empty.hidden = !typed || current.length > 0;
        term.textContent = raw.trim();
        input.setAttribute('aria-expanded', String(current.length > 0));
        status.textContent = typed ? (current.length ? `${current.length} result${current.length === 1 ? '' : 's'}` : 'No results') : '';
        setActive(typed && current.length ? 0 : -1);
    };

    // Go through a real link, so the page loader shows and same-page sections scroll into view.
    const go = (url) => {
        const destination = new URL(url, window.location.href);
        const here = new URL(window.location.href);
        close();
        if (destination.origin === here.origin && destination.pathname === here.pathname && destination.search === here.search && destination.hash) {
            const target = document.getElementById(decodeURIComponent(destination.hash.slice(1)));
            if (target) {
                history.pushState(null, '', destination.hash);
                target.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
                return;
            }
        }
        const link = document.createElement('a');
        link.href = destination.href;
        link.hidden = true;
        document.body.append(link);
        link.click();
        link.remove();
    };

    const open = () => {
        if (dialog.open) return;
        // Close any open navbar menu first, so only one thing is open at a time.
        document.querySelectorAll('[data-navbar] [data-dropdown-toggle][aria-expanded="true"]').forEach((toggle) => toggle.click());
        document.documentElement.classList.add('overflow-hidden');
        dialog.showModal();
        input.value = '';
        render();
        body.scrollTop = 0;
        input.focus();
    };

    function close() {
        if (dialog.open) dialog.close();
    }

    dialog.addEventListener('close', () => document.documentElement.classList.remove('overflow-hidden'));

    openers.forEach((button) => button.addEventListener('click', open));
    dialog.querySelector('[data-search-close]').addEventListener('click', close);

    // A click on the dimmed backdrop lands on the dialog element itself.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) close();
    });

    input.addEventListener('input', render);

    input.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            if (current.length) {
                const step = event.key === 'ArrowDown' ? 1 : -1;
                setActive(active < 0 ? (step > 0 ? 0 : current.length - 1) : (active + step + current.length) % current.length);
            }
        } else if (event.key === 'Enter') {
            event.preventDefault();
            if (active >= 0 && current[active]) go(current[active].u);
        }
    });

    list.addEventListener('click', (event) => {
        const option = event.target.closest('[role="option"]');
        if (option) go(option.dataset.url);
    });

    list.addEventListener('mousemove', (event) => {
        const option = event.target.closest('[role="option"]');
        if (option) {
            const i = options().indexOf(option);
            if (i !== active) setActive(i);
        }
    });

    // Ctrl+K / Cmd+K anywhere; "/" only when not typing in a field.
    document.addEventListener('keydown', (event) => {
        if (dialog.open) return;
        const typing = event.target instanceof HTMLElement
            && (event.target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(event.target.tagName));
        if ((event.key === 'k' || event.key === 'K') && (event.ctrlKey || event.metaKey) && !event.altKey && !event.shiftKey) {
            event.preventDefault();
            open();
        } else if (event.key === '/' && !typing && !event.ctrlKey && !event.metaKey && !event.altKey) {
            event.preventDefault();
            open();
        }
    });

    // Coming back with the browser's Back button shows the page as it was left: close the search.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) close();
    });
}
