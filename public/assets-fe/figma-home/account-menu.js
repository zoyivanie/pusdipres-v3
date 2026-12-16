(() => {
    const account = document.querySelector('.ph-account');
    if (!account) return;
    const trigger = account.querySelector('summary');
    account.querySelectorAll('img').forEach(image => {
        const fallback = () => {
            if (image.src !== account.dataset.placeholder) image.src = account.dataset.placeholder;
        };
        image.addEventListener('error', fallback, { once: true });
        if (image.complete && !image.naturalWidth) fallback();
    });
    account.addEventListener('toggle', () => {
        if (!account.open) return;
        document.querySelectorAll('#ph-nav details[open]').forEach(item => { item.open = false; });
        document.querySelector('#ph-nav')?.classList.remove('is-open');
        document.querySelector('.ph-menu-toggle')?.setAttribute('aria-expanded', 'false');
    });
    function closeOutside(event) {
        if (account.open && !account.contains(event.target)) account.open = false;
    }
    document.addEventListener('click', closeOutside);
    document.addEventListener('focusin', closeOutside);
    document.addEventListener('keydown', event => {
        if (account.open && event.key === 'Escape') {
            account.open = false;
            trigger.focus();
        }
    });
})();
