<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>12 Con Giáp</title>

<style>
body{font-family: Arial;}
.khung{
    width:600px;
    margin:40px auto;
    border:2px solid #ff9999;
}
.tieude{
    background:#ff9999;
    text-align:center;
    font-size:22px;
    font-weight:bold;
    padding:10px;
}
.noidung{
    background:#fff0f0;
    padding:15px;
    text-align:center;
}
img{
    margin-top:15px;
    width:200px;
    height:200px;
}
</style>
</head>

<body>

<div class="khung">
<div class="tieude">12 CON GIÁP</div>

<div class="noidung">

<form method="post">
Nhập năm:
<input type="number" name="nam">
<button name="xem">Xem</button>
</form>

<?php
if(isset($_POST['xem'])){
    $nam = $_POST['nam'];

    $ten = ["Chuột","Trâu","Hổ","Mèo","Rồng","Rắn","Ngựa","Dê","Khỉ","Gà","Chó","Heo"];

    // ẢNH NHÚNG SẴN (SVG – luôn hiện)
    $svg = [
        "🐭","🐮","🐯","🐱",
        "🐲","🐍","🐴","🐐",
        "🐵","🐔","🐶","🐷"
    ];

    $i = $nam % 12;

    echo "<h3>".$ten[$i]."</h3>";
    echo "<div style='font-size:100px'>".$svg[$i]."</div>";
}
?>

</div>
</div>

</body>
</html>