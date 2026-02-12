<?php
$data = [
    ["Farel Fankysyah", "farelfn@email.com", "Jakarta"],
    ["Aurellie Jes", "jesaurel@email.com", "Bandung"],
    ["Zahidan Adi Setya", "zahidanset@email.com", "Malang"],
    ["Radita Rahma Dhinia", "raditadhini@email.com", "Mojokerto"],
    ["Cantika Puspa", "cantikapus@email.com", "Jember"],
    ["Rina Wijaya", "rina@email.com", "Semarang"],
    ["Indah Sari", "indahsari@email.com", "Banyuwangi"],
    ["Budi Santoso", "budi@email.com", "Surabaya"]
];

$limit = 2;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;

$total = count($data);
$total_pages = ceil($total / $limit);

if ($page > $total_pages) {
    $page = $total_pages;
}

$start = ($page - 1) * $limit;
$paginated_data = array_slice($data, $start, $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Volunteer - Polije 2026</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5eee6;
        }

        .card-header-custom {
            background-color: #6d4c41;
            color: white;
        }

        .table thead {
            background-color: #5d4037;
            color: white;
        }

        .btn-primary {
            background-color: #5d4037;
            border-color: #5d4037;
        }

        .btn-primary:hover {
            background-color: #4e342e;
            border-color: #4e342e;
        }

        .btn-secondary {
            background-color: #a1887f;
            border-color: #a1887f;
        }

        .pagination .page-link {
            color: #5d4037;
        }

        .pagination .active .page-link {
            background-color: #5d4037;
            border-color: #5d4037;
        }

        .breadcrumb {
            background-color: #e6d5c3;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<?php include 'navbar2.php'; ?>

<div class="container mt-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="belajar2.php">Home</a></li>
            <li class="breadcrumb-item active">Data Volunteer</li>
        </ol>
    </nav>

    <div class="card shadow">
        <div class="card-header card-header-custom text-center">
            <h4 class="mb-0">Data Volunteer Politeknik Negeri Jember 2026</h4>
        </div>

        <div class="card-body">

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Kota</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = $start + 1; ?>
                        <?php foreach ($paginated_data as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row[0] ?></td>
                                <td><?= $row[1] ?></td>
                                <td><?= $row[2] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">

                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                    </li>

                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                    </li>

                </ul>
            </nav>

            <div class="text-center mt-3">
                <a href="form2.php" class="btn btn-primary">Pendaftaran Volunteer</a>
                <a href="belajar.2.php" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
