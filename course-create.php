<?php
    require "libs/variables.php";
    require "libs/functions.php";
?>

<?php include "partials/_header.php" ?>
<?php include "partials/_navbar.php" ?>

<?php
    $urun_ismiErr = $urun_ismi = "";
    $fiyatErr = $fiyat = "";
    $resimErr = $resim = "";
    $aciklamaErr = $aciklama = "";
    $kategori_idErr = $kategori_id = "";

    if($_SERVER["REQUEST_METHOD"]=="POST") {

        if(empty($_POST["urun_ismi"])) {
            $urun_ismiErr = "urun_ismi gerekli alan.";
        } else {
            $urun_ismi = safe_html($_POST["urun_ismi"]);
        }

        if(empty($_POST["fiyat"])) {
            $fiyatErr = "fiyat gerekli alan.";
        } else {
            $fiyat = safe_html($_POST["fiyat"]);
        }

        if(empty($_POST["aciklama"])) {
            $aciklamaErr = "aciklama gerekli alan.";
        } else {
            $aciklama = safe_html($_POST["aciklama"]);
        }
        if(empty($_POST["kategori_id"])) {
            $kategori_idErr = "kategori id gerekli alan.";
        } else {
            $kategori_id = safe_html($_POST["kategori_id"]);
        }

        if(empty($_FILES["imageFile"]["name"])) {
            $resimErr = "resim seçiniz.";
        } else {
            uploadImage($_FILES["imageFile"]);
            $resim = $_FILES["imageFile"]["name"];
        }
        

        if(empty($urun_ismiErr) && empty($fiyatErr) && empty($kategori_idErr) && empty($resimErr) ) {
            createCourse($urun_ismi,$fiyat,$aciklama,$kategori_id,$resim);
            $_SESSION["message"] = $urun_ismi." isimli urun eklendi";
            $_SESSION["type"] = "success";
            header('Location: admin-courses.php');
            
        }
        
    }

?>

<div class="container my-3">

    <div class="row">
        <div class="col-12">
            <div class="card card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="urun_ismi">Urun İsmi</label>
                        <input type="text" name="urun_ismi" class="form-control" value="<?php echo $urun_ismi;?>">
                        <div class="text-danger"><?php echo $urun_ismiErr; ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="fiyat">Fiyat</label>
                        <input name="fiyat" class="form-control" value="<?php echo $fiyat;?>">
                        <div class="text-danger"><?php echo $fiyatErr; ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="aciklama">Açıklama</label>
                        <textarea name="aciklama" class="form-control"><?php echo $aciklama;?></textarea>
                        <div class="text-danger"><?php echo $aciklamaErr; ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="kategori_id">Kategori İd</label>
                        <input name="kategori_id" class="form-control" value="<?php echo $kategori_id;?>">
                        <div class="text-danger"><?php echo $kategori_idErr; ?></div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="file" name="imageFile" id="imageFile" class="form-control">
                        <label for="imageFile" class="input-group-text">Yükle</label>
                    </div>
                    <div class="text-danger"><?php echo $resimErr; ?></div>

                    <button type="submit" class="btn btn-primary">Kaydet</button>
                </form>
           </div>

        </div>
    </div>

</div>
<?php include "partials/_editor.php" ?>
<?php include "partials/_footer.php" ?>
