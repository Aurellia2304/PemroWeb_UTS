<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Menu — Elia Ice Cream</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fff8fb; color: #444; }
        .navbar { background-color: #f9c5d1; }
        .nav-link, .navbar-brand { color: #6b4e57 !important; }
        .nav-link:hover { color: #e75480 !important; }
        .table thead th { background-color: #f9c5d1; color: #6b4e57; }
        .table tbody tr { background-color: white; }
        .table tbody tr:hover { background-color: rgba(249, 197, 209, 0.1); }
        .btn-primary { background-color: #f4a1b7; border: none; }
        .btn-primary:hover { background-color: #e75480; }
        .card { border-radius: 12px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); transition: transform 0.3s; border: none; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 5px 12px rgba(0,0,0,0.15); }
        .card-img-top { height: 150px; object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px; }
        .card-title { color: #6b4e57; font-weight: 600; font-size: 1rem; margin-bottom: 0.5rem; }
        .card-text { font-size: 0.9rem; }
        .price { color: #e75480; font-weight: 600; font-size: 0.95rem; }
        footer { background-color: #f9c5d1; color: #6b4e57; padding: 15px; text-align: center; margin-top: 40px; }
        .menu-section { margin-bottom: 3rem; }
        /* Perbaikan untuk menampilkan 5 kotak dalam satu baris */
        .menu-row { display: flex; flex-wrap: nowrap; overflow-x: auto; }
        .menu-card { flex: 0 0 auto; width: 18%; margin-right: 2%; }
        @media (max-width: 1200px) {
            .menu-card { width: 23%; margin-right: 2%; }
        }
        @media (max-width: 992px) {
            .menu-card { width: 31%; margin-right: 2%; }
        }
        @media (max-width: 768px) {
            .menu-card { width: 48%; margin-right: 2%; }
        }
        @media (max-width: 576px) {
            .menu-card { width: 100%; margin-right: 0; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.html">Elia Ice Cream</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="nav">
          <ul class="navbar-nav">
            <li><a class="nav-link" href="index.html">Home</a></li>
            <li><a class="nav-link active" href="about.html">About</a></li>
            <li><a class="nav-link" href="menu.php">Menu</a></li>
            <li><a class="nav-link" href="services.html">Services</a></li>
            <li><a class="nav-link" href="login.php">Admin</a></li>
          </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <main class="container py-4">
        <!-- Judul pink -->
        <h3 class="text-center text-danger mb-4">Menu Ice Cream</h3>

        <?php
        // Koneksi database
        $host = "localhost";
        $user = "postgres";
        $pass = "Politeknik01_";
        $db = "elia_ice";

        $conn = pg_connect("host=$host user=$user password=$pass dbname=$db");
        if (!$conn) {
            die("Koneksi gagal: " . pg_last_error());
        }

        // Ambil data menu
        $data = pg_query($conn, "SELECT * FROM menu_items ORDER BY id ASC");
        $menu_items = [];
        while ($row = pg_fetch_assoc($data)) {
            $menu_items[] = $row;
        }
        ?>

        <!-- Cards Layout - Perbaikan untuk 5 kotak dalam satu baris -->
        <div class="menu-section">
            <div class="row justify-content-center">
                <?php foreach ($menu_items as $index => $item): ?>
                    <div class="col-xl col-lg-4 col-md-6 col-sm-6 mb-3 d-flex justify-content-center">
                        <div class="card" style="width: 100%; max-width: 220px;">
                            <img src="images/img-<?php echo ($index % 10) + 1; ?>.png" alt="<?php echo htmlspecialchars($item['produk']); ?>" class="card-img-top">
                            <div class="card-body text-center p-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['produk']); ?></h5>
                                <p class="price mb-2">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></p>
                                <button class="btn btn-primary btn-sm">Add to cart</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table Data Menu -->
        <div class="mt-5">
            <h3 class="text-center text-danger mb-4">Tabel Data Menu</h3>
            <div class="table-responsive">
                <table class="table table-striped table-hover shadow-sm">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produk</th>
                            <th>Harga (Rp)</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu_items as $item): ?>
                            <tr>
                                <td><?php echo $item['id']; ?></td>
                                <td><?php echo htmlspecialchars($item['produk']); ?></td>
                                <td><?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $item['stok']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
      © <span id="year"></span> Elia Ice Cream — Sweetness in Every Scoop!
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>