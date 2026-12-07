import '../../css/pages/kbli.css';

import {
    ArrowUpRight,
    BriefcaseBusiness,
    Building2,
    CalendarDays,
    ChevronRight,
    Droplet,
    ExternalLink,
    Factory,
    FileText,
    FlaskConical,
    Globe2,
    GraduationCap,
    Hammer,
    HeartPulse,
    House,
    Landmark,
    Laptop,
    LayoutGrid,
    Layers3,
    List,
    Newspaper,
    Network,
    Palette,
    Pickaxe,
    Search,
    ShieldCheck,
    ShoppingCart,
    SlidersHorizontal,
    Sprout,
    Store,
    Truck,
    Utensils,
    Wallet,
    Wrench,
    Zap,
    createIcons,
} from 'lucide';

const normalize = (value) => value
    .toLocaleLowerCase('id-ID')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .trim();

document.querySelectorAll('.kbli-page').forEach((page) => {
    const categoryIcons = {
        a: { name: 'sprout', icon: Sprout },
        b: { name: 'pickaxe', icon: Pickaxe },
        c: { name: 'factory', icon: Factory },
        d: { name: 'zap', icon: Zap },
        e: { name: 'droplet', icon: Droplet },
        f: { name: 'hammer', icon: Hammer },
        g: { name: 'shopping-cart', icon: ShoppingCart },
        h: { name: 'truck', icon: Truck },
        i: { name: 'utensils', icon: Utensils },
        j: { name: 'newspaper', icon: Newspaper },
        k: { name: 'laptop', icon: Laptop },
        l: { name: 'wallet', icon: Wallet },
        m: { name: 'building-2', icon: Building2 },
        n: { name: 'flask-conical', icon: FlaskConical },
        o: { name: 'briefcase-business', icon: BriefcaseBusiness },
        p: { name: 'shield-check', icon: ShieldCheck },
        q: { name: 'graduation-cap', icon: GraduationCap },
        r: { name: 'heart-pulse', icon: HeartPulse },
        s: { name: 'palette', icon: Palette },
        t: { name: 'wrench', icon: Wrench },
        u: { name: 'house', icon: House },
        v: { name: 'globe-2', icon: Globe2 },
    };
    const iconLibrary = {
        ArrowUpRight,
        CalendarDays,
        ChevronRight,
        ExternalLink,
        FileText,
        Layers3,
        LayoutGrid,
        List,
        Network,
        Search,
        SlidersHorizontal,
        ...Object.fromEntries(Object.values(categoryIcons).map(({ name, icon }) => [
            name.split('-').map((part) => part.charAt(0).toUpperCase() + part.slice(1)).join(''),
            icon,
        ])),
    };

    page.querySelectorAll('[data-kbli-icon]').forEach((icon) => {
        const category = icon.closest('[data-kbli-category-letter]')?.dataset.kbliCategoryLetter;
        if (categoryIcons[category]) icon.setAttribute('data-lucide', categoryIcons[category].name);
    });
    createIcons({ icons: iconLibrary, attrs: { 'stroke-width': 1.8 } });

    const categoryList = page.querySelector('.kbli-category-list');
    const viewToggles = page.querySelectorAll('.kbli-view-toggle');
    const savedView = localStorage.getItem('kbli-view-mode-v2') ?? 'grid';

    if (categoryList) {
        categoryList.classList.toggle('is-grid', savedView === 'grid');
        viewToggles.forEach((toggle) => {
            const active = toggle.dataset.view === savedView;
            toggle.classList.toggle('is-active', active);
            toggle.setAttribute('aria-pressed', String(active));
        });
    }

    viewToggles.forEach((button) => {
        button.addEventListener('click', () => {
            if (!categoryList) return;

            const isGrid = button.dataset.view === 'grid';
            categoryList.classList.toggle('is-grid', isGrid);
            localStorage.setItem('kbli-view-mode-v2', button.dataset.view);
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
    const searchForm = page.querySelector('[data-kbli-search-form]');
    const scopeChip = page.querySelector('[data-kbli-scope-chip]');
    const queryChip = page.querySelector('[data-kbli-query-chip]');
    const activeLabel = page.querySelector('[data-kbli-active-label]');
    const resetLink = page.querySelector('[data-kbli-reset]');
    const scopeNames = { code: 'Kode KBLI', title: 'Nama kegiatan usaha', description: 'Uraian' };
    let searchTimer;

    const updateActiveFilters = (input, scope) => {
        const hasQuery = Boolean(input?.value.trim());
        const hasScope = Boolean(scope && scope.value !== 'all' && scope.value !== 'category');
        if (queryChip) {
            queryChip.textContent = input?.value.trim() ?? '';
            queryChip.hidden = !hasQuery;
        }
        if (scopeChip) {
            scopeChip.textContent = scopeNames[scope?.value] ?? '';
            scopeChip.hidden = !hasScope;
        }
        if (activeLabel) activeLabel.hidden = !hasQuery && !hasScope;
        if (resetLink) resetLink.hidden = !hasQuery && !hasScope;
    };

    searchForm?.addEventListener('submit', (event) => event.preventDefault());

    const filterCategories = () => {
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
        updateActiveFilters(categorySearch, null);
    };
    categorySearch?.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(filterCategories, 350);
    });

    const codeSearch = page.querySelector('#kbli-category-search, #kbli-global-search');
    const codeRows = [...page.querySelectorAll('.kbli-row')];
    const resultCount = page.querySelector('[data-kbli-result-count]');
    const codeEmpty = page.querySelector('[data-kbli-code-empty]');
    const searchScope = page.querySelector('#kbli-search-scope');

    const filterCodes = () => {
        const query = normalize(codeSearch.value);
        const scope = searchScope?.value ?? 'all';
        let visible = 0;

        codeRows.forEach((row) => {
            const searchable = scope === 'code'
                    ? `${row.dataset.kbliSequence ?? ''} ${row.dataset.kbliCode ?? ''}`
                : scope === 'title'
                    ? row.dataset.kbliTitle
                    : scope === 'description'
                        ? row.dataset.kbliDescription
                        : row.dataset.kbliCodeSearch;
            const matches = normalize(searchable ?? '').includes(query);
            row.hidden = !matches;
            if (matches) visible++;
        });

        if (resultCount) resultCount.textContent = String(visible);
        if (codeEmpty) codeEmpty.hidden = visible > 0;
        updateActiveFilters(codeSearch, searchScope);
    };
    codeSearch?.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(filterCodes, 350);
    });

    searchScope?.addEventListener('change', () => {
        window.clearTimeout(searchTimer);
        filterCodes();
    });

    updateActiveFilters(categorySearch ?? codeSearch, searchScope);
});
