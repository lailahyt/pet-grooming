(function () {
    var form = document.getElementById('form-booking');
    if (!form) return;

    var tanggal = document.getElementById('tanggal');           // input tersembunyi (YYYY-MM-DD)
    var kartuHari = form.querySelectorAll('input[name="tanggal_kartu"]');
    var hariScroll = document.getElementById('hari-scroll');
    var layananInputs = form.querySelectorAll('input[name="layanan_id"]');
    var rasRadios = form.querySelectorAll('input[name="ras"]');
    var rasWrap = document.getElementById('ras-lainnya-wrap');
    var rasInput = document.getElementById('ras_lainnya');
    var jamInput = document.getElementById('jam_mulai');
    var grid = document.getElementById('jam-grid');
    var hariTeks = document.getElementById('hari-teks');
    var btnKirim = document.getElementById('btn-kirim');
    var slotUrl = form.dataset.slotUrl;
    var requestKe = 0;

    function layananTerpilih() {
        for (var i = 0; i < layananInputs.length; i++) {
            if (layananInputs[i].checked) return layananInputs[i].value;
        }
        return '';
    }

    function pesan(teks) {
        grid.innerHTML = '';
        var el = document.createElement('div');
        el.className = 'col-12 jam-pesan';
        el.textContent = teks;
        grid.appendChild(el);
    }

    function tampilkanHari() {
        if (!tanggal.value) { hariTeks.textContent = ''; return; }
        var d = new Date(tanggal.value + 'T00:00:00');
        hariTeks.textContent = d.toLocaleDateString('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
    }

    function setJam(jam) {
        jamInput.value = jam || '';
        var tombol = grid.querySelectorAll('.jam');
        for (var i = 0; i < tombol.length; i++) {
            var dipilih = tombol[i].dataset.jam === jam;
            tombol[i].classList.toggle('is-selected', dipilih);
            tombol[i].setAttribute('aria-pressed', dipilih ? 'true' : 'false');
        }
        btnKirim.disabled = !jam;
    }

    function gambar(slot, jamLama) {
        grid.innerHTML = '';
        var adaTersedia = false;

        slot.forEach(function (s) {
            var col = document.createElement('div');
            col.className = 'col';

            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'jam';
            b.dataset.jam = s.jam;
            b.textContent = s.jam;
            b.setAttribute('aria-pressed', 'false');
            if (!s.tersedia) {
                b.disabled = true;
                b.title = 'Penuh';
                b.setAttribute('aria-label', s.jam + ', penuh');
            } else {
                adaTersedia = true;
                b.addEventListener('click', function () { setJam(s.jam); });
            }

            col.appendChild(b);
            grid.appendChild(col);
        });

        if (!adaTersedia) {
            var info = document.createElement('div');
            info.className = 'col-12 jam-pesan';
            info.textContent = 'Tidak ada jam tersedia di tanggal ini. Coba pilih tanggal lain.';
            grid.appendChild(info);
        }

        // Pulihkan pilihan lama (setelah form gagal dikirim), hanya jika masih tersedia
        var lama = slot.filter(function (s) { return s.jam === jamLama && s.tersedia; });
        setJam(lama.length ? jamLama : '');
    }

    function muatJam(jamLama) {
        var layananId = layananTerpilih();
        tampilkanHari();

        if (!layananId || !tanggal.value) {
            pesan(!layananId ? 'Pilih layanan dulu.' : 'Pilih tanggal dulu.');
            setJam('');
            return;
        }

        var ke = ++requestKe;
        pesan('Memuat jam...');

        fetch(slotUrl + '?tanggal=' + encodeURIComponent(tanggal.value) +
            '&layanan_id=' + encodeURIComponent(layananId), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (res) {
                return res.json().then(function (data) { return { ok: res.ok, data: data }; });
            })
            .then(function (hasil) {
                if (ke !== requestKe) return; // abaikan respons yang sudah usang
                if (!hasil.ok) {
                    var galat = hasil.data && hasil.data.errors;
                    var teks = galat && galat.tanggal ? galat.tanggal[0] : 'Jam tidak bisa dimuat. Coba lagi.';
                    pesan(teks);
                    setJam('');
                    return;
                }
                gambar(hasil.data.slot, jamLama);
            })
            .catch(function () {
                if (ke !== requestKe) return;
                pesan('Jam tidak bisa dimuat. Periksa koneksi lalu coba lagi.');
                setJam('');
            });
    }

    // ---------- Tanggal: kartu hari mengisi input tersembunyi ----------
    function geserKeKartuTerpilih() {
        for (var i = 0; i < kartuHari.length; i++) {
            if (kartuHari[i].checked) {
                var label = kartuHari[i].nextElementSibling;
                hariScroll.scrollLeft = label.offsetLeft - (hariScroll.clientWidth - label.offsetWidth) / 2;
                return;
            }
        }
    }

    for (var h = 0; h < kartuHari.length; h++) {
        kartuHari[h].addEventListener('change', function (e) {
            if (!e.target.checked) return;
            tanggal.value = e.target.value;
            setJam('');
            muatJam('');
        });
    }

    // ---------- Ganti layanan: jam direset karena durasi berubah ----------
    for (var i = 0; i < layananInputs.length; i++) {
        layananInputs[i].addEventListener('change', function () {
            setJam('');
            muatJam('');
        });
    }

    // ---------- Ras: kolom teks muncul jika "Lainnya" ----------
    function aturRas(fokus) {
        var lain = false;
        for (var r = 0; r < rasRadios.length; r++) {
            if (rasRadios[r].checked && rasRadios[r].value === 'Lainnya') lain = true;
        }
        rasWrap.hidden = !lain;
        if (lain && fokus) rasInput.focus();
    }
    for (var r = 0; r < rasRadios.length; r++) {
        rasRadios[r].addEventListener('change', function () { aturRas(true); });
    }
    aturRas(false);

    // Saat halaman dibuka lagi dengan data lama (setelah error validasi)
    geserKeKartuTerpilih();
    muatJam(form.dataset.oldJam || '');
})();