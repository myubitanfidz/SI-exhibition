<?php 
include_once '../php/conn.php';

// Fungsi untuk memastikan format cookie yang valid
function getValidCart() {
    // Pastikan ada cookie cart dan cookie tidak kosong
    if (isset($_COOKIE['cart']) && !empty($_COOKIE['cart'])) {
        $cart = json_decode($_COOKIE['cart'], true);
        // Check for JSON errors
        if (json_last_error() === JSON_ERROR_NONE) {
            return $cart; // Return the valid cart
        }
    }
    return []; // Return an empty array if no valid cart
}


if (isset($_GET['action']) && $_GET['action'] === 'remove') {
  $produk_id = $_GET['produk_id'];
  $selected_size = isset($_GET['size']) ? $_GET['size'] : null;
  $cart = getValidCart(); 

  // Pastikan produk_id dan selected_size valid
  if ($produk_id) {
      foreach ($cart as $key => $value) {
          if ($value['produk_id'] == $produk_id && 
             (($selected_size === null && !isset($value['selected_size'])) || 
              ($selected_size !== null && isset($value['selected_size']) && $value['selected_size'] === $selected_size))) {
              unset($cart[$key]); 
              break;
          }
      }

      // Log isi keranjang untuk debugging
      error_log(print_r($cart, true));  

      // Reindex array setelah penghapusan
      $cart = array_values($cart);

      // Set cookie dengan keranjang yang telah diperbarui
      setcookie('cart', json_encode($cart), time() + (86400 * 30), "/");
  }

  header("Location: index.php");
  exit();
}

?>


  <!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1" />
      <link rel="icon" href="../../asset/img/logo.png" type="image/x-icon" style="width: 1000px; height: auto;">

      <!-- bt -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
      <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
      <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
      <link rel="stylesheet" href="../../asset/css/merchandise.css" />

      <title>Si Exhibition/ Merchandise-detail</title>
      <style>
        body {
          min-height: 10000px;
        }
        @media (max-width: 1000px) {
          .quantity-controls {
            flex-direction: column;
            align-items: flex-start;
          }
          .quantity-controls .btn {
            width: 100%;
          }
          .delete-btn {
            width: 100%;
            margin-top: 10px;
          }
          .btn-toogle{
            display: 
          }
          .card-order {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
          }
          h2 {
            font-size: 1.5rem; /* Mengatur ukuran font untuk judul */
          }
          h4.card-title {
            font-size: 1.25rem; /* Mengatur ukuran font untuk judul form */
          }
          h5 {
            font-size: 1rem; /* Mengatur ukuran font untuk sub-judul */
          }
          .text-primary {
            font-size: 1rem; /* Mengatur ukuran font untuk harga */
          }
        }
      </style>
    </head>
    <body>

      <div class="position-fixed top-0 start-0 w-100 bg-white" style="z-index: 1000;">
        <!-- Header tetap di atas -->
        <div class="container mt-4">
          <div class="row align-items-center mb-5">
            <div class="col-4">
              <a href="../index.php" class="text-dark">
                <i class="fas fa-arrow-left fa-2x"></i>
              </a>
            </div>
            <div class="col-4 text-center">
              <h2 style="font-weight: 600;">Shopping Cart</h2>
            </div>
            <div class="col-4 text-end">
              <a href="../../index.php" class="text-dark">
                <i class="fas fa-home fa-2x"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="container" style="margin-top: 120px;">
        <div class="row">
          <!-- Kolom Produk dengan scroll -->
          <?php
              // Menampilkan produk di keranjang
              $cart = getValidCart(); // Use the new function to get a valid cart
              

              if (empty($cart)) {
                  echo "<p>Keranjang Anda kosong.</p>";
              } else {
                  $updated_cart = [];
                  foreach ($cart as $item) {
                      $produk_id = $item['produk_id'];
                      $query = "SELECT m.*, u.ukuran 
                              FROM merchant m 
                              LEFT JOIN ukuran u ON m.produk_id = u.produk_id 
                              WHERE m.produk_id = ?";
                              
                      $stmt = mysqli_prepare($conn, $query);
                      mysqli_stmt_bind_param($stmt, "s", $produk_id);
                      mysqli_stmt_execute($stmt);
                      $result = mysqli_stmt_get_result($stmt);
                      
                      if ($result && mysqli_num_rows($result) > 0) {
                          $product = mysqli_fetch_assoc($result);
                          // Keep original cart data and update only if needed
                          $updated_item = array_merge($item, [
                              'nama_produk' => $product['nama_produk'],
                              'price' => $product['price'],
                              'gambar_produk' => $product['gambar_produk'],
                              'kategori' => $product['kategori'],
                              'selected_size' => $item['selected_size'] ?? null
                          ]);
                          $updated_cart[] = $updated_item;
                      }
                  }
                  $cart = $updated_cart;
          ?>
          <div class="col-lg-8">
            <div style="height: calc(100vh - 140px); overflow-y: auto;">
              <!-- Display Cart Items -->
              <?php foreach ($cart as $item): ?>
              <div class="card mb-3">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center" style="width: 100%;">
                      <a href="../detail-merchandise/index.php?produk_id=<?php echo urlencode($item['produk_id']); ?>" class="text-dark text-decoration-none me-3">
                          <img src="../Merch/<?php echo $item['gambar_produk']; ?>" 
                              alt="<?php echo htmlspecialchars($item['nama_produk'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" 
                              class="img-fluid me-3 " 
                              style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #2f2f2f; border-radius: 15px;">
                      </a>
                      <div>
                          <h5 class="mb-1">
                              <a href="../detail-merchandise/index.php?produk_id=<?php echo urlencode($item['produk_id']); ?>" class="text-dark text-decoration-none">
                                  <?php echo htmlspecialchars($item['nama_produk']); ?>
                              </a>
                              <?php if ($item['kategori'] == 'T-shirt' && isset($item['selected_size'])): ?>
                                  <span class="badge bg-secondary"><?php echo htmlspecialchars($item['selected_size']); ?></span>
                              <?php endif; ?>
                          </h5>
                          <p class="text-primary mb-0 fw-bold">
                              Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                          </p>
                      </div>
                    </div>
                    <div class="d-none d-lg-flex align-items-center gap-3 quantity-controls" style="width: 30%;">
                      <form method="post" action="update_quantity.php" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="produk_id" value="<?php echo $item['produk_id']; ?>">
                        <?php if (isset($item['selected_size'])): ?>
                            <input type="hidden" name="selected_size" value="<?php echo $item['selected_size']; ?>">
                        <?php endif; ?>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartQuantity(this, 'decrease')">-</button>
                        <input type="number" 
                              name="quantity" 
                              value="<?php echo $item['jumlah']; ?>" 
                              min="1" 
                              class="form-control form-control-sm mx-2" 
                              style="width: 60px; text-align: center;"
                              onchange="this.form.submit()">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartQuantity(this, 'increase')">+</button>
                      </form>
                      <a href="?action=remove&produk_id=<?php echo urlencode($item['produk_id']); ?><?php echo isset($item['selected_size']) ? '&size=' . urlencode($item['selected_size']) : ''; ?>" 
                        class="btn btn-danger btn-sm delete-btn"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?');">
                        <i class="fas fa-trash"></i>
                      </a>
                    </div>
                  </div>
                  <div class="d-lg-none d-flex align-items-center gap-3 quantity-controls" style="margin-top: 10px;">
                    <form method="post" action="update_quantity.php" class="d-flex align-items-center gap-2">
                      <input type="hidden" name="produk_id" value="<?php echo $item['produk_id']; ?>">
                      <?php if (isset($item['selected_size'])): ?>
                          <input type="hidden" name="selected_size" value="<?php echo $item['selected_size']; ?>">
                      <?php endif; ?>
                      <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartQuantity(this, 'decrease')">-</button>
                      <input type="number" 
                            name="quantity" 
                            value="<?php echo $item['jumlah']; ?>" 
                            min="1" 
                            class="form-control form-control-sm mx-2" 
                            style="width: 60px; text-align: center;"
                            onchange="this.form.submit()">
                      <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateCartQuantity(this, 'increase')">+</button>
                    </form>
                    <a href="?action=remove&produk_id=<?php echo urlencode($item['produk_id']); ?><?php echo isset($item['selected_size']) ? '&size=' . urlencode($item['selected_size']) : ''; ?>" 
                      class="btn btn-danger btn-sm delete-btn"
                      onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?');">
                      <i class="fas fa-trash"></i>
                    </a>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Kolom Form Pre-Order (sticky) -->
          <div class="col-lg-4">
            <div class="card position-fixed card-order">
              <div class="card-body">
                <button class="btn btn-toggle" style="position: absolute; top: 10px; left: 50%; transform: translateX(-50%); display: none;" onclick="toggleForm()">
                  <i class="fas fa-chevron-up"></i>
                </button>
                <h4 class="card-title mb-4">Pre-Order Form</h4>
                <div id="order-form" style="display: block; transition: all 0.3s ease; overflow: hidden;">
                  <form method="POST" action="send_whatsapp.php" onsubmit="return validateForm()">
                    <div class="mb-3">
                      <label for="nama" class="form-label">Nama Lengkap/Penerima</label>
                      <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                      <label for="whatsapp" class="form-label">No. WhatsApp Aktif</label>
                      <input type="text" 
                            class="form-control" 
                            id="whatsapp" 
                            name="whatsapp" 
                            placeholder="Contoh: 081234567890 atau 6281234567890"
                            required>
                      <small class="text-muted">Format: 081xxx atau 628xxx</small>
                    </div>
                    <div class="mb-4">
                      <h5>Total Pembayaran</h5>
                      <?php 
                        $total_payment = 0;
                        foreach ($cart as $item) {
                          $total_payment += $item['jumlah'] * $item['price'];
                        }
                      ?>
                      <h3 class="text-primary fw-bold">Rp <?php echo number_format($total_payment, 0, ',', '.'); ?></h3>
                      <input type="hidden" name="total_payment" value="<?php echo $total_payment; ?>">
                    </div>
                    <button type="submit" class="btn order-btn w-100">
                      Pre-Order <i class="fab fa-whatsapp ms-2"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <script>
            function toggleForm() {
              const form = document.getElementById('order-form');
              const toggleButton = document.querySelector('.btn-toggle');
              if (form.style.display === 'none') {
                form.style.display = 'block';
                form.style.animation = 'slideIn 0.3s forwards';
                toggleButton.innerHTML = '<i class="fas fa-chevron-up"></i>';
              } else {
                form.style.animation = 'slideOut 0.3s forwards';
                setTimeout(() => {
                  form.style.display = 'none';
                }, 300);
                toggleButton.innerHTML = '<i class="fas fa-chevron-down"></i>';
              }
            }

            // Show or hide toggle button based on screen size
            function handleResize() {
              const toggleButton = document.querySelector('.btn-toggle');
              if (window.innerWidth > 1000) {
                toggleButton.style.display = 'none';
              } else {
                toggleButton.style.display = 'block';
              }
            }

            window.addEventListener('resize', handleResize);
            window.addEventListener('load', handleResize);
          </script>
          <style>
            @keyframes slideIn {
              from {
                transform: translateY(20px);
                opacity: 0;
              }
              to {
                transform: translateY(0);
                opacity: 1;
              }
            }
            @keyframes slideOut {
              from {
                transform: translateY(0);
                opacity: 1;
              }
              to {
                transform: translateY(20px);
                opacity: 0;
              }
            }
          </style>
          <?php } ?>
        </div>
      </div>

      <script src="../../asset/js/merchandise.js"></script>
      
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>

      <script>
      function updateCartQuantity(button, action) {
          const form = button.closest('form');
          const input = form.querySelector('input[type="number"]');
          let value = parseInt(input.value);

          if (action === 'increase') {
              input.value = value + 1;
          } else if (action === 'decrease' && value > 1) {
              input.value = value - 1;
          }

          form.submit();
      }

      function validateForm() {
          // Validasi nama
          let nama = document.getElementById('nama').value.trim();
          if (nama === '') {
              alert('Nama penerima tidak boleh kosong!');
              document.getElementById('nama').focus();
              return false;
          }
          document.getElementById('nama').value = nama; // Update nilai input dengan hasil trim
          
          // Validasi WhatsApp
          let whatsapp = document.getElementById('whatsapp').value.trim();
          
          // Hapus karakter non-angka
          whatsapp = whatsapp.replace(/[^0-9]/g, '');
          
          // Validasi panjang nomor (10-13 digit setelah kode negara)
          if (whatsapp.length < 10 || whatsapp.length > 13) {
              alert('Mohon masukkan nomor WhatsApp yang valid (10-13 digit)');
              document.getElementById('whatsapp').focus();
              return false;
          }
          
          // Format nomor sebelum submit
          if (whatsapp.startsWith('0')) {
              whatsapp = '62' + whatsapp.substring(1);
          } else if (!whatsapp.startsWith('62')) {
              whatsapp = '62' + whatsapp;
          }
          
          document.getElementById('whatsapp').value = whatsapp;
          return true;
      }

      // Tambahkan event listener untuk membersihkan input saat diketik
      if (document.getElementById('nama')) {
          document.getElementById('nama').addEventListener('input', function(e) {
              // Hapus karakter spesial dan angka, hanya izinkan huruf dan spasi
              this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
          });
      }

      if (document.getElementById('whatsapp')) {
          document.getElementById('whatsapp').addEventListener('input', function(e) {
              // Hapus karakter non-angka saat mengetik
              this.value = this.value.replace(/[^0-9]/g, '');
          });
      }

      // Tambahkan notifikasi jika order berhasil
      <?php if (isset($_GET['order']) && $_GET['order'] === 'success'): ?>
          
              Swal.fire({
                  icon: 'success',
                  title: 'Pesanan berhasil dikirim!',
                  text: 'Silakan cek WhatsApp Anda untuk informasi lebih lanjut.'
              });
          
      <?php endif; ?>
      </script>
    </body>
  </html>