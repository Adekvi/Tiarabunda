<script nonce="{{ request()->attributes->get('csp_nonce') }}">
    (() => {
        const uid = () => crypto.randomUUID();
        let v = localStorage.getItem('_v');
        if (!v) {
            v = uid();
            localStorage.setItem('_v', v);
        }

        const id = uid();
        const url = '{{ route('track') }}';
        let active = 0;
        let since = document.visibilityState === 'visible' ? Date.now() : null;

        const send = (extra = {}) => {
            const body = JSON.stringify({
                id,
                v,
                path: location.pathname,
                ref: document.referrer,
                ...extra
            });
            navigator.sendBeacon(url, new Blob([body], {
                type: 'application/json'
            }));
        };

        send();

        const flush = () => {
            if (since) {
                active += Date.now() - since;
                since = null;
            }
            send({
                duration: Math.min(3600, Math.round(active / 1000))
            });
        };

        document.addEventListener('visibilitychange', () =>
            document.visibilityState === 'hidden' ? flush() : (since = Date.now()));
        addEventListener('pagehide', flush);
    })();
</script>
