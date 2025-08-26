<?php
    require "libs/variables.php";
    require "libs/functions.php";

    $categoryId = "";
    $keyword = "";
    $page = 1;

    if(isset($_GET["categoryid"]) && is_numeric($_GET["categoryid"])) 
        $categoryId = $_GET["categoryid"];
    if(isset($_GET["q"]))
        $keyword = $_GET["q"];
    if(isset($_GET["page"]) && is_numeric($_GET["page"]))
        $page = $_GET["page"];

    $res = getCoursesByFilters($categoryId, $keyword, $page);   
?>

<?php include "partials/_header.php" ?>
<?php include "partials/_navbar.php" ?>

<div class="container my-3">
    <div class="row">
        <div class="col-3">
            <?php include "partials/_menu.php" ?>
        </div>
        <div class="col-9">
            
            <?php $title1 = "Tüm Ürünler"; include "partials/_title.php" ?>

            <?php if(mysqli_num_rows($res["data"]) > 0): ?>
                <div class="row">
                    <?php while($urunler = mysqli_fetch_assoc($res["data"])): ?>
                        <?php if ($urunler["onay"]): ?>
                            <div class="col-2 mb-3"> 
                                <div class="card h-100 ">
                                    <img src="img/<?php echo $urunler["resim"]; ?>" class="card-img-top" alt="">
                                    <div class="card-body">
                                        <h5 class="card-title" style="font-size: 16px;">
                                            <a href="course-details.php?id=<?php echo $urunler["id"];?>"style="color: black">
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
                                                <span class="badge rounded-pill text-bg-danger text-align: left" >
                                                    Yorum: <?php echo $urunler["yorumSayisi"]; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill text-bg-warning text-align: left" >
                                                    İlk yorumu senyap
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
                    Ürün bulunamadı.
                </div>
            <?php endif ?>

            <?php if($res["total_pages"] > 1):?>
                <nav aria-label="Page navigation example">
                    <ul class="pagination" style="width:100px">
                            <?php for($x=1; $x <= $res["total_pages"]; $x++):?>
                            <li class="page-item <?php if($x == $page) echo "active";?>">
                                <a class="page-link" href="
                                    <?php
                                        $url = "?page=".$x;
                                        if(!empty($categoryId)) {
                                            $url .= "&categoryid=".$categoryId;
                                        }
                                        if(!empty($keyword)) {
                                            $url .= "&q=".$keyword;
                                        }       
                                        echo $url;
                                    ?>
                                ">
                                    <?php echo $x;?>
                                </a>
                            </li>
                        <?php endfor;?>   
                    </ul>
                </nav>
            <?php endif;?>
        </div>
    </div>
</div>

<?php include "partials/_footer.php" ?>
