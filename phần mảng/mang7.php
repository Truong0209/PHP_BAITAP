<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thay thế</title>

<style>
body{
    font-family: Arial;
}

/* khung */
.khung{
    width: 550px;
    margin: 50px auto;
    border: 2px solid #ffb366;
}

/* tiêu đề */
.tieude{
    background: linear-gradient(to right,#ffecd2,#fcb69f);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #993300;
}

/* nội dung */
.noidung{
    background: #ffe6cc;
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
    <div class="tieude">THAY THẾ TRONG MẢNG</div>

    <div class="noidung">
        <form method="post">

            Nhập mảng:
            <input type="text" name="day" placeholder="VD: 1,2,3,2,5"
                   value="<?php echo $_POST['day'] ?? '' ?>">

            <br><br>

            Giá trị cần thay:
            <input type="text" name="cu"
                   value="<?php echo $_POST['cu'] ?? '' ?>">

            <br><br>

            Giá trị thay mới:
            <input type="text" name="moi"
                   value="<?php echo $_POST['moi'] ?? '' ?>">

            <button type="submit" name="thay">Thay</button>

        </form>

<?php
if(isset($_POST['thay'])){
    $arr = explode(",", $_POST['day']);
    $arr = array_map('trim', $arr);

    $cu = $_POST['cu'];
    $moi = $_POST['moi'];

    // thay thế
    foreach($arr as &$v){
        if($v == $cu){
            $v = $moi;
        }
    }

    echo "<div class='ketqua'>";
    echo "Mảng ban đầu: ".$_POST['day']."<br>";
    echo "Mảng sau khi thay: ".implode(", ", $arr);
    echo "</div>";
}
?>

    </div>
</div>

</body>
</html>