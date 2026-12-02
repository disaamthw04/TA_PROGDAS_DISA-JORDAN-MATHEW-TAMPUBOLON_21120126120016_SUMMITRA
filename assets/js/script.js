// Interaksi ringan: tanggal kembali minimal sehari setelah tanggal mulai.
document.addEventListener('DOMContentLoaded', function () {
    const start = document.querySelector('input[name="tanggal_sewa"]');
    const end = document.querySelector('input[name="tanggal_kembali"]');
    if (start && end) {
        start.addEventListener('change', function () {
            if (!start.value) return;
            const d = new Date(start.value + 'T00:00:00');
            d.setDate(d.getDate() + 1);
            const min = d.toISOString().slice(0, 10);
            end.min = min;
            if (end.value && end.value < min) end.value = min;
        });
    }
});
