<?php
$loi = "";
$thongBao = "";

if (isset($_GET['xoa_logo'])) {
    mysqli_query($conn, "UPDATE cau_hinh SET logo = '' WHERE id = 1");
    header("Location: admin.php?page_layout=giaodien&ok=1");
    exit;
}
if (isset($_GET['xoa_banner'])) {
    mysqli_query($conn, "UPDATE cau_hinh SET banner = '' WHERE id = 1");
    header("Location: admin.php?page_layout=giaodien&ok=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnLuuGiaoDien'])) {
    $tenQuan = mysqli_real_escape_string($conn, trim($_POST['tenQuan'] ?? ''));
    $loaiHinh = mysqli_real_escape_string($conn, trim($_POST['loaiHinh'] ?? 'Quán Cafe'));
    $moTa = mysqli_real_escape_string($conn, trim($_POST['moTa'] ?? ''));
    $diaChi = mysqli_real_escape_string($conn, trim($_POST['diaChi'] ?? ''));
    $mauNen = mysqli_real_escape_string($conn, trim($_POST['mauNen'] ?? '#fdf6ec'));
    $mauChuDao = mysqli_real_escape_string($conn, trim($_POST['mauChuDao'] ?? '#5a3825'));

    $logoMoi = $cauHinh['logo'];
    $bannerMoi = $cauHinh['banner'];

    // Upload Logo mới nếu có chọn file
    if (isset($_FILES['fileLogo']) && $_FILES['fileLogo']['error'] == 0) {
        $extL = strtolower(pathinfo($_FILES["fileLogo"]["name"], PATHINFO_EXTENSION));
        if ($extL == "jpg" || $extL == "jpeg" || $extL == "png" || $extL == "gif" || $extL == "webp" || $extL == "svg") {
            $dichLogo = "upload/logo_" . time() . "." . $extL;
            if (move_uploaded_file($_FILES["fileLogo"]["tmp_name"], $dichLogo)) {
                $logoMoi = $dichLogo;
            }
        } else {
            $loi = "File Logo phải là định dạng ảnh (JPG, PNG, GIF, SVG, WEBP)!";
        }
    }

    // Upload Banner mới nếu có chọn file
    if ($loi == "" && isset($_FILES['fileBanner']) && $_FILES['fileBanner']['error'] == 0) {
        $extB = strtolower(pathinfo($_FILES["fileBanner"]["name"], PATHINFO_EXTENSION));
        if ($extB == "jpg" || $extB == "jpeg" || $extB == "png" || $extB == "gif" || $extB == "webp") {
            $dichBanner = "upload/banner_" . time() . "." . $extB;
            if (move_uploaded_file($_FILES["fileBanner"]["tmp_name"], $dichBanner)) {
                $bannerMoi = $dichBanner;
            }
        } else {
            $loi = "File Banner phải là định dạng ảnh (JPG, PNG, GIF, WEBP)!";
        }
    }

    if ($loi == "") {
        if ($tenQuan == "") {
            $loi = "Tên quán không được để trống!";
        } else {
            $logoEsc = mysqli_real_escape_string($conn, $logoMoi);
            $bannerEsc = mysqli_real_escape_string($conn, $bannerMoi);
            $sqlUp = "UPDATE cau_hinh 
                      SET ten_quan = '$tenQuan',
                          loai_hinh = '$loaiHinh',
                          mo_ta = '$moTa',
                          dia_chi_lien_he = '$diaChi',
                          logo = '$logoEsc',
                          banner = '$bannerEsc',
                          mau_nen = '$mauNen',
                          mau_chu_dao = '$mauChuDao'
                      WHERE id = 1";
            if (mysqli_query($conn, $sqlUp)) {
                header("Location: admin.php?page_layout=giaodien&ok=1");
                exit;
            } else {
                $loi = "Lưu giao diện thất bại!";
            }
        }
    }
}

if (isset($_GET['ok'])) {
    $thongBao = "Đã cập nhật toàn bộ thiết lập giao diện trang chủ (index.php) thành công!";
}

$resChMoi = mysqli_query($conn, "SELECT * FROM cau_hinh WHERE id = 1");
$cauHinh = mysqli_fetch_assoc($resChMoi);
?>

<div class="hop-trang">
    <h2>Thiết Lập Trang Chủ (Đổi Tên Quán, Banner, Logo & Màu Nền Background)</h2>
    <p style="color:#555; font-size:14px;">
        Mọi cài đặt tại đây sẽ áp dụng trực tiếp lên trang khách hàng <b>index.php</b> — giúp 1 bộ web dùng linh hoạt cho bất kỳ Quán Cafe, Trà Sữa hay Quán Ăn nào.
    </p>

    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo htmlspecialchars($loi); ?></p>
    <?php } ?>
    <?php if ($thongBao != "") { ?>
        <p class="ok"><?php echo htmlspecialchars($thongBao); ?></p>
    <?php } ?>

    <div style="display: flex; gap: 24px; flex-wrap: wrap; align-items: flex-start;">
        <!-- Cột Form chỉnh sửa -->
        <form action="admin.php?page_layout=giaodien" method="POST" enctype="multipart/form-data" style="flex: 1; min-width: 320px;">
            <label>Tên quán hiển thị trên trang chủ</label>
            <input type="text" name="tenQuan" id="ipTenQuan" value="<?php echo htmlspecialchars($cauHinh['ten_quan']); ?>" oninput="capNhatXemTruoc()" required>

            <label>Nhãn mô hình quán</label>
            <select name="loaiHinh">
                <option value="Quán Cafe & Đồ Uống" <?php if ($cauHinh['loai_hinh'] == 'Quán Cafe & Đồ Uống') echo 'selected'; ?>>Quán Cafe & Đồ Uống</option>
                <option value="Quán Trà Sữa & Nước Ép" <?php if ($cauHinh['loai_hinh'] == 'Quán Trà Sữa & Nước Ép') echo 'selected'; ?>>Quán Trà Sữa & Nước Ép</option>
                <option value="Quán Ăn & Nhà Hàng" <?php if ($cauHinh['loai_hinh'] == 'Quán Ăn & Nhà Hàng') echo 'selected'; ?>>Quán Ăn & Nhà Hàng</option>
                <option value="Quán Cafe & Quán Ăn" <?php if ($cauHinh['loai_hinh'] == 'Quán Cafe & Quán Ăn') echo 'selected'; ?>>Kết hợp Đồ Ăn & Đồ Uống</option>
            </select>

            <label>Dòng mô tả / Giờ mở cửa trên Banner</label>
            <input type="text" name="moTa" id="ipMoTa" value="<?php echo htmlspecialchars($cauHinh['mo_ta']); ?>" oninput="capNhatXemTruoc()">

            <label>Địa chỉ & Số điện thoại liên hệ (Cuối trang)</label>
            <input type="text" name="diaChi" value="<?php echo htmlspecialchars($cauHinh['dia_chi_lien_he']); ?>">

            <div style="display:flex; gap:16px; margin: 10px 0 14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:150px;">
                    <label>Màu nền trang (Background)</label><br>
                    <input type="color" name="mauNen" id="ipMauNen" value="<?php echo htmlspecialchars($cauHinh['mau_nen']); ?>" onchange="capNhatXemTruoc()" style="width:100%; height:42px; cursor:pointer; margin-top:5px;">
                </div>
                <div style="flex:1; min-width:150px;">
                    <label>Màu chủ đạo (Menu & Nút)</label><br>
                    <input type="color" name="mauChuDao" id="ipMauChuDao" value="<?php echo htmlspecialchars($cauHinh['mau_chu_dao']); ?>" onchange="capNhatXemTruoc()" style="width:100%; height:42px; cursor:pointer; margin-top:5px;">
                </div>
            </div>

            <div style="margin-bottom: 14px;">
                <label>Chọn nhanh bộ màu theo phong cách quán:</label>
                <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:6px;">
                    <button type="button" class="nut" style="background:#5a3825;" onclick="chonBoMau('#fdf6ec', '#5a3825')">Nâu Quán Cafe</button>
                    <button type="button" class="nut" style="background:#b83227;" onclick="chonBoMau('#fff5f5', '#b83227')">Đỏ Quán Ăn</button>
                    <button type="button" class="nut" style="background:#2e7d32;" onclick="chonBoMau('#f1f8e9', '#2e7d32')">Xanh Trà / Matcha</button>
                    <button type="button" class="nut" style="background:#d97706;" onclick="chonBoMau('#fffbeb', '#d97706')">Cam Đồ Nướng</button>
                    <button type="button" class="nut" style="background:#1e3a8a;" onclick="chonBoMau('#eff6ff', '#1e3a8a')">Xanh Biển Hiện Đại</button>
                </div>
            </div>

            <label>Thay đổi Logo quán (Tải ảnh từ máy)</label>
            <input type="file" name="fileLogo">
            <?php if (!empty($cauHinh['logo'])) { ?>
                <div style="margin-bottom: 12px; font-size: 13px;">
                    Đang dùng Logo: <img src="<?php echo htmlspecialchars($cauHinh['logo']); ?>" width="36" height="36" style="vertical-align:middle; object-fit:cover; border-radius:4px;">
                    <a href="admin.php?page_layout=giaodien&xoa_logo=1" style="color:#d93025; margin-left:8px;">[Gỡ Logo]</a>
                </div>
            <?php } ?>

            <label>Thay đổi ảnh Banner trang chủ (Tải ảnh từ máy)</label>
            <input type="file" name="fileBanner">
            <?php if (!empty($cauHinh['banner'])) { ?>
                <div style="margin-bottom: 14px; font-size: 13px;">
                    Đang có ảnh Banner riêng.
                    <a href="admin.php?page_layout=giaodien&xoa_banner=1" style="color:#d93025; margin-left:8px;">[Gỡ ảnh Banner]</a>
                </div>
            <?php } ?>

            <button type="submit" name="btnLuuGiaoDien" class="nut nut-xanh" style="padding: 11px 20px; font-size: 14px;">Lưu Thiết Lập Trang Chủ</button>
        </form>

        <!-- Cột Xem trước trực tiếp -->
        <div style="flex: 1; min-width: 320px;">
            <label>Xem trước giao diện trang chủ (index.php):</label>
            <div id="khungXemTruoc" style="margin-top:6px; border:2px solid #ccc; border-radius:10px; overflow:hidden; background:<?php echo htmlspecialchars($cauHinh['mau_nen']); ?>; padding-bottom:18px;">
                <div id="xtMenu" style="background:<?php echo htmlspecialchars($cauHinh['mau_chu_dao']); ?>; color:#fff; padding:10px 16px; display:flex; align-items:center; gap:10px;">
                    <?php if (!empty($cauHinh['logo'])) { ?>
                        <img src="<?php echo htmlspecialchars($cauHinh['logo']); ?>" width="34" height="34" style="border-radius:6px; background:#fff; object-fit:cover;">
                    <?php } ?>
                    <b id="xtTenMenu"><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></b>
                </div>

                <div style="margin:14px; border-radius:10px; min-height:140px; padding:16px; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; background-color:#e8d8c3; <?php if (!empty($cauHinh['banner'])) { ?>background-image:linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)), url('<?php echo htmlspecialchars($cauHinh['banner']); ?>'); background-size:cover; background-position:center; color:#fff;<?php } ?>">
                    <b id="xtTenBanner" style="font-size:18px;"><?php echo htmlspecialchars($cauHinh['ten_quan']); ?></b>
                    <p id="xtMoTa" style="margin:6px 0 0; font-size:13px;"><?php echo htmlspecialchars($cauHinh['mo_ta']); ?></p>
                </div>

                <div style="margin: 0 14px; background:#fff; border-radius:8px; padding:12px; border:1px solid #ddd; text-align:center;">
                    <p style="margin:0 0 8px; font-weight:bold;">Món mẫu trên trang chủ</p>
                    <button type="button" id="xtNut" style="background:<?php echo htmlspecialchars($cauHinh['mau_chu_dao']); ?>; color:#fff; border:none; border-radius:5px; padding:7px 16px; font-weight:bold;">+ Thêm món</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function chonBoMau(mauNen, mauChuDao) {
    document.getElementById("ipMauNen").value = mauNen;
    document.getElementById("ipMauChuDao").value = mauChuDao;
    capNhatXemTruoc();
}

function capNhatXemTruoc() {
    var mauNen = document.getElementById("ipMauNen").value;
    var mauChuDao = document.getElementById("ipMauChuDao").value;
    var tenQuan = document.getElementById("ipTenQuan").value;
    var moTa = document.getElementById("ipMoTa").value;

    document.getElementById("khungXemTruoc").style.backgroundColor = mauNen;
    document.getElementById("xtMenu").style.backgroundColor = mauChuDao;
    document.getElementById("xtNut").style.backgroundColor = mauChuDao;
    document.getElementById("xtTenMenu").innerHTML = tenQuan;
    document.getElementById("xtTenBanner").innerHTML = tenQuan;
    document.getElementById("xtMoTa").innerHTML = moTa;
}
</script>
