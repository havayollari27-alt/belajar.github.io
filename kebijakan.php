<?php
// kebijakan.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kebijakan Pemilik Sertifikat Elektronik</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
            background: #f4f7fb;
            color: #333;
            line-height: 1.7;
        }
        header {
            position: relative; /* supaya judul bisa di-center */
            background: #ffffff;
            color: #1b3b6f;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .header-left img {
            height: 70px;
        }
        header h1 {
            position: absolute; /* supaya benar-benar center */
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            white-space: nowrap;
        }
        .back-btn {
            background: #1b3b6f;
            color: #fff;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: #16305a;
        }

        /* Responsive untuk HP */
        @media (max-width: 600px) {
            header {
                flex-direction: row;
                padding: 15px 20px;
            }
            .header-left img {
                height: 55px;
            }
            header h1 {
                font-size: 20px;
                white-space: normal; /* biar bisa wrap di hp */
                width: 80%;
            }
            .back-btn {
                font-size: 14px;
                padding: 8px 16px;
            }
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #dceeff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #1b3b6f;
            font-size: 22px;
            margin-top: 0;
        }
        ol {
            margin: 15px 0 25px 25px;
        }
        ol li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-left">
            <img src="Logo.png" alt="Logo Diskominfo">
        </div>
        <h1>Kebijakan Pemilik Sertifikat Elektronik</h1>
        <a href="pengajuan.php" class="back-btn">Kembali</a>
    </header>

    <div class="container">
        <h2>Kewajiban Pemilik Sertifikat Elektronik</h2>
        <ol>
            <li>Memastikan semua informasi yang diberikan benar;</li>
            <li>Melindungi Sertifikat Elektronik agar tidak disalahgunakan oleh orang lain;</li>
            <li>Tidak menyerahkan penggunaan Sertifikat Elektronik kepada orang lain;</li>
            <li>Mengajukan permohonan pencabutan Sertifikat Elektronik, jika mengetahui atau mencurigai bahwa sertifikat yang dimiliki digunakan oleh orang lain atau adanya kesalahan informasi/kebocoran Kunci Privat;</li>
            <li>Melindungi kerahasiaan Kunci Privat, kata kunci, atau hal lain yang digunakan untuk mengaktifkan Kunci Privat;</li>
            <li>Tidak mengubah, mengganggu, melakukan <i>Reverse Engineering</i>, dan berusaha membocorkan layanan keamanan yang disediakan oleh Dinas Komunikasi dan Informatika;</li>
            <li>Bertanggung jawab atas penggunaan, penyimpanan, pembaruan Sertifikat Elektronik, dan Kunci Privat.</li>
        </ol>

        <h2>Larangan Pemilik Sertifikat Elektronik</h2>
        <ol>
            <li>Mengakses sistem yang bukan merupakan haknya;</li>
            <li>Mengabaikan prinsip kehati-hatian guna menghindari penggunaan secara tidak sah terhadap data terkait pembuatan Tanda Tangan Elektronik, dan</li>
            <li>Menyampaikan salinan naskah dinas yang tidak sesuai dengan aslinya dan/atau naskah dinas yang sengaja dipalsukan dalam memenuhi persyaratan permohonan Sertifikat Elektronik.</li>
        </ol>
    </div>
</body>
</html>
