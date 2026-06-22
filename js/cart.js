/* ════════════════════════════════════════════════════════════════
   CART.JS  —  корзина: добавление, удаление, изменение количества
   ════════════════════════════════════════════════════════════════ */

(function() {
    const cartIconBtn = document.getElementById('cartIconBtn');
    const cartCountSpan = document.getElementById('cartCount');

    // Создаём элементы дровера, если их нет в DOM
    if (!document.querySelector('.cart-drawer')) {
        const drawerHTML = `
            <div class="cart-overlay" id="cartOverlay"></div>
            <div class="cart-drawer" id="cartDrawer">
                <div class="cart-header">
                    <h3>Корзина</h3>
                    <button class="cart-close" id="cartClose">&times;</button>
                </div>
                <div class="cart-items" id="cartItems"></div>
                <div class="cart-footer" id="cartFooter">
                    <div class="cart-total">
                        <span>Итого:</span>
                        <span id="cartTotalPrice">0 ₽</span>
                    </div>
                    <button class="btn btn-dark btn-checkout" id="checkoutBtn">Оформить заказ</button>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', drawerHTML);
    }

    const cartDrawer = document.getElementById('cartDrawer');
    const cartOverlay = document.getElementById('cartOverlay');
    const cartClose = document.getElementById('cartClose');
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotalSpan = document.getElementById('cartTotalPrice');
    const checkoutBtn = document.getElementById('checkoutBtn');

    let currentCart = [];

    // Открыть/закрыть дровер
    function openCart() {
        cartDrawer.classList.add('open');
        cartOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
    function closeCart() {
        cartDrawer.classList.remove('open');
        cartOverlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    cartIconBtn?.addEventListener('click', openCart);
    cartClose?.addEventListener('click', closeCart);
    cartOverlay?.addEventListener('click', closeCart);

    // Загрузить корзину с сервера
    async function loadCart() {
        try {
            const res = await fetch('api/cart.php');
            const data = await res.json();
            currentCart = data;
            renderCart();
            updateCartCount();
        } catch (err) {
            console.error('Ошибка загрузки корзины:', err);
        }
    }

    // Обновить счётчик на иконке
    function updateCartCount() {
        const total = currentCart.reduce((sum, item) => sum + item.quantity, 0);
        if (cartCountSpan) cartCountSpan.textContent = total;
    }

    // Рендер содержимого корзины
    function renderCart() {
        if (!cartItemsContainer) return;

        if (currentCart.length === 0) {
            cartItemsContainer.innerHTML = '<div class="cart-empty">Корзина пуста</div>';
            cartTotalSpan.textContent = '0 ₽';
            return;
        }

        let html = '';
        let total = 0;

        for (const item of currentCart) {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            html += `
                <div class="cart-item" data-id="${item.menu_item_id}">
                    <img class="cart-item-img" src="${item.image_url}" alt="${item.name}">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${escapeHtml(item.name)}</div>
                        <div class="cart-item-price">${item.price} ₽</div>
                        <div class="cart-item-actions">
                            <div class="cart-item-qty">
                                <button class="qty-dec">−</button>
                                <span>${item.quantity}</span>
                                <button class="qty-inc">+</button>
                            </div>
                            <button class="remove-item" title="Удалить">🗑️</button>
                        </div>
                    </div>
                </div>
            `;
        }

        cartItemsContainer.innerHTML = html;
        cartTotalSpan.textContent = total + ' ₽';

        // Вешаем события на кнопки внутри корзины
        document.querySelectorAll('.cart-item').forEach(cartItem => {
            const id = parseInt(cartItem.dataset.id);
            const decBtn = cartItem.querySelector('.qty-dec');
            const incBtn = cartItem.querySelector('.qty-inc');
            const removeBtn = cartItem.querySelector('.remove-item');

            decBtn?.addEventListener('click', () => updateQuantity(id, -1));
            incBtn?.addEventListener('click', () => updateQuantity(id, 1));
            removeBtn?.addEventListener('click', () => removeFromCart(id));
        });
    }

    async function updateQuantity(itemId, delta) {
        const item = currentCart.find(i => i.menu_item_id === itemId);
        if (!item) return;
        const newQty = item.quantity + delta;
        if (newQty <= 0) {
            await removeFromCart(itemId);
        } else {
            try {
                const res = await fetch('/AROMA_Coffe-masterthree/api/cart.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `itemId=${itemId}&quantity=${newQty}`
                });
                if (res.ok) await loadCart();
            } catch (err) { console.error(err); }
        }
    }

    async function removeFromCart(itemId) {
        try {
            const res = await fetch(`/AROMA_Coffe-masterthree/api/cart.php?itemId=${itemId}`, { method: 'DELETE' });
            if (res.ok) await loadCart();
        } catch (err) { console.error(err); }
    }

    async function addToCart(itemId, quantity = 1) {
        try {
            const res = await fetch('/AROMA_Coffe-masterthree/api/cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ itemId, quantity })
            });
            if (res.ok) {
                await loadCart();
                // Визуальная обратная связь на кнопке
                const btn = document.querySelector(`.btn-add[data-id="${itemId}"]`);
                if (btn) {
                    const originalText = btn.textContent;
                    btn.textContent = '✓ Добавлено';
                    btn.disabled = true;
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.disabled = false;
                    }, 1500);
                }
            }
        } catch (err) { console.error(err); }
    }

    // Экранирование HTML
    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // ===== ДЕЛЕГИРОВАНИЕ СОБЫТИЙ для кнопок "Добавить" =====
    // Вешаем обработчик на контейнер с карточками меню (#menuGrid)
    const menuGrid = document.getElementById('menuGrid');
    if (menuGrid) {
        menuGrid.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-add');
            if (!btn) return;
            e.stopPropagation();

            if (btn.classList.contains('added')) return;

            const card = btn.closest('.menu-card-trigger');
            if (!card || !card.dataset.id) {
                console.warn('Не найден ID товара', card);
                return;
            }

            const itemId = parseInt(card.dataset.id);
            if (isNaN(itemId)) {
                console.warn('ID товара не число:', card.dataset.id);
                return;
            }

            // Визуальная обратная связь
            const originalText = btn.textContent;
            btn.textContent = '✓ Добавлено';
            btn.classList.add('added');
            btn.disabled = true;

            addToCart(itemId).finally(() => {
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('added');
                    btn.disabled = false;
                }, 1500);
            });
        });
    }

    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', async () => {
            if (currentCart.length === 0) {
                showNotification('Корзина пуста', 'error');
                return;
            }
            const isAuth = document.querySelector('.nav-actions .btn-outline-light[href*="logout"]') !== null;
            if (!isAuth) {
                showNotification('Для оформления заказа необходимо войти в аккаунт', 'error');
                const authBtn = document.getElementById('authOpenBtn');
                if (authBtn) authBtn.click();
                return;
            }
            try {
                const res = await fetch('/AROMA_Coffe-masterthree/api/order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include' // важно: передаём куки сессии
                });
                const text = await res.text();
                console.log('Ответ сервера:', text); // для отладки

                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    throw new Error('Неверный формат ответа сервера: ' + text.substring(0, 100));
                }
                if (data && data.success) {
                    showNotification('Заказ оформлен! Номер: #' + data.order_id, 'success');
                    await loadCart();
                    closeCart();
                } else {
                    showNotification('Ошибка: ' + (data.message || data.error || 'неизвестная ошибка'), 'error');
                }
            } catch (err) {
                showNotification('Ошибка: ' + err.message, 'error');
            }
        });
    }

    // Загружаем корзину при старте
    loadCart();

    // Ken-burns-эффект hero-изображения
    document.addEventListener('DOMContentLoaded', () => {
        const heroBg = document.querySelector('.hero-bg');
        if (heroBg) {
            requestAnimationFrame(() => heroBg.classList.add('loaded'));
        }
    });

})();