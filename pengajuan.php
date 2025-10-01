<?php
// --- PHP untuk koneksi & proses form tetap sama ---
$host     = "localhost";
$user     = "root";
$password = "";
$db       = "pkl";
$conn     = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = $_POST["nama"];
    $nip       = $_POST["nip"];
    $nik       = $_POST["nik"];
    $pangkat   = $_POST["pangkat"];
    $jabatan   = $_POST["jabatan"];
    $unit      = $_POST["unit"];
    $email     = $_POST["email"];
    $nohp      = $_POST["nohp"];
    $cek1      = isset($_POST["cek1"]) ? "Setuju" : "Tidak";
    $cek2      = isset($_POST["cek2"]) ? "Setuju" : "Tidak";

    $file_pdf = null;
    if (isset($_FILES["file_pdf"]) && $_FILES["file_pdf"]["error"] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["file_pdf"]["name"]);
        $targetFile = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if ($fileType == "pdf") {
            if (move_uploaded_file($_FILES["file_pdf"]["tmp_name"], $targetFile)) {
                $file_pdf = $fileName;
            } else { echo "Gagal upload file."; exit(); }
        } else { echo "Format file harus PDF."; exit(); }
    }

    $sql = "INSERT INTO pengajuan (nama, nip, nik, pangkat, jabatan, unit, email, nohp, cek1, cek2, file_pdf)
            VALUES ('$nama','$nip','$nik','$pangkat','$jabatan','$unit','$email','$nohp','$cek1','$cek2','$file_pdf')";
    if ($conn->query($sql) === TRUE) {
        header("Location: terimakasih.php"); exit();
    } else { echo "Error: " . $conn->error; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pengajuan Sertifikat Elektronik</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- penting untuk mobile -->
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      background: linear-gradient(135deg, #6fb1fc, #a0c4ff);
      color: #333;
    }

    /* === HEADER === */
    header {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 40px;
      background: #fff;
      box-shadow: 0 3px 8px rgba(0,0,0,0.15);
      position: relative;
      flex-wrap: wrap; /* biar otomatis turun kalau sempit */
    }
    header img {
      height: 60px;
      margin-right: 15px;
    }
    header h1 {
      margin: 0;
      font-size: 26px;
      color: #1b3b6f;
      flex: 1;
      text-align: center;
    }

    /* === FORM === */
    form {
      max-width: 850px;
      margin: 30px auto;
      padding: 25px;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      font-size: 17px;
    }
    label {
      display: block;
      margin: 15px 0 8px;
      font-weight: 600;
      color: #2a2a2a;
    }
    input[type="text"], input[type="email"], input[type="file"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      border: 1px solid #bbb;
      border-radius: 10px;
      box-sizing: border-box;
    }
    input:focus {
      border-color: #1b3b6f;
      outline: none;
      box-shadow: 0 0 6px rgba(27,59,111,0.4);
    }

    .contoh-format, .pernyataan {
      margin-top: 20px;
      font-size: 15px;
      background: #eef4ff;
      padding: 15px;
      border-radius: 10px;
      border: 1px solid #d0ddff;
    }
    .pernyataan p { font-weight: bold; margin-bottom: 10px; }
    .pernyataan label {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin: 8px 0;
      font-weight: normal;
    }

    button {
      margin-top: 25px;
      padding: 14px 20px;
      background: #1b3b6f;
      color: #fff;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 18px;
      font-weight: bold;
      width: 100%;
    }
    button:hover { background: #142c52; }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      header {
        flex-direction: column; /* logo di atas, teks di bawah */
        text-align: center;
      }
      header img {
        margin: 0 0 10px 0;
      }
      header h1 {
        font-size: 22px;
      }
      form {
        margin: 20px;
        padding: 20px;
      }
    }
    @media (max-width: 480px) {
      header h1 { font-size: 18px; }
      input, button { font-size: 15px; }
    }
  </style>
</head>
<body>
  <header>
    <img src="Logo.png" alt="Logo Diskominfo">
    <h1>Form Pengajuan Sertifikat Elektronik</h1>
  </header>

  <form method="POST" enctype="multipart/form-data">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>NIP</label>
    <input type="text" name="nip" minlength="18" pattern="[0-9]{18,}" required>

    <label>NIK</label>
    <input type="text" name="nik" minlength="16" maxlength="16" pattern="[0-9]{16}" required>

    <label>Pangkat/Gol. Ruang</label>
    <input type="text" name="pangkat" required>

    <label>Jabatan</label>
    <input type="text" name="jabatan" required>

    <label>Unit Kerja/Dinas/Badan/Kecamatan</label>
    <input type="text" name="unit" required>

    <label>Email Individu</label>
    <input type="email" name="email" required>

    <label>Nomor Handphone</label>
    <input type="text" name="nohp" required placeholder="+62xxxxxxxxxx" pattern="^\+62[0-9]{9,12}$">
    <div>Contoh nomor hp: +62xxxxx</div>

    <label>Upload Surat Permohonan (PDF)</label>
    <input type="file" name="file_pdf" accept=".pdf" required>

    <div class="contoh-format">
      <p>📄 Contoh Format Surat Pengajuan:</p>
      <a href="format pengajuan TTE.pdf" target="_blank">Unduh Contoh Surat (PDF)</a>
    </div>

    <div class="pernyataan">
      <p>Dengan ini saya menyatakan bahwa:</p>
      <label>
        <input type="checkbox" name="cek1" required>
        Data yang saya isikan di atas adalah benar...
      </label>
      <label>
        <input type="checkbox" name="cek2" required>
        Bersedia melaksanakan kewajiban Pemilik Sertifikat Elektronik.
        (<a href="kebijakan.php" target="_blank">KEBIJAKAN</a>)
      </label>
    </div>

    <button type="submit">Kirim Pengajuan</button>
  </form>
</body>
</html>
