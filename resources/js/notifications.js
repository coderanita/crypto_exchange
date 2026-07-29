function getSeenNotificationId() {
    try {
        return parseInt(localStorage.getItem('ncs_seen_notification_id') || '0', 10);
    } catch (e) {
        return 0;
    }
}

function markNotificationsSeen(latestId) {
    try {
        if (latestId) {
            localStorage.setItem('ncs_seen_notification_id', String(latestId));
        }
        const count = document.querySelector('[data-notification-count]');
        if (count) {
            count.textContent = '';
            count.classList.add('hidden');
            count.classList.remove('grid');
        }
    } catch (e) {}
}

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
    if (!list) return;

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
            const seenId = getSeenNotificationId();

            const latestId = items.length ? Math.max(...items.map((n) => n.id || 0)) : 0;
            const unreadItems = items.filter((n) => (n.id || 0) > seenId);

            // If user is currently viewing /notifications page, mark all as seen right away
            if (window.location.pathname.startsWith('/notifications')) {
                markNotificationsSeen(latestId);
            } else if (count) {
                if (unreadItems.length > 0) {
                    count.textContent = String(unreadItems.length);
                    count.classList.remove('hidden');
                    count.classList.add('grid');
                } else {
                    count.textContent = '';
                    count.classList.add('hidden');
                    count.classList.remove('grid');
                }
            }

            // Attach click handler to bell dropdown button to clear red badge on view
            const dropdownWrapper = count ? count.closest('[data-dropdown]') : null;
            const bellBtn = dropdownWrapper ? dropdownWrapper.querySelector('[data-dropdown-trigger]') : null;
            if (bellBtn && !bellBtn.dataset.seenListener) {
                bellBtn.dataset.seenListener = 'true';
                bellBtn.addEventListener('click', () => {
                    markNotificationsSeen(latestId);
                });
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
