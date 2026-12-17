<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ketentuan Layanan — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 45%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; margin:0; padding:24px; color:#0F172A; }
        .wrap { max-width: 860px; margin: 0 auto; }
        .card { background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.12); border:1px solid #E8F5E9; padding:36px 32px; }
        .brand { display:flex; align-items:center; gap:12px; margin-bottom:18px; }
        .brand-icon { width:44px; height:44px; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, #A8D8B9, #4A9E6B); border-radius:12px; font-size:20px; color:#fff; }
        h1 { font-weight:800; font-size:26px; letter-spacing:-.02em; margin:0 0 6px; }
        .muted { color:#64748B; font-size:14px; margin-bottom:24px; }
        h2 { font-size:17px; font-weight:700; margin:22px 0 8px; }
        p, li { font-size:14px; line-height:1.75; color:#334155; }
        ul { padding-left: 18px; }
        .top-actions { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
        .btn-back { display:inline-flex; align-items:center; gap:6px; color:#2E7D5B; font-weight:700; text-decoration:none; font-size:14px; }
        .btn-back:hover { color:#1B5E20; text-decoration:underline; }
        .note { background:#F1F8E9; border:1px solid #C8E6C9; border-radius:12px; padding:12px 14px; font-size:13px; color:#1B5E20; margin-top:20px; }
        @media (max-width: 576px){ .card{ padding:24px 18px; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div class="top-actions">
                <a href="{{ url()->previous() == url()->current() ? route('login') : url()->previous() }}" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
                <span style="font-size:12px; color:#64748B;">Terakhir diperbarui: {{ date('d M Y') }}</span>
            </div>
            <div class="brand">
                <div class="brand-icon"><i class="bi bi-megaphone-fill"></i></div>
                <div style="line-height:1.25;"><strong style="font-size:14px;">Dinas Pertanian &amp; Ketahanan Pangan Kota Palu</strong><br><span style="font-size:12px; color:#64748B;">Sistem Pelaporan Pegawai</span></div>
            </div>

            <h1>Ketentuan Layanan (Terms of Service)</h1>
            <p class="muted">Ketentuan ini mengatur penggunaan Sistem Pelaporan Pengaduan Pegawai Dinas Pertanian &amp; Ketahanan Pangan Kota Palu. Dengan mengakses atau menggunakan layanan ini, Anda menyatakan setuju pada ketentuan berikut.</p>

            <h2>1. Tujuan Layanan</h2>
            <p>Layanan ini disediakan untuk memfasilitasi pegawai dalam menyampaikan laporan/pengaduan internal secara tertib agar dapat ditindaklanjuti oleh pihak berwenang.</p>

            <h2>2. Akun Pengguna</h2>
            <ul>
                <li>Anda bertanggung jawab menjaga kerahasiaan kredensial akun (email, password, dan kode OTP/2FA).</li>
                <li>Informasi pendaftaran harus benar dan dapat dipertanggungjawabkan.</li>
                <li>Aktivitas yang terjadi melalui akun Anda menjadi tanggung jawab pemegang akun, kecuali terbukti terjadi penyalahgunaan di luar kendali Anda.</li>
            </ul>

            <h2>3. Penggunaan yang Diperbolehkan</h2>
            <ul>
                <li>Menyampaikan laporan secara jujur, relevan, dan berdasarkan informasi yang dapat dipertanggungjawabkan.</li>
                <li>Menggunakan layanan sesuai peraturan perundang-undangan dan kebijakan internal instansi.</li>
            </ul>

            <h2>4. Larangan</h2>
            <ul>
                <li>Menyampaikan laporan palsu, fitnah, ujaran kebencian, atau konten yang melanggar hukum.</li>
                <li>Mengunggah bukti/lampiran yang melanggar hak pihak lain atau mengandung malware.</li>
                <li>Mencoba mengakses, mengganggu, atau merusak sistem, akun lain, maupun data tanpa kewenangan.</li>
            </ul>

            <h2>5. Penanganan Laporan</h2>
            <p>Setiap laporan akan diproses sesuai prosedur dan kewenangan instansi. Waktu dan hasil tindak lanjut dapat berbeda bergantung sifat, kelengkapan bukti, dan prioritas penanganan.</p>

            <h2>6. Keamanan & Ketersediaan</h2>
            <p>Kami menerapkan langkah keamanan yang wajar (termasuk pengelolaan sesi, kebijakan sandi, dan opsi 2FA). Namun, tidak ada sistem yang sepenuhnya bebas risiko. Layanan dapat mengalami pemeliharaan atau gangguan teknis.</p>

            <h2>7. Perubahan Ketentuan</h2>
            <p>Ketentuan layanan dapat diperbarui dari waktu ke waktu. Penggunaan layanan setelah perubahan berarti Anda menyetujui ketentuan yang berlaku.</p>

            <div class="note"><i class="bi bi-info-circle-fill me-1"></i> Lihat juga <a href="{{ route('terms.conditions') }}" style="color:#1B5E20; font-weight:700;">Syarat &amp; Ketentuan</a> untuk aturan penggunaan yang lebih rinci.</div>
        </div>
    </div>
</body>
</html>
