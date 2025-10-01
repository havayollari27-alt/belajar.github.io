<?php
session_start();

// otomatis set session admin
$_SESSION["admin"] = true;

// Koneksi database
$host     = "localhost";
$user     = "root";
$password = "";
$db       = "pkl";
$conn     = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data pengajuan
$sql = "SELECT * FROM pengajuan ORDER BY id_pengajuan DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      margin: 0;
      background: #f4f6fa;
      color: #333;
    }

    /* HEADER */
    header {
      background: #1b3b6f;
      color: #fff;
      padding: 18px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
      position: sticky;
      top: 0;
      z-index: 100;
    }
    header h1 {
      margin: 0;
      font-size: 22px;
      font-weight: 600;
    }
    header a {
      color: #1b3b6f;
      text-decoration: none;
      background: #fff;
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 14px;
      transition: all 0.3s;
    }
    header a:hover {
      background: #e5ebf6;
    }

    /* CONTAINER */
    .container {
      padding: 30px 20px;
      max-width: 1300px;
      margin: auto;
    }
    h2 {
      margin-bottom: 15px;
      color: #1b3b6f;
    }

    /* TABLE */
    .table-container {
      width: 100%;
      overflow-x: auto; /* scroll horizontal */
      -webkit-overflow-scrolling: touch; /* biar smooth di iOS */
    }
    table {
      border-collapse: collapse;
      margin-top: 15px;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      min-width: 950px; /* tabel nggak mengecil */
    }
    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid #eee;
      text-align: left;
      font-size: 14px;
      white-space: nowrap; /* biar teks nggak patah */
    }
    th {
      background: #1b3b6f;
      color: #fff;
      font-weight: 600;
    }
    tr:hover {
      background: #f8faff;
    }

    /* BUTTON */
    a.download-btn {
      color: #fff;
      background: #1b3b6f;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 13px;
      transition: background 0.3s, transform 0.2s;
      display: inline-block;
    }
    a.download-btn:hover {
      background: #16325c;
      transform: scale(1.05);
    }

    /* HP kecil */
    @media screen and (max-width: 480px) {
      header h1 {
        font-size: 18px;
        margin-bottom: 8px;
      }
      header a {
        font-size: 13px;
        padding: 6px 12px;
      }
      td {
        font-size: 13px;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1>Data Pengajuan Sertifikat</h1>
    <a href="logout.php">Logout</a>
  </header>

  <div class="container">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>NIK</th>
            <th>Pangkat</th>
            <th>Jabatan</th>
            <th>Unit/Dinas</th>
            <th>Email</th>
            <th>No HP</th>
            <th>File</th>
            <th>Pernyataan 1</th>
            <th>Pernyataan 2</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row["id_pengajuan"] ?></td>
            <td><?= htmlspecialchars($row["nama"]) ?></td>
            <td><?= htmlspecialchars($row["nip"]) ?></td>
            <td><?= htmlspecialchars($row["nik"]) ?></td>
            <td><?= htmlspecialchars($row["pangkat"]) ?></td>
            <td><?= htmlspecialchars($row["jabatan"]) ?></td>
            <td><?= htmlspecialchars($row["unit"]) ?></td>
            <td><?= htmlspecialchars($row["email"]) ?></td>
            <td><?= htmlspecialchars($row["nohp"]) ?></td>
            <td>
              <?php if (!empty($row["file_pdf"])): ?>
                <a href="uploads/<?= urlencode($row["file_pdf"]) ?>" target="_blank" class="download-btn">Unduh</a>
              <?php else: ?>
                <span style="color: #888;">Tidak ada</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row["cek1"]) ?></td>
            <td><?= htmlspecialchars($row["cek2"]) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
