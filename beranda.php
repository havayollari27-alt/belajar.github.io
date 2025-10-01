<?php
// home.php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Penting untuk responsif -->
    <title>Website Sertifikat Elektronik</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #6fb1fc, #a0c4ff);
            line-height: 1.7;
            color: #111;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            flex-wrap: wrap;
        }

        header img {
            height: 55px;
            max-width: 100%;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn {
            background: #0056ff;
            color: #fff;
            padding: 12px 26px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
            white-space: nowrap;
        }

        .btn:hover {
            background: #003bb3;
        }

        /* Hero Section */
        .hero {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* tengah lebih rapi */
            align-items: center;
            padding: 60px 20px;
            gap: 40px;
            max-width: 1200px;
            margin: auto;
        }

        .hero-text {
            flex: 1;
            min-width: 300px;
            max-width: 550px;
        }

        .hero-text h4 {
            color: #0056ff;
            font-size: 20px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .hero-text h1 {
            font-size: 40px;
            margin: 10px 0 20px;
            color: #111;
            line-height: 1.3;
        }

        .hero-text p {
            font-size: 18px;
            color: #222;
        }

        .hero-img {
            flex: 1;
            display: flex;
            justify-content: center;
            min-width: 280px;
            max-width: 500px;
        }

        .hero-img img {
            width: 100%;
            height: auto;
            border-radius: 18px;
            object-fit: cover;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .hero-text h1 {
                font-size: 34px;
            }
            .hero-text p {
                font-size: 17px;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 10px 15px;
            }
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 40px 15px;
            }
            .hero-text h1 {
                font-size: 26px;
            }
            .hero-text p {
                font-size: 15px;
            }
            .btn {
                padding: 10px 20px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <img src="Logo.png" alt="Logo Sertifikat Elektronik">
        <div class="menu">
            <a href="index.php" class="btn">Ajukan Sertifikat</a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h4>WEBSITE</h4>
            <h1>Sertifikat Elektronik Kabupaten Cirebon</h1>
            <p>
                Website Sertifikat Elektronik Kabupaten Cirebon hadir untuk memberikan
                kemudahan layanan dalam pengajuan, verifikasi, dan penerbitan sertifikat
                elektronik secara transparan, cepat, dan dapat diakses oleh seluruh lapisan
                masyarakat.
            </p>
        </div>
        <div class="hero-img">
            <img src="Gambar.png" alt="Kantor Sertifikat Elektronik">
        </div>
    </section>
</body>
</html>
