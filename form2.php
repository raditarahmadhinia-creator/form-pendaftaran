<?php
$hasil = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $prodi  = $_POST['prodi'];
    $alamat = $_POST['alamat'];

    $hasil = "
        <div class='alert mt-4' style='background-color:#d7ccc8; color:#4e342e;'>
            <h5>Data Volunteer Berhasil Disimpan</h5>
            <hr>
            <strong>Nama:</strong> $nama <br>
            <strong>NIM:</strong> $nim <br>
            <strong>Program Studi:</strong> $prodi <br>
            <strong>Alamat:</strong> $alamat
        </div>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Volunteer - Polije 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5eee6;
        }

        .card-header {
            background-color: #6d4c41;
        }

        .btn-primary {
            background-color: #5d4037;
            border-color: #5d4037;
        }

        .btn-primary:hover {
            background-color: #4e342e;
            border-color: #4e342e;
        }

        .btn-outline-primary {
            color: #5d4037;
            border-color: #5d4037;
        }

        .btn-outline-primary:hover {
            background-color: #5d4037;
            color: white;
        }

        .breadcrumb {
            background-color: #e6d5c3;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- Navbar diganti ke navbar2.php -->
<?php include 'navbar2.php'; ?>

<div class="container mt-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="belajar2.php">Home</a></li>
            <li class="breadcrumb-item"><a href="tabel2.php">Data Volunteer</a></li>
            <li class="breadcrumb-item active">Pendaftaran</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-white text-center">
                    <h4 class="mb-0">
                        Form Pendaftaran Volunteer  
                        <br>
                        Politeknik Negeri Jember 2026
                    </h4>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Volunteer</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" class="form-control" name="nim" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" required>
                                <option value="">-- Pilih Program Studi --</option>
                                <option>Teknik Informatika</option>
                                <option>Sistem Informasi</option>
                                <option>Manajemen Informatika</option>
                                <option>Teknik Komputer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3" required></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>

                    </form>

                    <!-- Output -->
                    <?= $hasil ?>

                </div>
            </div>

            <div class="mt-3">
                <a href="belajar.2.php" class="btn btn-outline-primary">Kembali ke Home</a>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
