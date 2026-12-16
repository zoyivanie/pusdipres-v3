(() => {
    function failure(status, data) {
        if (status === 422 && data?.errors) {
            return Object.values(data.errors).flat().join('\n');
        }
        if (status === 419) return 'Sesi berakhir. Muat ulang halaman lalu coba lagi.';
        if (status === 429) return 'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.';
        if (status === 503 && data?.code === 'registration_role_missing') {
            return 'Pendaftaran belum tersedia. Minta admin memeriksa peran Umum.';
        }
        if (status >= 500) return 'Server gagal memproses permintaan (' + status + '). Silakan hubungi admin.';
        return 'Respons server tidak sesuai. Muat ulang halaman dan coba lagi.';
    }

    document.querySelectorAll('form[data-public-auth]').forEach(form => {
        const register = form.dataset.publicAuth === 'register';
        const output = register ? document.getElementById('form-messages') : form.querySelector('[data-auth-error]');
        const submit = form.querySelector('button[type="submit"]');
        const overlay = form.querySelector('.form-process');

        function show(message, success = false) {
            output.textContent = message;
            output.style.whiteSpace = 'pre-line';
            if (register) output.className = success ? 'alert alert-success' : 'alert alert-danger';
            output.hidden = false;
            output.focus({preventScroll: true});
            output.scrollIntoView({block: 'center'});
        }

        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (submit.disabled) return;
            output.hidden = true;
            if (register && window.jQuery?.fn.valid && !window.jQuery(form).valid()) return;

            submit.disabled = true;
            overlay?.classList.remove('hidden');
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                    body: new FormData(form),
                    credentials: 'same-origin'
                });
                const data = await response.json().catch(() => null);
                if (!response.ok || data?.success !== true) {
                    show(failure(response.status, data));
                } else if (register) {
                    clearAllFormFields();
                    hideForm();
                    show(data.message, true);
                } else {
                    window.location.assign(data.redirect_url);
                }
            } catch {
                show('Tidak dapat menghubungi server. Periksa koneksi lalu coba lagi.');
            } finally {
                overlay?.classList.add('hidden');
                submit.disabled = false;
            }
        });
    });
})();
