<?php
include 'koneksi.php';

// === CREATE / TAMBAH DATA ===
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $instansi = $_POST['instansi'];
    $telepon = $_POST['telepon'];
    $keperluan = $_POST['keperluan'];
    $tanggal = date("Y-m-d");
    $jam = date("H:i:s");

    $sql = "INSERT INTO buku_tamu (tanggal, jam, nama, instansi, no_telepon, keperluan)
            VALUES ('$tanggal', '$jam', '$nama', '$instansi', '$telepon', '$keperluan')";
    $conn->query($sql);
    header("Location: show.php?success=1");
    exit;
}

// === DELETE / HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM buku_tamu WHERE id='$id'");
    header("Location: show.php");
    exit;
}

// === READ / TAMPILKAN DATA ===
$result = $conn->query("SELECT * FROM buku_tamu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ADMIN</title>
    <style>
        body {
            background-color: #d9f3f3;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2, h3 { color: #c9452d; }
        form {
            background: #fffdf4;
            padding: 15px;
            border-radius: 10px;
            border: 2px solid #ffcc66;
            width: 400px;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 6px;
            margin: 5px 0;
            border: 2px solid #ffcc66;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #d05b3d;
            padding: 8px;
            text-align: center;
            background: #fffdf4;
        }
        th {
            background: #c9452d;
            color: white;
        }
        button, .btn {
            display: inline-block;
            background: green;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            margin-top: 8px;
        }
        button:hover, .btn:hover { background: darkgreen; }
        .top-buttons {
            margin-bottom: 15px;
        }
        .btn-lobby { background: #007bff; }
        .btn-excel { background: #ffcc00; color: black; }
        .btn-qr { background: #009688; }
        .btn-hapus {
            background: #d93025;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
        }
        .btn-hapus:hover { background: #b71c1c; }

        .container-center {
    display: flex;
    justify-content: center;
    width: 100%;
}

.page-wrapper {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
}


        .copyright {
            display: block;
            text-align: center;
            margin-top: 30px;
            padding: 10px 0;
        }


    </style>
</head>
<body>

<h1 class="judul">Buku Tamu KSOP Kelas III Kijang</h1>




<div class="top-buttons">
    <a href="welcome.php" class="btn btn-lobby">🏠 Kembali ke Lobby</a>
    <a href="export_excel.php" class="btn btn-excel">📤 Export ke Excel</a>
    <a href="qrcode.php" class="btn btn-qr">📱 Lihat QR Code Form</a>
</div>


<h3 class="subjudul">HASIL DAFTAR TAMU</h3>
<table>
    <tr>
        <th>NO</th>
        <th>TANGGAL</th>
        <th>JAM</th>
        <th>NAMA</th>
        <th>INSTANSI</th>
        <th>NO TELEPON</th>
        <th>KEPERLUAN</th>
        <th>AKSI</th>
    </tr>

    <?php
    $no = 1;
    while ($data = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$no}</td>
                 <td>" . date('Y-m-d', strtotime($data['tanggal'])) . "</td> 
                <td>{$data['jam']}</td>
                <td>{$data['nama']}</td>
                <td>{$data['instansi']}</td>
                <td>{$data['no_telepon']}</td>
                <td>{$data['keperluan']}</td>
                <td><a href='?hapus={$data['id']}' class='btn-hapus' onclick=\"return confirm('Yakin ingin hapus data ini?')\">Hapus</a></td>
              </tr>";
        $no++;
    }
    ?>
</table>

<footer class="copyright">
© 2025 | Hak Cipta KANTOR KSOP Kelas III Kijang
</footer>
</body>
</html>
