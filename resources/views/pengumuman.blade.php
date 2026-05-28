<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Pengumuman Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Efek Background Sky Blue Dinamis (Bergerak Halus) */
        body {
            background: linear-gradient(-45deg, #0ea5e9, #38bdf8, #7dd3fc, #e0f2fe);
            background-size: 400% 400%;
            animation: gradientAnimation 15s ease infinite;
            min-height: 100vh;
        }

        @keyframes gradientAnimation {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Efek Kartu Semi Transparan Menyala (Glassmorphism Glow) */
        .custom-card {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
            transition: all 0.3s ease;
        }

        /* Efek Glow saat Kartu Disorot Mouse */
        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(14, 165, 233, 0.5) !important;
        }

        /* Judul teks menyala */
        .glow-text {
            color: #ffffff;
            text-shadow: 0 0 15px rgba(255, 255, 255, 0.8), 2px 2px 4px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow mb-4" style="background-color: #1e3a8a !important;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <span class="fs-3 me-2">🏫</span> 
                <span style="color: #f1f5f9; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">INFO SEKOLAH</span>
            </a>
        </div>
    </nav>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="alert alert-light text-center fw-bold shadow-sm custom-card text-primary mb-4" role="alert">
                    📢 SELAMAT DATANG DI PORTAL PENGUMUMAN RESMI SEKOLAH
                </div>

                <div class="card shadow-sm mb-4 border-start border-primary border-4 custom-card">
                    <div class="card-body">
                        <span class="badge bg-danger mb-2">Penting</span>
                        <h5 class="card-title fw-bold text-dark">Pengumuman Libur Semester Ganjil</h5>
                        <h6 class="card-subtitle mb-3 text-muted">Diposting pada: 28 Mei 2026</h6>
                        <p class="card-text text-secondary">
                            Diberitahukan kepada seluruh siswa-siswi beserta staf pengajar, bahwa kegiatan belajar mengajar akan diliburkan mulai tanggal 1 Juni hingga 15 Juni 2026 dalam rangka libur akhir semester.
                        </p>
                        <a href="/detail-libur" class="btn btn-primary btn-sm fw-bold shadow-sm">
                            👁️ Lihat Selengkapnya
                        </a>
                    </div>
                </div>

                <div class="card shadow-sm mb-4 border-start border-success border-4 custom-card">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Kegiatan</span>
                        <h5 class="card-title fw-bold text-dark">Pelaksanaan Ujian Berbasis Komputer</h5>
                        <h6 class="card-subtitle mb-3 text-muted">Diposting pada: 25 Mei 2026</h6>
                        <p class="card-text text-secondary">
                            Harap persiapkan diri kalian untuk simulasi ujian nasional berbasis komputer yang akan diadakan pada hari Senin besok di laboratorium komputer utama.
                        </p>
                        <a href="/detail-ujian" class="btn btn-success btn-sm fw-bold shadow-sm">
                            👁️ Lihat Selengkapnya
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="text-center text-white py-4 mt-5" style="background: rgba(0, 0, 0, 0.05);">
        <p class="mb-0" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">&copy; 2026 Sistem Informasi Pengumuman Sekolah. All Rights Reserved.</p>
    </footer>

</body>
</html>