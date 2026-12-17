<!-- Theme: runs before the page paints, so there is no flash of the wrong theme. Light is the default; the choice is kept in this browser. -->
<script>
    (function () {
        var stored = null;

        try {
            stored = localStorage.getItem('theme');
        } catch (e) {}

        var apply = function (dark) {
            document.documentElement.classList.toggle('dark', dark);

            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', dark ? '#12100f' : '#dc2626');
            }

            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: dark } }));
        };

        apply(stored === 'dark');

        window.setTheme = function (theme) {
            try {
                localStorage.setItem('theme', theme);
            } catch (e) {}

            apply(theme === 'dark');
        };
    })();
</script>
<?php /**PATH /var/www/html/resources/views/layouts/partials/theme-init.blade.php ENDPATH**/ ?>