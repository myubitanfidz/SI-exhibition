<?php
session_start();

// Check if the database connection file exists before including it
if (file_exists('php/conn.php')) {
    include 'php/conn.php';
} else {
    die("Error: Database connection file not found.");
}

// Fungsi untuk menambah produk ke dalam keranjang
function add_to_cart($produk_id, $nama_produk, $jumlah, $price, $gambar_produk) {
    $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
    
    // Cek apakah produk sudah ada di keranjang
    $found = false;
    foreach ($cart as &$item) {
        if ($item['produk_id'] == $produk_id) {
            $item['jumlah'] = $jumlah; // Update jumlah
            $found = true;
            break;
        }
    }
    
    // Jika produk belum ada di keranjang, tambahkan
    if (!$found) {
        $cart[] = [
            'produk_id' => $produk_id,
            'nama_produk' => $nama_produk,
            'price' => $price,
            'jumlah' => $jumlah,
            'gambar_produk' => $gambar_produk
        ];
    }
    
    setcookie('cart', json_encode($cart), time() + (86400 * 30), "/");
    return true;
}

// Contoh penggunaan fungsi
if (isset($_POST['add_to_cart'])) {
    // Verify all required fields are present
    if(isset($_POST['produk_id']) && isset($_POST['nama_produk']) && 
       isset($_POST['price']) && isset($_POST['jumlah']) && isset($_POST['gambar_produk'])) {
        
        $produk_id = $_POST['produk_id'];
        $nama_produk = $_POST['nama_produk'];
        $jumlah = $_POST['jumlah'];
        $price = $_POST['price'];
        $gambar_produk = $_POST['gambar_produk'];

        add_to_cart($produk_id, $nama_produk, $jumlah, $price, $gambar_produk);
        
        // Redirect setelah proses POST selesai
        header("Location: " . $_SERVER['PHP_SELF'] . "?added=1");
        exit();
    }
}

// Tambahkan notifikasi jika produk berhasil ditambahkan menggunakan sweetalert

if (isset($_GET['added']) && $_GET['added'] == 1) {
    echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
          <script src='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js'></script>
          <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses!',
                        text: 'Produk berhasil ditambahkan ke keranjang!',
                        confirmButtonText: 'Tutup',
                    });
                });
          </script>";
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="../asset/img/logo.png" type="image/x-icon" style="width: 1000px; height: auto;">

    <!-- bt -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.js"></script>
    <link rel="stylesheet" href="../asset/css/merchandise.css" />

    <title>Si Exhibition/ Merchandise</title>
  </head>
  <body>
    <div class="sticky-header">
      <div class="d-flex justify-content-between align-items-center">
        <h2 class="catalog-title">Catalog</h2>
        <div class="text-end" style="width: ; display: flex; justify-content: space-between;">
          <button class="cart-icon home-icon me-5 position-relative" onclick="window.location.href='keranjang/index.php'" style="border: none; outline: none; background: none; padding: 0; display: flex; align-items: center;">
            <i class="fas fa-shopping-cart fa-2x" style="margin: 0;"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color:#b8e801;">
              <?php 
                $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
                echo count($cart);
              ?>
            </span>
          </button>
          <a href="../index.php" class="home-icon" style="display: flex; align-items: center; padding: 0;">
            <i class="fas fa-home fa-2x" style="margin: 0;"></i>
          </a>
        </div>
      </div>
  
      <!-- category -->
      <div class="filter-container">
        <div class="filter-buttons" style="display: flex; overflow-x: auto; white-space: nowrap; -webkit-overflow-scrolling: touch; padding-bottom: 10px; flex-wrap: nowrap;">
          <button class="filter-btn" onclick="window.location.href='?categories='">All</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=T-shirt'">T-Shirt</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Mug'">Mug</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Keychain'">Keychain</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Tote Bag'">Tote Bag</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Tumbler'">Tumbler</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Notebook'">Notebook</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=Stiker'">Stiker</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=pin'">Pin</button>
          <button class="filter-btn" onclick="window.location.href='?categories[]=hat'">Hat</button>
        </div>
      </div>
    </div>

    <!-- filter -->
    <div class="sort-container text-end mb-4">
      <label for="sort" class="form-label">Urutkan:</label>
      <select id="sort" class="form-select d-inline-block w-auto" onchange="location = this.value;">
        <option value="">Pilih</option>
        <option value="?<?php echo isset($_GET['categories']) ? http_build_query(['categories' => $_GET['categories']]) . '&' : ''; ?>sort=price_asc">Dari termurah ke mahal</option>
        <option value="?<?php echo isset($_GET['categories']) ? http_build_query(['categories' => $_GET['categories']]) . '&' : ''; ?>sort=price_desc">Dari mahal ke murah</option>
      </select>
    </div>

    <!-- card produk -->
    <div class="container card-container">
  <div class="row g-4">
    <?php
    $jumlahdataperhalaman = 8;
    
    // Buat query dasar
    $base_query = "SELECT produk_id, nama_produk, kategori, gambar_produk, price FROM merchant";
    
    // Tambahkan filter kategori jika ada
    if(isset($_GET['categories']) && !empty($_GET['categories'])) {
        $categories = array_map(function($cat) use ($conn) {
            return "'" . mysqli_real_escape_string($conn, $cat) . "'";
        }, (array)$_GET['categories']);
        $category_list = implode(',', $categories);
        $base_query .= " WHERE kategori IN ($category_list)";
    }

    // Tambahkan pengurutan jika ada
    if(isset($_GET['sort'])) {
        switch($_GET['sort']) {
            case 'price_asc':
                $base_query .= " ORDER BY price ASC";
                break;
            case 'price_desc':
                $base_query .= " ORDER BY price DESC";
                break;
        }
    }
    
    // Hitung total data setelah filter
    $count_query = "SELECT COUNT(*) as total FROM merchant";
    if(isset($_GET['categories']) && !empty($_GET['categories'])) {
        $count_query .= " WHERE kategori IN ($category_list)";
    }
    $count_result = mysqli_query($conn, $count_query);
    if (!$count_result) {
        die("Error in count query: " . mysqli_error($conn));
    }
    $jumlahdata = mysqli_fetch_assoc($count_result)['total'];
    
    // Hitung halaman
    $jumlahhalaman = ceil($jumlahdata / $jumlahdataperhalaman);
    $halamanaktif = (isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1);
    $awaldata = ($jumlahdataperhalaman * $halamanaktif) - $jumlahdataperhalaman;
    
    // Query final dengan LIMIT
    $query = $base_query . " LIMIT $awaldata, $jumlahdataperhalaman";
    $result_query = mysqli_query($conn, $query);
    
    if (!$result_query) {
        die("Error in main query: " . mysqli_error($conn));
    }
    
    while($row = mysqli_fetch_assoc($result_query)) {
        $id = isset($row['produk_id']) ? $row['produk_id'] : '';
        $name = isset($row['nama_produk']) ? htmlspecialchars($row['nama_produk']) : 'Unnamed Product';
        $kategori = isset($row['kategori']) ? htmlspecialchars($row['kategori']) : '';
        $price = isset($row['price']) ? (int)$row['price'] : 0;
        $image = isset($row['gambar_produk']) ? htmlspecialchars($row['gambar_produk']) : 'default.jpg';
?>
        <div class="col-6 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 bg-transparent border-0 product-card">
                <img src="Merch/<?= $image ?>" class="card-img-top product-image" alt="<?= $name ?>" onclick="window.location.href='detail-merchandise/index.php?produk_id=<?= $id ?>'" style="cursor: pointer;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-start flex-wrap">
                                <h5 class="card-title mb-0" onclick="window.location.href='detail-merchandise/index.php?produk_id=<?= $id ?>'" style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $name ?></h5>
                                
                            </div>
                            <p class="card-text"><small class="text-muted"><?= $kategori ?></small></p>
                            <h5 class="harga text-start">Rp <?= number_format($price, 0, ',', '.') ?></h5>
                            <div class="mt-2">
                                <form class="form" method="POST" action="" onsubmit="return addItemToCart(this)">
                                    <input type="hidden" name="produk_id" value="<?= $id ?>">
                                    <input type="hidden" name="nama_produk" value="<?= $name ?>">
                                    <input type="hidden" name="price" value="<?= $price ?>">
                                    <input type="hidden" name="gambar_produk" value="<?= $image ?>">
                                    <div class="quantity-controls d-flex align-items-center mb-2">
                                        <button type="button" class="btn btn-outline-secondary btn-sm me-2" onclick="updateQuantity('decrease', <?= $id ?>)">-</button>
                                        <span class="mx-2" id="quantity-display-<?= $id ?>">1</span>
                                        <button type="button" class="btn btn-outline-secondary btn-sm ms-2" onclick="updateQuantity('increase', <?= $id ?>)">+</button>
                                    </div>
                                    <input type="hidden" name="jumlah" id="jumlah-<?= $id ?>" value="1">
                                    <?php
                                    // Pertahankan parameter URL saat ini
                                    if(isset($_GET['categories'])) {
                                        if(is_array($_GET['categories'])) {
                                            foreach($_GET['categories'] as $category) {
                                                echo '<input type="hidden" name="categories[]" value="' . htmlspecialchars($category) . '">';
                                            }
                                        } else {
                                            echo '<input type="hidden" name="categories" value="' . htmlspecialchars($_GET['categories']) . '">';
                                        }
                                    }
                                    if(isset($_GET['sort'])) {
                                        echo '<input type="hidden" name="sort" value="' . htmlspecialchars($_GET['sort']) . '">';
                                    }
                                    if(isset($_GET['halaman'])) {
                                        echo '<input type="hidden" name="halaman" value="' . htmlspecialchars($_GET['halaman']) . '">';
                                    }
                                    ?>
                                    <?php if($kategori == 'T-shirt'): ?>
                                        <a href="detail-merchandise/index.php?produk_id=<?= $id ?>" class="btn cart-add-btn">
                                        <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </a>
                                    <?php else: ?>
                                        <button type="submit" name="add_to_cart" class="btn cart-add-btn">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <script>
                    function updateQuantity(action, id) {
                        var quantityDisplay = document.getElementById('quantity-display-' + id);
                        var quantityInput = document.getElementById('jumlah-' + id);
                        var currentQuantity = parseInt(quantityDisplay.textContent);

                        if (action === 'increase') {
                            currentQuantity++;
                        } else if (action === 'decrease' && currentQuantity > 1) {
                            currentQuantity--;
                        }

                        quantityDisplay.textContent = currentQuantity;
                        quantityInput.value = currentQuantity;
                    }

                    function addItemToCart(form) {
                        if (confirm("Apakah Anda ingin menambahkan item ini ke keranjang?")) {
                            form.submit();
                        }
                    }
                </script>
            </div>
        </div>
<?php
    }
    ?>
  </div>
</div>
    <!-- pagination -->

          <div class="pagination-wrap d-flex justify-content-center mt-5">
            <ul class="pagination">
              <?php if($halamanaktif > 1): ?>
                <li class="page-item">
                  <a class="page-link" style="background-color: #b8e801; color: #fff; border: none;" href="?<?php echo isset($_GET['categories']) ? http_build_query(['categories' => $_GET['categories']]) . '&' : ''; ?>halaman=<?= $halamanaktif-1 ?>" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                  </a>
                </li>
              <?php endif; ?>

              <?php 
              // Menentukan batas pagination
              $start = max(1, $halamanaktif - 2);
              $end = min($jumlahhalaman, $halamanaktif + 2);

              // Menampilkan pagination
              for ($i = $start; $i <= $end; $i++): ?>
                <li class="page-item <?= ($i == $halamanaktif) ? 'active' : '' ?>">
                  <a class="page-link" style="<?= ($i == $halamanaktif) ? 'background-color: #b8e801; color: #fff; border: none;' : 'background-color: transparent; color: #b8e801; border: none;' ?>" href="?<?php echo isset($_GET['categories']) ? http_build_query(['categories' => $_GET['categories']]) . '&' : ''; ?>halaman=<?= $i ?>"><?= $i ?></a>
                </li>
              <?php endfor; ?>

              <?php if($halamanaktif < $jumlahhalaman): ?>
                <li class="page-item">
                  <a class="page-link" style="background-color: #b8e801; color: #fff; border: none;" href="?<?php echo isset($_GET['categories']) ? http_build_query(['categories' => $_GET['categories']]) . '&' : ''; ?>halaman=<?= $halamanaktif+1 ?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                  </a>
                </li>
              <?php endif; ?>
            </ul>
          </div>

    <script src="../asset/js/merchandise.js"></script>
  </body>
</html>