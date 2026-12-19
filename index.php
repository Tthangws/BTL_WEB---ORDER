<?php
session_start();
include 'connect.php';

// Lấy cấu hình giao diện quán (do 1 Admin duy nhất thiết lập)
$resCauHinh = mysqli_query($conn, "SELECT * FROM cau_hinh WHERE id = 1");
$cauHinh = mysqli_fetch_assoc($resCauHinh);
if (!$cauHinh) {
    die("Chưa có dữ liệu cấu hình trong CSDL. Hãy import file database.sql!");
}

// Xử lý khi khách gửi form Order nhiều món
$loi = "";
$thongBao = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnDatMon'])) {
    $hoTen = mysqli_real_escape_string($conn, trim($_POST['hoTen'] ?? ''));
    $sdt = mysqli_real_escape_string($conn, trim($_POST['sdt'] ?? ''));
    $banDiaChi = mysqli_real_escape_string($conn, trim($_POST['banDiaChi'] ?? ''));
    $ghiChu = mysqli_real_escape_string($conn, trim($_POST['ghiChu'] ?? ''));
    $duLieuMon = trim($_POST['duLieuMon'] ?? '');

    if ($hoTen == "" || $sdt == "" || $banDiaChi == "") {
        $loi = "Vui lòng nhập đầy đủ Họ tên, SĐT và Số bàn / Địa chỉ!";
    } elseif (!preg_match('/^0[0-9]{9}$/', $sdt)) {
        $loi = "Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0!";
    } elseif ($duLieuMon == "") {
        $loi = "Bạn chưa chọn món nào trong giỏ order!";
    } else {
        // Tách chuỗi duLieuMon dạng "id:soLuong|id:soLuong"
        $cacCap = explode("|", $duLieuMon);
        $monHopLe = [];
        $tongTien = 0;
        $tongGiaVon = 0;

        for ($i = 0; $i < count($cacCap); $i++) {
            $tach = explode(":", $cacCap[$i]);
            if (count($tach) == 2) {
                $spId = (int)$tach[0];
                $soLuong = (int)$tach[1];
                if ($spId > 0 && $soLuong > 0) {
                    $resSp = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $spId AND trang_thai = 1");
                    if ($sp = mysqli_fetch_assoc($resSp)) {
                        $thanhTien = (int)$sp['gia_ban'] * $soLuong;
                        $tienVon = (int)$sp['gia_von'] * $soLuong;
                        $tongTien += $thanhTien;
                        $tongGiaVon += $tienVon;
                        $monHopLe[] = [
                            'id' => $spId,
                            'ten_sp' => $sp['ten_sp'],
                            'so_luong' => $soLuong,
                            'gia_von' => (int)$sp['gia_von'],
                            'gia_ban' => (int)$sp['gia_ban'],
                            'thanh_tien' => $thanhTien
                        ];
                    }
                }
            }
        }

        if (count($monHopLe) == 0) {
            $loi = "Danh sách món chọn không hợp lệ!";
        } else {
            $sqlDon = "INSERT INTO don_hang (ho_ten, sdt, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai)
                       VALUES ('$hoTen', '$sdt', '$banDiaChi', '$ghiChu', $tongGiaVon, $tongTien, 'Chờ xác nhận')";
            if (mysqli_query($conn, $sqlDon)) {
                $donHangId = mysqli_insert_id($conn);
                for ($j = 0; $j < count($monHopLe); $j++) {
                    $m = $monHopLe[$j];
                    $tenSpEsc = mysqli_real_escape_string($conn, $m['ten_sp']);
                    $sqlCt = "INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, ten_sp, so_luong, gia_von, gia_ban, thanh_tien)
                              VALUES ($donHangId, {$m['id']}, '$tenSpEsc', {$m['so_luong']}, {$m['gia_von']}, {$m['gia_ban']}, {$m['thanh_tien']})";
                    mysqli_query($conn, $sqlCt);
                }
                header("Location: index.php?ok=$donHangId");
                exit;
            } else {
                $loi = "Không thể lưu đơn hàng, vui lòng thử lại!";
            }
        }
    }
}

if (isset($_GET['ok'])) {
    $maDon = (int)$_GET['ok'];
    $thongBao = "Đặt món thành công! Mã đơn của bạn là #" . $maDon . " (Đang chờ quán xác nhận).";
}

// Lọc theo danh mục và từ khóa tìm kiếm
$danh_muc_chon = isset($_GET['danh_muc_id']) ? (int)$_GET['danh_muc_id'] : 0;
$tu_khoa = isset($_GET['tim']) ? trim($_GET['tim']) : '';

// Lấy danh sách danh mục
$resDanhMuc = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");

// Lấy danh sách sản phẩm đang mở bán
$sqlSp = "SELECT sp.*, dm.ten_danh_muc 
          FROM san_pham sp 
          LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id 
          WHERE sp.trang_thai = 1";
if ($danh_muc_chon > 0) {
    $sqlSp .= " AND sp.danh_muc_id = $danh_muc_chon";
}
if ($tu_khoa != '') {
    $tuKhoaEsc = mysqli_real_escape_string($conn, $tu_khoa);
    $sqlSp .= " AND sp.ten_sp LIKE '%$tuKhoaEsc%'";
}
$sqlSp .= " ORDER BY sp.danh_muc_id ASC, sp.id DESC";
$resSanPham = mysqli_query($conn, $sqlSp);

$mauNen = !empty($cauHinh['mau_nen']) ? htmlspecialchars($cauHinh['mau_nen']) : '#fdf6ec';
$mauChuDao = !empty($cauHinh['mau_chu_dao']) ? htmlspecialchars($cauHinh['mau_chu_dao']) : '#5a3825';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --mau-nen: <?php echo $mauNen; ?>;
            --mau-chu-dao: <?php echo $mauChuDao; ?>;
        }
    </style>
</head>
<body>

<!-- Thanh điều hướng (Màu chủ đạo & Logo được lấy từ cài đặt của Admin) -->
<nav class="thanh-menu">
    <div class="thuong-hieu">
        <?php if (!empty($cauHinh['logo'])) { ?>
            <img class="logo-quan" src="<?php echo htmlspecialchars($cauHinh['logo']); ?>" alt="Logo">
        <?php } ?>
        <div>
            <b class="ten-quan"><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></b>
            <span class="nhan-loai"><?php echo htmlspecialchars($cauHinh['loai_hinh']); ?></span>
        </div>
    </div>
    <div class="menu-phai">
        <a href="index.php">Trang chủ</a>
        <a href="#thucDon">Thực đơn</a>
        <a href="#datMon">Đặt món</a>
        <a href="#lienHe">Liên hệ</a>
        <?php if (isset($_SESSION['admin_id'])) { ?>
            <a href="admin.php">Quản trị</a>
        <?php } else { ?>
            <a href="dangnhap.php">Admin</a>
        <?php } ?>
        <button type="button" class="nut-che-do" onclick="doiCheDo()">Sáng / Tối</button>
    </div>
</nav>

<!-- Banner của quán (Ảnh Banner & lời giới thiệu do Admin thiết lập) -->
<div class="banner" <?php if (!empty($cauHinh['banner'])) { ?>style="background-image: linear-gradient(rgba(0,0,0,0.48), rgba(0,0,0,0.48)), url('<?php echo htmlspecialchars($cauHinh['banner']); ?>'); color: white;"<?php } ?>>
    <h1 id="loiChao">Chào mừng quý khách!</h1>
    <h2><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></h2>
    <p><?php echo htmlspecialchars($cauHinh['mo_ta']); ?></p>
</div>

<main class="bo-cuc-chinh">
    <!-- CỘT TRÁI: GIỎ ORDER NHIỀU MÓN & FORM ĐẶT HÀNG -->
    <aside id="datMon" class="cot-dat-mon">
        <h2>Đặt Món Online</h2>
        <div id="danhSachChon" class="khung-gio-hang">
            <p class="gio-trong">Chưa có món nào. Hãy bấm <b>+ Thêm món</b> ở thực đơn bên phải!</p>
        </div>
        <div class="tong-ket-gio" id="tongCong">
            Đã chọn: <b>0</b> món | Tổng tiền: <b>0đ</b>
        </div>
        <button type="button" class="nut-phu" onclick="xoaHetGio()" style="margin-bottom: 14px;">Làm mới giỏ món</button>

        <form action="index.php" method="POST" onsubmit="return kiemTraDatMon()">
            <input type="hidden" name="duLieuMon" id="duLieuMon" value="">

            <label>Họ và tên</label>
            <input type="text" name="hoTen" id="hoTen" placeholder="Nhập họ tên của bạn">

            <label>Số điện thoại</label>
            <input type="text" name="sdt" id="sdt" placeholder="Nhập SĐT 10 số (VD: 0912345678)">

            <label>Số bàn hoặc Địa chỉ nhận</label>
            <input type="text" name="banDiaChi" id="banDiaChi" placeholder="VD: Bàn số 05 hoặc Mang về...">

            <label>Ghi chú thêm</label>
            <input type="text" name="ghiChu" id="ghiChu" placeholder="VD: Ít đá, không hành, thêm cay...">

            <button type="submit" name="btnDatMon" class="nut-chinh">Xác Nhận Đặt Món</button>
        </form>

        <p class="thong-bao-loi" id="loi"><?php echo htmlspecialchars($loi); ?></p>
        <?php if ($thongBao != "") { ?>
            <p class="thong-bao-ok"><?php echo htmlspecialchars($thongBao); ?></p>
        <?php } ?>
    </aside>

    <!-- CỘT PHẢI: DANH MỤC & DANH SÁCH MÓN -->
    <section id="thucDon" class="cot-thuc-don">
        <div class="dau-thuc-don">
            <h2>Thực Đơn Hôm Nay</h2>
            <form class="form-tim" action="index.php" method="GET">
                <input type="text" name="tim" value="<?php echo htmlspecialchars($tu_khoa); ?>" placeholder="Tìm tên món...">
                <button type="submit" class="nut-chinh">Tìm</button>
            </form>
        </div>

        <!-- Bộ lọc danh mục món -->
        <div class="bo-loc-danh-muc">
            <a class="nut-danh-muc <?php if ($danh_muc_chon == 0) echo 'chon'; ?>" href="index.php">
                Tất cả món
            </a>
            <?php while ($dm = mysqli_fetch_assoc($resDanhMuc)) { ?>
                <a class="nut-danh-muc <?php if ($danh_muc_chon == (int)$dm['id']) echo 'chon'; ?>" 
                   href="index.php?danh_muc_id=<?php echo $dm['id']; ?>">
                    <?php echo htmlspecialchars($dm['ten_danh_muc']); ?>
                </a>
            <?php } ?>
        </div>

        <!-- Lưới thẻ sản phẩm -->
        <div class="luoi-mon">
            <?php if (mysqli_num_rows($resSanPham) == 0) { ?>
                <p>Hiện chưa có món nào trong mục này.</p>
            <?php } ?>

            <?php while ($sp = mysqli_fetch_assoc($resSanPham)) { 
                $tenJs = htmlspecialchars(addslashes($sp['ten_sp']), ENT_QUOTES);
            ?>
                <div class="the-mon">
                    <?php if (!empty($sp['hinh_anh'])) { ?>
                        <img class="anh-mon" src="<?php echo htmlspecialchars($sp['hinh_anh']); ?>" alt="">
                    <?php } else { ?>
                        <div class="anh-mon anh-mac-dinh">
                            <span><?php echo htmlspecialchars($sp['ten_sp']); ?></span>
                        </div>
                    <?php } ?>

                    <span class="nhan-dm"><?php echo htmlspecialchars($sp['ten_danh_muc'] ?? 'Thực đơn'); ?></span>
                    <h3 class="ten-mon"><?php echo htmlspecialchars($sp['ten_sp']); ?></h3>
                    <p class="gia-mon"><?php echo number_format($sp['gia_ban'], 0, ',', '.'); ?>đ</p>

                    <button type="button" class="nut-chinh" onclick="themVaoGio(<?php echo (int)$sp['id']; ?>, '<?php echo $tenJs; ?>', <?php echo (int)$sp['gia_ban']; ?>)">
                        + Thêm món
                    </button>
                </div>
            <?php } ?>
        </div>
    </section>
</main>

<footer id="lienHe">
    <b><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></b><br>
    <span><?php echo htmlspecialchars($cauHinh['dia_chi_lien_he']); ?></span>
</footer>

<script src="script.js"></script>
</body>
</html>
