<?php
ob_start();
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: dangnhap.php");
    exit;
}
include 'connect.php';

$resCauHinh = mysqli_query($conn, "SELECT * FROM cau_hinh WHERE id = 1");
$cauHinh = mysqli_fetch_assoc($resCauHinh);
if (!$cauHinh) {
    die("Chưa có dữ liệu cấu hình. Hãy import file database.sql!");
}

if (!is_dir("upload")) {
    mkdir("upload", 0777, true);
}

$page = isset($_GET['page_layout']) ? $_GET['page_layout'] : 'tongquan';
$mauChuDao = !empty($cauHinh['mau_chu_dao']) ? htmlspecialchars($cauHinh['mau_chu_dao']) : '#282C34';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị - <?php echo htmlspecialchars($cauHinh['ten_quan']); ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }
        .dau-admin {
            background: <?php echo $mauChuDao; ?>;
            color: white;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .dau-admin .trai {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .dau-admin img {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            object-fit: cover;
            background: #fff;
            padding: 2px;
        }
        .menu-admin {
            list-style: none;
            margin: 0;
            padding: 0 24px;
            background: #282C34;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .menu-admin li a {
            display: block;
            color: #eee;
            text-decoration: none;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: bold;
        }
        .menu-admin li a:hover,
        .menu-admin li a.active {
            background: <?php echo $mauChuDao; ?>;
            color: #fff;
        }
        .khung-admin {
            width: 94%;
            max-width: 1280px;
            margin: 22px auto 40px;
        }
        .hop-trang {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .luoi-thong-ke {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }
        .o-thong-ke {
            flex: 1;
            min-width: 210px;
            background: #fff;
            border: 1px solid #ddd;
            border-left: 5px solid <?php echo $mauChuDao; ?>;
            border-radius: 8px;
            padding: 14px 16px;
        }
        .o-thong-ke span {
            font-size: 13px;
            color: #666;
            display: block;
        }
        .o-thong-ke b {
            font-size: 21px;
            display: block;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 9px 10px;
            text-align: center;
            font-size: 14px;
        }
        th {
            background: #eaeef3;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        select {
            width: 100%;
            padding: 8px 10px;
            margin: 5px 0 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
        }
        label {
            font-weight: bold;
            font-size: 13px;
        }
        .nut {
            display: inline-block;
            background: <?php echo $mauChuDao; ?>;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            padding: 8px 14px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }
        .nut-xanh { background: #1e8e3e; }
        .nut-cam { background: #e67e22; }
        .nut-do { background: #d93025; }
        .nut-xam { background: #5f6368; }
        .loi { color: #d93025; font-weight: bold; }
        .ok { color: #1e8e3e; font-weight: bold; }
    </style>
</head>
<body>
    <header class="dau-admin">
        <div class="trai">
            <?php if (!empty($cauHinh['logo'])) { ?>
                <img src="<?php echo htmlspecialchars($cauHinh['logo']); ?>" alt="Logo">
            <?php } ?>
            <div>
                <b style="font-size: 18px;">TRANG QUẢN TRỊ: <?php echo htmlspecialchars($cauHinh['ten_quan']); ?></b>
                <div style="font-size: 12px; opacity: 0.9;">
                    Mô hình hiện tại: <?php echo htmlspecialchars($cauHinh['loai_hinh']); ?> | Xin chào: <?php echo htmlspecialchars($_SESSION['admin_ten']); ?>
                </div>
            </div>
        </div>
        <div>
            <a class="nut nut-xam" href="index.php" target="_blank">Xem Trang Chủ (index.php) ↗</a>
            <a class="nut nut-do" href="dangxuat.php">Đăng xuất</a>
        </div>
    </header>

    <nav>
        <ul class="menu-admin">
            <li><a class="<?php if ($page == 'tongquan') echo 'active'; ?>" href="admin.php?page_layout=tongquan">Doanh thu & Tổng quan</a></li>
            <li><a class="<?php if ($page == 'donhang') echo 'active'; ?>" href="admin.php?page_layout=donhang">Đơn Order</a></li>
            <li><a class="<?php if ($page == 'danhmuc') echo 'active'; ?>" href="admin.php?page_layout=danhmuc">Danh mục món</a></li>
            <li><a class="<?php if ($page == 'sanpham' || $page == 'themsanpham' || $page == 'capnhatsanpham') echo 'active'; ?>" href="admin.php?page_layout=sanpham">Sản phẩm / Món</a></li>
            <li><a class="<?php if ($page == 'dongvon') echo 'active'; ?>" href="admin.php?page_layout=dongvon">Quản lý Dòng vốn</a></li>
            <li><a class="<?php if ($page == 'giaodien') echo 'active'; ?>" href="admin.php?page_layout=giaodien">Thiết lập Trang chủ (Banner, Logo, Màu nền)</a></li>
        </ul>
    </nav>

    <div class="khung-admin">
        <?php
        switch ($page) {
            case 'tongquan':
                include 'admin_tongquan.php';
                break;
            case 'donhang':
                include 'admin_donhang.php';
                break;
            case 'danhmuc':
                include 'admin_danhmuc.php';
                break;
            case 'sanpham':
                include 'admin_sanpham.php';
                break;
            case 'themsanpham':
                include 'admin_themsanpham.php';
                break;
            case 'capnhatsanpham':
                include 'admin_capnhatsanpham.php';
                break;
            case 'dongvon':
                include 'admin_dongvon.php';
                break;
            case 'giaodien':
                include 'admin_giaodien.php';
                break;
            default:
                include 'admin_tongquan.php';
                break;
        }
        ?>
    </div>
</body>
</html>
