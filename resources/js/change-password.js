document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-change-password]');

    if (!form) {
        return;
    }

    const passwordInput = form.querySelector('[data-password-input]');
    const confirmInput = form.querySelector('[data-password-confirm]');
    const strengthPanel = form.querySelector('[data-password-strength]');
    const strengthText = form.querySelector('[data-strength-text]');
    const strengthBar = form.querySelector('[data-strength-bar]');
    const matchText = form.querySelector('[data-match-text]');

    form.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);

            if (!input) {
                return;
            }

            input.type = input.type === 'password' ? 'text' : 'password';
            button.setAttribute(
                'aria-label',
                input.type === 'password' ? 'Show password' : 'Hide password',
            );
        });
    });

    const updateRequirement = (key, valid) => {
        const row = form.querySelector(`[data-req="${key}"]`);

        if (!row) {
            return;
        }

        const dot = row.querySelector('.req-dot');

        if (valid) {
            row.classList.remove('text-slate-400');
            row.classList.add('text-emerald-600');
            dot.classList.remove('border-slate-300');
            dot.classList.add('border-emerald-500', 'bg-emerald-50');
            dot.textContent = '✓';
        } else {
            row.classList.add('text-slate-400');
            row.classList.remove('text-emerald-600');
            dot.classList.add('border-slate-300');
            dot.classList.remove('border-emerald-500', 'bg-emerald-50');
            dot.textContent = '';
        }
    };

    const checkMatch = () => {
        if (!confirmInput || !matchText || !passwordInput) {
            return;
        }

        const confirmValue = confirmInput.value;

        if (!confirmValue) {
            matchText.classList.add('hidden');
            return;
        }

        matchText.classList.remove('hidden');

        if (passwordInput.value === confirmValue) {
            matchText.textContent = '✓ Passwords match';
            matchText.className = 'mt-2 text-xs font-medium text-emerald-600';
        } else {
            matchText.textContent = 'Passwords do not match';
            matchText.className = 'mt-2 text-xs font-medium text-red-500';
        }
    };

    const checkPassword = (value) => {
        if (!strengthPanel || !strengthBar || !strengthText) {
            return;
        }

        if (!value) {
            strengthPanel.classList.add('hidden');
            return;
        }

        strengthPanel.classList.remove('hidden');

        const checks = {
            length: value.length >= 8,
            upper: /[A-Z]/.test(value),
            number: /[0-9]/.test(value),
            special: /[^A-Za-z0-9]/.test(value),
        };

        Object.entries(checks).forEach(([key, valid]) => updateRequirement(key, valid));

        const score = Object.values(checks).filter(Boolean).length;
        const widths = ['25%', '50%', '75%', '100%'];
        const labels = ['Weak', 'Fair', 'Good', 'Strong'];
        const colors = [
            'h-full rounded-full bg-amber-500 transition-all duration-300',
            'h-full rounded-full bg-amber-500 transition-all duration-300',
            'h-full rounded-full bg-blue-500 transition-all duration-300',
            'h-full rounded-full bg-emerald-500 transition-all duration-300',
        ];

        const index = Math.max(score - 1, 0);

        strengthBar.style.width = widths[index] || '0%';
        strengthBar.className = colors[index] || colors[0];
        strengthText.textContent = labels[index] || 'Weak';
        strengthText.className =
            'text-xs font-semibold ' +
            (score >= 4 ? 'text-emerald-600' : score >= 3 ? 'text-blue-600' : 'text-amber-600');

        checkMatch();
    };

    passwordInput?.addEventListener('input', (event) => {
        checkPassword(event.target.value);
    });

    confirmInput?.addEventListener('input', checkMatch);
});
