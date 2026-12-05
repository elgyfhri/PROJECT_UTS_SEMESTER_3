const confirmModal = document.getElementById('confirm-modal');
const confirmMessage = document.getElementById('confirm-modal-message');
const confirmAccept = document.querySelector('[data-confirm-accept]');
const confirmCancel = document.querySelector('[data-confirm-cancel]');

let pendingForm = null;

const closeConfirmModal = () => {
    if (!confirmModal) {
        return;
    }

    confirmModal.classList.add('hidden');
    confirmModal.classList.remove('flex');
    confirmModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('overflow-hidden');
    pendingForm = null;
};

const openConfirmModal = (form) => {
    if (!confirmModal || !confirmMessage) {
        return;
    }

    pendingForm = form;
    confirmMessage.textContent = form.dataset.confirm || 'Data yang dihapus tidak dapat dikembalikan.';
    confirmModal.classList.remove('hidden');
    confirmModal.classList.add('flex');
    confirmModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('overflow-hidden');
    confirmAccept?.focus();
};

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.matches('form[data-confirm]')) {
        return;
    }

    if (form.dataset.confirmed === 'true') {
        form.dataset.confirmed = 'false';

        return;
    }

    event.preventDefault();
    openConfirmModal(form);
});

confirmAccept?.addEventListener('click', () => {
    const form = pendingForm;

    if (!form) {
        return;
    }

    form.dataset.confirmed = 'true';
    closeConfirmModal();
    form.requestSubmit();
});

confirmCancel?.addEventListener('click', closeConfirmModal);

confirmModal?.addEventListener('click', (event) => {
    if (event.target === confirmModal) {
        closeConfirmModal();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && confirmModal && !confirmModal.classList.contains('hidden')) {
        closeConfirmModal();
    }
});

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-password-toggle]');

    if (!toggle) {
        return;
    }

    const input = toggle.parentElement?.querySelector('input');

    if (!input) {
        return;
    }

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    toggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
});

document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-photo-input]');

    if (!input || !input.files?.[0]) {
        return;
    }

    const preview = document.querySelector('[data-photo-preview]');
    const placeholder = document.querySelector('[data-photo-placeholder]');

    if (!preview) {
        return;
    }

    preview.src = URL.createObjectURL(input.files[0]);
    preview.classList.remove('hidden');
    placeholder?.classList.add('hidden');
});
