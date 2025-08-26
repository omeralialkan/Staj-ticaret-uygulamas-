<?php
    require "libs/variables.php";
    require "libs/functions.php";
?>

<?php include "partials/_header.php" ?>
<?php include "partials/_navbar.php" ?>

<?php
    $kategoriErr = $kategori = "";

    if($_SERVER["REQUEST_METHOD"]=="POST") {

        if(empty($_POST["category"])) {
            $kategoriErr = "kategori gerekli alan.";
        } else {
            $kategori = safe_html($_POST["category"]);
        }

        if(empty($kategoriErr)) {
            createCategory($kategori);
            $_SESSION["message"] = $kategori." isimli kategori eklendi";
            $_SESSION["type"] = "success";
            header('Location: admin-categories.php');
        }
        
    }

?>

<div class="container my-3">

    <div class="row">
        <div class="col-12">
            <div class="card card-body">
                <form action="category-create.php" method="post">
                    <div class="mb-3">
                        <label for="category">Kategori İd</label>
                        <input type="text" name="category" class="form-control" value="<?php echo $kategori;?>">
                        <div class="text-danger"><?php echo $kategoriErr; ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="category">Kategori Adi</label>
                        <input type="text" name="category" class="form-control" value="<?php echo $kategori;?>">
                        <div class="text-danger"><?php echo $kategoriErr; ?></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </form>
           </div>

        </div>
    </div>

</div>
<?php include "partials/_footer.php" ?>
