    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirmacion de borrado por delegacion para soportar contenido dinamico AJAX.
        document.addEventListener('click', function (event) {
            var btn = event.target.closest('.btn-eliminar');
            if (!btn) {
                return;
            }

            var nombre = btn.getAttribute('data-nombre') || 'este contacto';
            if (!confirm('Deseas eliminar a "' + nombre + '"? Esta accion no se puede deshacer.')) {
                event.preventDefault();
            }
        });

        // Campos numericos estrictos: evita letras y limita a 8 digitos.
        (function () {
            var digitInputs = document.querySelectorAll('.js-only-digits');
            if (!digitInputs.length) {
                return;
            }

            function normalizeDigits(value) {
                return String(value).replace(/\D/g, '').slice(0, 8);
            }

            digitInputs.forEach(function (input) {
                input.addEventListener('input', function () {
                    this.value = normalizeDigits(this.value);
                });

                input.addEventListener('keydown', function (event) {
                    var allowedKeys = [
                        'Backspace', 'Delete', 'Tab', 'ArrowLeft',
                        'ArrowRight', 'Home', 'End'
                    ];
                    var isCtrlCombo = event.ctrlKey || event.metaKey;
                    if (allowedKeys.includes(event.key) || isCtrlCombo) {
                        return;
                    }

                    var isDigit = /^[0-9]$/.test(event.key);
                    if (!isDigit || this.value.length >= 8) {
                        event.preventDefault();
                    }
                });

                input.addEventListener('paste', function (event) {
                    event.preventDefault();
                    var text = (event.clipboardData || window.clipboardData).getData('text');
                    this.value = normalizeDigits(text);
                });
            });
        })();

        // Modo oscuro persistente.
        (function () {
            var toggle = document.getElementById('themeToggle');
            var storageKey = 'agenda_theme';
            var body = document.body;

            function updateThemeButton(isDark) {
                if (!toggle) {
                    return;
                }
                toggle.innerHTML = isDark
                    ? '<i class="bi bi-sun me-1"></i>Claro'
                    : '<i class="bi bi-moon-stars me-1"></i>Oscuro';
            }

            var stored = localStorage.getItem(storageKey);
            if (stored === 'dark') {
                body.classList.add('theme-dark');
            }
            updateThemeButton(body.classList.contains('theme-dark'));

            if (toggle) {
                toggle.addEventListener('click', function () {
                    body.classList.toggle('theme-dark');
                    var isDark = body.classList.contains('theme-dark');
                    localStorage.setItem(storageKey, isDark ? 'dark' : 'light');
                    updateThemeButton(isDark);
                });
            }
        })();
    </script>
</body>
</html>
