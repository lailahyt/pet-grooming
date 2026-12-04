(function () {
    var el = document.getElementById('modal-konfirmasi');
    if (!el) return;

    var modal = bootstrap.Modal.getOrCreateInstance(el);
    var judul = document.getElementById('modal-konfirmasi-judul');
    var isi = document.getElementById('modal-konfirmasi-isi');
    var ya = document.getElementById('modal-konfirmasi-ya');
    var formAktif = null;

    // Form yang punya atribut data-konfirmasi ditahan dulu, lalu tampilkan modal
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.hasAttribute || !form.hasAttribute('data-konfirmasi')) return;

        e.preventDefault();
        formAktif = form;
        judul.textContent = form.dataset.judul || 'Konfirmasi';
        isi.textContent = form.dataset.konfirmasi;
        ya.textContent = form.dataset.tombol || 'Ya, lanjutkan';
        ya.className = 'btn flex-fill m-0 ' + (form.dataset.gaya === 'primary' ? 'btn-primary' : 'btn-danger');
        ya.disabled = false;
        modal.show();
    });

    ya.addEventListener('click', function () {
        if (!formAktif) return;
        ya.disabled = true;      // cegah klik ganda
        formAktif.submit();      // submit() tidak memicu event submit lagi
    });

    el.addEventListener('hidden.bs.modal', function () {
        formAktif = null;
    });
})();