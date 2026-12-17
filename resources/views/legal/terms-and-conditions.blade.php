<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Syarat & Ketentuan — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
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

            <h1>Syarat &amp; Ketentuan (Terms and Conditions)</h1>
            <p class="muted">Syarat &amp; ketentuan ini melengkapi Ketentuan Layanan dan mengatur hak, kewajiban, serta batasan penggunaan Sistem Pelaporan Pengaduan Pegawai.</p>

            <h2>1. Definisi</h2>
            <ul>
                <li><strong>Pengguna:</strong> pegawai/akun terdaftar yang mengakses sistem.</li>
                <li><strong>Pengaduan/Laporan:</strong> informasi, keluhan, atau laporan yang dikirim melalui sistem.</li>
                <li><strong>Pengelola:</strong> pihak berwenang yang mengelola dan menindaklanjuti pengaduan sesuai prosedur.</li>
            </ul>

            <h2>2. Kelayakan & Akses</h2>
            <ul>
                <li>Akses diberikan kepada pengguna yang berwenang sesuai ketentuan instansi.</li>
                <li>Pengguna wajib menjaga kerahasiaan akun, termasuk sandi dan kode verifikasi (OTP/2FA).</li>
                <li>Pengelola berhak membatasi atau menonaktifkan akses jika ditemukan pelanggaran atau risiko keamanan.</li>
            </ul>

            <h2>3. Kewajiban Pengguna</h2>
            <ul>
                <li>Menyampaikan informasi yang benar, jelas, dan tidak menyesatkan.</li>
                <li>Menyertakan bukti pendukung yang sah dan relevan bila diperlukan.</li>
                <li>Tidak menyalahgunakan fitur sistem (termasuk spam, percobaan akses tidak sah, atau manipulasi data).</li>
            </ul>

            <h2>4. Konten & Lampiran</h2>
            <ul>
                <li>Pengguna bertanggung jawab atas isi laporan dan lampiran yang dikirim.</li>
                <li>Pengelola dapat menolak atau menghapus konten yang melanggar hukum, tidak relevan, atau membahayakan keamanan sistem.</li>
                <li>Format/ukuran lampiran mengikuti ketentuan yang berlaku pada sistem.</li>
            </ul>

            <h2>5. Privasi & Kerahasiaan</h2>
            <p>Data diproses untuk keperluan penanganan pengaduan dan pengelolaan sistem. Informasi laporan ditangani sesuai kewenangan dan kebijakan instansi. Pengguna disarankan tidak mencantumkan data sensitif yang tidak diperlukan.</p>

            <h2>6. Tindak Lanjut & Batas Tanggung Jawab</h2>
            <ul>
                <li>Pengajuan laporan tidak menjamin hasil tertentu; tindak lanjut mengikuti verifikasi dan prosedur yang berlaku.</li>
                <li>Layanan disediakan sebagaimana adanya; pengelola berupaya menjaga ketersediaan dan keamanan, namun tidak menjamin bebas gangguan/kerentanan.</li>
            </ul>

            <h2>7. Sanksi & Penghentian</h2>
            <p>Pelanggaran terhadap syarat &amp; ketentuan dapat berakibat pembatasan akses, pemblokiran akun, dan/atau tindakan lain sesuai ketentuan yang berlaku.</p>

            <h2>8. Perubahan</h2>
            <p>Syarat &amp; ketentuan dapat diperbarui sewaktu-waktu. Versi terbaru yang ditampilkan pada halaman ini berlaku sejak dipublikasikan.</p>

            <div class="note"><i class="bi bi-info-circle-fill me-1"></i> Lihat juga <a href="{{ route('terms.service') }}" style="color:#1B5E20; font-weight:700;">Ketentuan Layanan</a>.</div>
        </div>
    </div>
</body>
</html>
