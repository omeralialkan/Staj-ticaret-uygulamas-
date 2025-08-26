<?php
    include "libs/ayar.php";
    require "libs/variables.php";
    require "libs/functions.php";

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['urun_id'])) {
    $user_id = $_SESSION['user_id'];
    $urun_id = (int)$_POST['urun_id'];

    global $baglanti;

    // Sepette bu ürün var mı kontrol et
    $query = "SELECT adet FROM sepet WHERE user_id = ? AND urun_id = ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("ii", $user_id, $urun_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Ürün varsa, adet artır
        $row = $result->fetch_assoc();
        $adet = $row['adet'] + 1;

        $updateQuery = "UPDATE sepet SET adet = ? WHERE user_id = ? AND urun_id = ?";
        $updateStmt = $baglanti->prepare($updateQuery);
        $updateStmt->bind_param("iii", $adet, $user_id, $urun_id);
        $updateStmt->execute();
    } else {
        // Yoksa yeni kayıt ekle
        $insertQuery = "INSERT INTO sepet (user_id, urun_id, adet) VALUES (?, ?, 1)";
        $insertStmt = $baglanti->prepare($insertQuery);
        $insertStmt->bind_param("ii", $user_id, $urun_id);
        $insertStmt->execute();
    }

    // Sepet sayfasına yönlendir
    header('Location: sepet.php');
    exit;
} else {
    // POST ile gelmediyse veya urun_id yoksa anasayfaya yönlendir
    header('Location: index.php');
    exit;
}
?>