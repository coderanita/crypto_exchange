function notificationLink(notification) {
    const link = document.createElement('a');
    link.href = '/notifications';
    link.className = 'flex gap-3 px-4 py-3 hover:bg-surface transition-colors';

    const dot = document.createElement('span');
    dot.className = 'mt-1.5 h-2 w-2 shrink-0 rounded-full bg-primary';

    const content = document.createElement('span');
    content.className = 'min-w-0';

    const message = document.createElement('span');
    message.className = 'block text-[13px] text-content truncate';
    message.textContent = String(notification.message || '').slice(0, 60);
    content.appendChild(message);

    if (notification.created_at) {
        const date = document.createElement('span');
        date.className = 'block text-[11px] text-faint mt-0.5';
        date.textContent = new Intl.DateTimeFormat('en-US', {
            month: 'short',
            day: '2-digit',
            year: 'numeric',
        }).format(new Date(notification.created_at));
        content.appendChild(date);
    }

    link.append(dot, content);

    return link;
}

function setEmptyState(list, message) {
    const empty = document.createElement('div');
    empty.className = 'px-4 py-10 text-center text-sm text-muted';
    empty.textContent = message;
    list.replaceChildren(empty);
}

export function initNotifications() {
    const list = document.querySelector('[data-notification-list]');
    if (!list || list.dataset.loading) return;

    list.dataset.loading = 'true';

    fetch(list.dataset.url, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })
        .then((response) => {
            if (!response.ok) throw new Error(`Notification request failed (${response.status})`);
            return response.json();
        })
        .then((notifications) => {
            const items = Array.isArray(notifications) ? notifications : [];
            const count = document.querySelector('[data-notification-count]');

            if (count && items.length) {
                count.textContent = String(items.length);
                count.classList.remove('hidden');
                count.classList.add('grid');
            }

            if (!items.length) {
                setEmptyState(list, "You're all caught up.");
                return;
            }

            list.replaceChildren(...items.map(notificationLink));
        })
        .catch(() => setEmptyState(list, 'Notifications are unavailable right now.'));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNotifications);
} else {
    initNotifications();
}

document.addEventListener('ncs:navigated', initNotifications);
