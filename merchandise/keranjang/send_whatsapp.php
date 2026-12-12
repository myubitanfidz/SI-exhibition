<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once '../php/conn.php';
    
    $nama = trim($_POST['nama']);
    $whatsapp = trim($_POST['whatsapp']);
    
    // Validasi jika nama kosong setelah trim
    if (empty($nama)) {
        echo "<script>alert('Nama penerima tidak boleh kosong!'); window.history.back();</script>";
        exit();
    }
    
    // Format nomor WhatsApp
    $whatsapp = preg_replace('/[^0-9]/', '', $whatsapp); // Hapus karakter non-angka
    
    // Validasi panjang nomor WhatsApp
    if (strlen($whatsapp) < 10 || strlen($whatsapp) > 13) {
        echo "<script>alert('Nomor WhatsApp tidak valid!'); window.history.back();</script>";
        exit();
    }
    
    if (substr($whatsapp, 0, 1) === '0') {
        $whatsapp = '62' . substr($whatsapp, 1); // Ganti 0 dengan 62
    } elseif (substr($whatsapp, 0, 2) !== '62') {
        $whatsapp = '62' . $whatsapp; // Tambah 62 jika belum ada
    }
    
    $total_payment = $_POST['total_payment'];
    
    // Ambil data cart
    $cart = isset($_COOKIE['cart']) ? json_decode($_COOKIE['cart'], true) : [];
    
    // Buat pesan detail pesanan
    $message = "🛍️ *PESANAN BARU*\n\n";
    $message .= "*Detail Pemesan:*\n";
    $message .= "Nama Penerima: $nama\n";
    $message .= "No. WhatsApp: $whatsapp\n\n";
    
    $message .= "*Detail Pesanan:*\n";
    foreach ($cart as $item) {
        $message .= "- " . $item['nama_produk'];
        if (isset($item['selected_size'])) {
            $message .= " (Ukuran: " . $item['selected_size'] . ")";
        }
        $message .= "\n  Jumlah: " . $item['jumlah'] . "\n";
        $message .= "  Harga: Rp " . number_format($item['price'], 0, ',', '.') . "\n";
        $message .= "  Subtotal: Rp " . number_format($item['jumlah'] * $item['price'], 0, ',', '.') . "\n\n";
    }
    
    $message .= "*Total Pembayaran: Rp " . number_format($total_payment, 0, ',', '.') . "*\n";
    $message .= "\n📅 *Informasi Pengambilan:*\n";
    $message .= "Merchandise dapat diambil pada:\n";
    $message .= "Tanggal: 30 November - 01 Desember 2024\n";
    $message .= "Tempat: Booth Merchandise Exhibition\n";
    $message .= "⚠️ Harap menunjukkan bukti pemesanan saat pengambilan merchandise\n\n";

    // Konfigurasi WhatsApp Gateway
    $url = "https://wa2.tamandata.com/send-message";
    
    // Data untuk dikirim
    $data = array(
        'session' => 'sehatyuk', // Ganti dengan session key Anda
        'to' => $whatsapp, // Nomor yang sudah diformat
        'text' => $message
    );

    // Inisialisasi cURL
    $ch = curl_init($url);

    // Set opsi cURL
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

    // Eksekusi cURL dan ambil responsenya
    $response = curl_exec($ch);

    // Tutup koneksi cURL
    curl_close($ch);

    // Hapus cart setelah berhasil
    setcookie('cart', '', time() - 3600, '/');

    // Redirect dengan pesan sukses
    header('Location: index.php?order=success');
    exit();
}
?> 