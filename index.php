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
    header("Location: index.php");
    exit;
}

// === DELETE / HAPUS DATA ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM buku_tamu WHERE id='$id'");
    header("Location: index.php");
    exit;
}

// === READ / TAMPILKAN DATA ===
$result = $conn->query("SELECT * FROM buku_tamu ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu KSOP</title>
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

        .form-card {
    background: #fffaf0;
    border: 2px solid #ffb703;
    border-radius: 12px;
    padding: 20px;
    width: 600px;
}

.form-card label {
    display: block;
    font-weight: 600;
    margin-top: 15px;
    margin-bottom: 5px;
}

.form-card input,
.form-card textarea {
    width: 100%;
    padding: 10px;
    border: 2px solid #ffb703;
    border-radius: 8px;
    font-size: 14px;
}

.form-card input:focus,
.form-card textarea:focus {
    outline: none;
    border-color: #fb8500;
}

.btn-simpan {
    margin-top: 15px;
    background: #0a8f08;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

.btn-simpan:hover {
    background: #087f23;
}

.judul, .subjudul {
    text-align: center;
}

.judul {
    margin-bottom: 5px;
}

.subjudul {
    margin-bottom: 20px;
    color: #e74c3c;
}

body {
    background-image: url("gbr/ksop.jpeg");
    background-size: cover;      /* agar penuh layar */
    background-repeat: no-repeat;
    background-position: center;
    background-attachment: fixed; /* opsional */
}

.copyright {
    
    color: white;

}



    </style>
</head>
<body>

<h1 class="judul">Buku Tamu KSOP Kelas III Kijang</h1>


<h3 class="subjudul">Silahkan Diisi</h3>
<div class="container-center">
    <form method="POST" class="form-card">

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Instansi / Perusahaan</label>
        <input type="text" name="instansi" required>

        <label>No Telepon</label>
        <input type="text" name="telepon" required>

        <label>Keperluan</label>
        <textarea name="keperluan" rows="4" required></textarea>

        <button type="submit" name="simpan" class="btn-simpan">
            💾 Simpan
        </button>

    </form>
</div>

<div class="top-buttons">
    <a href="welcome.php" class="btn btn-lobby">🏠 Kembali ke Lobby</a>
</div>


    <?php
    ?>
</table>

<footer class="copyright">
© 2025 | Hak Cipta KANTOR KSOP Kelas III Kijang
</footer>
</body>
</html>
