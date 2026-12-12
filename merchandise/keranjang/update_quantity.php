<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once '../php/conn.php';
    
    // Ambil data dari cookie atau buat array kosong jika tidak ada
    $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];

    // Ambil data dari POST dan periksa apakah ada yang hilang
    $produk_id = isset($_POST['produk_id']) ? $_POST['produk_id'] : null;
    $kategori = isset($_POST['kategori']) ? $_POST['kategori'] : null;
    $selected_size = isset($_POST['selected_size']) ? $_POST['selected_size'] : null;
    $new_quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Cek apakah data yang diperlukan ada
    if ($produk_id === null || $kategori === null) {
        // Jika data tidak lengkap, redirect atau tampilkan pesan kesalahan
        header('Location: error.php?message=Data tidak lengkap');
        exit();
    }

    // Flag untuk mengecek apakah produk ditemukan
    $product_found = false;

    // Loop melalui keranjang untuk mencari produk yang sesuai
    foreach ($cart as &$item) {
        // Cek apakah produk_id dan ukuran (jika ada) cocok
        $match_condition = ($item['produk_id'] == $produk_id);
        
        if ($kategori == 'T-shirt' && isset($item['selected_size'])) {
            $match_condition = $match_condition && ($item['selected_size'] === $selected_size);
        }
        
        if ($match_condition) {
            // Update quantity jika produk ditemukan
            $item['jumlah'] = $new_quantity;
            $product_found = true;
            break;
        }
    }

    // Jika produk tidak ditemukan, tambahkan produk baru ke keranjang
    if (!$product_found) {
        $cart[] = [
            'produk_id' => $produk_id,
            'kategori' => $kategori,
            'selected_size' => $selected_size,
            'jumlah' => $new_quantity
        ];
    }

    // Simpan kembali keranjang ke cookie dengan masa berlaku 30 hari
    setcookie('cart', json_encode($cart), time() + (86400 * 30), "/");

    // Redirect ke halaman index setelah update
    header('Location: index.php');
    exit();
}
?>
