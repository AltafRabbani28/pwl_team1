<script>
    (() => {
        const IDLE_LIMIT_MS = {{ max(1, (int) config('session.lifetime', 60)) * 60 * 1000 }};
        const PING_INTERVAL_MS = 5 * 60 * 1000;
        const STORAGE_ACTIVITY_KEY = 'pkloka_last_activity';
        const STORAGE_LOGOUT_KEY = 'pkloka_idle_logout';
        const STORAGE_MANUAL_LOGOUT_KEY = 'pkloka_manual_logout';
        const homeUrl = @json(route('home'));
        const loginUrl = @json(route('login'));
        const pingUrl = @json(route('session.ping'));
        const timeoutUrl = @json(route('session.timeout'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        try {
            sessionStorage.removeItem('pkloka_post_logout_guard');
        } catch (_) {}

        let lastActivity = Date.now();
        let lastPing = lastActivity;
        let timerId = null;
        let isLoggingOut = false;

        const writeActivity = (ts) => {
            try {
                localStorage.setItem(STORAGE_ACTIVITY_KEY, String(ts));
            } catch (_) {}
        };

        const triggerSilentLogout = () => {
            if (isLoggingOut) return;
            isLoggingOut = true;
            if (timerId) clearTimeout(timerId);

            try {
                localStorage.removeItem(STORAGE_ACTIVITY_KEY);
                localStorage.setItem(STORAGE_LOGOUT_KEY, String(Date.now()));
            } catch (_) {}

            fetch(timeoutUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
                keepalive: true,
            }).catch(() => {}).finally(() => {
                window.location.replace(homeUrl);
            });
        };

        const scheduleCheck = () => {
            if (isLoggingOut) return;
            if (timerId) clearTimeout(timerId);
            const remaining = Math.max(0, IDLE_LIMIT_MS - (Date.now() - lastActivity));
            if (remaining === 0) {
                triggerSilentLogout();
                return;
            }
            timerId = setTimeout(checkIdle, remaining);
        };

        const checkIdle = () => {
            if (isLoggingOut) return;
            try {
                const stored = parseInt(localStorage.getItem(STORAGE_ACTIVITY_KEY) || '0', 10);
                if (stored > lastActivity) {
                    lastActivity = stored;
                }
            } catch (_) {}

            if (Date.now() - lastActivity >= IDLE_LIMIT_MS) {
                triggerSilentLogout();
            } else {
                scheduleCheck();
            }
        };

        const recordInteraction = () => {
            if (isLoggingOut) return;
            const now = Date.now();
            if (now - lastActivity >= IDLE_LIMIT_MS) {
                triggerSilentLogout();
                return;
            }
            if (now - lastActivity < 1000) return;

            lastActivity = now;
            writeActivity(now);
            scheduleCheck();

            if (now - lastPing >= PING_INTERVAL_MS) {
                lastPing = now;
                fetch(pingUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                }).then((res) => {
                    if (res.status === 401 || res.status === 419) {
                        triggerSilentLogout();
                    }
                }).catch(() => {});
            }
        };

        writeActivity(lastActivity);
        scheduleCheck();

        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((evt) => {
            window.addEventListener(evt, recordInteraction, { passive: true });
        });

        window.addEventListener('storage', (event) => {
            if (event.key === STORAGE_LOGOUT_KEY && event.newValue) {
                isLoggingOut = true;
                window.location.replace(homeUrl);
            } else if (event.key === STORAGE_MANUAL_LOGOUT_KEY && event.newValue) {
                isLoggingOut = true;
                window.location.replace(loginUrl);
            } else if (event.key === STORAGE_ACTIVITY_KEY && event.newValue) {
                const ts = parseInt(event.newValue, 10);
                if (ts > lastActivity) {
                    lastActivity = ts;
                    scheduleCheck();
                }
            }
        });

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) checkIdle();
        });
        window.addEventListener('focus', checkIdle);
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
                return;
            }
            checkIdle();
        });

        setInterval(checkIdle, 15000);
    })();
</script>
