<?php
    require "libs/variables.php";
    require "libs/functions.php";
?>

<?php 
     $urunler1 = getCourses(true,true);
?>

<?php include "partials/_header.php" ?>
<?php include "partials/_navbar.php" ?>

<div class="container my-3">

    <div class="row ">
        <div class="col-3">
            <?php include "partials/_menu.php" ?>
        </div>
        <div class="col-9">
            <?php $title1 = "Popüler Ürünler"; include "partials/_title.php" ?>
            <?php if(mysqli_num_rows($urunler1) > 0): ?>
                <div class="row row-cols-5">
                    <?php while($urunler = mysqli_fetch_assoc($urunler1)): ?>
                        <?php if ($urunler["onay"]): ?>
                            <div class="col mb-3">
                                <div class="card h-100">
                                    <img src="img/<?php echo $urunler["resim"]; ?>" alt="" class="img-fluid rounded-start">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <a href="course-details.php?id=<?php echo $urunler["id"];?>" style="color: black">
                                                <?php echo $urunler["urun_ismi"]; ?>
                                            </a>
                                        </h5>
                                        <p class="card-text text-success"><?php echo $urunler["fiyat"] ?> ₺</p>
                                        <p>
                                            <?php if ($urunler["begeniSayisi"] > 0): ?>
                                                <span class="badge rounded-pill text-bg-primary">
                                                    <?php echo $urunler["begeniSayisi"]; ?> Beğeni
                                                </span>
                                            <?php endif ?>

                                            <?php if ($urunler["yorumSayisi"] > 0): ?>
                                                <span class="badge rounded-pill text-bg-danger">
                                                    Yorum: <?php echo $urunler["yorumSayisi"]; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill text-bg-warning">
                                                    İlk yorumu sen yap
                                                </span>
                                            <?php endif ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    <?php endwhile ?>
                </div>

            <?php else: ?>
                <div class="alert alert-warning">
                    Urun bulunamadı.
                </div>
            <?php endif ?>
            
        </div>
    </div>

</div>
<?php include "partials/_footer.php" ?>
