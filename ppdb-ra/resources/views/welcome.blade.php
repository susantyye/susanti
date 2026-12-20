
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RA Muslimat NU Pajomblangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8faf8;
        }

        .navbar {
            background: white;
            padding: 18px 0;
        }

        .navbar-brand {
            color: #167744;
            font-weight: bold;
        }

        .nav-link {
            color: #333;
            margin-left: 15px;
        }

        .hero {
            background: linear-gradient(120deg, #e0f5e9, #f5fff7);
            padding: 100px 0;
        }

        .hero h1 {
            color: #146c43;
            font-weight: bold;
            font-size: 42px;
        }

        .btn-daftar {
            background: #198754;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
        }

        .btn-daftar:hover {
            background: #146c43;
            color: white;
        }

        .section {
            padding: 70px 0;
        }

        footer {
            background: #146c43;
            color: white;
            padding: 25px;
            text-align: center;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/">RA MUSLIMAT NU</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#profil">Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#informasi">Informasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-success ms-3" href="#pendaftaran">
                        Pendaftaran
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1>Selamat Datang di RA Muslimat NU Pajomblangan</h1>

                <p class="mt-3 text-secondary">
                    Tempat belajar, bermain, dan tumbuh bersama
                    untuk membentuk generasi yang cerdas,
                    kreatif, dan berakhlak mulia.
                </p>

                <a href="#pendaftaran" class="btn btn-daftar mt-3">
                    Daftar Sekarang
                </a>
            </div>

            <div class="col-md-5 text-center mt-4 mt-md-0">
                <div class="bg-white rounded-4 shadow p-5">
                    <h2>🎓</h2>
                    <h4 class="text-success">Masa Depan Ceria</h4>
                    <p class="text-secondary">
                        Belajar dengan menyenangkan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="profil">
    <div class="container text-center">
        <h2 class="text-success fw-bold">Profil Sekolah</h2>
        <p class="mt-3">
            RA Muslimat NU Pajomblangan merupakan lembaga
            pendidikan anak usia dini yang memberikan
            pembelajaran untuk mendukung perkembangan
            karakter, pengetahuan, dan kreativitas anak.
        </p>
    </div>
</section>

<section class="section bg-white" id="informasi">
    <div class="container text-center">
        <h2 class="text-success fw-bold">Informasi Sekolah</h2>
        <p class="mt-3">
            Informasi kegiatan dan pengumuman sekolah
            akan ditampilkan di halaman ini.
        </p>
    </div>
</section>

<section class="section text-center" id="pendaftaran">
    <div class="container">
        <h2 class="text-success fw-bold">
            Penerimaan Peserta Didik Baru
        </h2>

        <p class="mt-3">
            Mari bergabung bersama keluarga besar
            RA Muslimat NU Pajomblangan.
        </p>

        <a href="#" class="btn btn-success mt-2">
            Mulai Pendaftaran
        </a>
    </div>
</section>

<section class="section bg-white" id="kontak">
    <div class="container text-center">
        <h2 class="text-success fw-bold">Hubungi Kami</h2>
        <p>RA Muslimat NU Pajomblangan</p>
    </div>
</section>

<footer>
    <p class="mb-0">
        &copy; 2026 RA Muslimat NU Pajomblangan
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
