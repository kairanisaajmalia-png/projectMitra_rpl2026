document.addEventListener('DOMContentLoaded', function () {
  const form      = document.getElementById('formDaftar');
  const nama      = document.getElementById('nama');
  const username  = document.getElementById('username');
  const password  = document.getElementById('password');
  const password2 = document.getElementById('password2');
  const tombol    = form.querySelector('button[name="daftar"]');

  nama.focus();

  // Username: 4-30 karakter, huruf/angka/underscore (sama dengan aturan di server)
  function cekUsername() {
    const ok = /^[a-zA-Z0-9_]{4,30}$/.test(username.value.trim());
    username.setCustomValidity(
      ok || username.value === ''
        ? ''
        : 'Username 4-30 karakter: huruf, angka, atau underscore.'
    );
  }

  // Konfirmasi kata sandi harus sama
  function cekSandi() {
    password.setCustomValidity(
      password.value.length >= 6 || password.value === ''
        ? ''
        : 'Kata sandi minimal 6 karakter.'
    );
    password2.setCustomValidity(
      password2.value === password.value ? '' : 'Konfirmasi kata sandi tidak sama.'
    );
  }

  username.addEventListener('input', cekUsername);
  password.addEventListener('input', cekSandi);
  password2.addEventListener('input', cekSandi);

  form.addEventListener('submit', function () {
    nama.value     = nama.value.trim();
    username.value = username.value.trim();

    // Cegah klik ganda
    const hidden = document.createElement('input');
    hidden.type  = 'hidden';
    hidden.name  = 'daftar';
    hidden.value = '1';
    form.appendChild(hidden);

    tombol.disabled = true;
    tombol.textContent = 'MEMPROSES...';
  });
});