document.addEventListener('DOMContentLoaded', () => {
    const toggleButtons = document.querySelectorAll('[data-notification-toggle]');
    const drawer = document.querySelector('[data-notification-drawer]');
    const backdrop = document.querySelector('[data-notification-backdrop]');
    const list = document.querySelector('[data-notification-list]');
    const emptyState = document.querySelector('[data-notification-empty]');
    const readAllButton = document.querySelector('[data-notification-read-all]');
    const closeButtons = document.querySelectorAll('[data-notification-close]');
    const badges = document.querySelectorAll('[data-notification-badge]');

    if (!drawer || !backdrop || !list || toggleButtons.length === 0) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const indexUrl = '/notifications';
    const readAllUrl = '/notifications/read-all';

    const open = async () => {
        drawer.classList.add('is-open');
        backdrop.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        backdrop.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        toggleButtons.forEach((button) => {
            button.setAttribute('aria-expanded', 'true');
            button.setAttribute('aria-label', 'Close notifications');
        });

        await fetchNotifications();
    };

    const close = () => {
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        backdrop.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        toggleButtons.forEach((button) => {
            button.setAttribute('aria-expanded', 'false');
            button.setAttribute('aria-label', 'Open notifications');
        });
    };

    const updateBadge = (count) => {
        badges.forEach((badge) => {
            if (count > 0) {
                badge.classList.remove('hidden');
                badge.textContent = count > 9 ? '9+' : String(count);
            } else {
                badge.classList.add('hidden');
                badge.textContent = '0';
            }
        });
    };

    const renderNotifications = (notifications) => {
        list.querySelectorAll('[data-notification-item]').forEach((item) => item.remove());

        if (!notifications.length) {
            emptyState?.classList.remove('hidden');
            return;
        }

        emptyState?.classList.add('hidden');

        notifications.forEach((notification) => {
            const item = document.createElement('article');
            const isUnread = !notification.read_at;

            item.dataset.notificationItem = notification.id;
            item.className = `mb-2 rounded-2xl border px-4 py-3 transition ${
                isUnread
                    ? 'border-blue-100 bg-blue-50/70'
                    : 'border-slate-100 bg-white hover:bg-slate-50'
            }`;

            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full ${isUnread ? 'bg-blue-500' : 'bg-transparent'}"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-sm font-semibold text-slate-900">${escapeHtml(notification.title)}</h3>
                            <span class="shrink-0 text-[11px] text-slate-400">${escapeHtml(notification.created_at_human || '')}</span>
                        </div>
                        <p class="mt-1 text-xs leading-5 text-slate-600">${escapeHtml(notification.body)}</p>
                        ${
                            notification.url
                                ? `<a href="${escapeHtml(notification.url)}" data-notification-link="${notification.id}" class="mt-2 inline-flex text-xs font-semibold text-blue-600 hover:text-blue-700">View details</a>`
                                : ''
                        }
                    </div>
                </div>
            `;

            list.appendChild(item);
        });
    };

    const escapeHtml = (value) =>
        String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');

    const fetchNotifications = async () => {
        try {
            const response = await fetch(indexUrl, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            const payload = await response.json();
            updateBadge(payload.unread_count ?? 0);
            renderNotifications(payload.notifications ?? []);
        } catch (error) {
            // Keep the drawer usable even if fetch fails.
        }
    };

    const markAsRead = async (id) => {
        try {
            const response = await fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken ?? '',
                },
            });

            if (!response.ok) {
                return;
            }

            const payload = await response.json();
            updateBadge(payload.unread_count ?? 0);
            await fetchNotifications();
        } catch (error) {
            // Ignore network errors for mark-as-read.
        }
    };

    const markAllAsRead = async () => {
        try {
            const response = await fetch(readAllUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken ?? '',
                },
            });

            if (!response.ok) {
                return;
            }

            updateBadge(0);
            await fetchNotifications();
        } catch (error) {
            // Ignore network errors for mark-all-read.
        }
    };

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            if (drawer.classList.contains('is-open')) {
                close();
            } else {
                open();
            }
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', close);
    });

    backdrop.addEventListener('click', close);

    readAllButton?.addEventListener('click', markAllAsRead);

    list.addEventListener('click', (event) => {
        const link = event.target.closest('[data-notification-link]');

        if (!link) {
            return;
        }

        markAsRead(link.dataset.notificationLink);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });

    // Keep badge fresh when the page loads with a queue delay.
    window.setTimeout(fetchNotifications, 1500);
});
