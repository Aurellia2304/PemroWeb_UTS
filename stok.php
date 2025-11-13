<?php
// --- Konfigurasi koneksi database ---
$host = "localhost";
$user = "postgres";
$pass = "Politeknik01_";
$db = "elia_ice";

$conn = pg_connect("host=$host user=$user password=$pass dbname=$db");
if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// --- CREATE ---
if (isset($_POST['tambah'])) {
    $produk = $_POST['produk'];
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    // Validasi input
    if ($harga <= 0 || $stok < 0) {
        $error = "Harga harus lebih dari 0 dan stok tidak boleh negatif";
    } else {
        $query = "INSERT INTO menu_items (produk, harga, stok) VALUES ($1, $2, $3)";
        $result = pg_prepare($conn, "insert_item", $query);
        $result = pg_execute($conn, "insert_item", array($produk, $harga, $stok));
        
        if ($result) {
            header("Location: stok.php");
            exit;
        } else {
            $error = "Error: " . pg_last_error($conn);
        }
    }
}

// --- UPDATE ---
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $produk = $_POST['produk'];
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    
    // Validasi input
    if ($harga <= 0 || $stok < 0) {
        $error = "Harga harus lebih dari 0 dan stok tidak boleh negatif";
    } else {
        $query = "UPDATE menu_items SET produk=$1, harga=$2, stok=$3 WHERE id=$4";
        $result = pg_prepare($conn, "update_item", $query);
        $result = pg_execute($conn, "update_item", array($produk, $harga, $stok, $id));
        
        if ($result) {
            header("Location: stok.php");
            exit;
        } else {
            $error = "Error: " . pg_last_error($conn);
        }
    }
}

// --- DELETE ---
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $query = "DELETE FROM menu_items WHERE id=$1";
    $result = pg_prepare($conn, "delete_item", $query);
    $result = pg_execute($conn, "delete_item", array($id));
    
    if ($result) {
        header("Location: stok.php");
        exit;
    } else {
        $error = "Error: " . pg_last_error($conn);
    }
}

// --- READ ---
$data = pg_query($conn, "SELECT * FROM menu_items ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kelola Stok — Elia Ice Cream</title>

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
        .modal-header { background-color: #f9c5d1; }
        footer { background-color: #f9c5d1; color: #6b4e57; padding: 15px; text-align: center; margin-top: 40px; }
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
<main class="container py-5">
    <!-- Judul pink -->
    <h3 class="text-center text-danger mb-4">Kelola Stok Ice Cream</h3>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="text-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Produk</button>
    </div>

    <!-- Tabel tanpa garis pink tua -->
    <table class="table text-center shadow-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Produk</th>
                <th>Harga (Rp)</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = pg_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['produk']) ?></td>
                    <td><?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                            data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                        <a href="stok.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <form method="POST" class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Produk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <div class="mb-3">
                                    <label>Nama Produk</label>
                                    <input type="text" name="produk" class="form-control" value="<?= htmlspecialchars($row['produk']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" min="1" required>
                                </div>
                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" min="0" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="produk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="harga" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah Produk</button>
                </div>
            </form>
        </div>
    </div>

<div class="modal-footer">
    <a href="logout.php" class="btn btn-primary">Logout</a>
</div>

    <!-- Footer -->
    <footer>
      © <span id="year"></span> Elia Ice Cream — Sweetness in Every Scoop!
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>