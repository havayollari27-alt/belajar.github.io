<?php
// terimakasih.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terima Kasih</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #6fb1fc, #a0c4ff);
    }

    /* HEADER */
    .header {
      background: #fff;
      padding: 20px 50px; /* lebih besar */
      position: relative;
      border-bottom: 1px solid #ddd;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .header img {
      height: 80px; /* logo lebih besar */
      display: block;
    }

    /* CONTAINER */
    .container {
      display: flex;
      justify-content: center;
      align-items: stretch;
      gap: 20px;
      padding: 40px 20px;
      max-width: 1100px;
      margin: 0 auto;
      flex-wrap: wrap;
    }

    .text-box,
    .image-box {
      flex: 1 1 45%;
      border-radius: 14px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
      min-width: 280px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: #fff;
    }

    /* TEXT BOX */
    .text-box {
      padding: 30px 25px;
      text-align: center;
    }

    .text-box img {
      width: 55px;
      margin-bottom: 12px;
    }

    .text-box h2 {
      margin: 10px 0;
      color: #333;
      font-size: 24px;
    }

    .text-box p {
      color: #555;
      font-size: 15px;
      line-height: 1.6;
      margin: 6px 0;
    }

    .text-box .btn {
      display: inline-block;
      margin-top: 18px;
      padding: 10px 18px;
      background: #3b82f6;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .text-box .btn:hover {
      background: #2563eb;
    }

    /* IMAGE BOX */
    .image-box {
      overflow: hidden;
      position: relative;
      aspect-ratio: 4/3;
      background: #fff;
    }

    .image-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 14px;
    }

    /* Tablet */
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      .text-box,
      .image-box {
        flex: 1 1 100%;
        max-width: 100%;
      }
      .image-box {
        aspect-ratio: 16/9;
      }
    }

    /* HP */
    @media (max-width: 480px) {
      .header {
        padding: 20px;
      }
      .header img {
        height: 60px;
      }
      .container {
        flex-direction: column;
        padding: 20px 10px;
      }
      .text-box h2 {
        font-size: 20px;
      }
      .text-box p {
        font-size: 14px;
      }
      .text-box .btn {
        font-size: 13px;
        padding: 8px 14px;
      }
      .image-box {
        aspect-ratio: 1/1;
      }
    }
  </style>
</head>
<body>
  <!-- HEADER -->
  <div class="header">
    <img src="logo.png" alt="Logo">
  </div>

  <!-- MAIN CONTENT -->
  <div class="container">
    <div class="text-box">
      <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png" alt="Success">
      <h2>Terima Kasih!</h2>
      <p>Pengajuan Sertifikat Elektronik Anda telah berhasil.</p>
      <p>Tim Teknis kami akan segera menghubungi Anda untuk proses lebih lanjut.</p>
      <a href="index.php" class="btn">Kembali ke Beranda</a>
    </div>

    <div class="image-box">
      <img src="terim.png" alt="Foto Orang">
    </div>
  </div>
</body>
</html>
