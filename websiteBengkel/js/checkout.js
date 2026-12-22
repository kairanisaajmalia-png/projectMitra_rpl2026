// SIMPAN STRUK PEMBELIAN SEBAGAI PNG
document.addEventListener('DOMContentLoaded', function () {
    const btnSimpan = document.getElementById('btnSimpan');
    if (!btnSimpan) return;

    btnSimpan.addEventListener('click', async function () {
        const struk = document.querySelector('.bill');

        if (!struk || typeof html2canvas === 'undefined') {
            alert('Struk belum bisa disimpan. Periksa koneksi internet lalu muat ulang.');
            return;
        }

        btnSimpan.disabled = true;

        try {
            const canvas = await html2canvas(struk, { scale: 2, backgroundColor: '#ffffff' });
            const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
            const nama = 'Struk-ZIO-MOTOR-' + Date.now() + '.png';
            const file = new File([blob], nama, { type: 'image/png' });
            const diHP = /Android|iPhone|iPad/i.test(navigator.userAgent);

            if (diHP && navigator.canShare && navigator.canShare({ files: [file] })) {
                // HP: buka menu bagikan untuk menyimpan gambar
                await navigator.share({ files: [file] });
            } else {
                // Selain itu: unduh langsung
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = nama;
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(link.href), 1000);
            }
        } catch (error) {
            // AbortError = menu bagikan ditutup pengguna
            if (error.name !== 'AbortError') {
                console.error(error);
                alert('Struk gagal disimpan.');
            }
        } finally {
            btnSimpan.disabled = false;
        }
    });
});