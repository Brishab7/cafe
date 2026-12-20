const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
if (navToggle && navMenu) {
  navToggle.addEventListener('click', () => {
    const open = navMenu.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', String(open));
  });
  navMenu.addEventListener('click', (event) => {
    if (event.target.closest('a')) {
      navMenu.classList.remove('open');
      navToggle.setAttribute('aria-expanded', 'false');
    }
  });
}

const search = document.getElementById('menuSearch');
const cards = [...document.querySelectorAll('#menuGrid .product-card')];
const pills = [...document.querySelectorAll('.cat-pill[data-category]')];
const empty = document.getElementById('menuEmpty');
let activeCategory = 'all';

function filterMenu() {
  const query = (search?.value || '').trim().toLowerCase();
  let visible = 0;
  cards.forEach((card) => {
    const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
    const matchesSearch = !query || card.dataset.name.includes(query) || card.textContent.toLowerCase().includes(query);
    const show = matchesCategory && matchesSearch;
    card.classList.toggle('menu-card-hidden', !show);
    if (show) visible += 1;
  });
  if (empty) empty.style.display = visible ? 'none' : 'block';
}

pills.forEach((pill) => {
  pill.addEventListener('click', () => {
    pills.forEach((item) => item.classList.remove('active'));
    pill.classList.add('active');
    activeCategory = pill.dataset.category;
    filterMenu();
  });
});
search?.addEventListener('input', filterMenu);

const reservationForm = document.getElementById('reservationForm');
const reservationSuccess = document.getElementById('reservationSuccess');
const reservationDate = document.getElementById('reservation_date');
if (reservationDate) reservationDate.min = new Date().toISOString().split('T')[0];
reservationForm?.addEventListener('submit', (event) => {
  event.preventDefault();
  if (reservationSuccess) {
    reservationSuccess.hidden = false;
    reservationSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  reservationForm.reset();
});
