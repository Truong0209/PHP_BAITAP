<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Phát sinh mảng</title>

<style>
body{
    font-family: Arial;
}

/* khung */
.khung{
    width: 550px;
    margin: 50px auto;
    border: 2px solid #66a3ff;
}

/* tiêu đề */
.tieude{
    background: linear-gradient(to right,#89f7fe,#66a6ff);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #003366;
}

/* nội dung */
.noidung{
    background: #cce6ff;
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
    <div class="tieude">PHÁT SINH MẢNG VÀ TÍNH TOÁN</div>

    <div class="noidung">
        <form method="post">

            Nhập số phần tử:
            <input type="number" name="n" value="<?php echo $_POST['n'] ?? '' ?>">

            <button type="submit" name="tao">Phát sinh</button>

        </form>

<?php
if(isset($_POST['tao'])){
    $n = $_POST['n'];

    $arr = [];

    for($i = 0; $i < $n; $i++){
        $arr[] = rand(0,20);
    }

    $tong = array_sum($arr);
    $max = max($arr);
    $min = min($arr);

    echo "<div class='ketqua'>";
    echo "Mảng: ".implode(", ", $arr)."<br>";
    echo "Tổng: $tong<br>";
    echo "Lớn nhất: $max<br>";
    echo "Nhỏ nhất: $min";
    echo "</div>";
}
?>

    </div>
</div>

</body>
</html>