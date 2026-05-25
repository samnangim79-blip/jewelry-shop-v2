/**
 * Jewelry Shop admin glue:
 *  - SweetAlert2 confirmation triggered from Livewire via "swal:confirm" event
 *  - Auto initialise Flatpickr / Tom Select on every Livewire render
 *  - Language switching event (no full reload)
 */
(function () {
    'use strict';

    // ----- helpers -----------------------------------------------------------
    function initFlatpickr(root) {
        if (!window.flatpickr) return;
        root.querySelectorAll('.flatpickr-input:not(.flatpickr-bound), [data-flatpickr]:not(.flatpickr-bound)').forEach(function (el) {
            try {
                var opts = {};
                if (el.dataset.flatpickr) {
                    try { opts = JSON.parse(el.dataset.flatpickr); } catch (e) { opts = {}; }
                }
                if (el.classList.contains('flatpickr-datetime')) opts.enableTime = true;
                if (el.classList.contains('flatpickr-time')) { opts.noCalendar = true; opts.enableTime = true; }
                window.flatpickr(el, opts);
                el.classList.add('flatpickr-bound');
            } catch (e) { console.error('flatpickr init failed', e); }
        });
    }

    function destroyTomSelect(el) {
        if (el.tomselect) {
            try { el.tomselect.destroy(); } catch (e) {}
        }
    }

    function initTomSelect(root) {
        if (!window.TomSelect) return;
        root.querySelectorAll('.tom-select:not([data-ts-bound])').forEach(function (el) {
            try {
                var opts = {
                    allowEmptyOption: true,
                    create: el.dataset.tsCreate === 'true',
                };
                if (el.dataset.tsPlaceholder) opts.placeholder = el.dataset.tsPlaceholder;
                new window.TomSelect(el, opts);
                el.setAttribute('data-ts-bound', '1');
            } catch (e) { console.error('TomSelect init failed', e); }
        });
    }

    function initAll(root) {
        root = root || document;
        initFlatpickr(root);
        initTomSelect(root);
    }

    document.addEventListener('DOMContentLoaded', function () { initAll(document); });

    // ----- Livewire integration ---------------------------------------------
    document.addEventListener('livewire:init', function () {
        // Re-init pickers after every Livewire dom update
        Livewire.hook('morph.updated', function ({ el }) { initAll(el); });
        Livewire.hook('commit', ({ succeed }) => {
            succeed(() => requestAnimationFrame(() => initAll(document)));
        });

        // SweetAlert2 confirm — dispatched from Livewire via $this->dispatch('swal:confirm', ...)
        Livewire.on('swal:confirm', function (payload) {
            var data = Array.isArray(payload) ? payload[0] : payload;
            if (!window.Swal) {
                if (confirm(data.text || 'Are you sure?')) {
                    Livewire.dispatch(data.event || 'confirmed', data.params || {});
                }
                return;
            }
            Swal.fire({
                title: data.title || 'Are you sure?',
                text: data.text || '',
                icon: data.icon || 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: data.confirmButtonText || 'Yes, delete it!',
                cancelButtonText: data.cancelButtonText || 'Cancel',
            }).then(function (result) {
                if (result.isConfirmed) {
                    Livewire.dispatch(data.event || 'confirmed', data.params || {});
                }
            });
        });

        // Simple "toast" success / error events fallback to SweetAlert if PHPFlasher isn't configured.
        Livewire.on('swal:toast', function (payload) {
            var data = Array.isArray(payload) ? payload[0] : payload;
            if (!window.Swal) return;
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: data.timer || 3000,
                icon: data.icon || 'success',
                title: data.title || 'Done',
            });
        });

        // Language switch — soft-navigate the current URL via Livewire so the
        // sidebar, header and other Blade-rendered partials pick up the new locale
        // without a hard browser refresh.
        Livewire.on('locale-changed', function (payload) {
            var data = Array.isArray(payload) ? payload[0] : payload;
            if (!data || !data.locale) return;
            document.documentElement.lang = data.locale;
            document.documentElement.setAttribute('data-locale', data.locale);
            if (typeof Livewire.navigate === 'function') {
                Livewire.navigate(window.location.href);
            } else {
                window.location.reload();
            }
        });
    });

    // expose for manual init from Alpine/inline if needed
    window.JewelryAdmin = { initAll: initAll };
})();
