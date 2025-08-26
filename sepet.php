
<?php 

include "libs/functions.php";
include "partials/_header.php";
include "partials/_navbar.php";

if (!isLoggedIn()) {
     header("Location: login.php");
    exit;
}
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];
$urunId = (int) $_SESSION["user_id"];

$deleteSepet =deleteSepetURun($userId,$urunId);

$sepetUrunleri = getSepetUrunleri($userId);
?>

<div class="container my-5">
    <h1 class="mb-4">Sepetim</h1>

    <?php if(count($sepetUrunleri) == 0): ?>
        <div class="alert alert-warning">Sepetiniz boş.</div>
    <?php else: ?>
        <table class="table table-bordered align-middle">
            <thead class="table-danger" id="sepet">
                <tr>
                    <th>Ürün</th>
                    <th>Adet</th>
                    <th>Birim Fiyat</th>
                    <th>Toplam</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $genelToplam = 0;
                foreach($sepetUrunleri as $urun): 
                    $toplam = $urun["fiyat"] * $urun["adet"];
                    $genelToplam += $toplam;
                ?>
                <tr>
                    <td>
                        <img src="img/<?php echo $urun['resim']; ?>" alt="<?php echo $urun['urun_ismi']; ?>" width="70" class="me-2 rounded">
                        <a href="course-details.php?id=<?php echo $urun['urun_id']; ?>" class="text-dark">
                            <?php echo $urun["urun_ismi"]; ?>
                        </a>                        
                    </td>
                    <td>
                        <input type="number" class="form-control" style="width:80px;" min="1" value="<?php echo $urun["adet"]; ?>">
                    </td>
                    <td><?php echo number_format($urun["fiyat"], 2); ?> ₺</td>
                    <td><?php echo number_format($toplam, 2); ?> ₺</td>
                    <td>
                        <form method="post" action="sepet.php" onsubmit="return confirm('Bu ürünü sepetten silmek istediğinize emin misiniz?');">
                            <input type="hidden" name="sil_urun_id" value="<?php echo $urun['urun_id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                        </form>
                    </td>

                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" class="text-end fw-bold">Genel Toplam:</td>
                    <td colspan="2" class="fw-bold"><?php echo number_format($genelToplam, 2); ?> ₺</td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            <a href="odeme.php" class="btn btn-success btn-lg">Ödeme Yap</a>
        </div>
    <?php endif; ?>
</div>




<?php include "partials/_footer.php"?>