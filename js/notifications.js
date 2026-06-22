// Система уведомлений (toast)
function showNotification(message, type = 'success', duration = 3000) {
    const container = document.getElementById('notification-container');
    if (!container) return;

    const el = document.createElement('div');
    el.className = 'notification ' + type;
    el.textContent = message;
    container.appendChild(el);

    // Автоматическое исчезновение через duration мс
    setTimeout(() => {
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 300);
    }, duration);
}