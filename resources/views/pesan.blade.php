<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Produk - Merch Kampus</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #1e293b; padding: 2rem; border-radius: 12px; width: 100%; max-width: 450px; }
        label { display: block; margin-top: 1rem; margin-bottom: 0.4rem; }
        select { width: 100%; padding: 0.65rem; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: #fff; }
        .alert { background: #7f1d1d; color: #fecaca; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem; }
        a { display: inline-block; margin-top: 1.5rem; color: #60a5fa; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Form Pemesanan</h1>

        @if(empty($provinsi))
            <div class="alert">Gagal memuat data provinsi (mode offline).</div>
        @endif

        <label for="provinsi">Provinsi</label>
        <select id="provinsi">
            <option value="">-- Pilih Provinsi --</option>
            @foreach($provinsi as $p)
                <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
            @endforeach
        </select>

        <label for="kota">Kota / Kabupaten</label>
        <select id="kota" disabled>
            <option value="">-- Pilih Provinsi Terlebih Dahulu --</option>
        </select>

        <a href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>

    <script>
        const prov = document.getElementById('provinsi');
        const kota = document.getElementById('kota');

        prov.addEventListener('change', async function () {
            if (!this.value) {
                kota.innerHTML = '<option value="">-- Pilih Provinsi Terlebih Dahulu --</option>';
                kota.disabled = true;
                return;
            }
            kota.innerHTML = '<option value="">Memuat...</option>';
            kota.disabled = true;
            try {
                const res = await fetch(`/pesan/kota/${this.value}`);
                const data = await res.json();
                kota.innerHTML = '<option value="">-- Pilih Kota/Kabupaten --</option>';
                data.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.id;
                    opt.textContent = item.name;
                    kota.appendChild(opt);
                });
                kota.disabled = data.length === 0;
            } catch (e) {
                kota.innerHTML = '<option value="">Gagal memuat kota</option>';
            }
        });
    </script>
</body>
</html>