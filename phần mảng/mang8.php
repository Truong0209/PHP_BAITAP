<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Sắp xếp mảng</title>

<style>
body{
    font-family: Arial;
}

/* khung */
.khung{
    width: 550px;
    margin: 50px auto;
    border: 2px solid #66cc99;
}

/* tiêu đề */
.tieude{
    background: linear-gradient(to right,#d4fc79,#96e6a1);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #006633;
}

/* nội dung */
.noidung{
    background: #e6fff2;
    padding: 15px;
}

/* input */
input{
    padding: 5px;
    width: 200px;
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
    <div class="tieude">SẮP XẾP MẢNG</div>

    <div class="noidung">
        <form method="post">

            Nhập mảng:
            <input type="text" name="day" placeholder="VD: 5,2,8,1,3"
                   value="<?php echo $_POST['day'] ?? '' ?>">

            <button type="submit" name="sx">Sắp xếp</button>

        </form>

<?php
if(isset($_POST['sx'])){
    $arr = explode(",", $_POST['day']);
    $arr = array_map('trim', $arr);

    // tạo bản sao
    $tang = $arr;
    $giam = $arr;

    sort($tang);   // tăng dần
    rsort($giam);  // giảm dần

    echo "<div class='ketqua'>";
    echo "Mảng ban đầu: ".implode(", ", $arr)."<br>";
    echo "Tăng dần: ".implode(", ", $tang)."<br>";
    echo "Giảm dần: ".implode(", ", $giam);
    echo "</div>";
}
?>

    </div>
</div>

</body>
</html>