<?php
// faq.php
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kenali Layanan Sertifikat Elektronik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- biar responsif -->
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #7baaf7, #c2d9ff);
            color: #333;
            padding: 40px 15px;
        }

        h1 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 32px;
            color: #2c3e50;
        }

        .faq-container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            padding: 30px;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        details {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            margin-bottom: 18px;
            padding: 0 18px;
            background: #fafafa;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        details[open] {
            background: #f5faff;
            border-color: #7baaf7;
        }

        summary {
            font-weight: 600;
            font-size: 18px;
            color: #2c3e50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            padding: 18px 0;
            list-style: none;
        }

        /* hilangkan marker default */
        summary::-webkit-details-marker {
            display: none;
        }

        summary::after {
            content: "▸"; /* default panah kanan */
            font-size: 20px;
            color: #7baaf7;
            transition: transform 0.3s ease;
        }

        details[open] summary::after {
            transform: rotate(90deg); /* panah ke bawah */
        }

        details p {
            margin: 0 0 18px 0;
            font-size: 16px;
            color: #555;
            line-height: 1.6;
            padding-bottom: 12px;
            animation: fadeIn 0.3s ease-in-out;
        }

        .btn-container {
            text-align: center;
            margin-top: 35px;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            background: #7baaf7;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }

        .btn:hover {
            background: #5f91e3;
            transform: scale(1.05);
        }

        /* responsif */
        @media (max-width: 600px) {
            h1 { font-size: 24px; }
            summary { font-size: 16px; }
            details p { font-size: 15px; }
            .btn { font-size: 16px; padding: 12px 28px; }
        }
    </style>
</head>
<body>
    <h1>Yuk Kenali Layanan Sertifikat Elektronik</h1>

    <div class="faq-container">
        <details>
            <summary>Apa itu Sertifikat Elektronik?</summary>
            <p>Sertifikat Elektronik adalah sertifikat yang bersifat elektronik yang memuat tanda tangan elektronik dan identitas yang menunjukkan status subjek hukum dalam transaksi elektronik yang dikeluarkan oleh Penyelenggara Sertifikasi Elektronik.</p>
        </details>

        <details>
            <summary>Berapa lama masa aktif sertifikat elektronik?</summary>
            <p>Masa aktif sertifikat elektronik biasanya 2 tahun sejak diterbitkan.</p>
        </details>

        <details>
            <summary>Apakah layanan Sertifikat Elektronik di BSrE dikenakan biaya?</summary>
            <p>Saat ini layanan penerbitan sertifikat elektronik di BSrE diberikan tanpa biaya bagi instansi pemerintah.</p>
        </details>

        <details>
            <summary>Bagaimana menggunakan Sertifikat Elektronik?</summary>
            <p>Sertifikat Elektronik yang sudah terdaftar dapat digunakan Tanda Tangan Elektroniknya pada sistem dan aplikasi yang terintegrasi dengan Balai Besar Sertifikasi Elektronik (BSrE).</p>
        </details>
    </div>

    <div class="btn-container">
        <a href="pengajuan.php" class="btn">Mulai Pengajuan</a>
    </div>

    <script>
        // bikin hanya satu FAQ yang terbuka dalam satu waktu
        const details = document.querySelectorAll("details");
        details.forEach((targetDetail) => {
            targetDetail.addEventListener("toggle", () => {
                if (targetDetail.open) {
                    details.forEach((detail) => {
                        if (detail !== targetDetail) {
                            detail.removeAttribute("open");
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
