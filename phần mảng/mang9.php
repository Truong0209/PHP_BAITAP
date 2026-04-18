<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh lam thắng cảnh</title>

<style>
body{
    font-family: Arial;
}

/* khung */
.khung{
    width: 600px;
    margin: 40px auto;
    border: 2px solid #cc99ff;
}

/* tiêu đề */
.tieude{
    background: linear-gradient(to right,#a18cd1,#fbc2eb);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #4b0082;
}

/* nội dung */
.noidung{
    background: #f3e6ff;
    padding: 15px;
    text-align: center;
}

/* select */
select{
    padding: 5px;
    width: 250px;
}

/* ảnh */
img{
    margin-top: 15px;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
</style>

</head>

<body>

<div class="khung">
    <div class="tieude">DANH LAM THẮNG CẢNH</div>

    <div class="noidung">
        <form method="post">

            Chọn địa danh:
            <select name="chon">
                <option value="nhatrang">Biển Nha Trang</option>
                <option value="dalat">Thành phố Đà Lạt</option>
                <option value="phanthiet">Biển Phan Thiết</option>
                <option value="vungtau">Biển Vũng Tàu</option>
                <option value="halong">Vịnh Hạ Long</option>
                <option value="hatien">Biển Hà Tiên</option>
                <option value="phuquoc">Đảo Phú Quốc</option>
            </select>

            <button type="submit" name="xem">Xem</button>

        </form>

<?php
if(isset($_POST['xem'])){
    $chon = $_POST['chon'];

    if($chon == "nhatrang"){
        $ten = "Biển Nha Trang";
        $hinh = "https://images.unsplash.com/photo-1583417319070-4a69db38a482";
    }
    elseif($chon == "dalat"){
        $ten = "Thành phố Đà Lạt";
        $hinh = "https://images.unsplash.com/photo-1555921015-5532091f6026";
    }
    elseif($chon == "phanthiet"){
        $ten = "Biển Phan Thiết";
        $hinh = "https://images.unsplash.com/photo-1507525428034-b723cf961d3e";
    }
    elseif($chon == "vungtau"){
        $ten = "Biển Vũng Tàu";
        $hinh = "https://images.unsplash.com/photo-1501785888041-af3ef285b470";
    }
    elseif($chon == "halong"){
        $ten = "Vịnh Hạ Long";
        $hinh = "https://images.unsplash.com/photo-1528127269322-539801943592";
    }
    elseif($chon == "hatien"){
        $ten = "Biển Hà Tiên";
        $hinh = "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee";
    }
    else{
        $ten = "Đảo Phú Quốc";
        $hinh = "https://images.unsplash.com/photo-1493558103817-58b2924bce98";
    }

    echo "<h3 style='margin-top:15px'>$ten</h3>";
    echo "<img src='$hinh'>";
}
?>

    </div>
</div>

</body>
</html>