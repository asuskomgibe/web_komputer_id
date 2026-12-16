(() => {
    'use strict';

    const shell = document.getElementById('appShell');
    const actionDialog = document.getElementById('actionModal');
    const actionBody = document.getElementById('actionModalBody');
    const confirmDialog = document.getElementById('confirmDialog');
    const confirmMessage = document.getElementById('confirmDialogMessage');
    const confirmAccept = document.querySelector('[data-confirm-accept]');
    let pendingForm = null;

    const showDialog = (dialog) => {
        if (dialog && typeof dialog.showModal === 'function' && !dialog.open) dialog.showModal();
    };

    const closeDialog = (dialog) => {
        if (dialog?.open) dialog.close();
    };

    // Branded custom select controls. The original select remains in the form,
    // so CI4 receives the same field names and values as before.
    let selectSequence = 0;
    const closeCustomSelect = (wrapper) => {
        if (!wrapper) return;
        wrapper.classList.remove('is-open', 'opens-up');
        const trigger = wrapper.querySelector('.select-trigger');
        const menu = wrapper.querySelector('.select-menu');
        trigger?.setAttribute('aria-expanded', 'false');
        if (menu) menu.hidden = true;
    };

    const enhanceCustomSelects = (root = document) => {
        root.querySelectorAll('select:not([multiple]):not([data-no-custom-select])').forEach((select) => {
            if (select.dataset.customSelectReady === '1') return;
            select.dataset.customSelectReady = '1';
            selectSequence += 1;

            const wrapper = document.createElement('div');
            wrapper.className = 'select-enhanced';
            if (select.disabled) wrapper.classList.add('is-disabled');

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'select-trigger';
            trigger.setAttribute('role', 'combobox');
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.setAttribute('aria-controls', `select-menu-${selectSequence}`);
            trigger.setAttribute('aria-label', select.getAttribute('aria-label') || select.closest('label')?.childNodes?.[0]?.textContent?.trim() || 'Pilih opsi');
            trigger.disabled = select.disabled;

            const value = document.createElement('span');
            value.className = 'select-value';
            const arrow = document.createElement('span');
            arrow.className = 'select-chevron';
            arrow.setAttribute('aria-hidden', 'true');
            trigger.append(value, arrow);

            const menu = document.createElement('div');
            menu.className = 'select-menu';
            menu.id = `select-menu-${selectSequence}`;
            menu.setAttribute('role', 'listbox');
            menu.hidden = true;

            const nativeParent = select.parentNode;
            nativeParent.insertBefore(wrapper, select);
            wrapper.append(select, trigger, menu);
            select.classList.add('select-native');
            select.setAttribute('aria-hidden', 'true');
            select.tabIndex = -1;

            const optionButtons = [];
            Array.from(select.options).forEach((option, index) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'select-option';
                item.setAttribute('role', 'option');
                item.dataset.index = String(index);
                item.dataset.value = option.value;
                item.textContent = option.textContent.trim();
                item.disabled = option.disabled;
                item.tabIndex = -1;
                item.id = `${menu.id}-option-${index}`;
                item.addEventListener('click', (event) => {
                    event.preventDefault();
                    if (item.disabled) return;
                    select.selectedIndex = index;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    closeCustomSelect(wrapper);
                    trigger.focus();
                });
                menu.append(item);
                optionButtons.push(item);
            });

            let activeIndex = Math.max(0, select.selectedIndex);
            const enabledOptions = () => optionButtons.filter((item) => !item.disabled);
            const syncValue = () => {
                const chosen = select.options[select.selectedIndex];
                value.textContent = chosen ? chosen.textContent.trim() : 'Pilih opsi';
                optionButtons.forEach((item, index) => {
                    const selected = index === select.selectedIndex;
                    item.classList.toggle('is-selected', selected);
                    item.setAttribute('aria-selected', selected ? 'true' : 'false');
                });
                activeIndex = Math.max(0, select.selectedIndex);
                trigger.title = value.textContent;
            };
            const setActive = (index) => {
                const options = enabledOptions();
                if (!options.length) return;
                const target = options[Math.max(0, Math.min(index, options.length - 1))];
                activeIndex = Number(target.dataset.index);
                optionButtons.forEach((item) => item.classList.toggle('is-active', item === target));
                trigger.setAttribute('aria-activedescendant', target.id);
                target.scrollIntoView({ block: 'nearest' });
            };
            const openCustomSelect = () => {
                if (select.disabled) return;
                document.querySelectorAll('.select-enhanced.is-open').forEach((other) => {
                    if (other !== wrapper) closeCustomSelect(other);
                });
                wrapper.classList.add('is-open');
                menu.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                const rect = wrapper.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                wrapper.classList.toggle('opens-up', spaceBelow < Math.min(menu.scrollHeight || 260, 260) + 20 && rect.top > spaceBelow);
                setActive(activeIndex);
            };
            const toggleCustomSelect = () => {
                if (wrapper.classList.contains('is-open')) closeCustomSelect(wrapper);
                else openCustomSelect();
            };

            trigger.addEventListener('click', toggleCustomSelect);
            trigger.addEventListener('keydown', (event) => {
                const options = enabledOptions();
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    if (!wrapper.classList.contains('is-open')) openCustomSelect();
                    const current = options.findIndex((item) => Number(item.dataset.index) === activeIndex);
                    setActive(current + (event.key === 'ArrowDown' ? 1 : -1));
                } else if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    if (!wrapper.classList.contains('is-open')) openCustomSelect();
                    setActive(event.key === 'Home' ? 0 : options.length - 1);
                } else if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    if (!wrapper.classList.contains('is-open')) openCustomSelect();
                    else {
                        const chosen = optionButtons[activeIndex];
                        chosen?.click();
                    }
                } else if (event.key === 'Escape') {
                    closeCustomSelect(wrapper);
                }
            });

            select.addEventListener('change', syncValue);
            select.form?.addEventListener('reset', () => window.setTimeout(syncValue, 0));
            syncValue();
        });
    };

    // Indonesian Rupiah input: show thousand separators while submitting raw digits to CI4.
    const onlyDigits = (value) => String(value ?? '').replace(/\D/g, '');
    const formatThousands = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const enhanceRupiahInputs = (root = document) => {
        root.querySelectorAll('[data-rupiah-input]').forEach((input) => {
            if (input.dataset.rupiahReady === '1') return;
            const hidden = input.closest('label')?.querySelector('[data-rupiah-value]');
            if (!hidden) return;
            input.dataset.rupiahReady = '1';

            const syncValue = (preserveCaret = false) => {
                const oldValue = input.value;
                const oldCaret = preserveCaret && typeof input.selectionStart === 'number'
                    ? input.selectionStart
                    : oldValue.length;
                const digitsBeforeCaret = onlyDigits(oldValue.slice(0, oldCaret)).length;
                const digits = onlyDigits(oldValue);
                const formatted = formatThousands(digits);
                input.value = formatted;
                hidden.value = digits;

                if (preserveCaret && document.activeElement === input && typeof input.setSelectionRange === 'function') {
                    let caret = 0;
                    let seenDigits = 0;
                    while (caret < formatted.length && seenDigits < digitsBeforeCaret) {
                        if (/\d/.test(formatted[caret])) seenDigits += 1;
                        caret += 1;
                    }
                    while (formatted[caret] === '.') caret += 1;
                    input.setSelectionRange(caret, caret);
                }
            };

            input.addEventListener('input', () => syncValue(true));
            input.addEventListener('paste', () => window.setTimeout(() => syncValue(true), 0));
            input.form?.addEventListener('submit', () => syncValue(false));
            input.form?.addEventListener('reset', () => window.setTimeout(() => syncValue(false), 0));
            syncValue(false);
        });
    };

    enhanceCustomSelects(document);
    enhanceRupiahInputs(document);
    document.addEventListener('click', (event) => {
        if (event.target.closest('.select-enhanced')) return;
        document.querySelectorAll('.select-enhanced.is-open').forEach(closeCustomSelect);
    });

    // Responsive sidebar.
    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => shell?.classList.toggle('sidebar-open'));
    });
    document.addEventListener('click', (event) => {
        if (shell?.classList.contains('sidebar-open') && !event.target.closest('#sidebar') && !event.target.closest('[data-sidebar-toggle]')) {
            shell.classList.remove('sidebar-open');
        }
    });

    // Flash messages close smoothly and disappear after a short interval.
    document.querySelectorAll('[data-alert-close]').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('[data-alert]');
            alert?.classList.add('is-leaving');
            window.setTimeout(() => alert?.remove(), 220);
        });
    });
    document.querySelectorAll('[data-alert]').forEach((alert) => {
        window.setTimeout(() => {
            if (!alert.isConnected) return;
            alert.classList.add('is-leaving');
            window.setTimeout(() => alert.remove(), 220);
        }, 6500);
    });

    // Theme preference (light by default) is kept on this browser only.
    const themeButton = document.querySelector('[data-theme-toggle]');
    const applyTheme = (theme) => {
        document.documentElement.dataset.theme = theme;
        if (themeButton) {
            themeButton.querySelector('.theme-icon').textContent = theme === 'dark' ? '☀' : '☾';
            themeButton.setAttribute('aria-label', theme === 'dark' ? 'Gunakan tema terang' : 'Gunakan tema gelap');
            themeButton.title = theme === 'dark' ? 'Gunakan tema terang' : 'Gunakan tema gelap';
        }
    };
    let savedTheme = 'light';
    try { savedTheme = localStorage.getItem('mcid-theme') || 'light'; } catch (_) { /* Storage may be disabled. */ }
    applyTheme(savedTheme === 'dark' ? 'dark' : 'light');
    themeButton?.addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
        try { localStorage.setItem('mcid-theme', nextTheme); } catch (_) { /* Keep this session's theme. */ }
    });

    // Open Add/Edit forms in a modal while keeping existing CI4 routes and POST handlers.
    const openActionModal = (title, subtitle = '') => {
        actionDialog?.classList.remove('is-product-form', 'is-product-detail');
        document.getElementById('actionModalTitle').textContent = title || 'Formulir';
        document.getElementById('actionModalSubtitle').textContent = subtitle || 'Lengkapi informasi berikut.';
        if (actionBody) actionBody.innerHTML = '<div class="modal-loading"><span class="loading-spinner"></span><span>Memuat konten...</span></div>';
        showDialog(actionDialog);
    };

    const openFormInModal = async (url) => {
        openActionModal('Memuat formulir', 'Mohon tunggu sebentar.');
        try {
            const response = await fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Formulir tidak dapat dimuat.');
            const html = await response.text();
            const page = new DOMParser().parseFromString(html, 'text/html');
            const formPanel = page.querySelector('.form-panel');
            if (!formPanel || !formPanel.querySelector('form')) throw new Error('Formulir tidak ditemukan.');
            const title = page.querySelector('.page-intro h2')?.textContent?.trim() || 'Formulir';
            const subtitle = page.querySelector('.page-intro p')?.textContent?.trim() || 'Lengkapi informasi berikut.';
            actionDialog?.classList.toggle('is-product-form', Boolean(formPanel.querySelector('.product-form-grid')));
            document.getElementById('actionModalTitle').textContent = title;
            document.getElementById('actionModalSubtitle').textContent = subtitle;
            actionBody.replaceChildren(formPanel.cloneNode(true));
            enhanceCustomSelects(actionBody);
            enhanceRupiahInputs(actionBody);
            actionBody.querySelector('input:not([type="hidden"]):not([disabled]), textarea, .select-trigger')?.focus({ preventScroll: true });
        } catch (error) {
            closeDialog(actionDialog);
            window.location.href = url;
        }
    };

    const openTransactionPreview = async (url) => {
        openActionModal('Detail transaksi', 'Memuat rincian transaksi.');
        try {
            const response = await fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Detail tidak dapat dimuat.');
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const heading = page.querySelector('.page-intro h2')?.textContent?.trim() || 'Detail transaksi';
            const summary = page.querySelector('.detail-summary');
            const panel = page.querySelector('.detail-summary + .panel');
            const danger = page.querySelector('.danger-zone, .alert-error');
            if (!summary || !panel) throw new Error('Rincian transaksi tidak ditemukan.');
            document.getElementById('actionModalTitle').textContent = heading;
            document.getElementById('actionModalSubtitle').textContent = 'Ringkasan pembayaran dan rincian barang.';
            actionBody.replaceChildren(summary.cloneNode(true), panel.cloneNode(true));
            if (danger) actionBody.append(danger.cloneNode(true));
            const actions = page.querySelector('.page-intro .page-actions');
            if (actions) actionBody.append(actions.cloneNode(true));
        } catch (error) {
            closeDialog(actionDialog);
            window.location.href = url;
        }
    };

    const openProductDetail = async (url) => {
        openActionModal('Detail produk', 'Memuat informasi produk.');
        try {
            const response = await fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Detail produk tidak dapat dimuat.');
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const panel = page.querySelector('.product-detail-panel');
            const heading = page.querySelector('.page-intro h2')?.textContent?.trim() || 'Detail produk';
            const subtitle = page.querySelector('.page-intro p')?.textContent?.trim() || 'Informasi produk.';
            if (!panel) throw new Error('Panel detail produk tidak ditemukan.');
            actionDialog?.classList.add('is-product-detail');
            document.getElementById('actionModalTitle').textContent = heading;
            document.getElementById('actionModalSubtitle').textContent = subtitle;
            actionBody.replaceChildren(panel.cloneNode(true));
            const actions = page.querySelector('.page-intro .page-actions');
            if (actions) actionBody.append(actions.cloneNode(true));
        } catch (error) {
            closeDialog(actionDialog);
            window.location.href = url;
        }
    };

    document.addEventListener('click', (event) => {
        const productDetailLink = event.target.closest('[data-product-detail]');
        if (productDetailLink) {
            event.preventDefault();
            openProductDetail(productDetailLink.href);
            return;
        }
        const formLink = event.target.closest('[data-modal-link]');
        if (formLink) {
            event.preventDefault();
            openFormInModal(formLink.href);
            return;
        }
        const previewLink = event.target.closest('[data-preview-link]');
        if (previewLink) {
            event.preventDefault();
            openTransactionPreview(previewLink.href);
            return;
        }
        const closeAction = event.target.closest('[data-action-modal-close], [data-modal-close]');
        if (closeAction && actionDialog?.open) {
            event.preventDefault();
            closeDialog(actionDialog);
            return;
        }
        const categoryButton = event.target.closest('[data-edit-category]');
        if (categoryButton) {
            const id = categoryButton.dataset.id;
            const name = categoryButton.dataset.name || '';
            const form = document.getElementById('categoryEditForm');
            const input = document.getElementById('categoryEditName');
            if (form && input) {
                form.action = categoryButton.dataset.url || form.action;
                input.value = name;
                showDialog(document.getElementById('categoryEditDialog'));
                window.setTimeout(() => input.focus(), 80);
            }
        }
    });

    // All destructive or consequential form actions use the same branded confirmation popup.
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form');
        if (!form) return;
        if (form.dataset.confirm && form.dataset.confirmBypassed !== '1') {
            event.preventDefault();
            pendingForm = form;
            confirmMessage.textContent = form.dataset.confirm;
            showDialog(confirmDialog);
            return;
        }
        if (form.dataset.confirmBypassed === '1') delete form.dataset.confirmBypassed;
        const submitter = event.submitter;
        if (submitter && submitter.classList.contains('btn')) {
            submitter.classList.add('is-loading');
            submitter.dataset.originalLabel = submitter.textContent.trim();
            submitter.innerHTML = '<span class="button-spinner"></span> Memproses...';
            submitter.disabled = true;
        }
    });

    confirmAccept?.addEventListener('click', () => {
        if (!pendingForm) return closeDialog(confirmDialog);
        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmBypassed = '1';
        closeDialog(confirmDialog);
        if (typeof form.requestSubmit === 'function') form.requestSubmit();
        else form.submit();
    });
    document.querySelector('[data-confirm-cancel]')?.addEventListener('click', () => {
        pendingForm = null;
        closeDialog(confirmDialog);
    });

    // Category forms and existing payment dialogs share the same close/backdrop behavior.
    document.querySelectorAll('[data-open-dialog]').forEach((button) => {
        button.addEventListener('click', () => showDialog(document.getElementById(button.getAttribute('data-open-dialog'))));
    });
    document.querySelectorAll('[data-close-dialog]').forEach((button) => {
        button.addEventListener('click', () => closeDialog(button.closest('dialog')));
    });
    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) closeDialog(dialog);
        });
    });

    // Cash payment: format the visible amount as Indonesian Rupiah while the
    // hidden field keeps raw digits for the existing CI4 checkout controller.
    const amount = document.getElementById('cashReceived');
    const amountRaw = document.getElementById('cashReceivedValue');
    const change = document.getElementById('cashChange');
    const changeBox = change?.closest('.change-box');
    const changeLabel = changeBox?.querySelector('span');
    const submit = document.getElementById('cashSubmit');
    const cashForm = document.getElementById('cashForm');
    if (amount && amountRaw && change && submit) {
        const total = Number(amount.dataset.min || 0);
        const format = (value) => 'Rp' + Math.max(0, value).toLocaleString('id-ID');
        const updateChange = () => {
            const raw = onlyDigits(amountRaw.value);
            const hasValue = raw.length > 0;
            const received = hasValue ? Number(raw) : 0;
            const sufficient = hasValue && received >= total;

            if (!hasValue) {
                if (changeLabel) changeLabel.textContent = 'Kembalian';
                change.textContent = '—';
            } else if (!sufficient) {
                if (changeLabel) changeLabel.textContent = 'Uang kurang';
                change.textContent = format(total - received);
            } else {
                if (changeLabel) changeLabel.textContent = 'Kembalian';
                change.textContent = format(received - total);
            }

            changeBox?.classList.toggle('is-short', hasValue && !sufficient);
            changeBox?.classList.toggle('is-ready', sufficient);
            submit.disabled = !sufficient;
            submit.classList.toggle('is-disabled', !sufficient);
        };
        amount.addEventListener('input', updateChange);
        cashForm?.addEventListener('submit', (event) => {
            updateChange();
            if (!amountRaw.value || Number(onlyDigits(amountRaw.value)) < total) event.preventDefault();
        });
        updateChange();
    }

    // New product codes are generated by the server and filled into the form on load.

    // Add lightweight entrance animation to page elements.
    document.querySelectorAll('.page-intro, .stats-grid, .panel, .dashboard-grid').forEach((element, index) => {
        element.style.setProperty('--enter-delay', `${Math.min(index * 45, 180)}ms`);
        element.classList.add('animate-in');
    });
})();
