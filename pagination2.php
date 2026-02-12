<?php
// Total data (misalnya ada 10 data)
$total_data = 10;

// Jumlah data per halaman
$limit = 3;

// Ambil halaman sekarang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung total halaman
$total_pages = ceil($total_data / $limit);

// Tentukan data awal
$start = ($page - 1) * $limit + 1;
$end = min($start + $limit - 1, $total_data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Peduli Polije 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5e6d3;
        }

        .card-custom {
            border-radius: 15px;
            border: none;
        }

        .header-title {
            color: #5a3e2b;
            font-weight: bold;
        }

        .list-group-item {
            background-color: #fff8f0;
            border: 1px solid #d2b48c;
        }

        .pagination .page-link {
            color: #5a3e2b;
        }

        .pagination .page-item.active .page-link {
            background-color: #8b5e3c;
            border-color: #8b5e3c;
            color: white;
        }

        .pagination .page-link:hover {
            background-color: #c19a6b;
            color: white;
        }

        .btn-brown {
            background-color: #8b5e3c;
            color: white;
            border: none;
        }

        .btn-brown:hover {
            background-color: #5a3e2b;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="card card-custom shadow-lg p-4">
        <div class="text-center mb-4">
            <h2 class="header-title">Volunteer Peduli</h2>
            <h5 class="text-muted">Politeknik Negeri Jember 2026</h5>
        </div>

        <!-- Tampilkan Data -->
        <ul class="list-group mb-4">
            <?php for ($i = $start; $i <= $end; $i++) : ?>
                <li class="list-group-item text-center">
                    Data Volunteer ke-<?= $i ?>
                </li>
            <?php endfor; ?>
        </ul>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">

                <!-- Previous -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                </li>

                <!-- Nomor Halaman -->
                <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <!-- Next -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                </li>

            </ul>
        </nav>

<div class="text-center mt-3">
    <a href="form2.php" class="btn btn-brown">
        Gabung Sebagai Volunteer
    </a>
</div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>