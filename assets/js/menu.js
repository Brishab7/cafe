// Pokhara Cafe JavaScript scaffold.
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('menuSearch');
    const sortSelect = document.getElementById('menuSort');
    const pills = document.querySelectorAll('.cat-pill');
    const grid = document.getElementById('menuGrid');
    const emptyState = document.getElementById('menuEmpty');
    const modal = document.getElementById('productModal');
    if (!grid) return;

    let activeCategory = 'all';
    const cards = Array.from(grid.querySelectorAll('.product-card'));

    function applyFilters() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        const sort = sortSelect?.value || 'featured';

        const visible = cards.filter(card => {
            const catMatch = activeCategory === 'all' || card.dataset.category === activeCategory;
            const textMatch = card.dataset.name.includes(query) || card.dataset.desc.includes(query);
            return catMatch && textMatch;
        });

        visible.sort((a, b) => {
            if (sort === 'price_asc') return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (sort === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            return parseInt(b.dataset.featured, 10) - parseInt(a.dataset.featured, 10);
        });

        cards.forEach(c => (c.style.display = 'none'));
        visible.forEach(c => {
            c.style.display = 'flex';
            grid.appendChild(c);
        });
        if (emptyState) emptyState.style.display = visible.length ? 'none' : 'block';
    }

    pills.forEach(pill => {
        pill.addEventListener('click', () => {
            pills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            activeCategory = pill.dataset.category;
            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);
    sortSelect?.addEventListener('change', applyFilters);

    // Product Detail Modal + Real View Tracking
    cards.forEach(card => {
        card.addEventListener('click', () => {
            if (!modal) return;
            modal.querySelector('#modalImg').src = card.dataset.img;
            modal.querySelector('#modalTitle').textContent = card.dataset.title;
            modal.querySelector('#modalCategory').textContent = card.dataset.catname;
            modal.querySelector('#modalPrice').textContent = card.dataset.formattedPrice;
            modal.querySelector('#modalDesc').textContent = card.dataset.fullDesc;
            modal.querySelector('#modalStatus').textContent = card.dataset.available === '1' ? 'Available Now' : 'Currently Unavailable';
            modal.classList.add('open');

            // Increment product view in MySQL
            fetch('track_view.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + encodeURIComponent(card.dataset.id)
            }).catch(() => {});
        });
    });

    modal?.addEventListener('click', (e) => {
        if (e.target === modal || e.target.classList.contains('modal-close')) {
            modal.classList.remove('open');
        }
    });
});