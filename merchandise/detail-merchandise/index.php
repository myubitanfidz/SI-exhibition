<?php
// Perbaiki path sesuai dengan struktur folder yang benar
include_once '../php/conn.php';

// Tambahkan pengecekan koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Check if 'produk_id' is set in the URL
if (isset($_GET['produk_id'])) {
    $produk_id = mysqli_real_escape_string($conn, $_GET['produk_id']);
    
    // Ambil data produk dari tabel merchant
    $query = "SELECT * FROM merchant WHERE produk_id = '$produk_id'";
    $result_query = mysqli_query($conn, $query);
    
    if (!$result_query) {
        die("Query failed: " . mysqli_error($conn));
    }

    $row = mysqli_fetch_assoc($result_query);

    // Jika kategori T-shirt, set ukuran yang tersedia
    if ($row['kategori'] == 'T-shirt') {
        $ukuran_tersedia = ['S', 'M', 'L', 'XL', 'XXL'];
    }
} else {
    die("Produk ID tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="../asset/img/logo.png" type="image/x-icon" style="width: 1000px; height: auto;">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="../../asset/css/merchandise.css" />

    <style>
        @media (max-width: 576px) {
            body{
                background-color: #d3d3d3; /* Warna abu-abu */
                padding: 0
            }

            .col-img {
                width: 100%; /* Mengubah lebar menjadi 100% untuk memaksimalkan ruang */
                display: flex; /* Menggunakan flexbox untuk memusatkan konten */
                justify-content: center; /* Memusatkan konten secara horizontal */
                align-items: center; /* Memusatkan konten secara vertikal */
            }
            .col-img img {
                width: 100%;
                border: none; /* Mengubah lebar menjadi 100% untuk memaksimalkan ruang */
            }
           
            .col-isi {
                border-radius: 80px 80px 0 0; /* Rounded bagian atas */
                background-color: white;
                margin-top: 20px;
                padding: 20px;
                width: 100%;
            }
            .product-title {
                font-size:  3rem; /* Kecilkan ukuran judul produk */
            }
            .product-price {
                font-size: 2rem; /* Kecilkan ukuran harga produk */
                text-align: end; /* Posisikan harga di sebelah kanan */
            }
            small{
                display: none;
            }
            .size-btn{
                border-radius: 25px;
            }
            .cart-btn{
                margin-top: 20px;
                font-size: 20px;
            }
        }
    </style>

    <title>Si Exhibition/ Merchandise-detail</title>
</head>
<body>

<div class="container-fluid mt-4">
    <!-- Header Row -->
    <div class="row justify-content-center align-items-center mb-5 ">
        <div class="col-md-5 col-5">
            <a href="../index.php" class="text-dark">
                <i class="fas fa-arrow-left fa-3x ps-s"></i>
            </a>
        </div>
        <div class="col-md-2 col-2 d-flex  ">
            
        </div>
        <div class="col-md-5 col-5 text-end pe-5">
            <button class="cart-icon home-icon me-4 position-relative" onclick="window.location.href='../keranjang/index.php'" style="border: none; outline: none; padding: 5px; background: none;">
                <i class="fas fa-shopping-cart fa-2x"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color:#b8e801;">
              <?php 
                $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
                echo count($cart);
              ?>
            </span>
            </button>
            <a href="../../index.php" class="text-dark">
                <i class="fas fa-home fa-2x "></i>
            </a>
        </div>
        
    </div>

    <!-- Product Row -->
    <div class="row">
        <div class="col-md-5 col-img col-12 justify-content-center align-items-center">
            <img src="../Merch/<?php echo $row['gambar_produk']; ?>" class="img-fluid img-merchand" style="border: 1px solid #000; aspect-ratio: 1/1; object-fit: cover; " alt="Product Image">
        </div>
        <div class="col-md-7 col-isi col-12">
            <div class="rounded p-4">
                <h2 class="product-title mb-3"><?php echo $row['nama_produk']; ?></h2>
                <p class="product-category mb-3"><?php echo $row['kategori']; ?></p>
                <div class="d-flex justify-content-between mb-3">
                    <h3 class="product-price">Rp <?php echo $row['price']; ?></h3>
                </div>
                <small class="<?php echo ($row['kategori'] == 'T-shirt' ? '' : 'd-none') ?>">
                    <?php if ($row['kategori'] == 'T-shirt'): ?>
                        Silakan pilih ukuran :
                    <?php endif; ?>
                </small>

                <?php if ($row['kategori'] == 'T-shirt'): ?>
                    <!-- Tampilan untuk T-shirt dengan pilihan ukuran -->
                    <form method="POST" action="../php/add_to_cart.php">
                        <input type="hidden" name="produk_id" value="<?php echo $row['produk_id']; ?>">
                        <input type="hidden" name="nama_produk" value="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                        <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($row['kategori']); ?>">

                        <div class="btn-group mb-4" role="group">
                            <?php foreach ($ukuran_tersedia as $size): ?>
                                <button type="button" class="btn btn-outline-dark me-2 size-btn"
                                        onclick="selectSize(this, '<?php echo $size ?>')">
                                    <?php echo $size ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="selected_size" id="selected_size" value="">

                        <div class="d-flex align-items-center mb-3">
                            <p class="me-3 mb-0">Jumlah</p>
                            <div class="quantity-controls d-flex align-items-center">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateDetailQuantity('decrease')">-</button>
                                <span class="mx-3" id="detail-quantity">1</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateDetailQuantity('increase')">+</button>
                                <input type="hidden" name="jumlah" id="detail-quantity-input" value="1">
                            </div>
                        </div>

                        <div class="">
                            <button type="submit" name="add_to_cart" class="btn cart-btn w-100 py-2">Tambahkan ke Keranjang <i class="fas fa-shopping-cart"></i></button>
                        </div>
                    </form>
                <?php else: ?>
                    <!-- Tampilan untuk produk selain T-shirt -->
                    <form method="POST" action="../php/add_to_cart.php">
                        <input type="hidden" name="produk_id" value="<?php echo $row['produk_id']; ?>">
                        <input type="hidden" name="nama_produk" value="<?php echo htmlspecialchars($row['nama_produk']); ?>">
                        <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                        <input type="hidden" name="gambar_produk" value="<?php echo htmlspecialchars($row['gambar_produk']); ?>">
                        <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($row['kategori']); ?>">

                        <div class="d-flex align-items-center mb-3">
                            <p class="me-3 mb-0">Jumlah</p>
                            <div class="quantity-controls d-flex align-items-center">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateDetailQuantity('decrease')">-</button>
                                <span class="mx-3" id="detail-quantity">1</span>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateDetailQuantity('increase')">+</button>
                                <input type="hidden" name="jumlah" id="detail-quantity-input" value="1">
                            </div>
                        </div>

                        <button type="submit" class="btn cart-btn w-100 py-2">Tambahkan ke Keranjang <i class="fas fa-shopping-cart"></i></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    let selectedSize = '';

    function selectSize(btn, size) {
        document.querySelectorAll('.size-btn').forEach(b => {
            b.classList.remove('active', 'btn-dark');
            b.classList.add('btn-outline-dark');
        });
        
        btn.classList.add('active', 'btn-dark');
        btn.classList.remove('btn-outline-dark');
        
        document.getElementById('selected_size').value = size;
    }

    function updateDetailQuantity(action) {
        const quantityDisplay = document.getElementById('detail-quantity');
        const quantityInput = document.getElementById('detail-quantity-input');
        let currentQuantity = parseInt(quantityDisplay.textContent);
        
        if (action === 'increase') {
            currentQuantity++;
        } else if (action === 'decrease' && currentQuantity > 1) {
            currentQuantity--;
        }
        
        quantityDisplay.textContent = currentQuantity;
        quantityInput.value = currentQuantity;
    }
</script>

</body>
</html>
