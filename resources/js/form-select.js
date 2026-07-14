document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select.form-select').forEach((select) => {
        enhanceSelect(select);
    });
});

function enhanceSelect(select) {
    if (select.dataset.enhanced === 'true') {
        return;
    }

    select.dataset.enhanced = 'true';

    const wrapper = document.createElement('div');
    wrapper.className = 'form-select-wrapper';

    if (select.classList.contains('w-fit')) {
        wrapper.classList.add('w-fit');
    } else {
        wrapper.classList.add('w-full');
    }

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'form-select-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');

    if (select.id) {
        trigger.id = `${select.id}-trigger`;
        const label = document.querySelector(`label[for="${select.id}"]`);
        if (label) {
            label.setAttribute('for', trigger.id);
        }
    }

    if (select.hasAttribute('data-modal-focus')) {
        trigger.setAttribute('data-modal-focus', '');
        select.removeAttribute('data-modal-focus');
    }

    const menu = document.createElement('ul');
    menu.className = 'form-select-menu hidden';
    menu.setAttribute('role', 'listbox');
    menu.tabIndex = -1;

    select.classList.add('form-select-native');
    select.parentNode.insertBefore(wrapper, select);
    wrapper.append(select, trigger, menu);

    const syncFromSelect = () => {
        const selected = select.options[select.selectedIndex];
        trigger.textContent = selected?.textContent?.trim() || '';
        rebuildOptions();
    };

    const rebuildOptions = () => {
        menu.replaceChildren();

        Array.from(select.options).forEach((option, index) => {
            const item = document.createElement('li');
            item.className = 'form-select-option';
            item.setAttribute('role', 'option');
            item.dataset.index = String(index);
            item.textContent = option.textContent?.trim() || '';

            if (option.disabled) {
                item.classList.add('is-disabled');
                item.setAttribute('aria-disabled', 'true');
            }

            if (option.selected) {
                item.setAttribute('aria-selected', 'true');
                item.classList.add('is-selected', 'is-highlighted');
            }

            item.addEventListener('click', (event) => {
                event.preventDefault();

                if (option.disabled) {
                    return;
                }

                select.selectedIndex = index;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                syncFromSelect();
                closeMenu();
                trigger.focus();
            });

            menu.appendChild(item);
        });
    };

    const closeOtherMenus = () => {
        document.querySelectorAll('.form-select-wrapper.is-open').forEach((openWrapper) => {
            if (openWrapper === wrapper) {
                return;
            }

            openWrapper.classList.remove('is-open');
            openWrapper.querySelector('.form-select-menu')?.classList.add('hidden');
            openWrapper.querySelector('.form-select-trigger')?.setAttribute('aria-expanded', 'false');
        });
    };

    const openMenu = () => {
        if (select.disabled) {
            return;
        }

        closeOtherMenus();
        rebuildOptions();
        menu.classList.remove('hidden');
        wrapper.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');

        const selected = menu.querySelector('[aria-selected="true"]');
        selected?.scrollIntoView({ block: 'nearest' });
    };

    const closeMenu = () => {
        menu.classList.add('hidden');
        wrapper.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
    };

    const isOpen = () => wrapper.classList.contains('is-open');

    const focusOption = (direction) => {
        const options = Array.from(menu.querySelectorAll('.form-select-option:not(.is-disabled)'));

        if (!options.length) {
            return;
        }

        const current = menu.querySelector('.is-highlighted') || menu.querySelector('[aria-selected="true"]');
        let index = current ? options.indexOf(current) : -1;
        index = (index + direction + options.length) % options.length;

        options.forEach((option) => option.classList.remove('is-highlighted'));
        options[index].classList.add('is-highlighted');
        options[index].scrollIntoView({ block: 'nearest' });
    };

    trigger.addEventListener('click', () => {
        if (isOpen()) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    trigger.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp' || event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();

            if (!isOpen()) {
                openMenu();
                return;
            }

            if (event.key === 'ArrowDown') {
                focusOption(1);
            }

            if (event.key === 'ArrowUp') {
                focusOption(-1);
            }

            if (event.key === 'Enter' || event.key === ' ') {
                menu.querySelector('.is-highlighted')?.click();
            }
        }

        if (event.key === 'Escape' && isOpen()) {
            event.preventDefault();
            event.stopPropagation();
            closeMenu();
        }
    });

    menu.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            closeMenu();
            trigger.focus();
        }

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            focusOption(1);
        }

        if (event.key === 'ArrowUp') {
            event.preventDefault();
            focusOption(-1);
        }

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            menu.querySelector('.is-highlighted')?.click();
        }
    });

    document.addEventListener('click', (event) => {
        if (!wrapper.contains(event.target)) {
            closeMenu();
        }
    });

    select.addEventListener('change', syncFromSelect);

    // Keep the custom label in sync when value is set programmatically (e.g. role modal).
    const descriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
    if (descriptor?.set) {
        Object.defineProperty(select, 'value', {
            get() {
                return descriptor.get.call(this);
            },
            set(next) {
                descriptor.set.call(this, next);
                syncFromSelect();
            },
            configurable: true,
        });
    }

    select.addEventListener('focus', () => {
        trigger.focus();
    });

    trigger.disabled = select.disabled;
    syncFromSelect();
}
