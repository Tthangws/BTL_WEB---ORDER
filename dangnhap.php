<?php
ob_start();
session_start();
include 'connect.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit;
}

$loi = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user'], $_POST['password'])) {
    $user = mysqli_real_escape_string($conn, trim($_POST['user']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $sql = "SELECT * FROM nguoi_dung WHERE ten_dang_nhap = '$user' AND mat_khau = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = (int)$row['id'];
        $_SESSION['admin_ten'] = $row['ho_ten'];
        header("Location: admin.php");
        exit;
    } else {
        $loi = "Tên đăng nhập hoặc mật khẩu không chính xác!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Quản Trị</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hop-dang-nhap {
            width: 360px;
            max-width: 92%;
            margin: 70px auto;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 12px;
            padding: 24px;
        }
        .hop-dang-nhap h1 {
            margin: 0 0 14px;
            text-align: center;
            font-size: 24px;
        }
        .goi-y {
            background: #f5efe6;
            border: 1px dashed #8c6239;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 16px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="hop-dang-nhap">
        <h1>Đăng Nhập Admin</h1>
        <form action="dangnhap.php" method="POST">
            <label>Tên đăng nhập</label>
            <input type="text" name="user" placeholder="Nhập tài khoản..." required>

            <label>Mật khẩu</label>
            <input type="password" name="password" placeholder="Nhập mật khẩu..." required>

            <button type="submit" class="nut-chinh">Đăng Nhập</button>
        </form>

        <?php if ($loi != "") { ?>
            <p class="thong-bao-loi" style="text-align:center;"><?php echo htmlspecialchars($loi); ?></p>
        <?php } ?>

        <div class="goi-y">
            Tài khoản mặc định: <b>admin</b> / Mật khẩu: <b>123456</b>
        </div>

        <p style="text-align: center; margin-top: 16px; font-size: 14px;">
            <a href="index.php">← Quay về trang chủ</a>
        </p>
    </div>
</body>
</html>
