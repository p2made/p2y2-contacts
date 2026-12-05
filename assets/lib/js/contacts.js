/* Contacts workspace: progressive enhancement, no framework or theme overrides. */
(() => {
    'use strict';
    document.addEventListener('submit', event => {
        const form = event.target.closest('[data-category-delete]');
        if (form && !window.confirm(form.dataset.categoryDelete)) event.preventDefault();
    });
    document.querySelectorAll('[data-contacts-workspace]').forEach(root => {
        const categoryForm = root.querySelector('#category-editor, #lookup-editor');
        if (categoryForm) {
            let changed = categoryForm.dataset.initialDirty === '1';
            root.addEventListener('input', event => {
                if (event.target.form === categoryForm) changed = true;
            });
            root.addEventListener('change', event => {
                if (event.target.form === categoryForm) changed = true;
            });
            categoryForm.addEventListener('submit', () => { changed = false; });
            window.addEventListener('beforeunload', event => {
                if (changed) { event.preventDefault(); event.returnValue = ''; }
            });
        }
        const table = root.querySelector('[data-contacts-table]');
        if (table && table.tBodies[0]?.rows.length && window.simpleDatatables) {
            const options = JSON.parse(table.dataset.options || '{}');
            const directory = new simpleDatatables.DataTable(table, options);
            const search = root.querySelector('.datatable-input');
            const storageKey = `p2m-contacts-search:${root.dataset.directoryKey}`;
            // Keep the directory filter while moving between contact cards. A
            // denied storage permission must not prevent using the editor.
            try {
                const previous = sessionStorage.getItem(storageKey);
                if (previous && search) { search.value = previous; directory.search(previous); }
            } catch (_) { /* Host may disable browser storage. */ }
            search?.addEventListener('input', () => {
                try { sessionStorage.setItem(storageKey, search.value); } catch (_) { /* Optional. */ }
            });
        }
        const form = root.querySelector('[data-contact-editor]');
        if (!form) return;
        let dirty = form.dataset.initialDirty === '1';
        let counter = 0;
        form.addEventListener('input', () => { dirty = true; });
        form.addEventListener('change', () => { dirty = true; });
        form.addEventListener('submit', () => { dirty = false; });
        window.addEventListener('beforeunload', event => {
            if (dirty) { event.preventDefault(); event.returnValue = ''; }
        });
        form.addEventListener('click', event => {
            const add = event.target.closest('[data-add-row]');
            if (add) {
                const group = add.dataset.addRow;
                const template = form.querySelector(`template[data-row-template="${group}"]`);
                const holder = form.querySelector(`[data-rows="${group}"]`);
                const key = `new${Date.now()}${counter++}`;
                const fragment = document.createElement('template');
                fragment.innerHTML = template.innerHTML.replaceAll('__key__', key);
                const row = fragment.content.firstElementChild;
                holder.append(fragment.content);
                row.querySelector('input:not([type="hidden"]),select,textarea')?.focus();
                dirty = true;
            }
            const remove = event.target.closest('[data-remove-row]');
            if (remove) {
                const row = remove.closest('[data-repeat-row]');
                const flag = row.querySelector('[data-delete-flag]');
                const deleted = flag.value !== '1';
                flag.value = deleted ? '1' : '0';
                row.querySelector('[data-row-fields]').hidden = deleted;
                row.querySelector('[data-deleted-label]').hidden = !deleted;
                remove.textContent = deleted ? remove.dataset.undoLabel : remove.dataset.removeLabel;
                dirty = true;
            }
        });
    });
})();
