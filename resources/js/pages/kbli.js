const normalize = (value) => value
    .toLocaleLowerCase('id-ID')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .trim();

document.querySelectorAll('.kbli-page').forEach((page) => {
    const categoryList = page.querySelector('.kbli-category-list');
    const viewToggles = page.querySelectorAll('.kbli-view-toggle');

    viewToggles.forEach((button) => {
        button.addEventListener('click', () => {
            if (!categoryList) return;

            const isGrid = button.dataset.view === 'grid';
            categoryList.classList.toggle('is-grid', isGrid);
            viewToggles.forEach((toggle) => {
                const active = toggle === button;
                toggle.classList.toggle('is-active', active);
                toggle.setAttribute('aria-pressed', String(active));
            });
        });
    });

    const categorySearch = page.querySelector('#kbli-overview-search');
    const categoryRows = [...page.querySelectorAll('.kbli-category-row')];
    const categoryCount = page.querySelector('[data-kbli-category-count]');
    const categoryEmpty = page.querySelector('[data-kbli-category-empty]');
    const categoryQuery = page.querySelector('[data-kbli-category-query]');

    categorySearch?.addEventListener('input', () => {
        const query = normalize(categorySearch.value);
        let visible = 0;

        categoryRows.forEach((row) => {
            const content = `${row.dataset.kbliCategoryLetter ?? ''} ${row.dataset.kbliCategorySearch ?? ''}`;
            const matches = normalize(content).includes(query);
            row.hidden = !matches;
            if (matches) visible++;
        });

        if (categoryCount) categoryCount.textContent = String(visible);
        if (categoryEmpty) categoryEmpty.hidden = visible > 0;
        if (categoryQuery) {
            categoryQuery.hidden = query === '';
            categoryQuery.textContent = query === '' ? '' : `hasil untuk “${categorySearch.value}”`;
        }
    });

    const codeSearch = page.querySelector('#kbli-category-search');
    const codeRows = [...page.querySelectorAll('.kbli-row')];
    const resultCount = page.querySelector('[data-kbli-result-count]');
    const codeEmpty = page.querySelector('[data-kbli-code-empty]');

    codeSearch?.addEventListener('input', () => {
        const query = normalize(codeSearch.value);
        let visible = 0;

        codeRows.forEach((row) => {
            const matches = normalize(row.dataset.kbliCodeSearch ?? '').includes(query);
            row.hidden = !matches;
            if (matches) visible++;
        });

        if (resultCount) resultCount.textContent = String(visible);
        if (codeEmpty) codeEmpty.hidden = visible > 0;
    });
});
