
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-notaris-ppat');
    const tombol = document.getElementById('simpan-data-notaris');
    const pesan = document.getElementById('pesan-simpan-notaris');

    if (!form || !tombol || !pesan) return;

    let sedangMenyimpan = false;

    function tampilkanPesan(message, berhasil = true) {
        pesan.textContent = message;

        pesan.classList.remove(
            'hidden',
            'bg-green-50',
            'text-green-700',
            'bg-red-50',
            'text-red-700'
        );

        pesan.classList.add(
            berhasil ? 'bg-green-50' : 'bg-red-50',
            berhasil ? 'text-green-700' : 'text-red-700'
        );

        pesan.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (sedangMenyimpan) return;

        sedangMenyimpan = true;
        tombol.disabled = true;
        tombol.textContent = 'Memeriksa penyimpanan...';
        pesan.classList.add('hidden');

        try {
            const token = form.querySelector(
                'input[name="_token"]'
            )?.value;

            if (!token) {
                throw new Error('Token keamanan tidak ditemukan.');
            }

            const response = await fetch(form.action, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData()
            });

            const data = await response.json();

            if (!response.ok || data.success !== true) {
                throw new Error(
                    data.message || 'Konfirmasi penyimpanan gagal.'
                );
            }

            tampilkanPesan(
                data.message || 'Data Notaris & PPAT berhasil dikonfirmasi.'
            );

        } catch (error) {
            console.error('Gagal menyimpan:', error);

            tampilkanPesan(
                error.message || 'Terjadi kesalahan saat menyimpan.',
                false
            );

        } finally {
            sedangMenyimpan = false;
            tombol.disabled = false;
            tombol.textContent = 'Simpan Data Notaris & PPAT';
        }
    });
});
