/* ════════════════════════════════════════════════════════════════
   NAV.JS  —  поведение навигационной панели:
   1. Класс .scrolled при прокрутке (матовое стекло)
   2. Мобильное меню-шторка (бургер-кнопка)
   ════════════════════════════════════════════════════════════════ */

const nav    = document.querySelector('.nav');
const burger = document.querySelector('.nav-burger');
const drawer = document.querySelector('.nav-drawer');

/* ── 1. Добавляем .scrolled при скролле ────────────────────── */
function handleScroll() {
  // Порог 60px — чуть ниже навбара
  nav.classList.toggle('scrolled', window.scrollY > 60);
}
window.addEventListener('scroll', handleScroll, { passive: true });
handleScroll();  // вызываем сразу (страница могла открыться mid-scroll)


/* ── 2. Мобильное меню ──────────────────────────────────────── */
function toggleDrawer(open) {
  burger.classList.toggle('open', open);
  drawer.classList.toggle('open', open);
  // Блокируем скролл страницы когда меню открыто
  document.body.style.overflow = open ? 'hidden' : '';
}

burger.addEventListener('click', () => {
  const isOpen = drawer.classList.contains('open');
  toggleDrawer(!isOpen);
});

/* Закрывать шторку при клике на ссылку внутри неё */
drawer.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => toggleDrawer(false));
});

/* Закрывать при нажатии Escape */
document.addEventListener('keydown', e => {
  /* БАГ-ФИКС: вызываем toggleDrawer только если шторка реально открыта */
  if (e.key === 'Escape' && drawer.classList.contains('open')) toggleDrawer(false);
});

// Модальное окно авторизации
const authModal = document.getElementById('authModal');
const authOpenBtn = document.getElementById('authOpenBtn');
const authClose = document.getElementById('authClose');
const authTabs = document.querySelectorAll('.auth-tab');
const authForms = {
    login: document.getElementById('loginForm'),
    register: document.getElementById('registerForm')
};
const loginMessage = document.getElementById('loginMessage');
const registerMessage = document.getElementById('registerMessage');

// Открыть модалку
if (authOpenBtn) {
    authOpenBtn.addEventListener('click', () => {
        authModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        // Очищаем сообщения
        loginMessage.textContent = '';
        registerMessage.textContent = '';
    });
}

// Закрыть модалку
function closeAuthModal() {
    authModal.classList.remove('open');
    document.body.style.overflow = '';
}
authClose.addEventListener('click', closeAuthModal);
authModal.addEventListener('click', (e) => {
    if (e.target === authModal) closeAuthModal();
});

// Переключение табов
authTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        authTabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const tabName = tab.dataset.tab;
        Object.values(authForms).forEach(form => form.classList.remove('active'));
        authForms[tabName].classList.add('active');
    });
});

// Отправка формы входа
document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value.trim();
    loginMessage.textContent = '';
    if (!email || !password) {
        loginMessage.textContent = 'Заполните все поля';
        return;
    }
    try {
        const res = await fetch('/AROMA_Coffe-masterthree/api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ login: email, password })
        });
        const data = await res.json();
        if (data.success) {
            loginMessage.className = 'auth-message success';
            loginMessage.textContent = 'Успешный вход!';
            setTimeout(() => {
                location.reload(); // обновить страницу для отображения профиля
            }, 1000);
        } else {
            loginMessage.className = 'auth-message';
            loginMessage.textContent = data.error || 'Ошибка входа';
        }
    } catch (err) {
        loginMessage.textContent = 'Ошибка соединения';
    }
});

// Отправка формы регистрации
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const email = document.getElementById('regEmail').value.trim();
    const password = document.getElementById('regPassword').value.trim();
    const confirm = document.getElementById('regConfirm').value.trim();
    registerMessage.textContent = '';
    if (!email || !password || !confirm) {
        registerMessage.textContent = 'Заполните все поля';
        return;
    }
    if (password !== confirm) {
        registerMessage.textContent = 'Пароли не совпадают';
        return;
    }
    if (password.length < 6) {
        registerMessage.textContent = 'Пароль должен быть не менее 6 символов';
        return;
    }
    try {
        const res = await fetch('/AROMA_Coffe-masterthree/api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ login: email, password })
        });
        const data = await res.json();
        if (data.success) {
            registerMessage.className = 'auth-message success';
            registerMessage.textContent = 'Регистрация успешна! Теперь войдите.';
            // Переключиться на вкладку входа
            document.querySelector('.auth-tab[data-tab="login"]').click();
            document.getElementById('loginEmail').value = email;
        } else {
            registerMessage.className = 'auth-message';
            registerMessage.textContent = data.error || 'Ошибка регистрации';
        }
    } catch (err) {
        registerMessage.textContent = 'Ошибка соединения';
    }
});

// Мобильные кнопки для открытия модалки
const authOpenBtnMobile = document.getElementById('authOpenBtnMobile');
if (authOpenBtnMobile) {
    authOpenBtnMobile.addEventListener('click', function(e) {
        e.preventDefault();
        authModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        loginMessage.textContent = '';
        registerMessage.textContent = '';
    });
}

// Кнопка регистрации в мобильном меню (если она есть)
const registerOpenBtnMobile = document.getElementById('registerOpenBtnMobile');
if (registerOpenBtnMobile) {
    registerOpenBtnMobile.addEventListener('click', function(e) {
        e.preventDefault();
        // Переключаем на вкладку регистрации
        document.querySelector('.auth-tab[data-tab="register"]').click();
        authModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        loginMessage.textContent = '';
        registerMessage.textContent = '';
    });
}