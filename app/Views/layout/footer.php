</main>
<?php if (!empty($isAppPage)): ?>
    </div>
</div>
<?php endif; ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var sidebar = document.getElementById('sidebar');
        var toggle = document.getElementById('sidebarToggle');

        if (!sidebar || !toggle) {
            return;
        }

        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            var expanded = sidebar.classList.contains('collapsed') ? 'false' : 'true';
            toggle.setAttribute('aria-expanded', expanded);
        });

        var accountMenu = document.getElementById('accountMenu');
        var accountButton = document.getElementById('accountMenuButton');

        if (!accountMenu || !accountButton) {
            return;
        }

        accountButton.addEventListener('click', function(event) {
            event.stopPropagation();
            var isOpen = accountMenu.classList.toggle('open');
            accountButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function(event) {
            if (!accountMenu.contains(event.target)) {
                accountMenu.classList.remove('open');
                accountButton.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                accountMenu.classList.remove('open');
                accountButton.setAttribute('aria-expanded', 'false');
                accountButton.focus();
            }
        });
    });
</script>
</body>
</html>
