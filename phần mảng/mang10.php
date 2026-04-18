<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Danh lam thắng cảnh mở rộng</title>

<style>
body{font-family: Arial;}

.khung{
    width:700px;
    margin:40px auto;
    border:2px solid #66ccff;
}

.tieude{
    background:linear-gradient(to right,#36d1dc,#5b86e5);
    text-align:center;
    font-size:22px;
    font-weight:bold;
    padding:10px;
    color:white;
}

.noidung{
    background:#e6f7ff;
    padding:15px;
    text-align:center;
}

button{
    padding:5px 10px;
    margin:5px;
}

.card{
    display:inline-block;
    width:200px;
    margin:10px;
    padding:10px;
    background:white;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
}

img{
    width:180px;
    height:120px;
    border-radius:8px;
}
</style>

</head>

<body>

<div class="khung">
<div class="tieude">DANH LAM THẮNG CẢNH MỞ RỘNG</div>

<div class="noidung">

<form method="post">
    <button name="az">Sắp xếp A → Z</button>
    <button name="za">Sắp xếp Z → A</button>
</form>

<?php
$ds = [
    "Biển Nha Trang" => "https://picsum.photos/seed/nhatrang/300/200",
    "Thành phố Đà Lạt" => "https://picsum.photos/seed/dalat/300/200",
    "Biển Phan Thiết" => "https://picsum.photos/seed/phanthiet/300/200",
    "Biển Vũng Tàu" => "https://picsum.photos/seed/vungtau/300/200",
    "Vịnh Hạ Long" => "https://picsum.photos/seed/halong/300/200",
    "Biển Hà Tiên" => "https://picsum.photos/seed/hatien/300/200",
    "Đảo Phú Quốc" => "https://picsum.photos/seed/phuquoc/300/200"
];

if(isset($_POST['az'])){
    ksort($ds);
}
if(isset($_POST['za'])){
    krsort($ds);
}

foreach($ds as $ten => $hinh){
    echo "<div class='card'>";
    echo "<img src='$hinh'><br>";
    echo "<b>$ten</b>";
    echo "</div>";
}
?>

</div>
</div>

</body>
</html>