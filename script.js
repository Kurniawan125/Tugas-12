document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('input[name="keyword"]');

    if (!searchInput) return;

    let timer;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);

        const keyword = this.value.trim();

        if (keyword.length < 2) return;

        timer = setTimeout(async function () {
            try {
                const response = await fetch(
                    'suggest-api.php?keyword=' + encodeURIComponent(keyword)
                );

                const result = await response.json();
                console.log('Saran pencarian:', result.data);
            } catch (error) {
                console.error('Saran pencarian gagal:', error);
            }
        }, 300);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    console.log('AnimeCloud berhasil dijalankan.');

    // Konfirmasi ketika pengguna mengklik tombol Watch
    document.querySelectorAll('.btn-detail').forEach(function (button) {
        button.addEventListener('click', function () {
            console.log('Membuka halaman anime...');
        });
    });
});