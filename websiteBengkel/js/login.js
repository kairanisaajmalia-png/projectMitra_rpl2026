
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formLogin');
    const username = document.getElementById('username');
    const password = document.getElementById('password');

    // =====================================
    // CEK ELEMEN FORM
    // =====================================

    if (!form || !username || !password) {
        return;
    }

    const tombol = form.querySelector('button[name="login"]');

    // =====================================
    // FOKUS OTOMATIS
    // =====================================

    if (username.value.trim() !== '') {
        password.focus();
    } else {
        username.focus();
    }

    // =====================================
    // PROSES SUBMIT FORM
    // =====================================

    form.addEventListener('submit', function () {

        // Rapikan username
        username.value = username.value.trim();

        // Tambahkan input hidden agar nama login tetap terkirim
        if (!form.querySelector('input[name="login"]')) {

            const hidden = document.createElement('input');

            hidden.type = 'hidden';
            hidden.name = 'login';
            hidden.value = '1';

            form.appendChild(hidden);
        }

        // Cegah klik berulang
        if (tombol) {
            tombol.disabled = true;
            tombol.textContent = 'MEMPROSES...';
        }

    });

});


// =====================================
// TUTUP NOTIFIKASI
// =====================================

function tutupNotify() {

    const notify = document.getElementById('notifyBox');

    if (notify) {

        notify.style.opacity = '0';

        setTimeout(function () {
            notify.remove();
        }, 200);

    }

}
