<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once 'conn.php';
    
    $produk_id = $_POST['produk_id'];
    $kategori = $_POST['kategori'];
    $jumlah = (int)$_POST['jumlah'];
    $selected_size = isset($_POST['selected_size']) ? $_POST['selected_size'] : null;
    
    $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
    
    $new_item = [
        'produk_id' => $produk_id,
        'nama_produk' => $_POST['nama_produk'],
        'price' => $_POST['price'],
        'gambar_produk' => $_POST['gambar_produk'],
        'kategori' => $kategori,
        'jumlah' => $jumlah
    ];
    
    if ($kategori == 'T-shirt') {
        $new_item['selected_size'] = $selected_size;
    }
    
    // Check if item already exists in cart
    $item_exists = false;
    foreach ($cart as &$item) {
        $match_condition = ($item['produk_id'] === $new_item['produk_id']);
        if ($kategori == 'T-shirt') {
            $match_condition = $match_condition && ($item['selected_size'] === $new_item['selected_size']);
        }
        
        if ($match_condition) {
            $item['jumlah'] += $new_item['jumlah'];
            $item_exists = true;
            break;
        }
    }
    
    if (!$item_exists) {
        $cart[] = $new_item;
    }
    
    setcookie('cart', json_encode($cart), time() + (86400 * 30), '/');
    header('Location: ../keranjang/index.php');
    exit();
} 