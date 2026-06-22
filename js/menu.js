/* ════════════════════════════════════════════════════════════════
   MENU.JS  —  фильтрация карточек меню по категории.
   Клик на таб скрывает/показывает карточки с анимацией fade.
   ════════════════════════════════════════════════════════════════ */

/* БАГ-ФИКС: было '.btn-tab' — захватывало кнопки галереи тоже.
   Ограничиваем только кнопками внутри .menu-tabs */
const tabs  = document.querySelectorAll('.menu-tabs .btn-tab');
const cards = document.querySelectorAll('.menu-card');

/**
 * Фильтрует карточки по data-атрибуту.
 * @param {string} cat  — категория ('all' | 'coffee' | 'milk' | …)
 * @param {Element} activeTab — кликнутый таб (для установки .active)
 */
function filterMenu(cat, activeTab) {
  /* Обновляем активный таб */
  tabs.forEach(t => t.classList.remove('active'));
  activeTab.classList.add('active');

  /* Показываем / скрываем карточки */
  cards.forEach(card => {
    const match = cat === 'all' || card.dataset.cat === cat;

    if (match) {
      card.removeAttribute('hidden');
      /* Небольшой fade-in для наглядности */
      card.style.opacity = '0';
      requestAnimationFrame(() => {
        card.style.transition = 'opacity .25s';
        card.style.opacity    = '1';
      });
    } else {
      card.setAttribute('hidden', '');
      card.style.opacity = '';
      card.style.transition = '';
    }
  });
}

/* Привязываем обработчики к табам */
tabs.forEach(tab => {
  tab.addEventListener('click', () => filterMenu(tab.dataset.filter, tab));
});

async function loadMenu(category = 'all') {
    const url = category !== 'all' ? `/AROMA_Coffe-masterthree/api/menu.php?category=${category}` : `/AROMA_Coffe-masterthree/api/menu.php`;
    const res = await fetch(url);
    const items = await res.json();
    renderMenu(items);
}

function renderMenu(items) {
    const grid = document.getElementById('menuGrid');
    if (!grid) return;
    grid.innerHTML = '';
    items.forEach(item => {
        const card = document.createElement('article');
        card.className = 'menu-card menu-card-trigger';
        card.dataset.cat = item.category_slug;
        card.dataset.id = item.id;
        card.dataset.img = item.image_url;
        card.dataset.tag = item.category_slug;
        card.dataset.title = item.name;
        card.dataset.desc = item.description;
        card.dataset.weight = item.weight ? item.weight + ' г/мл' : '—';
        card.dataset.cal = item.calories ? item.calories + ' ккал' : '—';
        card.dataset.allergens = item.allergens || 'Нет';
        card.dataset.price = item.price;

        card.innerHTML = `
            <img class="menu-card-img" src="${item.image_url}" alt="${item.name}" loading="lazy">
            <div class="menu-card-body">
                <span class="menu-tag">${item.category_slug}</span>
                <h3>${item.name}</h3>
                <p>${item.description}</p>
                <div class="menu-card-footer">
                    <span class="price">${item.price} ₽</span>
                    <button class="btn btn-add">+ Добавить</button>
                </div>
            </div>
        `;
        grid.appendChild(card);
    });
}

// Загружаем меню при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    loadMenu('all');
});