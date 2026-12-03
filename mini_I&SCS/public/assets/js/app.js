const menuButton = document.querySelector('#menuButton');
const sidebar = document.querySelector('.sidebar');

menuButton?.addEventListener('click', () => {
    const isOpen = sidebar?.classList.toggle('open') ?? false;
    menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    document.body.classList.toggle('sidebar-open', isOpen);
});

for (const link of sidebar?.querySelectorAll('a') ?? []) {
    link.addEventListener('click', () => {
        sidebar.classList.remove('open');
        document.body.classList.remove('sidebar-open');
        menuButton?.setAttribute('aria-expanded', 'false');
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && sidebar?.classList.contains('open')) {
        sidebar.classList.remove('open');
        document.body.classList.remove('sidebar-open');
        menuButton?.setAttribute('aria-expanded', 'false');
        menuButton?.focus();
    }
});

document.addEventListener('click', (event) => {
    if (
        sidebar?.classList.contains('open')
        && event.target instanceof Node
        && !sidebar.contains(event.target)
        && event.target !== menuButton
    ) {
        sidebar.classList.remove('open');
        document.body.classList.remove('sidebar-open');
        menuButton?.setAttribute('aria-expanded', 'false');
    }
});

for (const id of ['showProductForm', 'showSupplierForm', 'showMovementForm']) {
    const button = document.querySelector('#' + id);
    const dialogId = id.replace('show', '').replace('Form', '');
    button?.addEventListener('click', () => {
        const dialog = document.querySelector('#' + dialogId.charAt(0).toLowerCase() + dialogId.slice(1) + 'Dialog');
        dialog?.showModal();
    });
}

for (const closeButton of document.querySelectorAll('[data-close]')) {
    closeButton.addEventListener('click', () => {
        document.querySelector('#' + closeButton.dataset.close)?.close();
    });
}

for (const movementType of document.querySelectorAll('select[name="type"]')) {
    const updateMovementType = () => {
        movementType.classList.toggle('stock-in-type', movementType.value === 'in');
        movementType.classList.toggle('stock-out-type', movementType.value === 'out');
    };
    movementType.addEventListener('change', updateMovementType);
    updateMovementType();
}

for (const dialog of document.querySelectorAll('dialog')) {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
}

const search = document.querySelector('#productSearch');
const productTable = document.querySelector('#productTable tbody');
let searchTimer;

search?.addEventListener('input', () => {
    window.clearTimeout(searchTimer);
    searchTimer = window.setTimeout(async () => {
        const query = search.value.trim();
        try {
            const response = await fetch('index.php?page=api-products&q=' + encodeURIComponent(query));
            if (!response.ok) throw new Error('Search request failed');
            const products = await response.json();

            productTable.innerHTML = products.length
                ? products.map((product) => {
                    const low = Number(product.current_stock) <= Number(product.reorder_level);
                    return `<tr>
                        <td><strong>${escapeHtml(product.name)}</strong><small>${escapeHtml(product.sku)}</small></td>
                        <td>${escapeHtml(product.category || 'Uncategorized')}</td>
                        <td>RWF ${Number(product.unit_price).toFixed(2)}</td>
                        <td>${Number(product.current_stock)}</td>
                        <td>${Number(product.reorder_level)}</td>
                        <td><span class="badge ${low ? 'danger' : 'success'}">${low ? 'Low' : 'Healthy'}</span></td>
                    </tr>`;
                }).join('')
                : '<tr><td colspan="6" class="empty">No matching products.</td></tr>';
        } catch (error) {
            productTable.innerHTML = '<tr><td colspan="6" class="empty">Live search is unavailable.</td></tr>';
        }
    }, 250);
});

function escapeHtml(value) {
    const element = document.createElement('span');
    element.textContent = String(value);
    return element.innerHTML;
}

for (const form of document.querySelectorAll('form')) {
    form.addEventListener('submit', (event) => {
        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
            event.preventDefault();
            return;
        }

        const invalid = form.querySelector(':invalid');
        if (invalid) {
            event.preventDefault();
            invalid.reportValidity();
            return;
        }

        const submitButton = form.querySelector('[type="submit"]');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            submitButton.dataset.originalText = submitButton.textContent;
            submitButton.textContent = 'Please wait...';
        }
    });
}

for (const alert of document.querySelectorAll('.alert')) {
    window.setTimeout(() => {
        alert.classList.add('is-dismissing');
        window.setTimeout(() => alert.remove(), 180);
    }, 5000);
}
