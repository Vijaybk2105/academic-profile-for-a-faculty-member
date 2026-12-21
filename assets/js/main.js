document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const links = document.querySelector('.nav-links');

    if (toggle && links) {
        toggle.addEventListener('click', () => {
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            links.classList.toggle('open', !open);
        });
    }

    const search = document.querySelector('#publication-search');
    const filter = document.querySelector('#publication-filter');
    const cards = [...document.querySelectorAll('.publication-card')];
    const count = document.querySelector('#publication-count');
    const empty = document.querySelector('#publication-empty');

    if (search && filter && cards.length) {
        const updatePublications = () => {
            const query = search.value.trim().toLowerCase();
            const category = filter.value;
            let visible = 0;

            cards.forEach((card) => {
                const matchesQuery = card.dataset.search.includes(query);
                const matchesCategory = category === 'all' || card.dataset.category === category;
                const show = matchesQuery && matchesCategory;
                card.hidden = !show;
                if (show) visible += 1;
            });

            count.textContent = `${visible} publication${visible === 1 ? '' : 's'} shown`;
            empty.hidden = visible !== 0;
        };

        search.addEventListener('input', updatePublications);
        filter.addEventListener('change', updatePublications);
        updatePublications();
    }
});

