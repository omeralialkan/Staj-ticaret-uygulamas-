<?php
    require "libs/variables.php";
    require "libs/functions.php";

    if(!isset($_GET["id"]) or !is_numeric($_GET["id"])) {
        header('Location: index.php');
    }

    $sonuc = getCourseById($_GET["id"]);
    $course = mysqli_fetch_assoc($sonuc);
?>

<?php include "partials/_header.php" ?>
<?php include "partials/_navbar.php" ?>

<div class="container my-3">
    <div class="card">
        <div class="row">
            <div class="col-4">    
                <img src="img/<?php echo $course["resim"];?>" alt="<?php echo $course["urun_ismi"];?>" class="img-fluid">      
            </div>
            <div class="col-8">    
                <div class="card-body">
                    <h1 class="h4 card-title"><?php echo $course["urun_ismi"];?></h1>
                    <p class="card-text" style="color: green;"><?php echo $course["fiyat"]."  ₺";?></p>
                    <hr>
                    <p>Ürün Açıklaması :<br></p>
                    <p class="card-text"><?php echo htmlspecialchars_decode($course["aciklama"]);?></p>
                </div>
                <form action="sepete_ekle.php" method="post" class="mt-2">
                    <input type="hidden" name="urun_id" value="<?php echo $course["id"]?>">
                    <button type="submit" class="btn btn-warning">Sepete Ekle</button>
                </form>
            </div>
        </div>
    </div>

</div>
<?php include "partials/_footer.php" ?>
