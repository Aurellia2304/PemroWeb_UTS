<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Elia Ice — Sweeties</title>

    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="menu.css" />
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <div class="title">
                    <big>Elia Ice Cream — Sweetness in Every Scoop!</big>
                </div>
            </div>

            <nav class="nav">
                <a href="index.php" class="nav-link">Home</a>
                <a href="about.php" class="nav-link">About</a>
                <a href="menu.php" class="nav-link">Menu</a>
                <a href="services.php" class="nav-link">Services</a>
                <img src="images/shoping.jpeg" alt="Cart" class="cart-icon" />
            </nav>
        </div>
    </header>

    <main>
        <section id="home" class="hero" style="background-image: url('images/banner-bg.png')">
        </section>

        <!-- MENU -->
        <section id="menu" class="section menu">
            <div class="container">
                <h3 class="section-title">Menu Favorit</h3>

                <?php
                // Koneksi ke PostgreSQL database
                $host = "localhost";
                $port = "5432";
                $dbname = "PostGreySQL03";
                $user = "postgres";
                $password = "Politeknik01_"; // Ganti dengan password PostgreSQL Anda

                try {
                    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // Query untuk mengambil data menu
                    $query = "SELECT * FROM menu_items ORDER BY id";
                    $stmt = $conn->query($query);
                    $menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                } catch(PDOException $e) {
                    echo "Koneksi gagal: " . $e->getMessage();
                    $menu_items = [];
                }
                ?>

                <!-- Tampilan Cards -->
                <div class="cards">
                    <?php
                    $counter = 0;
                    foreach ($menu_items as $item) {
                        if ($counter > 0 && $counter % 5 == 0) {
                            echo '</div><div class="cards">';
                        }
                    ?>
                        <article class="card">
                            <img src="images/img-<?php echo ($counter % 10) + 1; ?>.png" alt="<?php echo $item['product']; ?>" class="card-img" />
                            <h4><?php echo $item['product']; ?></h4>
                            <p class="price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                            <button class="btn primary" data-behavior="toggle">
                                Add to cart
                            </button>
                        </article>
                    <?php
                        $counter++;
                    }
                    ?>
                </div>

<!-- Tabel Data Menu -->
<div class="table-container" style="margin-top: 50px;">
    <h3 class="section-title">Tabel Data Menu</h3>
    <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead style="background-color: #f8f9fa;">
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Tanggal</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($menu_items as $item) {
            ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td><?php echo $item['product']; ?></td>
                    <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['tanggal']; ?></td>
                    <td><?php echo $item['stock']; ?></td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <small>© <span id="year"></span> Elia Ice — By Aurellia Mezaluna Azwa</small>
            <div class="tiny-links">
                <button class="tiny-btn" data-behavior="toggle">❤</button>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>