<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Mua hoa</title>

<style>
body{
    font-family: Arial;
}

/* Khung chính */
.khung{
    width: 600px;
    margin: 50px auto;
    border: 2px solid #ff9999;
}

/* Tiêu đề */
.tieude{
    background: linear-gradient(to right,#f6d365,#fda085);
    text-align: center;
    font-size: 22px;
    font-weight: bold;
    padding: 10px;
    color: #b30000;
}

/* Nội dung */
.noidung{
    background: #f28c8c;
    padding: 15px;
}

/* input */
input{
    padding: 5px;
}

/* textarea */
textarea{
    width: 100%;
    height: 80px;
    margin-top: 10px;
}

/* button */
button{
    padding: 5px 10px;
    margin-left: 10px;
}
</style>

</head>

<body>

<div class="khung">
    <div class="tieude">MUA HOA</div>

    <div class="noidung">
        <form method="post">

            Loại hoa bạn chọn:
            <input type="text" name="hoa" value="<?php echo $_POST['hoa'] ?? '' ?>">
            
            <button type="submit" name="them">Thêm vào giỏ hoa</button>

            <br><br>

            Giỏ hoa của bạn có:

            <textarea readonly>
<?php
// tạo giỏ hoa
if(!isset($_SESSION['gio'])){
    $_SESSION['gio'] = [];
}

if(isset($_POST['them'])){
    $hoa = trim($_POST['hoa']);

    if(in_array($hoa, $_SESSION['gio'])){
        echo "Hoa '$hoa' đã có trong giỏ!\n";
    } else {
        $_SESSION['gio'][] = $hoa;
    }
}

// hiển thị giỏ hoa
echo implode(" -- ", $_SESSION['gio']);
?>
            </textarea>

        </form>
    </div>
</div>

</body>
</html>