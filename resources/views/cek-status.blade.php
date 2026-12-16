<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status Servis - TeknoFix Medan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
</head>
<body class="latar">
    <nav class="navbar navbar-dark">
        <div class="container">
            <span class="navbar-brand mb-0">TeknoFix Medan</span>
            <a href="{{ route('login') }}" class="btn btn-sm btn-light">Login staf</a>
        </div>
    </nav>

    <main class="container pb-5" style="max-width: 720px;">
        <div class="hero-teks">
            <h1>Pantau servis perangkatmu</h1>
            <p>Tanpa telepon, tanpa antre. Cukup masukkan nomor tiket.</p>
        </div>

        <div class="card kartu-bersih mb-3">
            <div class="card-body p-4">
                <h4 class="mb-1">Cek Status Servis</h4>
                <p class="text-muted">Masukkan nomor tiket pada nota Anda, contoh: TFX-20261214-001.</p>

                <form id="form-cek" class="d-flex gap-2">
                    <input type="text" id="no_tiket" class="form-control" placeholder="Nomor tiket"
                           maxlength="30" autocomplete="off" required>
                    <button type="submit" class="btn btn-primary text-nowrap">Cek status</button>
                </form>
            </div>
        </div>

        <div id="hasil"></div>
    </main>

    <script>
        const apiTiket = {{ \Illuminate\Support\Js::from(url('/api/tiket')) }};
        const noAwal = {{ \Illuminate\Support\Js::from($noAwal) }};

        const warnaStatus = {
            'Diterima': 'secondary',
            'Diagnosa': 'info',
            'Menunggu persetujuan biaya': 'warning',
            'Dalam perbaikan': 'primary',
            'Selesai - siap diambil': 'success',
            'Diambil': 'dark',
            'Dibatalkan': 'danger'
        };

        const form = document.getElementById('form-cek');
        const input = document.getElementById('no_tiket');
        const hasil = document.getElementById('hasil');

        // Semua teks dari server dimasukkan lewat textContent (aman dari XSS)
        function el(tag, teks, kelas) {
            const e = document.createElement(tag);
            if (teks !== undefined) e.textContent = teks;
            if (kelas) e.className = kelas;
            return e;
        }

        function pesan(teks, jenis) {
            hasil.replaceChildren(el('div', teks, 'alert alert-' + jenis));
        }

        function tampilkan(d) {
            const kartu = el('div', undefined, 'card kartu-bersih');

            const kepala = el('div', undefined, 'card-header d-flex justify-content-between align-items-center');
            kepala.append(el('strong', d.no_tiket));
            kepala.append(el('span', d.status, 'badge text-bg-' + (warnaStatus[d.status] || 'secondary')));
            kartu.append(kepala);

            const badan = el('div', undefined, 'card-body');
            const info = el('dl', undefined, 'row mb-3');
            const baris = [
                ['Perangkat', d.perangkat],
                ['Tanggal masuk', d.tgl_masuk],
                ['Tanggal selesai', d.tgl_selesai || '-']
            ];
            baris.forEach(([label, isi]) => {
                info.append(el('dt', label, 'col-sm-4'));
                info.append(el('dd', isi, 'col-sm-8'));
            });
            badan.append(info);

            badan.append(el('h6', 'Riwayat status'));
            const daftar = el('ul', undefined, 'list-group');
            d.riwayat.forEach((r) => {
                const item = el('li', undefined, 'list-group-item d-flex justify-content-between');
                item.append(el('span', r.status));
                item.append(el('span', r.waktu, 'text-muted small'));
                daftar.append(item);
            });
            badan.append(daftar);

            kartu.append(badan);
            hasil.replaceChildren(kartu);
        }

        async function cek(no) {
            pesan('Mencari...', 'light');

            try {
                const res = await fetch(apiTiket + '/' + encodeURIComponent(no), {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                if (!res.ok) {
                    pesan(json.message || 'Terjadi kesalahan.', 'warning');
                    return;
                }
                tampilkan(json.data);
            } catch (e) {
                pesan('Gagal menghubungi server. Coba lagi.', 'danger');
            }
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            cek(input.value.trim());
        });

        if (noAwal) {
            input.value = noAwal;
            cek(noAwal.trim());
        }
    </script>
</body>
</html>