<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Tìm kiếm</title>

<style>
body{
    font-family: Arial;
}

/* khung */
.khung{
    width: 550px;
    margin: 50px auto;
    border: 2px solid #66ccff;
}

/* tiêu đề */
.tieude{
    background: linear-gradient(to right,#a1c4fd,#c2e9fb);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #003366;
}

/* nội dung */
.noidung{
    background: #e6f7ff;
    padding: 15px;
}

/* input */
input{
    padding: 5px;
    width: 150px;
}

/* button */
button{
    padding: 5px 10px;
    margin-left: 10px;
}

/* kết quả */
.ketqua{
    margin-top: 10px;
    background: #fff3cd;
    padding: 10px;
}
</style>

</head>

<body>

<div class="khung">
    <div class="tieude">TÌM KIẾM TRONG MẢNG</div>

    <div class="noidung">
        <form method="post">

            Nhập mảng:
            <input type="text" name="day" placeholder="VD: 1,2,3,4"
                   value="<?php echo $_POST['day'] ?? '' ?>">

            <br><br>

            Nhập số cần tìm:
            <input type="text" name="x"
                   value="<?php echo $_POST['x'] ?? '' ?>">

            <button type="submit" name="tim">Tìm</button>

        </form>

<?php
if(isset($_POST['tim'])){
    $day = $_POST['day'];
    $x = $_POST['x'];

    $arr = explode(",", $day);
    $arr = array_map('trim', $arr);

    $vitri = array_search($x, $arr);

    echo "<div class='ketqua'>";
    echo "Mảng: ".implode(", ", $arr)."<br>";

    if($vitri !== false){
        echo "Tìm thấy $x tại vị trí: $vitri";
    } else {
        echo "Không tìm thấy $x trong mảng";
    }

    echo "</div>";
}
?>

    </div>
</div>

</body>
</html>