<?php
session_start();

function isLoggedIn() {
    return (isset($_SESSION["loggedIn"]) && $_SESSION["loggedIn"] == true);    
}

function isAdmin() {
    return (isLoggedIn() && isset($_SESSION["user_type"]) && $_SESSION["user_type"] == "admin");    
}

function getCategories() {
    include "ayar.php";

    $query = "SELECT * from kategoriler";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function getCoursesByFilters($categoryId, $keyword, $page) {
    include "ayar.php";

    $pageCount = 12;
    $offset = ($page - 1) * $pageCount; 
    $query = "";
    if(!empty($categoryId)) {
        $query = "from urun_kategori uc INNER JOIN urunler u on uc.urun_id=u.id WHERE uc.kategori_id=$categoryId and onay=1";
    } else {
        $query = "from urunler WHERE onay=1";
    }

    if(!empty($keyword)) {
        $query .= " and urun_ismi LIKE '%$keyword%' or kategori_id LIKE '%$keyword%'";
    }

    $total_sql = "SELECT COUNT(*) ".$query;
    $count_data = mysqli_query($baglanti,$total_sql);
    $count = mysqli_fetch_array($count_data)[0];
    $total_pages = ceil($count / $pageCount);

    $sql = "SELECT * ".$query." LIMIT $offset, $pageCount";
    $sonuc = mysqli_query($baglanti,$sql);
    mysqli_close($baglanti);
    return array(
        "total_pages" => $total_pages,
        "data" => $sonuc
    );
}

function getCourses(bool $anasayfa, bool $onay) {
    include "ayar.php";

    $query = "SELECT * from urunler ";

    if($anasayfa) {
        $query .= "WHERE anasayfa=1";
    }

    if($onay) {
        if(str_contains($query, "WHERE")) {
            $query .= " and onay=1";
        } else {
            $query .= " WHERE onay=1";
        }
    }

    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function getCoursesByKeyword($q) {
    include "ayar.php";

    $query = "SELECT * from urunler WHERE urun_ismi LIKE '%$q%' or kategori_id LIKE '%$q%'";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}



function getCategoriesByCourseId(int $courseId) {
    include "ayar.php";
    $query = "SELECT * FROM `urun_kategori` uc inner join kategoriler c on uc.kategori_id = c.id WHERE uc.urun_id=$courseId";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function getCategoryById(int $id) {
    include "ayar.php";
    
    $query = "SELECT * from kategoriler WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function getCourseById(int $id) {
    include "ayar.php";
    
    $query = "SELECT * from urunler WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function getCoursesByCategoryId(int $id) {
    include "ayar.php";
    
    $query = "SELECT * from urun_kategori uc INNER JOIN urunler u on uc.kurs_id=k.id WHERE uc.kategori_id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function editCategory(int $id, string $category) {
    include "ayar.php";

    $query = "UPDATE kategoriler SET kategori_adi='$category' WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function editCourse(int $id, string $urun_ismi, string $fiyat,string $aciklama, string $resim,int $onay,int $anasayfa) {
    include "ayar.php";

    $query = "UPDATE urunler SET urun_ismi='$urun_ismi', fiyat='$fiyat',aciklama='$aciklama',resim='$resim',onay=$onay,anasayfa=$anasayfa WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function clearCourseCategories(int $id) {
    include 'ayar.php';

    $query = "DELETE FROM urun_kategori WHERE urun_id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function addCourseCategories(int $id, array $categories) {
    include 'ayar.php';

    $query = "";

    foreach($categories as $catid) {
        $query .= "INSERT INTO urun_kategori(urun_id,kategori_id) VALUES($id,$catid);";
    }

    $sonuc = mysqli_multi_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function deleteCategory(int $id) {
    include 'ayar.php';

    $query = "DELETE FROM kategoriler WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function deleteCourse(int $id) {
    include 'ayar.php';

    $query = "DELETE FROM urunler WHERE id=$id";
    $sonuc = mysqli_query($baglanti,$query);
    mysqli_close($baglanti);
    return $sonuc;
}

function createCategory(string $kategori) {
    include "ayar.php";

    $query = "INSERT INTO kategoriler(kategori_adi) VALUES (?)";
    $stmt = mysqli_prepare($baglanti,$query);

    mysqli_stmt_bind_param($stmt, 's', $kategori);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $stmt;
}

function createCourse(string $urun_ismi, string $fiyat,string $aciklama,int $kategori_id, string $resim,int $yorumSayisi = 0, int $begeniSayisi=0,int $onay=1) {
    include "ayar.php";

    $query = "INSERT INTO urunler(urun_ismi,fiyat,aciklama,kategori_id,resim,yorumSayisi,begeniSayisi,onay) VALUES (?,?,?,?,?,?,?,?)";
    $stmt = mysqli_prepare($baglanti,$query);

    mysqli_stmt_bind_param($stmt, 'sssisiii', $urun_ismi,$fiyat,$aciklama,$kategori_id,$resim,$yorumSayisi,$begeniSayisi,$onay);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $stmt;
}

function uploadImage(array $file) {
    if(isset($file)) {
        $dest_path = "./img/";
        $filename = $file["name"];
        $fileSourcePath = $file["tmp_name"];
        $fileDestPath = $dest_path.$filename;

        move_uploaded_file($fileSourcePath,$fileDestPath);
    }
}

function getDb() {
    $myfile = fopen("db.json","r");
    $size = filesize("db.json");
    $data = json_decode(fread($myfile, $size), true);    
    fclose($myfile);
    return $data;
}

function urunEkle(string $urun_ismi,string $fiyat,string $resim,string $yayinTarihi,int $yorumSayisi=0,int $begeniSayisi=0, bool $onay=true) {
    $db = getDb();
    
    array_push($db["kurslar"], array(
        "urun_ismi" => $urun_ismi,
        "fiyat" => $fiyat,
        "resim" => $resim,
        "yayinTarihi" => $yayinTarihi,
        "yorumSayisi" => $yorumSayisi,
        "begeniSayisi" => $begeniSayisi,
        "onay" => $onay
    ));

    $myfile  = fopen("db.json","w");
    fwrite($myfile, json_encode($db, JSON_PRETTY_PRINT));
    fclose($myfile);
}

function urlDuzenle($baslik) {
    return str_replace([" ","ç","@","."],["-","c","","-"],strtolower($baslik));
}

function kisaAciklama($altBaslik) {
    if (strlen($altBaslik) > 50) {
        return substr($altBaslik,0,50)."..."; 
    } else {
        return $altBaslik;
    }
}

function safe_html($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data ;
}
function getSepetUrunleri($userId) {
    include "ayar.php"; // bağlantı dosyan

    //$query = "SELECT * FROM sepet WHERE user_id = ?";
    $query = "SELECT s.*, u.urun_ismi, u.fiyat, u.resim 
            FROM sepet s
            JOIN urunler u ON s.urun_id = u.id
            WHERE s.user_id = ?";
    $stmt = $baglanti->prepare($query);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    $urunler = [];
    while($row = $result->fetch_assoc()) {
        $urunler[] = $row;
    }
    $stmt->close();
    $baglanti->close();

    return $urunler;
}

function deleteSepetURun($userId,$urunId){
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["sil_urun_id"])) {
    $urunId = (int)$_POST["sil_urun_id"];

    include "libs/ayar.php";
    $stmt = $baglanti->prepare("DELETE FROM sepet WHERE user_id = ? AND urun_id = ?");
    $stmt->bind_param("ii", $userId, $urunId);
    $stmt->execute();
    $stmt->close();
    
    header("Location: sepet.php"); 
    exit;
}
}




?>