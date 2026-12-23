document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');
    menuToggle?.addEventListener('click', () => {
        const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
        menuToggle.setAttribute('aria-expanded', String(!expanded));
        navigation?.classList.toggle('is-open', !expanded);
    });

    const dashboardMenuToggle = document.querySelector('.dashboard-menu-toggle');
    const dashboardShell = document.querySelector('.dashboard-shell');
    dashboardMenuToggle?.addEventListener('click', () => {
        const expanded = dashboardMenuToggle.getAttribute('aria-expanded') === 'true';
        dashboardMenuToggle.setAttribute('aria-expanded', String(!expanded));
        dashboardShell?.classList.toggle('sidebar-open', !expanded);
    });
    dashboardShell?.addEventListener('click', (event) => {
        if (event.target === dashboardShell && dashboardShell.classList.contains('sidebar-open')) {
            dashboardShell.classList.remove('sidebar-open');
            dashboardMenuToggle?.setAttribute('aria-expanded', 'false');
        }
    });

    const search = document.querySelector('#book-search');
    const cards = [...document.querySelectorAll('.book-card')];
    const adminBooks = [...document.querySelectorAll('.admin-book-item')];
    const historyCards = [...document.querySelectorAll('.history-card')];
    const filters = [...document.querySelectorAll('.filter-chip')];
    let activeCategory = 'all';
    const updateBooks = () => {
        const query = search?.value.trim().toLocaleLowerCase('id') ?? '';
        let visible = 0;
        cards.forEach((card) => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = (card.dataset.search ?? '').includes(query);
            const show = matchesCategory && matchesSearch;
            card.hidden = !show;
            if (show) visible += 1;
        });
        adminBooks.forEach((book) => {
            const matchesSearch = (book.dataset.search ?? '').includes(query);
            book.hidden = !matchesSearch;
            if (matchesSearch) visible += 1;
        });
        historyCards.forEach((card) => {
            const matchesSearch = (card.dataset.search ?? '').includes(query);
            card.hidden = !matchesSearch;
            if (matchesSearch) visible += 1;
        });
        const empty = document.querySelector('#no-results');
        if (empty) empty.hidden = visible !== 0;
        const historyEmpty = document.querySelector('#history-no-results');
        if (historyEmpty) historyEmpty.hidden = visible !== 0;
    };
    search?.addEventListener('input', updateBooks);
    filters.forEach((filter) => filter.addEventListener('click', () => {
        activeCategory = filter.dataset.category ?? 'all';
        filters.forEach((item) => item.classList.toggle('is-active', item === filter));
        updateBooks();
    }));

    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
});
