<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $products = $_POST['products'];
    $quantities = $_POST['quantities'];
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Generate nomor transaksi
        $nomor_transaksi = 'TRX' . date('YmdHis');
        
        // Calculate total
        $total_harga = 0;
        for ($i = 0; $i < count($products); $i++) {
            if (!empty($products[$i])) {
                // Get product price
                $stmt = $conn->prepare("SELECT harga, stok FROM produk WHERE id = ?");
                $stmt->bind_param("i", $products[$i]);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();
                
                // Calculate subtotal
                $subtotal = $product['harga'] * $quantities[$i];
                $total_harga += $subtotal;
                
                // Check stock
                if ($product['stok'] < $quantities[$i]) {
                    throw new Exception("Stok tidak mencukupi untuk produk ID: " . $products[$i]);
                }
            }
        }
        
        // Insert transaction header
        $stmt = $conn->prepare("INSERT INTO transaksi (nomor_transaksi, tanggal, total_harga) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $nomor_transaksi, $tanggal, $total_harga);
        $stmt->execute();
        
        $transaksi_id = $conn->insert_id;
        
        // Insert transaction details and update stock
        for ($i = 0; $i < count($products); $i++) {
            if (!empty($products[$i])) {
                // Get product price again
                $stmt = $conn->prepare("SELECT harga FROM produk WHERE id = ?");
                $stmt->bind_param("i", $products[$i]);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();
                
                $subtotal = $product['harga'] * $quantities[$i];
                
                // Insert detail
                $stmt = $conn->prepare("INSERT INTO transaksi_detail (transaksi_id, produk_id, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iiidd", $transaksi_id, $products[$i], $quantities[$i], $product['harga'], $subtotal);
                $stmt->execute();
                
                // Update stock
                $stmt = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
                $stmt->bind_param("ii", $quantities[$i], $products[$i]);
                $stmt->execute();
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        // Redirect to success page
        header("Location: laporan.php?success=1&nomor=" . $nomor_transaksi);
        exit();
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        die("Error: " . $e->getMessage());
    }
}

$conn->close();
?>